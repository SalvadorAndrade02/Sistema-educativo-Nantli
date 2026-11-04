<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyPlanSubject extends Model
{
    protected $fillable = [
        'study_plan_id',
        'subject_id',
        'semester',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'position' => 'integer',
        ];
    }

    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
