<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Models\InstitutionMembership;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ManagePeriods extends Component
{
    #[Locked]
    public int $cycleId;

    public string $name = '';
    public string $position = '';

    public string $startsAt = '';
    public string $endsAt = '';

    public string $captureStartsAt = '';
    public string $captureEndsAt = '';

    public function mount(int $cycle): void
    {
        $this->cycleId = $cycle;

        $this->authorizedCycle();
    }

    private function authorizedCycle(): AcademicCycle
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

        return AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->findOrFail($this->cycleId);
    }

    public function save(): void
    {
        $cycle = $this->authorizedCycle();

        abort_unless(
            $cycle->status === 'draft',
            403,
            'Solo pueden configurarse ciclos en borrador.'
        );

        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'position' => [
                'required',
                'integer',
                'between:1,6',
            ],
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

        $maximum = (int) (
            $cycle->configuration['periods_count'] ?? 0
        );

        if ($maximum < 1 || $maximum > 6) {
            throw ValidationException::withMessages([
                'position' =>
                    'La configuración del ciclo no es válida.',
            ]);
        }

        if (
            (int) $validated['position'] > $maximum
        ) {
            throw ValidationException::withMessages([
                'position' =>
                    "Este ciclo admite un máximo de {$maximum} periodos.",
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
                    'El periodo debe estar dentro de las fechas del ciclo.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            // Serializa la creación de periodos de este ciclo.
            $lockedCycle = AcademicCycle::query()
                ->where('id', $this->cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            $institutionId = (int) session('institution_id');

            abort_unless(
                $lockedCycle->institution_id === $institutionId,
                403
            );

            abort_unless(
                $lockedCycle->status === 'draft',
                403
            );

            $max = (int) (
                $lockedCycle->configuration['periods_count'] ?? 0
            );

            if (
                $max < 1 ||
                $max > 6 ||
                (int) $validated['position'] > $max
            ) {
                throw ValidationException::withMessages([
                    'position' =>
                        'El número de periodo no es válido.',
                ]);
            }

            $cycleStart = $lockedCycle->starts_at->toDateString();
            $cycleEnd = $lockedCycle->ends_at->toDateString();

            if (
                $validated['startsAt'] < $cycleStart ||
                $validated['endsAt'] > $cycleEnd
            ) {
                throw ValidationException::withMessages([
                    'startsAt' =>
                        'Las fechas están fuera del ciclo.',
                ]);
            }

            $periods = $lockedCycle->gradingPeriods();

            if ($periods->count() >= $max) {
                throw ValidationException::withMessages([
                    'position' =>
                        'Ya se registró el máximo de periodos.',
                ]);
            }

            $positionExists = $lockedCycle
                ->gradingPeriods()
                ->where('position', (int) $validated['position'])
                ->exists();

            if ($positionExists) {
                throw ValidationException::withMessages([
                    'position' =>
                        'Ese número de periodo ya está registrado.',
                ]);
            }

            $overlap = $lockedCycle
                ->gradingPeriods()
                ->where('starts_at', '<=', $validated['endsAt'])
                ->where('ends_at', '>=', $validated['startsAt'])
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'startsAt' =>
                        'Las fechas se superponen con otro periodo.',
                ]);
            }

            $lockedCycle->gradingPeriods()->create([
                'name' => trim($validated['name']),
                'position' => (int) $validated['position'],

                'starts_at' => $validated['startsAt'],
                'ends_at' => $validated['endsAt'],

                'capture_starts_at' =>
                    $validated['captureStartsAt'],

                'capture_ends_at' =>
                    $validated['captureEndsAt'],

                'status' => 'draft',
            ]);
        });

        $this->reset([
            'name',
            'position',
            'startsAt',
            'endsAt',
            'captureStartsAt',
            'captureEndsAt',
        ]);

        session()->flash(
            'success',
            'Periodo registrado correctamente.'
        );

        $this->redirectRoute(
            'academic.cycles.periods',
            ['cycle' => $this->cycleId],
            navigate: false
        );
    }

    public function render()
    {
        $cycle = $this->authorizedCycle();

        $cycle->load([
            'gradingPeriods' => fn($query) =>
                $query->orderBy('position'),
        ]);

        return view(
            'livewire.academic.cycles.manage-periods',
            [
                'cycle' => $cycle,
                'periods' => $cycle->gradingPeriods,
                'maximum' => (int) (
                    $cycle->configuration['periods_count'] ?? 0
                ),
            ]
        )->layout('layouts.academic', [
                    'title' => 'Periodos de evaluación',
                ]);
    }
}
