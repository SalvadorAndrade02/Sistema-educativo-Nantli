<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingPeriod extends Model
{
    protected $fillable = [
        'academic_cycle_id',
        'name',
        'position',
        'starts_at',
        'ends_at',
        'capture_starts_at',
        'capture_ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'capture_starts_at' => 'date',
            'capture_ends_at' => 'date',
        ];
    }

    public function academicCycle(): BelongsTo
    {
        return $this->belongsTo(AcademicCycle::class);
    }
}
