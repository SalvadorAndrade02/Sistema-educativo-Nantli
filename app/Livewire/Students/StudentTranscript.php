<?php

namespace App\Livewire\Students;

use App\Models\StudentEnrollment;
use App\Services\AcademicRecordService;
use App\Services\StudentAccessService;
use Livewire\Component;

class StudentTranscript extends Component
{
    public function render()
    {
        $student = app(StudentAccessService::class)
            ->currentStudent();

        $institution = $student->institution;

        abort_unless($institution, 403);

        $enrollments = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $student->institution_id)
            )
            ->whereHas(
                'schoolGroup.studyProgram',
                fn($query) => $query
                    ->where('institution_id', $student->institution_id)
            )
            ->with([
                'academicCycle',
                'schoolGroup.studyProgram',
                'schoolGroup.studyPlan',
            ])
            ->get()
            ->sortBy([
                ['academicCycle.starts_at', 'asc'],
                ['id', 'asc'],
            ]);

        $recordService = app(AcademicRecordService::class);

        $history = $enrollments->map(
            fn($enrollment) => $recordService->forEnrollment(
                (int) $student->institution_id,
                (int) $enrollment->id
            )
        );

        $totalSubjects = $history->sum(
            fn($record) => $record['gradeRows']->count()
        );

        $evaluatedSubjects = $history->sum(
            fn($record) => $record['gradeRows']
                ->filter(
                    fn($row) => $row['average'] !== null
                )->count()
        );

        $passedSubjects = $history->sum(
            fn($record) => $record['gradeRows']
                ->filter(
                    fn($row) => $row['status'] === 'passed'
                )->count()
        );

        return view(
            'livewire.students.student-transcript',
            compact(
                'student',
                'institution',
                'history',
                'totalSubjects',
                'evaluatedSubjects',
                'passedSubjects'
            )
        )->layout('layouts.student', [
                    'title' => 'Mi kardex académico',
                ]);
    }
}