<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\StudentEnrollment;
use App\Models\TeacherAssignment;
use App\Services\TeacherAccessService;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherClassroom extends Component
{
    use WithPagination;

    public int $assignmentId;

    public string $search = '';

    public function mount(int $assignment): void
    {
        $this->assignmentId = $assignment;

        // Comprobar acceso desde la primera petición.
        $this->authorizedAssignment();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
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
                                )->whereIn('status', ['draft', 'active'])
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
                'schoolGroup.academicCycle',
                'schoolGroup.studyProgram',
                'schoolGroup.studyPlan',
            ])
            ->firstOrFail();
    }

    public function render()
    {
        // Se vuelve a comprobar en cada petición Livewire.
        $assignment = $this->authorizedAssignment();

        $group = $assignment->schoolGroup;

        $term = trim($this->search);

        $students = StudentEnrollment::query()
            ->where('school_group_id', $group->id)
            ->where('academic_cycle_id', $group->academic_cycle_id)
            ->where('status', 'active')
            ->whereHas('student', function ($query) use ($term, $group) {
                $query
                    ->where(
                        'institution_id',
                        $group->studyProgram->institution_id
                    )
                    ->where('status', 'active');

                if ($term !== '') {
                    $query->where(function ($search) use ($term) {
                        $search
                            ->where(
                                'student_number',
                                'like',
                                "%{$term}%"
                            )
                            ->orWhereHas(
                                'user',
                                fn($user) =>
                                    $user->where(
                                        'name',
                                        'like',
                                        "%{$term}%"
                                    )
                            );
                    });
                }
            })
            ->with('student.user:id,name')
            ->orderBy('id')
            ->paginate(15);

        $totalStudents = StudentEnrollment::query()
            ->where('school_group_id', $group->id)
            ->where('academic_cycle_id', $group->academic_cycle_id)
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $group->studyProgram->institution_id
                    )->where('status', 'active')
            )
            ->count();

        return view(
            'livewire.academic.teachers.teacher-classroom',
            compact(
                'assignment',
                'group',
                'students',
                'totalStudents'
            )
        )->layout('layouts.teacher', [
                    'title' => 'Mi salón',
                ]);
    }
}
