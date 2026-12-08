<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AcademicDocumentRequest extends Model
{
    protected $fillable = [
        'institution_id',
        'student_id',
        'requested_by',
        'academic_cycle_id',
        'type',
        'status',
        'request_notes',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'student_enrollment_id',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'requested_by'
        );
    }

    public function academicCycle(): BelongsTo
    {
        return $this->belongsTo(AcademicCycle::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function document(): HasOne
    {
        return $this->hasOne(
            AcademicDocument::class,
            'academic_document_request_id'
        );
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isIssued(): bool
    {
        return $this->status === 'issued';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'report_card' => 'Boleta de calificaciones',
            'transcript' => 'Kardex académico',
            default => 'Documento académico',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pendiente',
            'rejected' => 'Rechazada',
            'issued' => 'Emitida',
            default => 'Estado desconocido',
        };
    }

    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(
            StudentEnrollment::class,
            'student_enrollment_id'
        );
    }
}