<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicDocument extends Model
{
    protected $fillable = [
        'institution_id',
        'academic_document_request_id',
        'student_id',
        'type',
        'folio',
        'storage_disk',
        'file_path',
        'snapshot',
        'file_hash',
        'issued_by',
        'issued_at',
        'revoked_by',
        'revoked_at',
        'revocation_reason',
    ];

    protected function casts(): array
    {
        return [
            'snapshot' => 'array',
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(
            AcademicDocumentRequest::class,
            'academic_document_request_id'
        );
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'issued_by'
        );
    }

    public function revoker(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'revoked_by'
        );
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    public function isValid(): bool
    {
        return $this->issued_at !== null
            && !$this->isRevoked();
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'report_card' => 'Boleta de calificaciones',
            'transcript' => 'Kardex académico',
            default => 'Documento académico',
        };
    }
}