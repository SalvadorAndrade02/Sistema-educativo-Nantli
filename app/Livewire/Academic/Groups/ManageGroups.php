<?php

namespace App\Livewire\Academic\Groups;

use App\Models\AcademicCycle;
use App\Models\Institution;
use App\Services\InstitutionAccessService;
use App\Models\SchoolGroup;
use App\Models\StudyProgram;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class ManageGroups extends Component
{
    use WithPagination;

    public string $cycleId = '';
    public string $programId = '';
    public string $semester = '';
    public string $code = '';
    public string $shift = 'morning';
    public string $filterCycle = '';
    public string $filterProgram = '';
    public bool $showCreateForm = false;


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
            'Este módulo está disponible para universidades.'
        );

        return $institutionId;
    }


    public function updatedFilterCycle(): void
    {
        $this->resetPage();
    }

    public function updatedFilterProgram(): void
    {
        $this->resetPage();
    }

    public function updatedCycleId(): void
    {
        $this->programId = '';
        $this->semester = '';
    }

    public function updatedProgramId(): void
    {
        $this->semester = '';
    }


    public function openCreateForm(): void
    {
        $this->institutionId();

        $this->reset([
            'cycleId',
            'programId',
            'semester',
            'code',
        ]);

        $this->shift = 'morning';

        $this->resetValidation();

        $this->showCreateForm = true;
    }

    public function cancelCreateForm(): void
    {
        $this->institutionId();

        $this->showCreateForm = false;

        $this->resetValidation();
    }


    public function save(): void
    {
        $institutionId = $this->institutionId();

        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'cycleId' => [
                'required',
                'integer',
                Rule::exists('academic_cycles', 'id')
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'draft'),
            ],
            'programId' => [
                'required',
                'integer',
                Rule::exists('study_programs', 'id')
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active'),
            ],
            'semester' => [
                'required',
                'integer',
                'between:1,12',
            ],
            'code' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'shift' => [
                'required',
                Rule::in(['morning', 'afternoon', 'mixed']),
            ],
        ]);

        try {
            DB::transaction(function () use ($institutionId, $validated) {
                $cycle = AcademicCycle::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'draft')
                    ->whereKey($validated['cycleId'])
                    ->lockForUpdate()
                    ->first();

                if (!$cycle) {
                    throw ValidationException::withMessages([
                        'cycleId' => 'El ciclo ya no permite registrar grupos.',
                    ]);
                }

                $program = StudyProgram::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->find($validated['programId']);

                if (!$program) {
                    throw ValidationException::withMessages([
                        'programId' => 'El programa no está disponible.',
                    ]);
                }

                if (
                    (int) $validated['semester']
                    > $program->total_semesters
                ) {
                    throw ValidationException::withMessages([
                        'semester' =>
                            'El semestre supera la duración del programa.',
                    ]);
                }

                $exists = SchoolGroup::query()
                    ->where('academic_cycle_id', $cycle->id)
                    ->where('study_program_id', $program->id)
                    ->where('semester', $validated['semester'])
                    ->where('code', $validated['code'])
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'code' =>
                            'Ya existe ese grupo para el semestre seleccionado.',
                    ]);
                }

                SchoolGroup::create([
                    'academic_cycle_id' => $cycle->id,
                    'study_program_id' => $program->id,
                    'semester' => (int) $validated['semester'],
                    'code' => $validated['code'],
                    'shift' => $validated['shift'],
                    'status' => 'active',
                ]);
            });
        } catch (QueryException $exception) {
            // La BD también protege contra duplicados simultáneos.
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && ($exception->errorInfo[1] ?? null) === 1062
            ) {
                throw ValidationException::withMessages([
                    'code' =>
                        'El grupo ya existe. Actualiza el listado.',
                ]);
            }

            throw $exception;
        }


        session()->flash('nantli_alert', [
            'type' => 'success',
            'message' => 'El grupo se registró correctamente.',
        ]);

        $this->redirectRoute(
            'institution.academic.groups.index',
            navigate: false
        );

    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->orderByDesc('starts_at')
            ->get(['id', 'name', 'code', 'status']);

        $programs = StudyProgram::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->where('status', 'active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'total_semesters',
            ]);

        $groups = SchoolGroup::query()
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where('institution_id', $institutionId)
            )
            ->with([
                'academicCycle:id,name,code',
                'studyProgram:id,name,code',
            ])
            ->when(
                $this->filterCycle !== '',
                fn($query) => $query->where(
                    'academic_cycle_id',
                    $this->filterCycle
                )
            )
            ->when(
                $this->filterProgram !== '',
                fn($query) => $query->where(
                    'study_program_id',
                    $this->filterProgram
                )
            )
            ->orderByDesc('id')
            ->paginate(10);


        return view(
            'livewire.academic.groups.manage-groups',
            compact('cycles', 'programs', 'groups')
        )->layout('institution.layouts.app', [
                    'title' => 'Grupos universitarios',
                ]);

    }
}

