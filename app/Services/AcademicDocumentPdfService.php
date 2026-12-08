<?php

namespace App\Services;

use App\Models\Institution;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AcademicDocumentPdfService
{
    public function render(array $snapshot, Institution $institution, string $folio, string $issuedAt): string
    {
        $logo = $this->logoDataUri($institution->logo_path);

        return Pdf::loadView('pdf.academic.document', [
            'snapshot' => $snapshot,
            'folio' => $folio,
            'issuedAt' => $issuedAt,
            'logo' => $logo,
        ])->setPaper('a4', 'portrait')->output();
    }

    private function logoDataUri(?string $path): ?string
    {
        if (!$path || str_contains($path, '..') || str_starts_with($path, '/')) {
            return null;
        }
        $disk = Storage::disk('public');
        if (!$disk->exists($path) || $disk->size($path) > 2 * 1024 * 1024) {
            return null;
        }
        $mime = $disk->mimeType($path);
        if (!in_array($mime, ['image/png', 'image/jpeg'], true)) {
            return null;
        }
        return 'data:' . $mime . ';base64,' . base64_encode($disk->get($path));
    }
}
