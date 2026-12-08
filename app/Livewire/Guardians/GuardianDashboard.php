<?php

namespace App\Livewire\Guardians;

use App\Models\StudentEnrollment;
use App\Models\StudentGuardian;
use App\Services\GuardianAccessService;
use Livewire\Component;
use App\Models\GradePublication;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;

class GuardianDashboard extends Component
{
    public string $selectedStudentId = '';
    public string $activeTab = 'summary';

    public function changeTab(string $tab): void
    {
        abort_unless(
            in_array($tab, ['summary', 'subjects', 'grades'], true),
            422
        );

        if ($this->selectedStudentId !== '') {
            abort_unless(ctype_digit($this->selectedStudentId), 403);

            $this->access()->authorizedLink(
                (int) $this->selectedStudentId
            );
        }

        $this->activeTab = $tab;
    }

    private function access(): GuardianAccessService
    {
        return app(GuardianAccessService::class);
    }

    public function mount(): void
    {
        $institutionId = $this->access()->institutionId();

        $firstLink = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $institutionId
                    )->where('status', 'active')
            )
            ->orderBy('id')
            ->first();

        $this->selectedStudentId = $firstLink
            ? (string) $firstLink->student_id
            : '';
    }

    public function render()
    {
        $institutionId = $this->access()->institutionId();

        $links = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $institutionId
                    )->where('status', 'active')
            )
            ->with('student.user')
            ->orderBy('id')
            ->get();

        $link = null;

        if (
            $this->selectedStudentId !== '' &&
            ctype_digit($this->selectedStudentId)
        ) {
            $link = $this->access()->authorizedLink(
                (int) $this->selectedStudentId
            );
        }

        $enrollment = null;
        $subjects = collect();

        $periods = collect();
        $gradeRows = collect();
        $gradingPolicy = null;

        if ($link) {
            $student = $link->student;

            $enrollment = StudentEnrollment::query()
                ->where('student_id', $student->id)
                ->where('status', 'active')
                ->whereHas(
                    'academicCycle',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                            ->where('status', 'active')
                )
                ->whereHas(
                    'schoolGroup.studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->with([
                    'academicCycle',
                    'schoolGroup.studyProgram',
                    'schoolGroup.studyPlan',
                ])
                ->orderByDesc('id')
                ->first();

            if ($enrollment) {
                $group = $enrollment->schoolGroup;

                $subjects = $group->studyPlan
                    ->planSubjects()
                    ->where('semester', $group->semester)
                    ->whereHas(
                        'subject',
                        fn($query) =>
                            $query->where(
                                'institution_id',
                                $institutionId
                            )
                    )
                    ->with('subject')
                    ->orderBy('position')
                    ->get();

                $cycle = $enrollment->academicCycle;

                $gradingPolicy = $cycle->gradingPolicy;

                $allPeriods = $cycle->gradingPeriods()
                    ->orderBy('position')
                    ->get();

                // Solo consultamos los parciales cuya publicación
                // fue autorizada para esta institución.
                $publishedIds = GradePublication::query()
                    ->where('institution_id', $institutionId)
                    ->whereIn(
                        'grading_period_id',
                        $allPeriods->pluck('id')
                    )
                    ->pluck('grading_period_id')
                    ->map(fn($id) => (int) $id)
                    ->all();

                $periods = $allPeriods
                    ->filter(
                        fn($period) =>
                            in_array(
                                (int) $period->id,
                                $publishedIds,
                                true
                            )
                    )
                    ->values();

                $assignments = TeacherAssignment::query()
                    ->where('school_group_id', $group->id)
                    ->whereIn(
                        'subject_id',
                        $subjects->pluck('subject_id')
                    )
                    ->get()
                    ->keyBy('subject_id');

                $grades = StudentGrade::query()
                    ->where(
                        'student_enrollment_id',
                        $enrollment->id
                    )
                    ->whereIn(
                        'teacher_assignment_id',
                        $assignments->pluck('id')
                    )
                    ->whereIn(
                        'grading_period_id',
                        $periods->pluck('id')
                    )
                    ->get();

                $gradesByAssignment = $grades
                    ->groupBy('teacher_assignment_id');

                $weights = $gradingPolicy?->period_weights ?? [];

                $gradeRows = $subjects->map(function ($item) use ($assignments, $gradesByAssignment, $periods, $allPeriods, $gradingPolicy, $weights) {
                    $assignment = $assignments->get(
                        $item->subject_id
                    );

                    $subjectGrades = $assignment
                        ? $gradesByAssignment
                            ->get($assignment->id, collect())
                            ->keyBy('grading_period_id')
                        : collect();

                    $gradesPerPeriod = [];

                    $complete = $gradingPolicy !== null
                        && $allPeriods->isNotEmpty()
                        && $periods->count() === $allPeriods->count()
                        && count($weights) === $allPeriods->count();

                    $weightedTotal = 0.0;
                    $weightTotal = 0;

                    foreach ($periods as $period) {
                        $grade = $subjectGrades->get($period->id);

                        $gradesPerPeriod[$period->id] = $grade?->grade;

                        if ($grade === null) {
                            $complete = false;
                            continue;
                        }

                        $weight = $weights[$period->id] ?? null;

                        if (
                            !is_numeric($weight) ||
                            (int) $weight < 0 ||
                            (int) $weight > 100
                        ) {
                            $complete = false;
                            continue;
                        }

                        $weightedTotal +=
                            (float) $grade->grade * (int) $weight;

                        $weightTotal += (int) $weight;
                    }

                    $average = null;

                    if ($complete && $weightTotal === 100) {
                        $average = number_format(
                            round(
                                $weightedTotal / 100,
                                (int) $gradingPolicy->decimal_places
                            ),
                            (int) $gradingPolicy->decimal_places,
                            '.',
                            ''
                        );
                    }

                    return [
                        'subject' => $item->subject,
                        'grades' => $gradesPerPeriod,
                        'average' => $average,
                    ];
                });
            }
        }

        return view(
            'livewire.guardians.guardian-dashboard',
            compact(
                'links',
                'link',
                'enrollment',
                'subjects',
                'periods',
                'gradeRows',
                'gradingPolicy'
            )
        )->layout('layouts.guardian', [
                    'title' => 'Portal familiar',
                ]);
    }

    public function selectStudent(int $studentId): void
    {
        // Verificar que el familiar tiene acceso
        // al estudiante solicitado.
        $this->access()->authorizedLink($studentId);
        $this->selectedStudentId = (string) $studentId;
        $this->resetValidation();
        $this->activeTab = 'summary';
    }
}
