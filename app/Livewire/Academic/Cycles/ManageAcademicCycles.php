<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Models\AcademicTemplate;

class ManageAcademicCycles extends Component
{
    public string $name = '';
    public string $code = '';
    public string $startsAt = '';
    public string $endsAt = '';
    public string $periodsCount = '3';

    public bool $showCreateForm = false;

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function openCreateForm(): void
    {
        $this->institutionId();

        $this->reset([
            'name',
            'code',
            'startsAt',
            'endsAt',
        ]);

        $this->periodsCount = '3';
        $this->resetValidation();

        $this->showCreateForm = true;
    }

    public function cancelCreateForm(): void
    {
        $this->institutionId();

        $this->showCreateForm = false;
        $this->resetValidation();
    }

    public function createCycle()
    {
        $institutionId = $this->institutionId();

        $this->name = trim($this->name);
        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'code' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('academic_cycles', 'code')
                    ->where('institution_id', $institutionId),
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
        ], [
            'code.unique' =>
                'Ya existe un ciclo con esta clave en tu institución.',
            'code.regex' =>
                'Utiliza únicamente letras, números, guiones y guiones bajos.',
            'endsAt.after' =>
                'La fecha de término debe ser posterior a la fecha de inicio.',
            'periodsCount.between' =>
                'Selecciona entre 1 y 6 periodos.',
        ]);


        $template = AcademicTemplate::query()
            ->where('code', 'UNIVERSITY_DEFAULT')
            ->where('is_active', true)
            ->firstOrFail();

        $cycle = DB::transaction(function () use ($institutionId, $validated, $template) {
            // Tomamos los parámetros de la plantilla oficial
            // y personalizamos la cantidad de parciales.
            $configuration = array_merge(
                (array) $template->configuration,
                [
                    'periods_count' =>
                        (int) $validated['periodsCount'],
                    'starts_at' => $validated['startsAt'],
                    'ends_at' => $validated['endsAt'],
                ]
            );

            $cycle = new AcademicCycle();

            $cycle->institution_id = $institutionId;
            $cycle->academic_template_id = $template->id;

            $cycle->name = $validated['name'];
            $cycle->code = $validated['code'];

            $cycle->education_level = 'university';

            $cycle->starts_at = $validated['startsAt'];
            $cycle->ends_at = $validated['endsAt'];

            $cycle->status = 'draft';

            $cycle->template_version = $template->version;
            $cycle->configuration = $configuration;

            $cycle->save();

            return $cycle;
        });


        session()->flash(
            'success',
            'Ciclo escolar creado. Continúa con su configuración.'
        );

        return redirect()->route('academic.cycles.prepare', [
            'cycle' => $cycle->id,
        ]);
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->get();

        return view(
            'livewire.academic.cycles.manage-academic-cycles',
            compact('cycles')
        )->layout('layouts.academic', [
                    'title' => 'Ciclos escolares',
                ]);
    }
}
