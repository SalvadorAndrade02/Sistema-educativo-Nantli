<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingPolicy extends Model
{
    protected $fillable = [
        'academic_cycle_id',
        'minimum_grade',
        'maximum_grade',
        'passing_grade',
        'decimal_places',
        'period_weights',
    ];

    protected function casts(): array
    {
        return [
            'minimum_grade' => 'decimal:2',
            'maximum_grade' => 'decimal:2',
            'passing_grade' => 'decimal:2',
            'decimal_places' => 'integer',
            'period_weights' => 'array',
        ];
    }

    public function academicCycle(): BelongsTo
    {
        return $this->belongsTo(AcademicCycle::class);
    }
}
