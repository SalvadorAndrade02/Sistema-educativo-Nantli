<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    protected $fillable = [
        'teacher_assignment_id',
        'student_enrollment_id',
        'grading_period_id',
        'grade',
        'updated_by',
    ];

    protected function casts(): array
    {
        return ['grade' => 'decimal:2'];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(
            TeacherAssignment::class,
            'teacher_assignment_id'
        );
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(
            StudentEnrollment::class,
            'student_enrollment_id'
        );
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(
            GradingPeriod::class,
            'grading_period_id'
        );
    }
}
