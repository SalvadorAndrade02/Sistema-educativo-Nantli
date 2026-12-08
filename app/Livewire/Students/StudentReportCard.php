<?php

namespace App\Livewire\Students;

use App\Models\StudentEnrollment;
use App\Services\AcademicRecordService;
use App\Services\StudentAccessService;
use Livewire\Component;

class StudentReportCard extends Component
{
    public int $enrollmentId;

    public function mount(int $enrollment): void
    {
        $student = app(StudentAccessService::class)
            ->currentStudent();

        $authorizedEnrollment = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $student->institution_id)
            )
            ->findOrFail($enrollment);

        $this->enrollmentId = $authorizedEnrollment->id;
    }

    public function render()
    {
        $student = app(StudentAccessService::class)
            ->currentStudent();

        $enrollment = StudentEnrollment::query()
            ->whereKey($this->enrollmentId)
            ->where('student_id', $student->id)
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $student->institution_id)
            )
            ->firstOrFail();

        $record = app(AcademicRecordService::class)
            ->forEnrollment(
                (int) $student->institution_id,
                (int) $enrollment->id
            );

        $institution = $student->institution;

        abort_unless(
            $institution
            && (int) $record['student']->id === (int) $student->id,
            403
        );

        return view(
            'livewire.students.student-report-card',
            compact('student', 'institution', 'record')
        )->layout('layouts.student', [
                    'title' => 'Mi boleta de calificaciones',
                ]);
    }
}