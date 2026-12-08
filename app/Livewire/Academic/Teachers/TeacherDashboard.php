<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\StudentEnrollment;
use App\Services\TeacherAccessService;
use Livewire\Component;

class TeacherDashboard extends Component
{
    public string $viewMode = 'groups';
    public string $selectedCycleId = '';

    public function updatedViewMode(): void
    {
        if (!in_array($this->viewMode, ['groups', 'subjects'], true)) {
            $this->viewMode = 'groups';
        }
    }

    public function render()
    {
        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        $assignments = $teacher->assignments()
            ->whereHas('schoolGroup.academicCycle', function ($query) use ($teacher) {
                $query->where(
                    'institution_id',
                    $teacher->institution_id
                );
            })
            ->whereHas('schoolGroup.studyProgram', function ($query) use ($teacher) {
                $query->where(
                    'institution_id',
                    $teacher->institution_id
                );
            })
            ->whereHas('subject', function ($query) use ($teacher) {
                $query->where(
                    'institution_id',
                    $teacher->institution_id
                );
            })
            ->with([
                'subject',
                'schoolGroup.academicCycle',
                'schoolGroup.studyProgram',
            ])
            ->get();

        $cycles = $assignments
            ->pluck('schoolGroup.academicCycle')
            ->filter()
            ->unique('id')
            ->sortByDesc('starts_at')
            ->values();

        $cycleIds = $cycles
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->all();

        if (
            $this->selectedCycleId !== ''
            && !in_array($this->selectedCycleId, $cycleIds, true)
        ) {
            $this->selectedCycleId = '';
        }

        $filteredAssignments = $assignments
            ->filter(function ($assignment) {
                return $this->selectedCycleId === ''
                    || (string) $assignment
                        ->schoolGroup
                        ->academic_cycle_id === $this->selectedCycleId;
            })
            ->values();

        $groupIds = $filteredAssignments
            ->pluck('school_group_id')
            ->unique()
            ->values();

        // Contamos estudiantes inscritos por grupo y ciclo.
        $studentCounts = StudentEnrollment::query()
            ->whereIn('school_group_id', $groupIds)
            ->where('status', 'active')
            ->whereHas('academicCycle', function ($query) use ($teacher) {
                $query->where(
                    'institution_id',
                    $teacher->institution_id
                );
            })
            ->whereHas('student', function ($query) use ($teacher) {
                $query->where(
                    'institution_id',
                    $teacher->institution_id
                )->where('status', 'active');
            })
            ->get([
                'school_group_id',
                'academic_cycle_id',
            ])
            ->groupBy(
                fn($enrollment) =>
                    $enrollment->school_group_id
                    . ':'
                    . $enrollment->academic_cycle_id
            )
            ->map->count();

        $groupedByGroup = $filteredAssignments
            ->groupBy('school_group_id');

        $groupedBySubject = $filteredAssignments
            ->groupBy('subject_id');

        $totalGroups = $filteredAssignments
            ->pluck('school_group_id')
            ->unique()
            ->count();

        $totalSubjects = $filteredAssignments
            ->pluck('subject_id')
            ->unique()
            ->count();

        return view(
            'livewire.academic.teachers.teacher-dashboard',
            compact(
                'teacher',
                'cycles',
                'filteredAssignments',
                'groupedByGroup',
                'groupedBySubject',
                'studentCounts',
                'totalGroups',
                'totalSubjects'
            )
        )->layout('layouts.teacher', [
                    'title' => 'Mis clases',
                ]);
    }
}
