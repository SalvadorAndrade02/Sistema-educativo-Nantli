<?php

namespace App\Livewire\Academic\Grading;

use App\Models\AcademicCycle;
use App\Services\GradingPolicyService;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use App\Models\Institution;

class ManageGradingPolicy extends Component
{
    public string $selectedCycleId = '';

    public string $minimumGrade = '0';
    public string $maximumGrade = '10';
    public string $passingGrade = '6';
    public string $decimalPlaces = '1';

    public array $periodWeights = [];


    private function institutionId(): int
    {
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            $institution->education_level === 'university',
            403,
            'Esta configuración todavía está disponible únicamente para universidades.'
        );

        return $institutionId;
    }


    private function selectedCycle(): ?AcademicCycle
    {
        if (!ctype_digit($this->selectedCycleId)) {
            return null;
        }

        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->where('education_level', 'university')
            ->with(['gradingPolicy', 'gradingPeriods'])
            ->find((int) $this->selectedCycleId);
    }


    public function mount(): void
    {
        $cycleId = request()->query('cycle');

        if (
            !is_string($cycleId) ||
            !ctype_digit($cycleId)
        ) {
            return;
        }

        $institutionId = $this->institutionId();

        $exists = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->whereKey((int) $cycleId)
            ->exists();

        if (!$exists) {
            return;
        }

        $this->selectedCycleId = $cycleId;

        // Reutiliza el método existente que carga
        // escala, ponderaciones y política guardada.
        $this->updatedSelectedCycleId();
    }


    public function updatedSelectedCycleId(): void
    {
        $this->resetValidation();

        $this->minimumGrade = '0';
        $this->maximumGrade = '10';
        $this->passingGrade = '6';
        $this->decimalPlaces = '1';
        $this->periodWeights = [];

        $cycle = $this->selectedCycle();

        if (!$cycle) {
            return;
        }

        $policy = $cycle->gradingPolicy;

        if ($policy) {
            $this->minimumGrade =
                (string) $policy->minimum_grade;

            $this->maximumGrade =
                (string) $policy->maximum_grade;

            $this->passingGrade =
                (string) $policy->passing_grade;

            $this->decimalPlaces =
                (string) $policy->decimal_places;

            $this->periodWeights =
                $policy->period_weights ?? [];

            return;
        }

        $periods = $cycle->gradingPeriods
            ->sortBy('id')
            ->values();

        $count = $periods->count();

        if ($count === 0) {
            return;
        }

        $base = intdiv(100, $count);
        $remainder = 100 % $count;

        foreach ($periods as $index => $period) {
            $this->periodWeights[$period->id] =
                (string) (
                    $base + ($index < $remainder ? 1 : 0)
                );
        }
    }

    public function save(): void
    {
        $institutionId = $this->institutionId();

        $cycle = $this->selectedCycle();

        abort_unless($cycle, 404);
        abort_unless(
            $cycle->status === 'draft',
            403,
            'Las reglas de un ciclo activo son de solo lectura.'
        );

        $data = $this->validate([
            'minimumGrade' => [
                'required',
                'numeric',
                'between:0,9999',
            ],
            'maximumGrade' => [
                'required',
                'numeric',
                'between:0,9999',
            ],
            'passingGrade' => [
                'required',
                'numeric',
                'between:0,9999',
            ],
            'decimalPlaces' => [
                'required',
                'integer',
                'between:0,2',
            ],
            'periodWeights' => [
                'required',
                'array',
            ],
            'periodWeights.*' => [
                'required',
                'integer',
                'between:0,100',
            ],
        ]);

        app(GradingPolicyService::class)->save(
            $institutionId,
            $cycle->id,
            [
                'minimum_grade' => $data['minimumGrade'],
                'maximum_grade' => $data['maximumGrade'],
                'passing_grade' => $data['passingGrade'],
                'decimal_places' => $data['decimalPlaces'],
                'period_weights' => $data['periodWeights'],
            ]
        );

        $this->resetValidation();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Las reglas de evaluación se guardaron correctamente.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->whereIn('status', ['draft', 'active'])
            ->orderByDesc('starts_at')
            ->get();

        $cycle = $this->selectedCycle();

        $canEditPolicy = $cycle
            && $cycle->status === 'draft';

        return view(
            'livewire.academic.grading.manage-grading-policy',
            compact('cycles', 'cycle', 'canEditPolicy')
        )->layout('institution.layouts.app', [
                    'title' => 'Reglas de evaluación',
                ]);
    }
}
