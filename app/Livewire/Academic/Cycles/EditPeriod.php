<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Models\GradingPeriod;
use App\Models\InstitutionMembership;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EditPeriod extends Component
{
    #[Locked]
    public int $periodId;

    public string $name = '';
    public string $position = '';

    public string $startsAt = '';
    public string $endsAt = '';

    public string $captureStartsAt = '';
    public string $captureEndsAt = '';

    public function mount(int $period): void
    {
        $this->periodId = $period;

        $record = $this->authorizedPeriod();

        $this->name = $record->name;
        $this->position = (string) $record->position;

        $this->startsAt = $record->starts_at->toDateString();
        $this->endsAt = $record->ends_at->toDateString();

        $this->captureStartsAt =
            $record->capture_starts_at->toDateString();

        $this->captureEndsAt =
            $record->capture_ends_at->toDateString();
    }

    private function authorizedPeriod(): GradingPeriod
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $institutionId = (int) session('institution_id');

        abort_unless($institutionId > 0, 403);

        $membership = InstitutionMembership::query()
            ->where('user_id', $user->id)
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        abort_unless($membership, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless(
            $user->can('academic.configure'),
            403
        );

        return GradingPeriod::query()
            ->with('academicCycle')
            ->whereHas('academicCycle', function ($query) use ($institutionId) {
                $query->where('institution_id', $institutionId);
            })
            ->findOrFail($this->periodId);
    }

    public function update(): void
    {
        $period = $this->authorizedPeriod();

        abort_unless(
            $period->academicCycle->status === 'draft',
            403,
            'El ciclo ya no permite modificaciones.'
        );

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'position' => ['required', 'integer', 'between:1,6'],

            'startsAt' => [
                'required',
                'date_format:Y-m-d',
            ],

            'endsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:startsAt',
            ],

            'captureStartsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:startsAt',
                'before_or_equal:endsAt',
            ],

            'captureEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:captureStartsAt',
                'before_or_equal:endsAt',
            ],
        ]);

        DB::transaction(function () use ($validated, $period) {

            // Bloqueamos el ciclo para serializar cambios
            // relacionados con sus periodos.
            $cycle = AcademicCycle::query()
                ->lockForUpdate()
                ->findOrFail($period->academic_cycle_id);

            $institutionId = (int) session('institution_id');

            abort_unless(
                $cycle->institution_id === $institutionId,
                403
            );

            abort_unless($cycle->status === 'draft', 403);

            $current = GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->findOrFail($this->periodId);

            $maximum = (int) (
                $cycle->configuration['periods_count'] ?? 0
            );

            if (
                $maximum < 1 ||
                $maximum > 6 ||
                (int) $validated['position'] > $maximum
            ) {
                throw ValidationException::withMessages([
                    'position' =>
                        'El número de periodo no es válido.',
                ]);
            }

            $cycleStart = $cycle->starts_at->toDateString();
            $cycleEnd = $cycle->ends_at->toDateString();

            if (
                $validated['startsAt'] < $cycleStart ||
                $validated['endsAt'] > $cycleEnd
            ) {
                throw ValidationException::withMessages([
                    'startsAt' =>
                        'Las fechas deben estar dentro del ciclo.',
                ]);
            }

            $others = GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereKeyNot($current->id);

            if (
                (clone $others)
                    ->where('position', (int) $validated['position'])
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'position' =>
                        'Otro periodo ya utiliza este número.',
                ]);
            }

            if (
                (clone $others)
                    ->where('starts_at', '<=', $validated['endsAt'])
                    ->where('ends_at', '>=', $validated['startsAt'])
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'startsAt' =>
                        'Las fechas se superponen con otro periodo.',
                ]);
            }

            $current->update([
                'name' => trim($validated['name']),
                'position' => (int) $validated['position'],

                'starts_at' => $validated['startsAt'],
                'ends_at' => $validated['endsAt'],

                'capture_starts_at' =>
                    $validated['captureStartsAt'],

                'capture_ends_at' =>
                    $validated['captureEndsAt'],
            ]);
        });

        session()->flash(
            'success',
            'El periodo se actualizó correctamente.'
        );

        $this->redirectRoute(
            'academic.cycles.periods',
            ['cycle' => $period->academic_cycle_id],
            navigate: false
        );
    }

    public function render()
    {
        $period = $this->authorizedPeriod();

        abort_unless(
            $period->academicCycle->status === 'draft',
            403
        );

        return view(
            'livewire.academic.cycles.edit-period',
            [
                'period' => $period,
                'cycle' => $period->academicCycle,
                'maximum' => (int) (
                    $period->academicCycle
                        ->configuration['periods_count'] ?? 0
                ),
            ]
        )->layout('layouts.academic', [
                    'title' => 'Editar periodo',
                ]);
    }
}
