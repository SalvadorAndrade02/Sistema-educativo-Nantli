<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Models\AcademicTemplate;
use App\Models\Institution;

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


    private function currentInstitution(): Institution
    {
        $institutionId = $this->institutionId();

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            array_key_exists(
                $institution->education_level,
                config('education_levels', [])
            ),
            403,
            'El nivel educativo no está configurado.'
        );

        return $institution;
    }

    private function academicTemplate(Institution $institution): AcademicTemplate
    {
        $codes = [
            'preschool' => 'PRESCHOOL_DEFAULT',
            'primary' => 'PRIMARY_DEFAULT',
            'secondary' => 'SECONDARY_DEFAULT',
            'high_school' => 'HIGH_SCHOOL_DEFAULT',
            'university' => 'UNIVERSITY_DEFAULT',
        ];

        $code = $codes[$institution->education_level] ?? null;

        abort_unless($code !== null, 403);

        return AcademicTemplate::query()
            ->where('code', $code)
            ->where('education_level', $institution->education_level)
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function supportsCyclePreparation(Institution $institution): bool
    {
        return $institution->education_level === 'university';
    }



    public function openCreateForm(): void
    {
        $institution = $this->currentInstitution();
        $template = $this->academicTemplate($institution);

        $this->reset([
            'name',
            'code',
            'startsAt',
            'endsAt',
        ]);

        $this->periodsCount = $institution->education_level === 'university'
            ? '3'
            : (string) ($template->configuration['periods_count'] ?? 3);
        $this->resetValidation();

        $this->showCreateForm = true;
    }

    public function cancelCreateForm(): void
    {
        $this->currentInstitution();

        $this->showCreateForm = false;
        $this->resetValidation();
    }

    public function createCycle()
    {
        $institution = $this->currentInstitution();
        $institutionId = (int) $institution->id;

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


        $template = $this->academicTemplate($institution);

        $cycle = DB::transaction(function () use ($institutionId, $institution, $validated, $template) {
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

            $cycle->education_level = $institution->education_level;

            $cycle->starts_at = $validated['startsAt'];
            $cycle->ends_at = $validated['endsAt'];

            $cycle->status = 'draft';

            $cycle->template_version = $template->version;
            $cycle->configuration = $configuration;

            $cycle->save();

            return $cycle;
        });

        // Universidad: redirigir a la preparación del ciclo.
        if ($this->supportsCyclePreparation($institution)) {
            session()->flash('nantli_alert', [
                'type' => 'success',
                'message' => 'Ciclo escolar creado. Continúa con su configuración.',
            ]);

            return redirect()->route(
                'institution.academic.cycles.prepare',
                ['cycle' => $cycle->id]
            );
        }

        // Educación básica y preparatoria:
        // conservar el listado y notificar sin redirigir.
        $this->showCreateForm = false;

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'El ciclo escolar se registró correctamente.'
        );

        return null;
    }


    public function render()
    {
        // Obtener la institución activa y validar permisos.
        $institution = $this->currentInstitution();

        $institutionId = (int) $institution->id;

        // Mostrar únicamente los ciclos de esta institución.
        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->get();

        return view(
            'livewire.academic.cycles.manage-academic-cycles',
            compact('cycles', 'institution')
        )->layout('institution.layouts.app', [
                    'title' => 'Ciclos escolares',
                ]);
    }

}
