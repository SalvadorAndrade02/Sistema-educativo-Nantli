<?php

namespace App\Services;

use App\Models\AcademicCycle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AcademicPeriodService
{
    public function create(
        int $institutionId,
        int $cycleId,
        array $input
    ): void {
        $data = Validator::make($input, [
            'periodName' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'periodPosition' => [
                'required',
                'integer',
                'between:1,6',
            ],
            'periodStartsAt' => [
                'required',
                'date_format:Y-m-d',
            ],
            'periodEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodStartsAt',
            ],
            'periodCaptureStartsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodStartsAt',
                'before_or_equal:periodEndsAt',
            ],
            'periodCaptureEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodCaptureStartsAt',
                'before_or_equal:periodEndsAt',
            ],
        ])->validate();

        DB::transaction(function () use ($institutionId, $cycleId, $data) {
            // Bloqueamos el ciclo para serializar
            // la creación de sus periodos.
            $cycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->whereKey($cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cycle->status !== 'draft') {
                throw ValidationException::withMessages([
                    'periodName' =>
                        'Solo puedes configurar periodos de ciclos en preparación.',
                ]);
            }

            $maximum = (int) data_get(
                $cycle->configuration,
                'periods_count',
                0
            );

            $position = (int) $data['periodPosition'];

            if (
                $maximum < 1 ||
                $maximum > 6 ||
                $position > $maximum
            ) {
                throw ValidationException::withMessages([
                    'periodPosition' =>
                        'La posición no corresponde a la cantidad de parciales del ciclo.',
                ]);
            }

            if (
                $cycle->gradingPeriods()->count() >= $maximum
            ) {
                throw ValidationException::withMessages([
                    'periodPosition' =>
                        'Ya se registraron todos los parciales de este ciclo.',
                ]);
            }

            if (
                $data['periodStartsAt'] <
                $cycle->starts_at->toDateString() ||
                $data['periodEndsAt'] >
                $cycle->ends_at->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'periodStartsAt' =>
                        'Las fechas deben estar dentro del ciclo escolar.',
                ]);
            }

            if (
                $cycle->gradingPeriods()
                    ->where('position', $position)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'periodPosition' =>
                        'Ese número de parcial ya está registrado.',
                ]);
            }

            $overlap = $cycle->gradingPeriods()
                ->where(
                    'starts_at',
                    '<=',
                    $data['periodEndsAt']
                )
                ->where(
                    'ends_at',
                    '>=',
                    $data['periodStartsAt']
                )
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'periodStartsAt' =>
                        'Las fechas se superponen con otro parcial.',
                ]);
            }

            // No alteramos la estructura de periodos
            // cuando ya existe una política de evaluación.
            if ($cycle->gradingPolicy()->exists()) {
                throw ValidationException::withMessages([
                    'periodName' =>
                        'Este ciclo ya tiene reglas de evaluación. No se pueden añadir parciales sin revisar esa configuración.',
                ]);
            }

            $cycle->gradingPeriods()->create([
                'name' => trim($data['periodName']),
                'position' => $position,
                'starts_at' => $data['periodStartsAt'],
                'ends_at' => $data['periodEndsAt'],
                'capture_starts_at' =>
                    $data['periodCaptureStartsAt'],
                'capture_ends_at' =>
                    $data['periodCaptureEndsAt'],
                'status' => 'draft',
            ]);
        }, 3);
    }
}
