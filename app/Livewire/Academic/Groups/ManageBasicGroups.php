<?php

namespace App\Livewire\Academic\Groups;

use App\Models\AcademicCycle;
use App\Models\Institution;
use App\Models\SchoolGroup;
use App\Services\InstitutionAccessService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class ManageBasicGroups extends Component
{
    use WithPagination;

    public bool $showCreateForm = false;

    public string $cycleId = '';
    public string $grade = '';
    public string $code = '';
    public string $shift = 'morning';

    public string $filterCycle = '';
    public string $filterGrade = '';

    private function institution(): Institution
    {
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            in_array(
                $institution->education_level,
                ['preschool', 'primary', 'secondary'],
                true
            ),
            403,
            'Este módulo corresponde a educación básica.'
        );

        return $institution;
    }

    private function availableGrades(
        Institution $institution
    ): array {
        return config(
            'education_levels.'
            . $institution->education_level
            . '.grades',
            []
        );
    }

    public function openCreateForm(): void
    {
        $this->institution();

        $this->reset([
            'cycleId',
            'grade',
            'code',
        ]);

        $this->shift = 'morning';
        $this->resetValidation();

        $this->showCreateForm = true;
    }

    public function cancelCreateForm(): void
    {
        $this->institution();

        $this->showCreateForm = false;
        $this->resetValidation();
    }

    public function updatedFilterCycle(): void
    {
        $this->resetPage();
    }

    public function updatedFilterGrade(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $institution = $this->institution();

        $institutionId = (int) $institution->id;
        $level = $institution->education_level;

        $grades = $this->availableGrades($institution);

        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'cycleId' => [
                'required',
                'integer',
                Rule::exists('academic_cycles', 'id')
                    ->where('institution_id', $institutionId)
                    ->where('education_level', $level)
                    ->where('status', 'draft'),
            ],

            'grade' => [
                'required',
                'integer',
                Rule::in($grades),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9_-]+$/',
            ],

            'shift' => [
                'required',
                Rule::in([
                    'morning',
                    'afternoon',
                    'mixed',
                ]),
            ],
        ], [
            'cycleId.exists' =>
                'Selecciona un ciclo en preparación de tu institución.',

            'grade.in' =>
                'Selecciona un grado válido para este nivel educativo.',

            'code.regex' =>
                'Utiliza letras, números, guiones o guiones bajos.',
        ]);

        try {
            DB::transaction(function () use ($institutionId, $level, $validated) {
                $cycle = AcademicCycle::query()
                    ->whereKey($validated['cycleId'])
                    ->where('institution_id', $institutionId)
                    ->where('education_level', $level)
                    ->where('status', 'draft')
                    ->lockForUpdate()
                    ->first();

                if (!$cycle) {
                    throw ValidationException::withMessages([
                        'cycleId' =>
                            'Este ciclo ya no permite registrar grupos.',
                    ]);
                }

                $exists = SchoolGroup::query()
                    ->where('academic_cycle_id', $cycle->id)
                    ->where('grade', (int) $validated['grade'])
                    ->where('code', $validated['code'])
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'code' =>
                            'Ya existe un grupo con esta clave en el grado seleccionado.',
                    ]);
                }

                SchoolGroup::create([
                    'academic_cycle_id' => $cycle->id,

                    // Educación básica no utiliza carreras
                    // ni semestres universitarios.
                    'study_program_id' => null,
                    'study_plan_id' => null,
                    'semester' => null,

                    'grade' => (int) $validated['grade'],
                    'code' => $validated['code'],
                    'shift' => $validated['shift'],
                    'status' => 'active',
                ]);
            }, 3);

        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'code' =>
                        'Este grupo ya fue registrado. Actualiza el listado.',
                ]);
            }

            throw $exception;
        }

        $this->reset([
            'cycleId',
            'grade',
            'code',
        ]);

        $this->shift = 'morning';
        $this->showCreateForm = false;

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'El grupo escolar se registró correctamente.'
        );
    }

    public function render()
    {
        $institution = $this->institution();

        $institutionId = (int) $institution->id;
        $level = $institution->education_level;

        $grades = $this->availableGrades($institution);

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', $level)
            ->orderByDesc('starts_at')
            ->get();

        $groups = SchoolGroup::query()
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
                    ->where('education_level', $level)
            )
            ->with('academicCycle:id,name,code')
            ->when(
                $this->filterCycle !== '',
                fn($query) => $query->where(
                    'academic_cycle_id',
                    $this->filterCycle
                )
            )
            ->when(
                $this->filterGrade !== '',
                fn($query) => $query->where(
                    'grade',
                    $this->filterGrade
                )
            )
            ->orderBy('grade')
            ->orderBy('code')
            ->paginate(10);

        return view(
            'livewire.academic.groups.manage-basic-groups',
            compact(
                'institution',
                'grades',
                'cycles',
                'groups'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Grados y grupos',
                ]);
    }
}
