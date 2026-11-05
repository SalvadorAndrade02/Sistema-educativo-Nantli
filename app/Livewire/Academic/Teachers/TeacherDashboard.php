<?php

namespace App\Livewire\Academic\Teachers;

use App\Services\TeacherAccessService;
use Livewire\Component;

class TeacherDashboard extends Component
{
    public function render()
    {
        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        $assignments = $teacher->assignments()
            ->whereHas(
                'schoolGroup.academicCycle',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->whereHas(
                'schoolGroup.studyProgram',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->whereHas(
                'subject',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->with([
                'subject',
                'schoolGroup.academicCycle',
                'schoolGroup.studyProgram',
            ])
            ->get();

        $totalGroups = $assignments
            ->pluck('school_group_id')
            ->unique()
            ->count();

        $totalSubjects = $assignments
            ->pluck('subject_id')
            ->unique()
            ->count();


        return view(
            'livewire.academic.teachers.teacher-dashboard',
            [
                'teacher' => $teacher,
                'assignments' => $assignments,
                'totalGroups' => $totalGroups,
                'totalSubjects' => $totalSubjects,
            ]
        )->layout('layouts.teacher', [
                    'title' => 'Mi espacio docente',
                ]);
    }
}
