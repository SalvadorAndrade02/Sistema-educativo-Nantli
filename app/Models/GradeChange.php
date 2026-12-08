<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeChange extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_grade_id',
        'previous_grade',
        'new_grade',
        'changed_by',
        'changed_at',
        'change_type',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'previous_grade' => 'decimal:2',
            'new_grade' => 'decimal:2',
            'changed_at' => 'datetime',
        ];
    }

    public function studentGrade(): BelongsTo
    {
        return $this->belongsTo(StudentGrade::class);
    }
}
