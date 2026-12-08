<?php

namespace App\Livewire\Academic\StudyPlans;

use App\Models\StudyPlan;
use App\Models\StudyProgram;
use App\Models\Subject;
use App\Services\InstitutionAccessService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use App\Models\StudyPlanSubject;
use Illuminate\Support\Carbon;

class ManageStudyPlans extends Component
{
    public string $programId = '';
    public string $name = '';
    public string $code = '';
    public string $version = '1';
    public string $description = '';

    public string $selectedPlanId = '';
    public string $subjectId = '';
    public string $catalogSubjectId = '';
    public string $semester = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function updatedSelectedPlanId(): void
    {
        $this->subjectId = '';
        $this->catalogSubjectId = '';
        $this->semester = '';
    }

    public function savePlan(): void
    {
        $institutionId = $this->institutionId();

        $this->code = strtoupper(trim($this->code));

        $data = $this->validate([
            'programId' => ['required', 'integer'],
            'name' => ['required', 'string', 'min:4', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'version' => ['required', 'integer', 'between:1,9999'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $plan = DB::transaction(function () use ($data, $institutionId) {
                $program = StudyProgram::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->find($data['programId']);

                if (!$program) {
                    throw ValidationException::withMessages([
                        'programId' => 'Selecciona una carrera válida.',
                    ]);
                }

                $exists = StudyPlan::query()
                    ->where('study_program_id', $program->id)
                    ->where(function ($query) use ($data) {
                        $query->where('code', $data['code'])
                            ->orWhere('version', $data['version']);
                    })
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'code' => 'La clave o versión ya existe en esta carrera.',
                    ]);
                }

                return StudyPlan::create([
                    'study_program_id' => $program->id,
                    'name' => trim($data['name']),
                    'code' => $data['code'],
                    'version' => (int) $data['version'],
                    'description' => trim($data['description'] ?? ''),
                    'status' => 'draft',
                ]);
            });

        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && ($exception->errorInfo[1] ?? null) === 1062
            ) {
                throw ValidationException::withMessages([
                    'code' => 'La clave o versión ya fue registrada.',
                ]);
            }

            throw $exception;
        }

        session()->flash(
            'success',
            'Plan de estudios creado correctamente.'
        );

