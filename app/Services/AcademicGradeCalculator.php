<?php

namespace App\Services;

use App\Models\GradingPolicy;
use Illuminate\Support\Collection;

class AcademicGradeCalculator
{
    /**
     * Calcula el promedio final de una materia.
     *
     * $periods: todos los parciales del ciclo.
     * $publishedPeriodIds: IDs de parciales publicados.
     * $grades: calificaciones indexadas por ID del parcial.
     */
    public function finalGrade(
        Collection $periods,
        array $publishedPeriodIds,
        array $grades,
        ?GradingPolicy $policy
    ): ?string {
        if (!$policy || $periods->isEmpty()) {
            return null;
        }

        $weights = $policy->period_weights ?? [];

        if (count($weights) !== $periods->count()) {
            return null;
        }

        $published = array_map(
            'intval',
            $publishedPeriodIds
        );

        $weightedCents = 0;
        $totalWeight = 0;

        foreach ($periods as $period) {
            $periodId = (int) $period->id;

            // Ningún parcial pendiente de publicación
            // puede formar parte del resultado final.
            if (!in_array($periodId, $published, true)) {
                return null;
            }

            $weight = $weights[$periodId] ?? null;

            if (
                !is_numeric($weight) ||
                (int) $weight < 0 ||
                (string) (int) $weight !== (string) $weight
            ) {
                return null;
            }

            $grade = $grades[$periodId] ?? null;

            if ($grade === null || !is_numeric($grade)) {
                return null;
            }

            $gradeCents = (int) round(
                (float) $grade * 100
            );

            $weightedCents += $gradeCents * (int) $weight;
            $totalWeight += (int) $weight;
        }

        if ($totalWeight !== 100) {
            return null;
        }

        $average = $weightedCents / 10000;

        return number_format(
            round($average, (int) $policy->decimal_places),
            (int) $policy->decimal_places,
            '.',
            ''
        );
    }

    public function passingStatus(
        ?string $finalGrade,
        ?GradingPolicy $policy
    ): string {
        if ($finalGrade === null || !$policy) {
            return 'pending';
        }

        return (float) $finalGrade >=
            (float) $policy->passing_grade
            ? 'passed'
            : 'failed';
    }
}