<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicCycle extends Model
{
    protected $fillable = [
        'institution_id',
        'academic_template_id',
        'name',
        'code',
        'education_level',
        'starts_at',
        'ends_at',
        'status',
        'template_version',
        'configuration',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'activated_at' => 'datetime',
            'closed_at' => 'datetime',
            'configuration' => 'array',
            'template_version' => 'integer',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(
            AcademicTemplate::class,
            'academic_template_id'
        );
    }

    public function gradingPeriods(): HasMany
    {
        return $this->hasMany(GradingPeriod::class);
    }

    public function schoolGroups(): HasMany
    {
        return $this->hasMany(SchoolGroup::class);
    }

    public function studentEnrollments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function gradingPolicy(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(GradingPolicy::class);
    }
}
