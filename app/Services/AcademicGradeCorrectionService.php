<?php

namespace App\Services;

use App\Models\AcademicCycle;
use App\Models\GradeChange;
use App\Models\GradePublication;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicGradeCorrectionService
{
    public function __construct(
        private InstitutionAccessService $access
    ) {
    }

    public function correct(
        int $assignmentId,
        int $enrollmentId,
        int $periodId,
        string $value,
        string $reason
    ): StudentGrade {
        $institutionId = $this->access
            ->authorize('grades.correct');

        $reason = trim($reason);

        if (mb_strlen($reason) < 10 || mb_strlen($reason) > 1000) {
            throw ValidationException::withMessages([
                'correctionReason' =>
                    'El motivo debe contener entre 10 y 1000 caracteres.',
            ]);
        }

        return DB::transaction(function () use ($institutionId, $assignmentId, $enrollmentId, $periodId, $value, $reason) {
            // Bloqueamos primero el ciclo, igual que la publicación.
            $assignmentLookup = TeacherAssignment::query()
                ->whereKey($assignmentId)
                ->whereHas(
                    'schoolGroup.academicCycle',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->firstOrFail();

            $cycleId = $assignmentLookup
                ->schoolGroup
                ->academic_cycle_id;

            $cycle = AcademicCycle::query()
                ->whereKey($cycleId)
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'El ciclo escolar no está activo.',
                ]);
            }

            $assignment = TeacherAssignment::query()
                ->whereKey($assignmentId)
                ->whereHas(
                    'subject',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->whereHas(
                    'schoolGroup.studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->whereHas(
                    'schoolGroup',
                    fn($query) => $query
                        ->where('academic_cycle_id', $cycle->id)
                )
                ->lockForUpdate()
                ->firstOrFail();

            $group = $assignment->schoolGroup;

            $enrollment = StudentEnrollment::query()
                ->whereKey($enrollmentId)
                ->where('school_group_id', $group->id)
                ->where('academic_cycle_id', $cycle->id)
                ->where('status', 'active')
                ->whereHas(
                    'student',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active')
                )
                ->firstOrFail();

            $period = $cycle->gradingPeriods()
                ->whereKey($periodId)
                ->firstOrFail();

            // Esta operación es EXCLUSIVA de parciales publicados.
            $published = GradePublication::query()
                ->where('institution_id', $institutionId)
                ->where('grading_period_id', $period->id)
                ->exists();

            if (!$published) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'Este parcial no está publicado. '
                        . 'Utiliza la captura docente normal.',
                ]);
            }

            $policy = $cycle->gradingPolicy;

            if (!$policy) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'El ciclo no tiene reglas de evaluación.',
                ]);
            }

            $normalized = str_replace(',', '.', trim($value));

            if (!preg_match('/^\d{1,4}(?:\.\d{1,2})?$/D', $normalized)) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'Introduce una calificación numérica válida.',
                ]);
            }

            $fraction = explode('.', $normalized, 2)[1] ?? '';

            if (strlen($fraction) > (int) $policy->decimal_places) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'La calificación excede los decimales permitidos.',
                ]);
            }

            $toCents = static function (string $number): int {
                [$whole, $decimal] = array_pad(
                    explode('.', $number, 2),
                    2,
                    ''
                );

                return ((int) $whole * 100)
                    + (int) str_pad($decimal, 2, '0');
            };

            $gradeCents = $toCents($normalized);

            if (
                $gradeCents < $toCents((string) $policy->minimum_grade)
                || $gradeCents > $toCents((string) $policy->maximum_grade)
            ) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'La calificación está fuera de la escala configurada.',
                ]);
            }

            $newGrade = number_format(
                $gradeCents / 100,
                2,
                '.',
                ''
            );

            $grade = StudentGrade::query()
                ->where('teacher_assignment_id', $assignment->id)
                ->where('student_enrollment_id', $enrollment->id)
                ->where('grading_period_id', $period->id)
                ->lockForUpdate()
                ->first();

            $previous = $grade?->grade;

            if (
                $previous !== null
                && $toCents((string) $previous) === $gradeCents
            ) {
                throw ValidationException::withMessages([
                    'correctionGrade' =>
                        'La nueva calificación es igual a la actual.',
                ]);
            }

            if (!$grade) {
                $grade = new StudentGrade([
                    'teacher_assignment_id' => $assignment->id,
                    'student_enrollment_id' => $enrollment->id,
                    'grading_period_id' => $period->id,
                ]);
            }

            $grade->grade = $newGrade;
            $grade->updated_by = auth()->id();
            $grade->save();

            GradeChange::create([
                'student_grade_id' => $grade->id,
                'previous_grade' => $previous,
                'new_grade' => $newGrade,
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'change_type' => 'administrative_correction',
                'reason' => $reason,
            ]);

            return $grade;
        }, 3);
    }
}