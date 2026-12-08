<?php

namespace App\Livewire\Students;

use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use App\Services\StudentAccessService;
use Livewire\Component;
use App\Models\GradePublication;

class StudentDashboard extends Component
{
    public string $selectedEnrollmentId = '';

    private function currentStudent()
    {
        return app(StudentAccessService::class)
            ->currentStudent();
    }

    public function mount(): void
    {
        $student = $this->currentStudent();

        $enrollment = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where('status', 'active')
                        ->where(
                            'institution_id',
                            $student->institution_id
                        )
            )
            ->orderByDesc('id')
            ->first();

        $this->selectedEnrollmentId = $enrollment
            ? (string) $enrollment->id
            : '';
    }

    public function render()
    {
        $student = $this->currentStudent();

        $enrollments = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $student->institution_id
                    )
            )
            ->whereHas(
                'schoolGroup.studyProgram',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $student->institution_id
                    )
            )
            ->with([
                'academicCycle',
                'schoolGroup.studyProgram',
                'schoolGroup.studyPlan',
            ])
            ->orderByDesc('id')
            ->get();

        $enrollment = $enrollments->firstWhere(
            'id',
            (int) $this->selectedEnrollmentId
        );

        $subjects = collect();
        $periods = collect();
        $gradeRows = collect();
        $policy = null;

        if ($enrollment) {
            $group = $enrollment->schoolGroup;
            $cycle = $enrollment->academicCycle;

            $policy = $cycle->gradingPolicy;


            $allPeriods = $cycle->gradingPeriods()
                ->orderBy('position')
                ->get();

            $publishedPeriodIds = GradePublication::query()
                ->where('institution_id', $student->institution_id)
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
                            $publishedPeriodIds,
                            true
                        )
                )
                ->values();


            $subjects = $group->studyPlan
                ->planSubjects()
                ->where('semester', $group->semester)
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $student->institution_id
                        )
                )
                ->with('subject')
                ->orderBy('position')
                ->get();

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

            $weights = $policy?->period_weights ?? [];

            $gradeRows = $subjects->map(function ($item) use ($assignments, $gradesByAssignment, $periods, $allPeriods, $policy, $weights) {
                $assignment = $assignments->get(
                    $item->subject_id
                );

                $subjectGrades = $assignment
                    ? $gradesByAssignment
                        ->get($assignment->id, collect())
                        ->keyBy('grading_period_id')
                    : collect();

                $gradesPerPeriod = [];
                $complete = $policy !== null
                    && $allPeriods->isNotEmpty()
                    && $periods->count() === $allPeriods->count()
                    && count($weights) === $allPeriods->count();

                $weightedCents = 0;

                foreach ($periods as $period) {
                    $grade = $subjectGrades->get($period->id);
                    $gradesPerPeriod[$period->id] =
                        $grade?->grade;

                    if (!$grade || !$complete) {
                        $complete = false;
                        continue;
                    }

                    // Grado almacenado en centésimas.
                    $gradeCents = (int) round(
                        (float) $grade->grade * 100
                    );

                    $weight = $weights[$period->id] ?? null;

                    if (
                        !is_numeric($weight) ||
                        (int) $weight < 0
                    ) {
                        $complete = false;
                        continue;
                    }

                    $weightedCents +=
                        $gradeCents * (int) $weight;
                }

                $average = null;

                if (
                    $complete &&
                    array_sum(array_map('intval', $weights))
                    === 100
                ) {
                    $average = number_format(
                        round($weightedCents / 100) / 100,
                        (int) $policy->decimal_places,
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

        return view(
            'livewire.students.student-dashboard',
            compact(
                'student',
                'enrollments',
                'enrollment',
                'subjects',
                'periods',
                'gradeRows',
                'policy'
            )
        )->layout('layouts.student', [
                    'title' => 'Mi espacio académico',
                ]);
    }
}
