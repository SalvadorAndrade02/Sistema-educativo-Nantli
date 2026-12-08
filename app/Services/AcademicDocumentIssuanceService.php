<?php

namespace App\Services;

use App\Models\AcademicDocument;
use App\Models\AcademicDocumentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AcademicDocumentIssuanceService
{
    public function __construct(
        private InstitutionAccessService $access,
        private AcademicDocumentSnapshotService $snapshots,
        private AcademicDocumentPdfService $pdfs
    ) {}

    public function issue(int $requestId): AcademicDocument
    {
        $institutionId = $this->access->authorize('documents.issue');

        $writtenPath = null;

        try {
            return DB::transaction(function () use ($institutionId, $requestId, &$writtenPath) {
            $request = AcademicDocumentRequest::query()
                ->where('institution_id', $institutionId)
                ->whereKey($requestId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'pending' || $request->document()->exists()) {
                throw ValidationException::withMessages([
                    'issuance' => 'La solicitud ya fue procesada.',
                ]);
            }

            $request->load(['institution', 'student.user']);
            $snapshot = $this->snapshots->build($request);
            $folio = 'NE-' . $institutionId . '-' . strtoupper((string) Str::ulid());
            $issuedAt = now();
            $pdfBytes = $this->pdfs->render(
                $snapshot,
                $request->institution,
                $folio,
                $issuedAt->format('d/m/Y H:i')
            );

            if (!str_starts_with($pdfBytes, '%PDF-')) {
                throw new \RuntimeException('La generación no produjo un PDF válido.');
            }

            $path = 'academic-documents/' . $institutionId . '/' . $request->id
                . '/' . $folio . '.pdf';
            $writtenPath = $path;
            $disk = Storage::disk('local');
            $saved = false;

            try {
                $saved = $disk->put($path, $pdfBytes);
                if (!$saved || !$disk->exists($path)) {
                    throw new \RuntimeException('No fue posible guardar el PDF privado.');
                }

                $document = AcademicDocument::create([
                    'institution_id' => $institutionId,
                    'academic_document_request_id' => $request->id,
                    'student_id' => $request->student_id,
                    'type' => $request->type,
                    'folio' => $folio,
                    'storage_disk' => 'local',
                    'file_path' => $path,
                    'snapshot' => $snapshot,
                    'file_hash' => hash('sha256', $pdfBytes),
                    'issued_by' => auth()->id(),
                    'issued_at' => $issuedAt,
                ]);

                $request->update([
                    'status' => 'issued',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => $issuedAt,
                    'rejection_reason' => null,
                ]);
                return $document;
            } catch (Throwable $e) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
                throw $e;
            }
            });
        } catch (Throwable $e) {
            // Un fallo del commit también debe limpiar el archivo ya escrito.
            // Una caída total del servidor aún podría dejar un archivo huérfano:
            // la conciliación de almacenamiento será parte de la puesta en producción.
            if ($writtenPath && Storage::disk('local')->exists($writtenPath)) {
                Storage::disk('local')->delete($writtenPath);
            }
            throw $e;
        }
    }
}
