<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicTemplate extends Model
{
    protected $fillable = [
        'code',
        'name',
        'education_level',
        'description',
        'version',
        'configuration',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
            'version' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function cycles(): HasMany
    {
        return $this->hasMany(
            AcademicCycle::class
        );
    }
}
