<?php

namespace App\Livewire\Institution;

use App\Models\AcademicDocumentRequest;
use App\Services\AcademicDocumentReviewService;
use App\Services\AcademicRecordService;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use App\Services\AcademicDocumentIssuanceService;

class AcademicDocumentRequestDetail extends Component
{
    public int $requestId;

    public string $rejectionReason = '';

    public bool $showRejectForm = false;

    public function mount(int $documentRequest): void
    {
        $institutionId = app(InstitutionAccessService::class)
            ->authorize('documents.review');

        $request = AcademicDocumentRequest::query()
            ->where('institution_id', $institutionId)
            ->findOrFail($documentRequest);

        $this->requestId = $request->id;
    }

    public function openRejectForm(): void
    {
        $request = $this->authorizedRequest();

        abort_unless($request->status === 'pending', 403);

        $this->showRejectForm = true;
        $this->resetValidation();
    }

    public function cancelReject(): void
    {
        $this->showRejectForm = false;
        $this->rejectionReason = '';
        $this->resetValidation();
    }

    public function reject(): void
    {
        $this->authorizedRequest();

        $this->validate([
            'rejectionReason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        app(AcademicDocumentReviewService::class)
            ->reject(
                $this->requestId,
                $this->rejectionReason
            );

        $this->showRejectForm = false;
        $this->rejectionReason = '';

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La solicitud fue rechazada correctamente.'
        );
    }

    private function authorizedRequest(): AcademicDocumentRequest
    {
        $institutionId = app(InstitutionAccessService::class)
            ->authorize('documents.review');

        return AcademicDocumentRequest::query()
            ->where('institution_id', $institutionId)
            ->whereKey($this->requestId)
            ->firstOrFail();
    }

    public function issue(): void
    {
        $request = $this->authorizedRequest();

        abort_unless(
            auth()->user()->can('documents.issue'),
            403
        );

        if ($request->status !== 'pending') {
            $this->addError(
                'issuance',
                'La solicitud ya fue procesada.'
            );

            return;
        }

        app(AcademicDocumentIssuanceService::class)
            ->issue($request->id);

        $this->showRejectForm = false;
        $this->rejectionReason = '';
        $this->resetValidation();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Documento autorizado y emitido correctamente.'
        );
    }

    public function render()
    {
        $request = $this->authorizedRequest();

        $request->load([
            'institution',
            'student.user',
            'requester',
            'reviewer',
            'academicCycle',
            'studentEnrollment.schoolGroup.studyProgram',
            'document',
        ]);

        $record = null;

        if (
            $request->type === 'report_card'
            && $request->studentEnrollment
        ) {
            $record = app(AcademicRecordService::class)
                ->forEnrollment(
                    (int) $request->institution_id,
                    (int) $request->student_enrollment_id
                );

            // Una solicitud no puede utilizar una inscripción ajena
            // o de un ciclo diferente.
            abort_unless(
                (int) $record['student']->id
                === (int) $request->student_id
                && (int) $record['cycle']->id
                === (int) $request->academic_cycle_id,
                403
            );
        }

        return view(
            'livewire.institution.academic-document-request-detail',
            compact('request', 'record')
        )->layout('institution.layouts.app', [
                    'title' => 'Revisión de solicitud académica',
                ]);
    }
}