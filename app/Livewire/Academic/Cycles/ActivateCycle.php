<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Services\AcademicCycleActivationService;
use App\Services\InstitutionAccessService;
use Livewire\Component;

class ActivateCycle extends Component
{
    public string $selectedCycleId = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    private function selectedCycle(): ?AcademicCycle
    {
        if (
            $this->selectedCycleId === '' ||
            !ctype_digit($this->selectedCycleId)
        ) {
            return null;
        }

        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->where('education_level', 'university')
            ->find((int) $this->selectedCycleId);
    }

    public function updatedSelectedCycleId(): void
    {
        $this->resetValidation();
    }

    public function activate(): void
    {
        $institutionId = $this->institutionId();

        $cycle = $this->selectedCycle();

        abort_unless($cycle, 404);

        app(AcademicCycleActivationService::class)
            ->activate($cycle->id, $institutionId);

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'El ciclo escolar fue activado correctamente.'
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

        $review = $cycle
            ? app(AcademicCycleActivationService::class)
                ->review($cycle)
            : null;

        return view(
            'livewire.academic.cycles.activate-cycle',
            compact('cycles', 'cycle', 'review')
        )->layout('institution.layouts.app', [
                    'title' => 'Activar ciclo escolar',
                ]);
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
    }

}
