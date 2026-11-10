<?php

namespace App\Services;

use App\Models\AcademicCycle;
use App\Models\GradePublication;
use Illuminate\Validation\ValidationException;

class GradePeriodLockService
{
    /**
     * Debe ejecutarse dentro de la transacción
     * que guarda las calificaciones.
     *
     * La publicación también debe bloquear
     * el mismo registro AcademicCycle.
     */
    public function assertWritable(
        int $institutionId,
        int $cycleId,
        int $periodId
    ): void {
        $cycle = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->whereKey($cycleId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($cycle->status !== 'active') {
            throw ValidationException::withMessages([
                'gradeInput' =>
                    'El ciclo escolar no está activo.',
            ]);
        }

        // Validamos que el parcial pertenezca
        // al ciclo que ya hemos bloqueado.
        $period = $cycle->gradingPeriods()
            ->whereKey($periodId)
            ->firstOrFail();

        $isPublished = GradePublication::query()
            ->where('institution_id', $institutionId)
            ->where('grading_period_id', $period->id)
            ->exists();

        if ($isPublished) {
            throw ValidationException::withMessages([
                'gradeInput' =>
                    'Este parcial ya fue publicado. '
                    . 'Solicita una corrección a Control Escolar.',
            ]);
        }
    }

    public function isPublished(
        int $institutionId,
        int $periodId
    ): bool {
        return GradePublication::query()
            ->where('institution_id', $institutionId)
            ->where('grading_period_id', $periodId)
            ->exists();
    }
}
