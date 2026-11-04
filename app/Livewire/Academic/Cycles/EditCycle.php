<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Models\InstitutionMembership;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EditCycle extends Component
{
    #[Locked]
    public int $cycleId;

    public string $name = '';
    public string $code = '';
    public string $startsAt = '';
    public string $endsAt = '';

    public string $periodsCount = '2';
    public string $scaleMax = '100';
    public string $passingGrade = '70';

    public string $captureMode = 'weighted';
    public bool $reviewRequired = true;

    public function mount(int $cycle): void
    {
        $this->cycleId = $cycle;

        $record = $this->authorizedCycle();

        abort_unless($record->status === 'draft', 403);

        $config = $record->configuration;
        $grading = $config['grading'] ?? [];

        $this->name = $record->name;
        $this->code = $record->code;

        $this->startsAt = $record->starts_at->toDateString();
        $this->endsAt = $record->ends_at->toDateString();

        $this->periodsCount = (string) (
            $config['periods_count'] ?? 2
        );

        $this->scaleMax = (string) (
            $grading['scale_max'] ?? 100
        );

        $this->passingGrade = (string) (
            $grading['passing_grade'] ?? 70
        );

        $this->captureMode =
            $grading['capture_mode'] ?? 'weighted';

        $this->reviewRequired =
            (bool) ($grading['review_required'] ?? true);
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

    public function update(): void
    {
        $cycle = $this->authorizedCycle();

        abort_unless(
            $cycle->status === 'draft',
            403,
            'El ciclo ya no permite modificaciones.'
        );

        $institutionId = $cycle->institution_id;

        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'min:4',
                'max:150',
            ],
            'code' => [
                'required',
                'string',
                'max:80',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('academic_cycles', 'code')
                    ->where('institution_id', $institutionId)
                    ->ignore($this->cycleId),
            ],
            'startsAt' => [
                'required',
                'date_format:Y-m-d',
            ],
            'endsAt' => [
                'required',
                'date_format:Y-m-d',
                'after:startsAt',
            ],
            'periodsCount' => [
                'required',
                'integer',
                'between:1,6',
            ],
            'scaleMax' => [
                'required',
                Rule::in(['10', '100']),
            ],
            'passingGrade' => [
                'required',
                'numeric',
                'min:0',
            ],
            'captureMode' => [
                'required',
                Rule::in(['direct', 'weighted', 'mixed']),
            ],
            'reviewRequired' => ['boolean'],
        ]);

        $passing = (float) $validated['passingGrade'];

        if ($passing > (float) $validated['scaleMax']) {
            throw ValidationException::withMessages([
                'passingGrade' =>
                    'El mínimo aprobatorio no puede superar la escala.',
            ]);
        }

        if (round($passing, 1) !== $passing) {
            throw ValidationException::withMessages([
                'passingGrade' =>
                    'Utiliza como máximo un decimal.',
            ]);
        }

        DB::transaction(function () use ($validated, $institutionId, $passing) {
            $locked = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->whereKey($this->cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($locked->status === 'draft', 403);

            $periods = $locked->gradingPeriods()->get();

            $maximum = (int) $validated['periodsCount'];

            if (
                $periods->count() > $maximum ||
                $periods->max('position') > $maximum
            ) {
                throw ValidationException::withMessages([
                    'periodsCount' =>
                        'La cantidad seleccionada no admite los periodos existentes.',
                ]);
            }

            foreach ($periods as $period) {
                if (
                    $period->starts_at->toDateString()
                    < $validated['startsAt'] ||
                    $period->ends_at->toDateString()
                    > $validated['endsAt']
                ) {
                    throw ValidationException::withMessages([
                        'startsAt' =>
                            'Las nuevas fechas dejan periodos fuera del ciclo.',
                    ]);
                }
            }

            $configuration = $locked->configuration;

            $configuration['periods_count'] = $maximum;
            $configuration['grading']['scale_min'] = 0;
            $configuration['grading']['scale_max'] =
                (int) $validated['scaleMax'];

            $configuration['grading']['passing_grade'] =
                $passing;

            $configuration['grading']['capture_mode'] =
                $validated['captureMode'];

            $configuration['grading']['review_required'] =
                (bool) $validated['reviewRequired'];

            $configuration['criteria']['enabled'] =
                $validated['captureMode'] !== 'direct';

            $locked->update([
                'name' => trim($validated['name']),
                'code' => strtoupper(trim($validated['code'])),

                'starts_at' => $validated['startsAt'],
                'ends_at' => $validated['endsAt'],

                'configuration' => $configuration,
            ]);
        });

        session()->flash(
            'success',
            'La configuración del ciclo se actualizó correctamente.'
        );

        $this->redirectRoute(
            'academic.cycles.create',
            navigate: false
        );
    }

    public function render()
    {
        $cycle = $this->authorizedCycle();

        abort_unless($cycle->status === 'draft', 403);

        return view(
            'livewire.academic.cycles.edit-cycle',
            [
                'cycle' => $cycle,
                'registeredPeriods' => $cycle
                    ->gradingPeriods()
                    ->count(),
            ]
        )->layout('layouts.academic', [
                    'title' => 'Editar ciclo académico',
                ]);
    }
}
