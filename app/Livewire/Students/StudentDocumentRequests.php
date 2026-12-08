<?php

namespace App\Livewire\Students;

use App\Models\AcademicDocumentRequest;
use App\Models\StudentEnrollment;
use App\Services\AcademicDocumentRequestService;
use App\Services\StudentAccessService;
use Livewire\Component;
use Livewire\WithPagination;

class StudentDocumentRequests extends Component
{
    use WithPagination;

    public string $documentType = 'report_card';

    public string $selectedEnrollmentId = '';

    private function currentStudent()
    {
        return app(StudentAccessService::class)
            ->currentStudent();
    }

    public function updatedDocumentType(): void
    {
        $this->selectedEnrollmentId = '';
        $this->resetValidation();
    }

    public function updatedselectedEnrollmentId(): void
    {
        $this->resetValidation();
    }

    public function submitRequest(): void
    {
        $student = $this->currentStudent();

        $this->validate([
            'documentType' => [
                'required',
                'in:report_card,transcript',
            ],
            'selectedEnrollmentId' => [
                'required_if:documentType,report_card',
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $enrollmentId = null;

        if ($this->documentType === 'report_card') {
            $enrollmentId = (int) $this->selectedEnrollmentId;
        }

        app(AcademicDocumentRequestService::class)
            ->requestAsStudent(
                $this->documentType,
                $enrollmentId
            );

        $this->documentType = 'report_card';
        $this->selectedEnrollmentId = '';

        $this->resetValidation();
        $this->resetPage();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Tu solicitud fue registrada correctamente. '
            . 'Control Escolar revisará el documento.'
        );
    }

    public function render()
    {
        $student = $this->currentStudent();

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
            ])
            ->orderByDesc('id')
            ->get();

        $requests = AcademicDocumentRequest::query()
            ->where('institution_id', $student->institution_id)
            ->where('student_id', $student->id)
            ->where('requested_by', auth()->id())
            ->with([
                'academicCycle',
                'document',
                'studentEnrollment.schoolGroup',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'livewire.students.student-document-requests',
            compact(
                'student',
                'enrollments',
                'requests'
            )
        )->layout('layouts.student', [
                    'title' => 'Mis solicitudes académicas',
                ]);
    }
}