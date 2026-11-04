<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Models\AcademicTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Models\InstitutionMembership;
use Spatie\Permission\Models\Permission;

class CreateCycle extends Component
{
    public string $name = '';
    public string $code = '';

    public string $startsAt = '';
    public string $endsAt = '';

    public string $periodsCount = '2';
    public string $scaleMax = '100';
    public string $passingGrade = '70';

    public string $captureMode = 'weighted';
    public bool $reviewRequired = true;

    public function mount(): void
    {
        $this->authorizeConfiguration();

        $template = $this->universityTemplate();

        $configuration = $template->configuration;

        $this->periodsCount = (string) (
            $configuration['periods_count'] ?? 2
        );

        $grading = $configuration['grading'] ?? [];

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


    private function authorizeConfiguration(): int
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
            ->first();

        abort_unless($membership, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless(
            $user->can('academic.configure'),
            403
        );

        return $institutionId;
    }


    private function universityTemplate(): AcademicTemplate
    {
        return AcademicTemplate::query()
            ->where('code', 'UNIVERSITY_DEFAULT')
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function save(): void
    {
        $institutionId = $this->authorizeConfiguration();

        $template = $this->universityTemplate();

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
                Rule::in([
                    'direct',
                    'weighted',
                    'mixed',
                ]),
            ],
            'reviewRequired' => [
                'boolean',
            ],
        ], [
            'code.regex' =>
                'El código solo admite letras, números, guiones y guiones bajos.',
            'endsAt.after' =>
                'La fecha final debe ser posterior a la inicial.',
        ]);

        if (
            (float) $validated['passingGrade']
            > (float) $validated['scaleMax']
        ) {
            $this->addError(
                'passingGrade',
                'La calificación aprobatoria no puede superar la escala.'
            );

            return;
        }

        $passing = (float) $validated['passingGrade'];

        if (
            round($passing, 1) !== $passing
        ) {
            $this->addError(
                'passingGrade',
                'Utiliza como máximo un decimal.'
            );

            return;
        }

        // Partimos de la configuración original.
        $configuration = $template->configuration;

        // Modificamos exclusivamente las opciones permitidas.
        $configuration['periods_count'] =
            (int) $validated['periodsCount'];

        $configuration['grading']['scale_min'] = 0;

        $configuration['grading']['scale_max'] =
            (int) $validated['scaleMax'];

        $configuration['grading']['passing_grade'] =
            $passing;

        $configuration['grading']['capture_mode'] =
            $validated['captureMode'];

        $configuration['grading']['review_required'] =
            $validated['reviewRequired'];

        $configuration['grading']['decimal_places'] = 1;
        $configuration['grading']['rounding_mode'] = 'half_up';

        $configuration['criteria']['enabled'] =
            $validated['captureMode'] !== 'direct';

        $configuration['criteria']['items'] = [];

        DB::transaction(function () use ($institutionId, $template, $validated, $configuration) {
            AcademicCycle::create([
                'institution_id' => $institutionId,
                'academic_template_id' => $template->id,

                'name' => trim($validated['name']),
                'code' => strtoupper(trim($validated['code'])),

                'education_level' => $template->education_level,

                'starts_at' => $validated['startsAt'],
                'ends_at' => $validated['endsAt'],

                'status' => 'draft',

                'template_version' => $template->version,
                'configuration' => $configuration,
            ]);
        });

        session()->flash(
            'success',
            'El ciclo académico se creó correctamente como borrador.'
        );

        $this->redirectRoute(
            'academic.cycles.create',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->authorizeConfiguration();

        return view('livewire.academic.cycles.create-cycle', [
            'cycles' => AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->with('template:id,name')
                ->latest('id')
                ->get(),
        ])->layout('layouts.academic', [
                    'title' => 'Ciclos escolares',
                ]);
    }
}
