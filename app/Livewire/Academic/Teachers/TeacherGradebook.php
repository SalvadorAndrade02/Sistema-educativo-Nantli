<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\GradingPeriod;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use App\Services\StudentGradeService;
use App\Services\TeacherAccessService;
use Livewire\Component;

class TeacherGradebook extends Component
{

    public int $assignmentId;

    public string $selectedPeriodId = '';
    public string $search = '';

    public string $editingEnrollmentId = '';
    public string $gradeInput = '';

    public function mount(int $assignment): void
    {
        $this->assignmentId = $assignment;
        $this->authorizedAssignment();
    }

    private function authorizedAssignment(): TeacherAssignment
    {
        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        return TeacherAssignment::query()
            ->whereKey($this->assignmentId)
            ->where('teacher_id', $teacher->id)
            ->whereHas(
                'subject',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->whereHas(
                'schoolGroup',
                fn($query) =>
                    $query->where('status', 'active')
                        ->whereHas(
                            'academicCycle',
                            fn($cycle) =>
                                $cycle->where(
                                    'institution_id',
                                    $teacher->institution_id
                                )
                        )
                        ->whereHas(
                            'studyProgram',
                            fn($program) =>
                                $program->where(
                                    'institution_id',
                                    $teacher->institution_id
                                )
                        )
            )
            ->with([
                'subject',
                'schoolGroup.academicCycle.gradingPolicy',
            ])
            ->firstOrFail();
    }

    public function updatedSelectedPeriodId(): void
    {
        $this->cancelEditing();
    }

    public function updatedSearch(): void
    {
        $this->cancelEditing();
    }

    public function cancelEditing(): void
    {
        $this->editingEnrollmentId = '';
        $this->gradeInput = '';
        $this->resetValidation();
    }

    public function editGrade(int $enrollmentId): void
    {
        $assignment = $this->authorizedAssignment();
        $cycle = $assignment->schoolGroup->academicCycle;

        abort_unless($cycle->status === 'active', 403);

        $period = GradingPeriod::query()
            ->where('academic_cycle_id', $cycle->id)
            ->findOrFail((int) $this->selectedPeriodId);

        StudentEnrollment::query()
            ->whereKey($enrollmentId)
            ->where('school_group_id', $assignment->school_group_id)
            ->where('academic_cycle_id', $cycle->id)
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $cycle->institution_id
                    )->where('status', 'active')
            )
            ->firstOrFail();

        $grade = StudentGrade::query()
            ->where('teacher_assignment_id', $assignment->id)
            ->where('student_enrollment_id', $enrollmentId)
            ->where('grading_period_id', $period->id)
            ->first();

        $this->editingEnrollmentId = (string) $enrollmentId;
        $this->gradeInput = $grade?->grade ?? '';

        $this->resetValidation();
    }

    public function saveGrade(): void
    {
        $this->authorizedAssignment();

        $this->validate([
            'selectedPeriodId' => ['required', 'integer', 'min:1'],
            'editingEnrollmentId' => ['required', 'integer', 'min:1'],
            'gradeInput' => ['required', 'string', 'max:20'],
        ]);

        app(StudentGradeService::class)->save(
            $this->assignmentId,
            (int) $this->editingEnrollmentId,
            (int) $this->selectedPeriodId,
            $this->gradeInput
        );

        $this->cancelEditing();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Calificación guardada correctamente.'
        );
    }

    public function render()
    {
        $assignment = $this->authorizedAssignment();

        $group = $assignment->schoolGroup;
        $cycle = $group->academicCycle;
        $policy = $cycle->gradingPolicy;

        $periods = GradingPeriod::query()
            ->where('academic_cycle_id', $cycle->id)
            ->orderBy('id')
            ->get();

        $period = $periods->firstWhere(
            'id',
            (int) $this->selectedPeriodId
        );

        $term = trim($this->search);

        $students = StudentEnrollment::query()
            ->where('student_enrollments.school_group_id', $group->id)
            ->where('student_enrollments.academic_cycle_id', $cycle->id)
            ->where('student_enrollments.status', 'active')
            ->whereHas('student', function ($query) use ($term, $cycle) {
                $query->where(
                    'institution_id',
                    $cycle->institution_id
                )->where('status', 'active');

                if ($term !== '') {
                    $query->where(function ($search) use ($term) {
                        $like = "%{$term}%";

                        $search
                            ->where('students.student_number', 'like', $like)
                            ->orWhereRaw(
                                "CONCAT_WS(' ',
                    students.first_name,
                    students.paternal_surname,
                    students.maternal_surname
                ) LIKE ?",
                                [$like]
                            )
                            ->orWhereHas('user', function ($user) use ($like) {
                                $user
                                    ->where('name', 'like', $like)
                                    ->orWhere('email', 'like', $like);
                            });
                    });
                }
            })
            ->with('student')
            ->join(
                'students as s',
                'student_enrollments.student_id',
                '=',
                's.id'
            )
            ->select('student_enrollments.*')
            ->orderBy('s.first_name')
            ->orderBy('s.paternal_surname')
            ->orderBy('s.maternal_surname')
            ->orderBy('student_enrollments.id')
            ->get();

        $grades = $period
            ? StudentGrade::query()
                ->where(
                    'teacher_assignment_id',
                    $assignment->id
                )
                ->where(
                    'grading_period_id',
                    $period->id
                )
                ->whereIn(
                    'student_enrollment_id',
                    $students->pluck('id')
                )
                ->get()
                ->keyBy('student_enrollment_id')
            : collect();

        return view(
            'livewire.academic.teachers.teacher-gradebook',
            compact(
                'assignment',
                'group',
                'cycle',
                'policy',
                'periods',
                'period',
                'students',
                'grades'
            )
        )->layout('layouts.teacher', [
                    'title' => 'Calificaciones',
                ]);
    }
}
