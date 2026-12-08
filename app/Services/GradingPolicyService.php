<?php

namespace App\Services;

use App\Models\AcademicCycle;
use App\Models\GradingPolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradingPolicyService
{
    public function save(
        int $institutionId,
        int $cycleId,
        array $input
    ): GradingPolicy {
        return DB::transaction(function () use ($institutionId, $cycleId, $input) {
            $cycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->whereKey($cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            $initialSetup = $cycle->status === 'active'
                && !$cycle->gradingPolicy()->exists();


            if ($cycle->status !== 'draft') {
                throw ValidationException::withMessages([
                    'selectedCycleId' =>
                        'Las reglas de evaluación solo pueden '
                        . 'modificarse mientras el ciclo esté en preparación.',
                ]);
            }


            $periodIds = $cycle->gradingPeriods()
                ->orderBy('id')
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->all();

            $configuration = $cycle->configuration ?? [];

            if (is_string($configuration)) {
                $configuration = json_decode(
                    $configuration,
                    true
                ) ?: [];
            }

            $expectedCount = (int) (
                $configuration['periods_count'] ?? 0
            );

            if (
                $expectedCount < 1 ||
                $expectedCount > 6 ||
                count($periodIds) !== $expectedCount
            ) {
                throw ValidationException::withMessages([
                    'selectedCycleId' =>
                        'Completa todos los periodos del ciclo antes '
                        . 'de configurar sus calificaciones.',
                ]);
            }

            $minimum = (float) $input['minimum_grade'];
            $maximum = (float) $input['maximum_grade'];
            $passing = (float) $input['passing_grade'];

            if (
                $minimum >= $maximum ||
                $passing < $minimum ||
                $passing > $maximum
            ) {
                throw ValidationException::withMessages([
                    'passingGrade' =>
                        'La calificación aprobatoria debe estar '
                        . 'dentro de una escala válida.',
                ]);
            }


            $decimalPlaces = (int) $input['decimal_places'];

            $precision = function (string $value) use ($decimalPlaces): bool {

                // Eliminar únicamente ceros decimales
                // que no aportan precisión.
                $normalized = rtrim($value, '0');

                if (str_contains($normalized, '.')) {
                    $normalized = rtrim($normalized, '.');
                }

                // Para números enteros terminados en cero,
                // conservamos el valor original.
                if (!str_contains($value, '.')) {
                    $normalized = $value;
                }

                $parts = explode('.', $normalized, 2);

                return !isset($parts[1])
                    || strlen($parts[1]) <= $decimalPlaces;
            };


            foreach ([
                'minimum_grade',
                'maximum_grade',
                'passing_grade',
            ] as $field) {
                if (!$precision((string) $input[$field])) {
                    throw ValidationException::withMessages([
                        'decimalPlaces' =>
                            'La escala contiene más decimales '
                            . 'de los permitidos.',
                    ]);
                }
            }

            $weights = $input['period_weights'];

            $receivedIds = array_map(
                'intval',
                array_keys($weights)
            );

            sort($receivedIds, SORT_NUMERIC);
            sort($periodIds, SORT_NUMERIC);

            if ($receivedIds !== $periodIds) {
                throw ValidationException::withMessages([
                    'periodWeights' =>
                        'Los periodos enviados no corresponden '
                        . 'a este ciclo escolar.',
                ]);
            }

            $total = 0;
            $normalized = [];

            foreach ($weights as $periodId => $weight) {
                if (
                    filter_var(
                        $weight,
                        FILTER_VALIDATE_INT
                    ) === false ||
                    (int) $weight < 0 ||
                    (int) $weight > 100
                ) {
                    throw ValidationException::withMessages([
                        'periodWeights' =>
                            'Cada ponderación debe ser un entero '
                            . 'entre 0 y 100.',
                    ]);
                }

                $normalized[(string) $periodId] = (int) $weight;
                $total += (int) $weight;
            }

            if ($total !== 100) {
                throw ValidationException::withMessages([
                    'periodWeights' =>
                        'Las ponderaciones deben sumar exactamente 100%.',
                ]);
            }

            return GradingPolicy::query()->updateOrCreate(
                ['academic_cycle_id' => $cycle->id],
                [
                    'minimum_grade' => $minimum,
                    'maximum_grade' => $maximum,
                    'passing_grade' => $passing,
                    'decimal_places' => $decimalPlaces,
                    'period_weights' => $normalized,
                ]
            );
        });
    }
}
