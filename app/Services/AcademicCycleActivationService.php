<?php

namespace App\Services;

use App\Models\AcademicCycle;
use App\Models\SchoolGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicCycleActivationService
{
    public function review(AcademicCycle $cycle): array
    {
        $errors = [];
        $warnings = [];

        if ($cycle->status !== 'draft') {
            $errors[] = 'Solo se pueden activar ciclos en borrador.';
        }

        if (!$cycle->starts_at || !$cycle->ends_at) {
            $errors[] = 'Debes configurar las fechas del ciclo.';
        } elseif (
            $cycle->ends_at->lt($cycle->starts_at)
        ) {
            $errors[] = 'La fecha de cierre es anterior al inicio.';
        }

        // En esta etapa se permite un solo ciclo activo
        // por institución.
        if ($cycle->status === 'draft') {
            $anotherActiveCycle = AcademicCycle::query()
                ->where('institution_id', $cycle->institution_id)
                ->where('status', 'active')
                ->whereKeyNot($cycle->id)
                ->exists();

            if ($anotherActiveCycle) {
                $errors[] =
                    'Ya existe otro ciclo escolar activo '
                    . 'en esta institución.';
            }
        }

        $configuration = $cycle->configuration ?? [];

        if (is_string($configuration)) {
            $configuration = json_decode(
                $configuration,
                true
            ) ?: [];
        }

        $expectedPeriods = (int) (
            $configuration['periods_count'] ?? 0
        );

        $actualPeriods = $cycle->gradingPeriods()->count();

        if ($expectedPeriods < 1) {
            $errors[] = 'El ciclo no tiene una cantidad válida de periodos.';
        } elseif ($actualPeriods !== $expectedPeriods) {
            $errors[] = sprintf(
                'Se requieren %d periodos de evaluación y existen %d.',
                $expectedPeriods,
                $actualPeriods
            );
        }

        // Verificar que existan exactamente las posiciones
        // esperadas: 1, 2, 3... sin saltos ni duplicados.
        if ($expectedPeriods >= 1 && $expectedPeriods <= 6) {
            $positions = $cycle->gradingPeriods()
                ->orderBy('position')
                ->pluck('position')
                ->map(fn($position) => (int) $position)
                ->all();

            if ($positions !== range(1, $expectedPeriods)) {
                $errors[] =
                    'Los parciales deben tener posiciones consecutivas '
                    . 'desde 1 hasta ' . $expectedPeriods . '.';
            }
        }

        $groups = SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query->where('institution_id', $cycle->institution_id)
            )
            ->with([
                'studyProgram',
                'studyPlan.studyProgram',
            ])
            ->get();

        if ($groups->isEmpty()) {
            $errors[] = 'Registra al menos un grupo antes de activar el ciclo.';
        }

        foreach ($groups as $group) {
            $groupLabel = $group->semester . '-' . $group->code;

            if (
                !$group->studyPlan ||
                $group->studyPlan->status !== 'published'
            ) {
                $errors[] = "El grupo {$groupLabel} no tiene un plan publicado.";

                continue;
            }

            if (
                (int) $group->studyPlan->study_program_id !==
                (int) $group->study_program_id
            ) {
                $errors[] = "El grupo {$groupLabel} tiene un plan incompatible.";
            }


            if (
                !$group->studyPlan->studyProgram ||
                (int) $group->studyPlan->studyProgram->institution_id !==
                (int) $cycle->institution_id
            ) {
                $errors[] =
                    "El grupo {$groupLabel} utiliza un plan de otra institución.";
            }


            if (
                $group->status === 'active' &&
                !$group->teacherAssignments()->exists()
            ) {
                $warnings[] = "El grupo {$groupLabel} no tiene docentes asignados.";
            }

            if (
                $group->status === 'active' &&
                !$group->studentEnrollments()
                    ->where('status', 'active')
                    ->exists()
            ) {
                $warnings[] = "El grupo {$groupLabel} todavía no tiene estudiantes.";
            }
        }

        $policy = $cycle->gradingPolicy;

        if (!$policy) {
            $errors[] = 'Configura las reglas de evaluación antes de activar el ciclo.';
        } else {
            $periodIds = $cycle->gradingPeriods()
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            $weights = $policy->period_weights ?? [];

            $weightIds = array_map(
                'intval',
                array_keys($weights)
            );

            sort($weightIds, SORT_NUMERIC);

            if (
                $periodIds !== $weightIds ||
                array_sum(array_map('intval', $weights)) !== 100
            ) {
                $errors[] = 'Las ponderaciones de los periodos no son válidas.';
            }
        }

        return [
            'ready' => empty($errors),
            'errors' => $errors,
            'warnings' => $warnings,
            'groups_count' => $groups->count(),
            'periods_expected' => $expectedPeriods,
            'periods_configured' => $actualPeriods,
        ];
    }


    public function activate(
        int $cycleId,
        int $institutionId
    ): void {
        DB::transaction(function () use ($cycleId, $institutionId) {

            // Serializa las activaciones de esta institución.
            $institution = \App\Models\Institution::query()
                ->whereKey($institutionId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            // Nunca aceptar un ciclo de otra institución.
            $cycle = AcademicCycle::query()
                ->whereKey($cycleId)
                ->where('institution_id', $institution->id)
                ->where('education_level', 'university')
                ->lockForUpdate()
                ->firstOrFail();

            // Revisar nuevamente todos los requisitos
            // dentro de la transacción.
            $review = $this->review($cycle);

            if (!$review['ready']) {
                throw ValidationException::withMessages([
                    'activation' => implode(' ', $review['errors']),
                ]);
            }

            // Protección adicional contra otro ciclo activo.
            $anotherActiveCycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->whereKeyNot($cycle->id)
                ->exists();

            if ($anotherActiveCycle) {
                throw ValidationException::withMessages([
                    'activation' =>
                        'Ya existe otro ciclo escolar activo. '
                        . 'Debes cerrarlo antes de activar uno nuevo.',
                ]);
            }

            $cycle->forceFill([
                'status' => 'active',
                'activated_at' => now(),
            ])->save();

        }, 3);
    }

}
