<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Institution extends Model
{

    protected $fillable = [
        'name',
        'slug',
        'code',
        'cct',
        'education_level',
        'logo_path',
        'email',
        'phone',
        'status',
        'timezone',
        'settings',
    ];


    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(InstitutionMembership::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'institution_memberships'
        )->withPivot('status', 'joined_at')
            ->withTimestamps();
    }

    public function academicCycles(): HasMany
    {
        return $this->hasMany(AcademicCycle::class);
    }

    public function studyPrograms(): HasMany
    {
        return $this->hasMany(StudyProgram::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
