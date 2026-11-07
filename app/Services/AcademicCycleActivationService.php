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
                ->map(fn($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            $weights = $policy->period_weights ?? [];
            $weightIds = array_map('strval', array_keys($weights));

            sort($weightIds);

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
            $cycle = AcademicCycle::query()
                ->whereKey($cycleId)
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->firstOrFail();

            $review = $this->review($cycle);

            if (!$review['ready']) {
                throw ValidationException::withMessages([
                    'activation' => implode(
                        ' ',
                        $review['errors']
                    ),
                ]);
            }
            $cycle->update([
                'status' => 'active',
            ]);
        });
    }
}
