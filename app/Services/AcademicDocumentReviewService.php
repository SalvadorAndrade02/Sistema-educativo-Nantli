<?php

namespace App\Services;

use App\Models\AcademicDocumentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicDocumentReviewService
{
    public function __construct(
        private InstitutionAccessService $access
    ) {
    }

    public function reject(
        int $requestId,
        string $reason
    ): AcademicDocumentRequest {
        $institutionId = $this->access
            ->authorize('documents.review');

        $reason = trim($reason);

        if (mb_strlen($reason) < 10 || mb_strlen($reason) > 1000) {
            throw ValidationException::withMessages([
                'rejectionReason' =>
                    'El motivo debe tener entre 10 y 1000 caracteres.',
            ]);
        }

        return DB::transaction(function () use ($institutionId, $requestId, $reason) {
            $documentRequest = AcademicDocumentRequest::query()
                ->where('institution_id', $institutionId)
                ->whereKey($requestId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($documentRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'rejectionReason' =>
                        'La solicitud ya fue procesada y no puede rechazarse.',
                ]);
            }

            $documentRequest->update([
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $reason,
            ]);

            return $documentRequest->refresh();
        }, 3);
    }
}