<?php

namespace App\Services;

use App\Models\GradeChange;
use App\Models\GradingPeriod;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentGradeService
{
    public function save(
        int $assignmentId,
        int $enrollmentId,
        int $periodId,
        string $value
    ): void {
        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        DB::transaction(function () use ($teacher, $assignmentId, $enrollmentId, $periodId, $value) {
            $assignment = TeacherAssignment::query()
                ->whereKey($assignmentId)
                ->where('teacher_id', $teacher->id)
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $teacher->institution_id
                        )
                )
                ->whereHas(
                    'schoolGroup',
                    fn($query) =>
                        $query->where('status', 'active')
                            ->whereHas(
                                'academicCycle',
                                fn($cycle) =>
                                    $cycle->where(
                                        'institution_id',
                                        $teacher->institution_id
                                    )
                            )
                            ->whereHas(
                                'studyProgram',
                                fn($program) =>
                                    $program->where(
                                        'institution_id',
                                        $teacher->institution_id
                                    )
                            )
                )
                ->with('schoolGroup.academicCycle.gradingPolicy')
                ->lockForUpdate()
                ->firstOrFail();

            $group = $assignment->schoolGroup;
            $cycle = $group->academicCycle;

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'gradeInput' =>
                        'El ciclo escolar no está activo.',
                ]);
            }

            $policy = $cycle->gradingPolicy;

            if (!$policy) {
                throw ValidationException::withMessages([
                    'gradeInput' =>
                        'El ciclo no tiene reglas de evaluación.',
                ]);
            }

            $period = GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->findOrFail($periodId);


            // Una publicación cierra la captura del parcial.
            // Esta validación permanece dentro de DB::transaction
            // para proteger tanto save() como saveBatch().
            app(GradePeriodLockService::class)->assertWritable(
                (int) $teacher->institution_id,
                (int) $cycle->id,
                (int) $period->id
            );


            $enrollment = StudentEnrollment::query()
                ->whereKey($enrollmentId)
                ->where('school_group_id', $group->id)
                ->where('academic_cycle_id', $cycle->id)
                ->where('status', 'active')
                ->whereHas(
                    'student',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $teacher->institution_id
                        )->where('status', 'active')
                )
                ->firstOrFail();

            $normalized = str_replace(',', '.', trim($value));

            if (
                !preg_match(
                    '/^\d{1,4}(?:\.\d{1,2})?$/D',
                    $normalized
                )
            ) {
                throw ValidationException::withMessages([
                    'gradeInput' =>
                        'Captura una calificación numérica válida.',
                ]);
            }

            $fraction = explode('.', $normalized, 2)[1] ?? '';

            if (
                strlen($fraction) >
                (int) $policy->decimal_places
            ) {
                throw ValidationException::withMessages([
                    'gradeInput' =>
                        'La calificación excede los decimales permitidos.',
                ]);
            }

            // Comparamos valores en centésimas, evitando
            // depender de floats para los límites.
            $toCents = function (string $number): int {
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
                $gradeCents < $toCents((string) $policy->minimum_grade) ||
                $gradeCents > $toCents((string) $policy->maximum_grade)
            ) {
                throw ValidationException::withMessages([
                    'gradeInput' =>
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
                $previous !== null &&
                (string) $previous === $newGrade
            ) {
                return;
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
            ]);
        });
    }

    public function saveBatch(
        int $assignmentId,
        int $periodId,
        array $grades
    ): int {
        if (count($grades) > 1000) {
            throw ValidationException::withMessages([
                'gradeInputs' =>
                    'Demasiadas calificaciones en una operación.',
            ]);
        }

        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        $assignment = TeacherAssignment::query()
            ->whereKey($assignmentId)
            ->where('teacher_id', $teacher->id)
            ->whereHas(
                'schoolGroup.academicCycle',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->firstOrFail();

        return DB::transaction(
            function () use ($assignment, $periodId, $grades) {
                $processed = 0;

                foreach ($grades as $enrollmentId => $value) {
                    if (
                        !ctype_digit((string) $enrollmentId) ||
                        !is_string($value)
                    ) {
                        throw ValidationException::withMessages([
                            'gradeInputs' =>
                                'Se recibieron datos de calificación inválidos.',
                        ]);
                    }

                    // Vacío significa pendiente, no cero.
                    if (trim($value) === '') {
                        continue;
                    }

                    // La validación definitiva se mantiene
                    // en el servicio existente.
                    $this->save(
                        $assignment->id,
                        (int) $enrollmentId,
                        $periodId,
                        $value
                    );

                    $processed++;
                }

                return $processed;
            }
        );
    }


}
