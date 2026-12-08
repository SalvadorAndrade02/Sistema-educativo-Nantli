<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'institution_id',
        'user_id',
        'student_number',

        'first_name',
        'paternal_surname',
        'maternal_surname',
        'curp',

        'birth_date',
        'phone',

        'street',
        'exterior_number',
        'interior_number',
        'neighborhood',
        'postal_code',
        'city',
        'municipality',
        'state',
        'country',

        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',

        'admission_date',
        'withdrawal_date',
        'administrative_notes',

        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'admission_date' => 'date',
            'withdrawal_date' => 'date',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function guardians()
    {
        return $this->hasMany(
            StudentGuardian::class,
            'student_id'
        );
    }
    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->paternal_surname,
            $this->maternal_surname,
        ], fn($value) => filled($value))));
    }
}