        $this->redirectRoute(
            'institution.academic.study-plans.index',
            ['plan' => $plan->id],
            navigate: false
        );
    }


    public function linkSubjectToProgram(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'selectedPlanId' => ['required', 'integer'],
            'catalogSubjectId' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($institutionId, $data) {
            $plan = StudyPlan::query()
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                )
                ->whereKey($data['selectedPlanId'])
                ->lockForUpdate()
                ->first();

            if (!$plan || $plan->status !== 'draft') {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'Selecciona un plan en borrador.',
                ]);
            }

            $program = $plan->studyProgram;

            abort_unless(
                (int) $program->institution_id === $institutionId,
                403
            );

            $subject = Subject::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->where('status', 'active')
                ->find($data['catalogSubjectId']);

            if (!$subject) {
                throw ValidationException::withMessages([
                    'catalogSubjectId' =>
                        'La asignatura no está disponible.',
                ]);
            }

            // Registra la relación sin eliminar las existentes.
            $program->subjects()->syncWithoutDetaching([
                $subject->id,
            ]);
        });

        $this->catalogSubjectId = '';

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Asignatura autorizada para la carrera.'
        );
    }


    public function addSubject(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'selectedPlanId' => ['required', 'integer'],
            'subjectId' => ['required', 'integer'],
            'semester' => ['required', 'integer', 'between:1,12'],
        ]);

        try {
            DB::transaction(function () use ($data, $institutionId) {
                $plan = StudyPlan::query()
                    ->whereHas('studyProgram', function ($query) use ($institutionId) {
                        $query->where('institution_id', $institutionId);
                    })
                    ->whereKey($data['selectedPlanId'])
                    ->lockForUpdate()
                    ->first();

                if (!$plan || $plan->status !== 'draft') {
                    throw ValidationException::withMessages([
                        'selectedPlanId' => 'El plan no está disponible para edición.',
                    ]);
                }

                $program = $plan->studyProgram;

                if (
                    (int) $data['semester'] >
                    $program->total_semesters
                ) {
                    throw ValidationException::withMessages([
                        'semester' => 'El semestre supera la duración de la carrera.',
                    ]);
                }

                $subject = Subject::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->find($data['subjectId']);

                if (!$subject) {
                    throw ValidationException::withMessages([
                        'subjectId' => 'La asignatura no está disponible.',
                    ]);
                }

                $belongsToProgram = $program->subjects()
                    ->where('subjects.id', $subject->id)
                    ->exists();

                if (!$belongsToProgram) {
                    throw ValidationException::withMessages([
                        'subjectId' =>
                            'Esta asignatura no está autorizada para la carrera seleccionada.',
                    ]);
                }

                if (
                    $plan->planSubjects()
                        ->where('subject_id', $subject->id)
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        'subjectId' => 'Esta materia ya pertenece al plan.',
                    ]);
                }

                $position = (int) $plan->planSubjects()
                    ->where('semester', $data['semester'])
                    ->max('position') + 1;

                $plan->planSubjects()->create([
                    'subject_id' => $subject->id,
                    'semester' => (int) $data['semester'],
                    'position' => $position,
                ]);
            });

        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && ($exception->errorInfo[1] ?? null) === 1062
            ) {
                throw ValidationException::withMessages([
                    'subjectId' => 'La materia ya fue agregada a este plan.',
                ]);
            }

            throw $exception;
        }

        $this->subjectId = '';
        $this->semester = '';

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La asignatura se agregó al plan de estudios.'
        );
    }

    public function removeSubject(int $planSubjectId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $planSubjectId) {
            // Primero identificamos el plan dentro de la institución.
            $item = StudyPlanSubject::query()
                ->whereKey($planSubjectId)
                ->whereHas(
                    'studyPlan.studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->firstOrFail();

            // El bloqueo coincide con el utilizado al agregar materias.
            $plan = StudyPlan::query()
                ->whereKey($item->study_plan_id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($plan->status === 'draft', 403);

            // Reconsultamos el registro dentro del plan bloqueado.
            $plan->planSubjects()
                ->whereKey($planSubjectId)
                ->firstOrFail()
                ->delete();
        });

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La asignatura se retiró del plan.'
        );
    }

    public function publishPlan(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'selectedPlanId' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($institutionId, $data) {
            $plan = StudyPlan::query()
                ->whereHas(
                    'studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->where('status', 'active')
                )
                ->whereKey($data['selectedPlanId'])
                ->lockForUpdate()
                ->first();

            if (!$plan || $plan->status !== 'draft') {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'El plan ya no está disponible para publicación.',
                ]);
            }

            $program = $plan->studyProgram;

            $totalSemesters = (int) $program->total_semesters;

            $items = $plan->planSubjects()
                ->with('subject')
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'El plan no tiene asignaturas registradas.',
                ]);
            }

            // Comprobamos todas las materias y su institución.
            foreach ($items as $item) {
                $subject = $item->subject;

                if (
                    !$subject ||
                    (int) $subject->institution_id !== $institutionId ||
                    $subject->education_level !== 'university' ||
                    $subject->status !== 'active'
                ) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'El plan contiene asignaturas no disponibles.',
                    ]);
                }

                if (
                    $item->semester < 1 ||
                    $item->semester > $totalSemesters
                ) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'El plan contiene asignaturas en semestres inválidos.',
                    ]);
                }
            }

            $configured = $items
                ->pluck('semester')
                ->map(fn($value) => (int) $value)
                ->unique();

            $missing = collect(range(1, $totalSemesters))
                ->reject(
                    fn($number) =>
                        $configured->contains($number)
                )
                ->values()
                ->all();

            if (count($missing) > 0) {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'Faltan materias en los semestres: '
                        . implode(', ', $missing) . '.',
                ]);
            }

            $plan->forceFill([
                'status' => 'published',
                'published_at' => now(),
            ])->save();
        });

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Plan de estudios publicado correctamente.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $programs = StudyProgram::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $plans = StudyPlan::query()
            ->whereHas('studyProgram', function ($query) use ($institutionId) {
                $query->where('institution_id', $institutionId);
            })
            ->with('studyProgram:id,name,total_semesters')
            ->orderByDesc('id')
            ->get();

        $selectedPlan = null;

        $subjects = collect();
        $unlinkedSubjects = collect();

        // Primero buscamos el plan seleccionado.
        if ($this->selectedPlanId !== '') {

            $selectedPlan = StudyPlan::query()
                ->whereHas(
                    'studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                )
                ->with([
                    'studyProgram',
                    'planSubjects' => fn($query) => $query
                        ->with('subject')
                        ->orderBy('semester')
                        ->orderBy('position'),
                ])
                ->find($this->selectedPlanId);
        }

        // Después cargamos las materias relacionadas.
        if ($selectedPlan) {

            $programId = $selectedPlan->study_program_id;

            $subjects = Subject::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->where('status', 'active')
                ->whereHas(
                    'studyPrograms',
                    fn($query) => $query
                        ->where('study_programs.id', $programId)
                )
                ->orderBy('name')
                ->get();

            // Materias del catálogo que aún no
            // están autorizadas para esta carrera.
            if ($selectedPlan->status === 'draft') {

                $unlinkedSubjects = Subject::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->whereDoesntHave(
                        'studyPrograms',
                        fn($query) => $query
                            ->where('study_programs.id', $programId)
                    )
                    ->orderBy('name')
                    ->get();
            }
        }

        if ($this->selectedPlanId !== '') {
            $selectedPlan = StudyPlan::query()
                ->whereHas('studyProgram', function ($query) use ($institutionId) {
                    $query->where('institution_id', $institutionId);
                })
                ->with([
                    'studyProgram',
                    'planSubjects' => fn($query) =>
                        $query->with('subject')
                            ->orderBy('semester')
                            ->orderBy('position'),
                ])
                ->find($this->selectedPlanId);
        }

        if ($selectedPlan && $selectedPlan->status !== 'draft') {
            $this->subjectId = '';
            $this->semester = '';
        }

        return view(
            'livewire.academic.study-plans.manage-study-plans',
            compact(
                'programs',
                'subjects',
                'unlinkedSubjects',
                'plans',
                'selectedPlan'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Planes de estudio',
                ]);
    }

    public function mount(): void
    {
        $this->institutionId();

        $requestedPlan = request()->query('plan');

        if (
            is_scalar($requestedPlan) &&
            ctype_digit((string) $requestedPlan)
        ) {
            $institutionId = $this->institutionId();

            $exists = StudyPlan::query()
                ->whereKey((int) $requestedPlan)
                ->whereHas(
                    'studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                )
                ->exists();

            if ($exists) {
                $this->selectedPlanId = (string) $requestedPlan;
            }
        }
    }
}