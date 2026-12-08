<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\Institution;
use App\Models\SchoolGroup;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Services\InstitutionAccessService;
use App\Services\TeacherAssignmentService;
use Livewire\Component;

class ManageTeacherAssignments extends Component
{
    public string $groupId = '';
    public string $subjectId = '';
    public string $teacherId = '';

    private function institutionId(): int
    {
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            $institution->education_level === 'university',
            403
        );

        return $institutionId;
    }

    public function mount(): void
    {
        $this->institutionId();

        $requestedGroup = request()->query('group');

        if (
            !is_scalar($requestedGroup) ||
            !ctype_digit((string) $requestedGroup)
        ) {
            return;
        }

        $exists = SchoolGroup::query()
            ->whereKey((int) $requestedGroup)
            ->where('status', 'active')
            ->whereNotNull('study_plan_id')
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $this->institutionId()
                    )->where('status', 'active')
            )
            ->exists();

        if ($exists) {
            $this->groupId = (string) $requestedGroup;
        }
    }

    public function updatedGroupId(): void
    {
        $this->subjectId = '';
        $this->teacherId = '';
        $this->resetValidation();
    }

    public function updatedSubjectId(): void
    {
        $this->teacherId = '';
        $this->resetValidation();
    }

    public function assign(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'groupId' => ['required', 'integer', 'min:1'],
            'subjectId' => ['required', 'integer', 'min:1'],
            'teacherId' => ['required', 'integer', 'min:1'],
        ]);

        app(TeacherAssignmentService::class)->assign(
            $institutionId,
            (int) $data['groupId'],
            (int) $data['subjectId'],
            (int) $data['teacherId']
        );

        $this->subjectId = '';
        $this->teacherId = '';
        $this->resetValidation();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'El docente fue asignado correctamente a la materia.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $groups = SchoolGroup::query()
            ->where('status', 'active')
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->where('status', 'active')
            )
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
            )
            ->whereHas(
                'studyPlan',
                fn($query) =>
                    $query->where('status', 'published')
            )
            ->with([
                'academicCycle',
                'studyProgram',
                'studyPlan',
            ])
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        $selectedGroup = $groups->firstWhere(
            'id',
            (int) $this->groupId
        );

        $subjects = collect();
        $assignments = collect();

        if ($selectedGroup) {
            $subjects = $selectedGroup->studyPlan
                ->planSubjects()
                ->where('semester', $selectedGroup->semester)
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query
                            ->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                            ->where('status', 'active')
                )
                ->with('subject')
                ->orderBy('position')
                ->get();

            $assignments = TeacherAssignment::query()
                ->where('school_group_id', $selectedGroup->id)
                ->whereIn(
                    'subject_id',
                    $subjects->pluck('subject_id')
                )
                ->with([
                    'subject',
                    'teacher.user',
                ])
                ->get()
                ->keyBy('subject_id');
        }

        $teachers = Teacher::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas(
                'user.memberships',
                fn($query) =>
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active')
            )
            ->with('user')
            ->get()
            ->sortBy(
                fn($teacher) =>
                    $teacher->user?->name ?? ''
            );

        return view(
            'livewire.academic.teachers.manage-teacher-assignments',
            compact(
                'groups',
                'selectedGroup',
                'subjects',
                'assignments',
                'teachers'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Asignaciones docentes',
                ]);
    }
}
