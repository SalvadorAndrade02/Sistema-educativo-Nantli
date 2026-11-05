<?php

namespace App\Livewire\Academic\Setup;

use App\Models\StudyPlan;
use App\Models\StudyProgram;
use App\Services\InstitutionAccessService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use App\Models\Subject;
use Illuminate\Validation\Rule;
use App\Models\AcademicCycle;
use App\Models\AcademicTemplate;
use App\Models\SchoolGroup;
use App\Models\Teacher;
use App\Models\TeacherAssignment;

class AcademicSetup extends Component
{
    public string $groupSemester = '';
    public string $groupCode = '';
    public string $groupShift = 'morning';
    public string $selectedCycleId = '';
    public string $cycleName = '';
    public string $cycleCode = '';
    public string $cycleStartsAt = '';
    public string $cycleEndsAt = '';
    public string $periodName = '';
    public string $periodPosition = '';
    public string $periodStartsAt = '';
    public string $periodEndsAt = '';
    public string $periodCaptureStartsAt = '';
    public string $periodCaptureEndsAt = '';
    public int $selectedSemester = 1;
    // Materia nueva
    public string $subjectName = '';
    public string $subjectCode = '';
    public string $subjectDescription = '';
    // Materia existente
    public string $existingSubjectId = '';
    public int $step = 1;
    public string $selectedProgramId = '';
    public string $selectedPlanId = '';
    // Formulario de carrera
    public string $programName = '';
    public string $programCode = '';
    public string $programSemesters = '8';
    public string $programDescription = '';
    // Formulario de plan
    public string $planName = '';
    public string $planCode = '';
    public string $planDescription = '';
    public string $assignmentGroupId = '';
    public string $assignmentSubjectId = '';
    public string $teacherSearch = '';
    public string $selectedTeacherId = '';

    public function continueToTeacherAssignments(): void
    {
        $institutionId = $this->institutionId();

        $cycle = $this->selectedCycle();
        $plan = $this->selectedPlan();

        abort_unless($cycle && $plan, 404);
        abort_unless($plan->status === 'published', 403);

        $hasGroups = SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->where('study_program_id', $plan->study_program_id)
            ->where('study_plan_id', $plan->id)
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where('institution_id', $institutionId)
            )
            ->exists();

        if (!$hasGroups) {
            throw ValidationException::withMessages([
                'assignmentGroupId' =>
                    'Primero registra un grupo vinculado a este plan.',
            ]);
        }

        $this->reset([
            'assignmentGroupId',
            'assignmentSubjectId',
            'teacherSearch',
            'selectedTeacherId',
        ]);

        $this->step = 6;
    }


    public function saveTeacherAssignment(): void
    {
        $institutionId = $this->institutionId();

        abort_unless($this->step === 6, 403);

        $data = $this->validate([
            'assignmentGroupId' => ['required', 'integer', 'min:1'],
            'assignmentSubjectId' => ['required', 'integer', 'min:1'],
            'selectedTeacherId' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($institutionId, $data) {
            $program = $this->selectedProgram();
            $plan = $this->selectedPlan();
            $cycle = $this->selectedCycle();

            abort_unless($program && $plan && $cycle, 404);

            abort_unless($plan->status === 'published', 403);

            $group = SchoolGroup::query()
                ->whereKey($data['assignmentGroupId'])
                ->where('academic_cycle_id', $cycle->id)
                ->where('study_program_id', $program->id)
                ->where('study_plan_id', $plan->id)
                ->where('status', 'active')
                ->whereHas(
                    'academicCycle',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->lockForUpdate()
                ->firstOrFail();

            $subjectId = (int) $data['assignmentSubjectId'];

            // La materia debe pertenecer al semestre del grupo
            // dentro de su plan publicado.
            $subjectBelongsToPlan = $plan->planSubjects()
                ->where('subject_id', $subjectId)
                ->where('semester', $group->semester)
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                            ->where('status', 'active')
                )
                ->exists();

            if (!$subjectBelongsToPlan) {
                throw ValidationException::withMessages([
                    'assignmentSubjectId' =>
                        'Esta materia no corresponde al semestre del grupo.',
                ]);
            }

            $teacher = Teacher::query()
                ->whereKey($data['selectedTeacherId'])
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->whereHas(
                    'user',
                    fn($query) =>
                        $query->whereExists(function ($membership) use ($institutionId) {
                            $membership->selectRaw('1')
                                ->from('institution_memberships')
                                ->whereColumn(
                                    'institution_memberships.user_id',
                                    'users.id'
                                )
                                ->where(
                                    'institution_memberships.institution_id',
                                    $institutionId
                                )
                                ->where(
                                    'institution_memberships.status',
                                    'active'
                                );
                        })
                )
                ->first();

            if (!$teacher) {
                throw ValidationException::withMessages([
                    'selectedTeacherId' =>
                        'El docente no está disponible en esta institución.',
                ]);
            }

            TeacherAssignment::updateOrCreate(
                [
                    'school_group_id' => $group->id,
                    'subject_id' => $subjectId,
                ],
                [
                    'teacher_id' => $teacher->id,
                ]
            );
        });

        $this->selectedTeacherId = '';
        $this->teacherSearch = '';

        session()->flash(
            'success',
            'Docente asignado correctamente a la materia.'
        );
    }

    public function removeTeacherAssignment(int $assignmentId): void
    {
        $institutionId = $this->institutionId();

        abort_unless($this->step === 6, 403);

        $program = $this->selectedProgram();
        $plan = $this->selectedPlan();
        $cycle = $this->selectedCycle();

        abort_unless($program && $plan && $cycle, 404);

        DB::transaction(function () use ($institutionId, $assignmentId, $program, $plan, $cycle) {
            $assignment = TeacherAssignment::query()
                ->whereKey($assignmentId)
                ->whereHas(
                    'schoolGroup',
                    fn($query) =>
                        $query->where('academic_cycle_id', $cycle->id)
                            ->where('study_program_id', $program->id)
                            ->where('study_plan_id', $plan->id)
                            ->whereHas(
                                'academicCycle',
                                fn($cycleQuery) =>
                                    $cycleQuery->where(
                                        'institution_id',
                                        $institutionId
                                    )
                            )
                )
                ->whereHas(
                    'teacher',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->firstOrFail();

            $assignment->delete();
        });

        session()->flash(
            'success',
            'Se retiró la asignación del docente.'
        );
    }


    public function backToGroups(): void
    {
        $this->institutionId();

        abort_unless($this->selectedCycle(), 404);

        $this->step = 5;
        $this->resetValidation();
    }

    public function updatedAssignmentGroupId(): void
    {
        $this->reset([
            'assignmentSubjectId',
            'teacherSearch',
            'selectedTeacherId',
        ]);
    }

    public function selectAssignmentSubject(int $subjectId): void
    {
        $this->institutionId();

        $this->assignmentSubjectId = (string) $subjectId;

        $this->reset([
            'teacherSearch',
            'selectedTeacherId',
        ]);

        $this->resetValidation();
    }

    public function updatedTeacherSearch(): void
    {
        // Al cambiar el texto, una selección anterior deja de ser válida.
        $this->selectedTeacherId = '';
    }

    public function selectTeacher(int $teacherId): void
    {
        $institutionId = $this->institutionId();

        $teacher = Teacher::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas(
                'user',
                fn($query) =>
                    $query->whereExists(function ($membership) use ($institutionId) {
                        $membership->selectRaw('1')
                            ->from('institution_memberships')
                            ->whereColumn(
                                'institution_memberships.user_id',
                                'users.id'
                            )
                            ->where(
                                'institution_memberships.institution_id',
                                $institutionId
                            )
                            ->where(
                                'institution_memberships.status',
                                'active'
                            );
                    })
            )
            ->with('user')
            ->findOrFail($teacherId);

        $this->selectedTeacherId = (string) $teacher->id;
        $this->teacherSearch = $teacher->user->name;
    }

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    private function selectedProgram(): ?StudyProgram
    {
        if (!ctype_digit($this->selectedProgramId)) {
            return null;
        }

        return StudyProgram::query()
            ->where('institution_id', $this->institutionId())
            ->where('education_level', 'university')
            ->find((int) $this->selectedProgramId);
    }

    private function selectedPlan(): ?StudyPlan
    {
        $program = $this->selectedProgram();

        if (!$program || !ctype_digit($this->selectedPlanId)) {
            return null;
        }

        return StudyPlan::query()
            ->where('study_program_id', $program->id)
            ->find((int) $this->selectedPlanId);
    }

    public function updatedSelectedProgramId(): void
    {
        $this->selectedPlanId = '';
        $this->step = 1;

        $this->resetValidation();
    }

    public function updatedSelectedPlanId(): void
    {
        $this->resetValidation();
    }

    public function continueToPlans(): void
    {
        $program = $this->selectedProgram();

        if (!$program || $program->status !== 'active') {
            throw ValidationException::withMessages([
                'selectedProgramId' =>
                    'Selecciona una carrera activa.',
            ]);
        }

        $this->step = 2;
        $this->resetValidation();
    }

    public function backToPrograms(): void
    {
        $this->institutionId();

        $this->step = 1;
        $this->resetValidation();
    }

    public function createProgram(): void
    {
        $institutionId = $this->institutionId();

        $this->programName = trim($this->programName);
        $this->programCode = strtoupper(
            trim($this->programCode)
        );

        $data = $this->validate([
            'programName' => [
                'required',
                'string',
                'min:4',
                'max:180',
            ],
            'programCode' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'programSemesters' => [
                'required',
                'integer',
                'between:1,12',
            ],
            'programDescription' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            $program = DB::transaction(
                function () use ($data, $institutionId) {

                    $exists = StudyProgram::query()
                        ->where('institution_id', $institutionId)
                        ->where('code', $data['programCode'])
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            'programCode' =>
                                'Esta clave ya existe en la institución.',
                        ]);
                    }

                    return StudyProgram::create([
                        'institution_id' => $institutionId,
                        'name' => $data['programName'],
                        'code' => $data['programCode'],
                        'education_level' => 'university',
                        'total_semesters' =>
                            (int) $data['programSemesters'],
                        'description' =>
                            trim($data['programDescription'] ?? ''),
                        'status' => 'active',
                    ]);
                }
            );
        } catch (QueryException $e) {
            if (
                ($e->errorInfo[0] ?? null) === '23000'
                && (int) ($e->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'programCode' =>
                        'Esta clave ya fue registrada.',
                ]);
            }

            throw $e;
        }

        $this->selectedProgramId = (string) $program->id;
        $this->selectedPlanId = '';
        $this->step = 2;

        $this->reset([
            'programName',
            'programCode',
            'programDescription',
        ]);

        session()->flash(
            'success',
            'Carrera creada. Ahora configura su plan de estudios.'
        );
    }

    public function createPlan(): void
    {
        $institutionId = $this->institutionId();

        $program = $this->selectedProgram();

        if (!$program || $program->status !== 'active') {
            throw ValidationException::withMessages([
                'selectedProgramId' =>
                    'Selecciona una carrera activa.',
            ]);
        }

        $this->planName = trim($this->planName);
        $this->planCode = strtoupper(trim($this->planCode));

        $data = $this->validate([
            'planName' => [
                'required',
                'string',
                'min:4',
                'max:150',
            ],
            'planCode' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'planDescription' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            $plan = DB::transaction(
                function () use ($program, $data, $institutionId) {

                    // Serializar la creación de versiones
                    // de planes de esta carrera.
                    $lockedProgram = StudyProgram::query()
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active')
                        ->whereKey($program->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $codeExists = $lockedProgram->studyPlans()
                        ->where('code', $data['planCode'])
                        ->exists();

                    if ($codeExists) {
                        throw ValidationException::withMessages([
                            'planCode' =>
                                'Esta clave ya existe para la carrera.',
                        ]);
                    }

                    $nextVersion = (int) (
                        $lockedProgram->studyPlans()
                            ->max('version') ?? 0
                    ) + 1;

                    return $lockedProgram->studyPlans()->create([
                        'name' => $data['planName'],
                        'code' => $data['planCode'],
                        'version' => $nextVersion,
                        'description' =>
                            trim($data['planDescription'] ?? ''),
                        'status' => 'draft',
                    ]);
                }
            );
        } catch (QueryException $e) {
            if (
                ($e->errorInfo[0] ?? null) === '23000'
                && (int) ($e->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'planCode' =>
                        'Ya existe esta clave o versión del plan.',
                ]);
            }

            throw $e;
        }

        $this->selectedPlanId = (string) $plan->id;
        $this->selectedSemester = 1;
        $this->step = 3;

        $this->reset(['planName', 'planCode', 'planDescription']);

        session()->flash(
            'success',
            'Plan creado. La siguiente etapa será configurar sus semestres.'
        );
    }


    private function selectedCycle(): ?AcademicCycle
    {
        if (!ctype_digit($this->selectedCycleId)) {
            return null;
        }

        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->where('education_level', 'university')
            ->find((int) $this->selectedCycleId);
    }

    public function continueToCycle(): void
    {
        $this->institutionId();

        $plan = $this->selectedPlan();

        if (!$plan || $plan->status !== 'published') {
            throw ValidationException::withMessages([
                'selectedPlanId' =>
                    'Primero debes publicar el plan de estudios.',
            ]);
        }

        $this->step = 4;
        $this->resetValidation();
    }

    public function backToSemesters(): void
    {
        $this->institutionId();

        abort_unless($this->selectedPlan(), 404);

        $this->step = 3;
        $this->resetValidation();
    }

    public function updatedSelectedCycleId(): void
    {
        $this->reset([
            'periodName',
            'periodPosition',
            'periodStartsAt',
            'periodEndsAt',
            'periodCaptureStartsAt',
            'periodCaptureEndsAt',
        ]);

        $this->resetValidation();
    }


    public function createCycle(): void
    {
        $institutionId = $this->institutionId();

        abort_unless($this->step === 4, 403);

        $plan = $this->selectedPlan();

        abort_unless($plan && $plan->status === 'published', 403);

        $this->cycleName = trim($this->cycleName);
        $this->cycleCode = strtoupper(trim($this->cycleCode));

        $data = $this->validate([
            'cycleName' => ['required', 'string', 'min:4', 'max:150'],
            'cycleCode' => [
                'required',
                'string',
                'max:80',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'cycleStartsAt' => ['required', 'date_format:Y-m-d'],
            'cycleEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after:cycleStartsAt',
            ],
        ]);

        $template = AcademicTemplate::query()
            ->where('code', 'UNIVERSITY_DEFAULT')
            ->where('is_active', true)
            ->firstOrFail();

        $configuration = $template->configuration;

        $periodsCount = (int) (
            $configuration['periods_count'] ?? 0
        );

        if ($periodsCount < 1 || $periodsCount > 6) {
            throw ValidationException::withMessages([
                'cycleName' =>
                    'La plantilla universitaria tiene una configuración inválida.',
            ]);
        }

        try {
            $cycle = DB::transaction(function () use ($institutionId, $template, $configuration, $data) {
                $exists = AcademicCycle::query()
                    ->where('institution_id', $institutionId)
                    ->where('code', $data['cycleCode'])
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'cycleCode' =>
                            'Ya existe un ciclo con esa clave.',
                    ]);
                }

                return AcademicCycle::create([
                    'institution_id' => $institutionId,
                    'academic_template_id' => $template->id,
                    'name' => $data['cycleName'],
                    'code' => $data['cycleCode'],
                    'education_level' => 'university',
                    'starts_at' => $data['cycleStartsAt'],
                    'ends_at' => $data['cycleEndsAt'],
                    'status' => 'draft',
                    'template_version' => $template->version,
                    'configuration' => $configuration,
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'cycleCode' =>
                        'La clave del ciclo ya está registrada.',
                ]);
            }

            throw $exception;
        }

        $this->selectedCycleId = (string) $cycle->id;

        $this->reset([
            'cycleName',
            'cycleCode',
            'cycleStartsAt',
            'cycleEndsAt',
        ]);

        session()->flash(
            'success',
            'Ciclo escolar creado. Ahora registra sus periodos.'
        );
    }


    public function addGradingPeriod(): void
    {
        $institutionId = $this->institutionId();

        abort_unless($this->step === 4, 403);

        $plan = $this->selectedPlan();
        abort_unless($plan && $plan->status === 'published', 403);

        $cycle = $this->selectedCycle();
        abort_unless($cycle, 404);

        $data = $this->validate([
            'periodName' => ['required', 'string', 'min:3', 'max:100'],
            'periodPosition' => ['required', 'integer', 'between:1,6'],
            'periodStartsAt' => ['required', 'date_format:Y-m-d'],
            'periodEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodStartsAt',
            ],
            'periodCaptureStartsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodStartsAt',
                'before_or_equal:periodEndsAt',
            ],
            'periodCaptureEndsAt' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:periodCaptureStartsAt',
                'before_or_equal:periodEndsAt',
            ],
        ]);

        DB::transaction(function () use ($institutionId, $cycle, $data) {
            $locked = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->whereKey($cycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($locked->status === 'draft', 403);

            $maximum = (int) (
                $locked->configuration['periods_count'] ?? 0
            );

            $position = (int) $data['periodPosition'];

            if (
                $maximum < 1 ||
                $maximum > 6 ||
                $position > $maximum ||
                $locked->gradingPeriods()->count() >= $maximum
            ) {
                throw ValidationException::withMessages([
                    'periodPosition' =>
                        'El ciclo ya alcanzó el máximo de periodos.',
                ]);
            }

            if (
                $data['periodStartsAt'] <
                $locked->starts_at->toDateString() ||
                $data['periodEndsAt'] >
                $locked->ends_at->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'periodStartsAt' =>
                        'El periodo debe quedar dentro del ciclo escolar.',
                ]);
            }

            if (
                $locked->gradingPeriods()
                    ->where('position', $position)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'periodPosition' =>
                        'Ese número de periodo ya está ocupado.',
                ]);
            }

            $overlap = $locked->gradingPeriods()
                ->where('starts_at', '<=', $data['periodEndsAt'])
                ->where('ends_at', '>=', $data['periodStartsAt'])
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'periodStartsAt' =>
                        'Las fechas se superponen con otro periodo.',
                ]);
            }

            $locked->gradingPeriods()->create([
                'name' => trim($data['periodName']),
                'position' => $position,
                'starts_at' => $data['periodStartsAt'],
                'ends_at' => $data['periodEndsAt'],
                'capture_starts_at' => $data['periodCaptureStartsAt'],
                'capture_ends_at' => $data['periodCaptureEndsAt'],
                'status' => 'draft',
            ]);
        });

        $this->reset([
            'periodName',
            'periodPosition',
            'periodStartsAt',
            'periodEndsAt',
            'periodCaptureStartsAt',
            'periodCaptureEndsAt',
        ]);

        session()->flash(
            'success',
            'Periodo de evaluación agregado correctamente.'
        );
    }


    public function continueToGroups(): void
    {
        $this->institutionId();

        $plan = $this->selectedPlan();
        $cycle = $this->selectedCycle();

        if (!$plan || $plan->status !== 'published') {
            throw ValidationException::withMessages([
                'selectedPlanId' => 'Primero publica el plan de estudios.',
            ]);
        }

        if (!$cycle || $cycle->status !== 'draft') {
            throw ValidationException::withMessages([
                'selectedCycleId' => 'Selecciona un ciclo en borrador.',
            ]);
        }

        $maximum = (int) (
            $cycle->configuration['periods_count'] ?? 0
        );

        $positions = $cycle->gradingPeriods()
            ->orderBy('position')
            ->pluck('position')
            ->map(fn($value) => (int) $value)
            ->all();

        if (
            $maximum < 1 ||
            $maximum > 6 ||
            $positions !== range(1, $maximum)
        ) {
            throw ValidationException::withMessages([
                'selectedCycleId' =>
                    'Registra todos los periodos del ciclo antes de continuar.',
            ]);
        }

        $this->step = 5;
        $this->resetValidation();
    }

    public function backToCycle(): void
    {
        $this->institutionId();

        abort_unless($this->selectedCycle(), 404);

        $this->step = 4;
        $this->resetValidation();
    }


    public function createGroup(): void
    {
        $institutionId = $this->institutionId();

        abort_unless($this->step === 5, 403);

        $this->groupCode = strtoupper(trim($this->groupCode));

        $data = $this->validate([
            'groupSemester' => [
                'required',
                'integer',
                'between:1,12',
            ],
            'groupCode' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'groupShift' => [
                'required',
                Rule::in(['morning', 'afternoon', 'mixed']),
            ],
        ]);

        try {
            DB::transaction(function () use ($institutionId, $data) {
                $program = $this->selectedProgram();
                $selectedPlan = $this->selectedPlan();
                $selectedCycle = $this->selectedCycle();

                abort_unless(
                    $program && $selectedPlan && $selectedCycle,
                    404
                );

                // Bloqueamos el ciclo antes de crear el grupo.
                $cycle = AcademicCycle::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->whereKey($selectedCycle->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($cycle->status !== 'draft') {
                    throw ValidationException::withMessages([
                        'selectedCycleId' =>
                            'El ciclo ya no permite registrar grupos.',
                    ]);
                }

                $maximum = (int) (
                    $cycle->configuration['periods_count'] ?? 0
                );

                $positions = $cycle->gradingPeriods()
                    ->orderBy('position')
                    ->pluck('position')
                    ->map(fn($value) => (int) $value)
                    ->all();

                if (
                    $maximum < 1 ||
                    $maximum > 6 ||
                    $positions !== range(1, $maximum)
                ) {
                    throw ValidationException::withMessages([
                        'selectedCycleId' =>
                            'El calendario del ciclo está incompleto.',
                    ]);
                }

                $program = StudyProgram::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->findOrFail($program->id);

                $semester = (int) $data['groupSemester'];

                if (
                    $semester < 1 ||
                    $semester > (int) $program->total_semesters
                ) {
                    throw ValidationException::withMessages([
                        'groupSemester' =>
                            'El semestre supera la duración de la carrera.',
                    ]);
                }

                $plan = StudyPlan::query()
                    ->where('study_program_id', $program->id)
                    ->where('status', 'published')
                    ->find($selectedPlan->id);

                if (!$plan) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'El plan publicado no está disponible.',
                    ]);
                }

                $hasSubjects = $plan->planSubjects()
                    ->where('semester', $semester)
                    ->whereHas(
                        'subject',
                        fn($query) =>
                            $query->where('institution_id', $institutionId)
                                ->where('education_level', 'university')
                                ->where('status', 'active')
                    )
                    ->exists();

                if (!$hasSubjects) {
                    throw ValidationException::withMessages([
                        'groupSemester' =>
                            'El plan no tiene materias activas para este semestre.',
                    ]);
                }

                $duplicate = SchoolGroup::query()
                    ->where('academic_cycle_id', $cycle->id)
                    ->where('study_program_id', $program->id)
                    ->where('semester', $semester)
                    ->where('code', $data['groupCode'])
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'groupCode' =>
                            'Ese grupo ya está registrado en el ciclo.',
                    ]);
                }

                SchoolGroup::create([
                    'academic_cycle_id' => $cycle->id,
                    'study_program_id' => $program->id,
                    'study_plan_id' => $plan->id,
                    'semester' => $semester,
                    'code' => $data['groupCode'],
                    'shift' => $data['groupShift'],
                    'status' => 'active',
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'groupCode' =>
                        'Ese grupo ya está registrado.',
                ]);
            }

            throw $exception;
        }

        $this->reset(['groupSemester', 'groupCode']);
        $this->groupShift = 'morning';

        session()->flash(
            'success',
            'Grupo creado y vinculado al plan de estudios.'
        );
    }


    public function render()
    {
        $institutionId = $this->institutionId();

        $programs = StudyProgram::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->orderBy('name')
            ->get();

        $selectedProgram = $this->selectedProgram();

        $plans = $selectedProgram
            ? $selectedProgram->studyPlans()
                ->withCount('planSubjects')
                ->orderByDesc('version')
                ->get()
            : collect();

        $selectedPlan = $this->selectedPlan();

        $configuredSemesters = $selectedPlan
            ? $selectedPlan->planSubjects()
                ->distinct()
                ->count('semester')
            : 0;


        $semesterSubjects = collect();
        $existingSubjects = collect();
        $missingSemesters = collect();

        if ($selectedPlan && $selectedProgram) {

            $total = (int) $selectedProgram->total_semesters;

            $semesterSubjects = $selectedPlan->planSubjects()
                ->with('subject')
                ->where('semester', $this->selectedSemester)
                ->orderBy('position')
                ->get();

            // Se muestran materias disponibles de la institución.
            // Las que ya pertenecen al plan quedan excluidas.
            $assignedIds = $selectedPlan->planSubjects()
                ->pluck('subject_id');

            if ($selectedPlan->status === 'draft') {
                $existingSubjects = Subject::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->where('status', 'active')
                    ->whereNotIn('id', $assignedIds)
                    ->orderBy('name')
                    ->get();
            }

            $configuredNumbers = $selectedPlan->planSubjects()
                ->distinct()
                ->pluck('semester')
                ->map(fn($number) => (int) $number);

            if ($total >= 1 && $total <= 12) {
                $missingSemesters = collect(range(1, $total))
                    ->diff($configuredNumbers->all())
                    ->values();
            }
        }

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->orderByDesc('starts_at')
            ->get();

        $selectedCycle = $this->selectedCycle();

        $gradingPeriods = $selectedCycle
            ? $selectedCycle->gradingPeriods()
                ->orderBy('position')
                ->get()
            : collect();

        $maximumPeriods = $selectedCycle
            ? (int) ($selectedCycle->configuration['periods_count'] ?? 0)
            : 0;

        $missingPeriodPositions = collect();

        if ($maximumPeriods >= 1 && $maximumPeriods <= 6) {
            $registeredPositions = $gradingPeriods
                ->pluck('position')
                ->map(fn($position) => (int) $position);

            $missingPeriodPositions = collect(range(1, $maximumPeriods))
                ->diff($registeredPositions->all())
                ->values();
        }

        $setupGroups = collect();
        if ($selectedProgram && $selectedCycle) {
            $setupGroups = SchoolGroup::query()
                ->where('academic_cycle_id', $selectedCycle->id)
                ->where('study_program_id', $selectedProgram->id)
                ->whereHas('academicCycle', function ($query) use ($institutionId) {
                    $query->where('institution_id', $institutionId);
                })
                ->with([
                    'studyPlan:id,name,code,version',
                ])
                ->orderBy('semester')
                ->orderBy('code')
                ->get();
        }


        $assignmentGroups = collect();
        $assignmentSubjects = collect();
        $teacherResults = collect();
        $selectedAssignmentTeacher = null;
        $selectedAssignmentGroup = null;

        if ($selectedProgram && $selectedPlan && $selectedCycle) {
            $assignmentGroups = SchoolGroup::query()
                ->where('academic_cycle_id', $selectedCycle->id)
                ->where('study_program_id', $selectedProgram->id)
                ->where('study_plan_id', $selectedPlan->id)
                ->whereHas(
                    'academicCycle',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->orderBy('semester')
                ->orderBy('code')
                ->get();
        }

        if (
            $this->assignmentGroupId !== '' &&
            ctype_digit($this->assignmentGroupId)
        ) {
            $selectedAssignmentGroup = $assignmentGroups->firstWhere(
                'id',
                (int) $this->assignmentGroupId
            );
        }

        if ($selectedAssignmentGroup && $selectedPlan) {
            $assignmentSubjects = $selectedPlan->planSubjects()
                ->with([
                    'subject',
                ])
                ->where('semester', $selectedAssignmentGroup->semester)
                ->orderBy('position')
                ->get();

            $assignments = TeacherAssignment::query()
                ->where('school_group_id', $selectedAssignmentGroup->id)
                ->with(['teacher.user'])
                ->get()
                ->keyBy('subject_id');

            $assignmentSubjects->each(function ($item) use ($assignments) {
                $item->setRelation(
                    'currentTeacherAssignment',
                    $assignments->get($item->subject_id)
                );
            });
        }

        if (
            $selectedAssignmentGroup &&
            $this->assignmentSubjectId !== '' &&
            ctype_digit($this->assignmentSubjectId) &&
            $assignmentSubjects->contains(
                'subject_id',
                (int) $this->assignmentSubjectId
            )
        ) {
            $term = trim($this->teacherSearch);

            if (mb_strlen($term) >= 2) {
                $teacherResults = Teacher::query()
                    ->where('institution_id', $institutionId)
                    ->where('status', 'active')
                    ->whereHas('user', function ($query) use ($term, $institutionId) {
                        $query
                            ->whereExists(function ($membership) use ($institutionId) {
                                $membership->selectRaw('1')
                                    ->from('institution_memberships')
                                    ->whereColumn(
                                        'institution_memberships.user_id',
                                        'users.id'
                                    )
                                    ->where(
                                        'institution_memberships.institution_id',
                                        $institutionId
                                    )
                                    ->where(
                                        'institution_memberships.status',
                                        'active'
                                    );
                            })
                            ->where(function ($search) use ($term) {
                                $search->where('name', 'like', "%{$term}%")
                                    ->orWhere('email', 'like', "%{$term}%");
                            });
                    })
                    ->orWhere(function ($query) use ($institutionId, $term) {
                        $query->where('institution_id', $institutionId)
                            ->where('status', 'active')
                            ->where('employee_code', 'like', "%{$term}%")
                            ->whereHas(
                                'user',
                                fn($userQuery) =>
                                    $userQuery->whereExists(
                                        function ($membership) use ($institutionId) {
                                            $membership->selectRaw('1')
                                                ->from('institution_memberships')
                                                ->whereColumn(
                                                    'institution_memberships.user_id',
                                                    'users.id'
                                                )
                                                ->where(
                                                    'institution_memberships.institution_id',
                                                    $institutionId
                                                )
                                                ->where(
                                                    'institution_memberships.status',
                                                    'active'
                                                );
                                        }
                                    )
                            );
                    })
                    ->with('user')
                    ->orderBy('employee_code')
                    ->limit(8)
                    ->get();
            }
        }

        if (
            $this->selectedTeacherId !== '' &&
            ctype_digit($this->selectedTeacherId)
        ) {
            $selectedAssignmentTeacher = Teacher::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->with('user')
                ->find((int) $this->selectedTeacherId);
        }

        return view(
            'livewire.academic.setup.academic-setup',
            compact(
                'programs',
                'selectedProgram',
                'plans',
                'selectedPlan',
                'configuredSemesters',
                'semesterSubjects',
                'existingSubjects',
                'missingSemesters',
                'cycles',
                'selectedCycle',
                'gradingPeriods',
                'maximumPeriods',
                'missingPeriodPositions',
                'setupGroups',
                'assignmentGroups',
                'assignmentSubjects',
                'teacherResults',
                'selectedAssignmentTeacher',
                'selectedAssignmentGroup',
            )
        )->layout('layouts.academic', [
                    'title' => 'Configuración académica',
                ]);
    }


    public function continueToSemesters(): void
    {
        $this->institutionId();

        $plan = $this->selectedPlan();

        if (!$plan) {
            throw ValidationException::withMessages([
                'selectedPlanId' =>
                    'Selecciona un plan de estudios válido.',
            ]);
        }

        $this->selectedSemester = 1;
        $this->step = 3;
        $this->resetValidation();
    }

    public function backToPlans(): void
    {
        $this->institutionId();

        $this->step = 2;
        $this->resetValidation();
    }

    public function selectSemester(int $semester): void
    {
        $this->institutionId();

        $plan = $this->selectedPlan();

        abort_unless($plan, 404);

        $total = (int) $plan->studyProgram->total_semesters;

        abort_unless(
            $semester >= 1 && $semester <= $total,
            422
        );

        $this->selectedSemester = $semester;

        $this->reset([
            'subjectName',
            'subjectCode',
            'subjectDescription',
            'existingSubjectId',
        ]);

        $this->resetValidation();
    }

    public function nextSemester(): void
    {
        $this->institutionId();

        $plan = $this->selectedPlan();

        abort_unless($plan, 404);

        $total = (int) $plan->studyProgram->total_semesters;

        if ($this->selectedSemester < $total) {
            $this->selectSemester(
                $this->selectedSemester + 1
            );
        }
    }


    public function createSubjectInSemester(): void
    {
        $institutionId = $this->institutionId();

        $this->subjectName = trim($this->subjectName);
        $this->subjectCode = strtoupper(
            trim($this->subjectCode)
        );

        $data = $this->validate([
            'subjectName' => [
                'required',
                'string',
                'min:3',
                'max:180',
            ],
            'subjectCode' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('subjects', 'code')
                    ->where('institution_id', $institutionId),
            ],
            'subjectDescription' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            DB::transaction(function () use ($institutionId, $data) {
                $plan = $this->selectedPlan();

                if (!$plan) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' => 'Plan no disponible.',
                    ]);
                }

                $lockedPlan = StudyPlan::query()
                    ->whereKey($plan->id)
                    ->whereHas(
                        'studyProgram',
                        fn($query) =>
                            $query->where('institution_id', $institutionId)
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPlan->status !== 'draft') {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'No se puede modificar un plan publicado.',
                    ]);
                }

                $program = $lockedPlan->studyProgram;

                if (
                    $program->status !== 'active' ||
                    $program->education_level !== 'university'
                ) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'La carrera no está disponible.',
                    ]);
                }

                if (
                    $this->selectedSemester < 1 ||
                    $this->selectedSemester >
                    (int) $program->total_semesters
                ) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'El semestre seleccionado es inválido.',
                    ]);
                }

                // 1. Crear en el catálogo institucional.
                $subject = Subject::create([
                    'institution_id' => $institutionId,
                    'code' => $data['subjectCode'],
                    'name' => $data['subjectName'],
                    'description' =>
                        trim($data['subjectDescription'] ?? ''),
                    'education_level' => 'university',
                    'status' => 'active',
                ]);

                // 2. Asociar la materia a esta carrera.
                $program->subjects()
                    ->syncWithoutDetaching([$subject->id]);

                // 3. Registrar la materia en el semestre.
                $position = (int) $lockedPlan
                    ->planSubjects()
                    ->where('semester', $this->selectedSemester)
                    ->max('position') + 1;

                $lockedPlan->planSubjects()->create([
                    'subject_id' => $subject->id,
                    'semester' => $this->selectedSemester,
                    'position' => $position,
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'subjectCode' =>
                        'Ya existe una asignatura con esta clave.',
                ]);
            }

            throw $exception;
        }

        $this->reset([
            'subjectName',
            'subjectCode',
            'subjectDescription',
        ]);

        session()->flash(
            'success',
            'Materia creada y agregada al semestre.'
        );
    }


    public function addExistingSubject(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'existingSubjectId' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use ($institutionId, $data) {
            $plan = $this->selectedPlan();

            abort_unless($plan, 404);

            $lockedPlan = StudyPlan::query()
                ->whereKey($plan->id)
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedPlan->status === 'draft', 403);

            $program = $lockedPlan->studyProgram;

            abort_unless(
                $program->status === 'active' &&
                $program->education_level === 'university',
                403
            );

            abort_unless(
                $this->selectedSemester >= 1 &&
                $this->selectedSemester <= $program->total_semesters,
                422
            );

            $subject = Subject::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->where('status', 'active')
                ->find($data['existingSubjectId']);

            if (!$subject) {
                throw ValidationException::withMessages([
                    'existingSubjectId' => 'Materia no disponible.',
                ]);
            }

            $exists = $lockedPlan->planSubjects()
                ->where('subject_id', $subject->id)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'existingSubjectId' =>
                        'Esta asignatura ya está dentro del plan.',
                ]);
            }

            // Autorizar para esta carrera si aún no lo estaba.
            $program->subjects()
                ->syncWithoutDetaching([$subject->id]);

            $position = (int) $lockedPlan
                ->planSubjects()
                ->where('semester', $this->selectedSemester)
                ->max('position') + 1;

            $lockedPlan->planSubjects()->create([
                'subject_id' => $subject->id,
                'semester' => $this->selectedSemester,
                'position' => $position,
            ]);
        });

        $this->existingSubjectId = '';

        session()->flash(
            'success',
            'Materia existente agregada al semestre.'
        );
    }

    public function removeSemesterSubject(int $itemId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $itemId) {
            $plan = $this->selectedPlan();

            abort_unless($plan, 404);

            $lockedPlan = StudyPlan::query()
                ->whereKey($plan->id)
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedPlan->status === 'draft', 403);

            $lockedPlan->planSubjects()
                ->whereKey($itemId)
                ->where('semester', $this->selectedSemester)
                ->firstOrFail()
                ->delete();
        });

        session()->flash(
            'success',
            'La materia se retiró de este semestre.'
        );
    }


    public function publishSelectedPlan(): void
    {
        $institutionId = $this->institutionId();

        $plan = $this->selectedPlan();

        abort_unless($plan, 404);

        DB::transaction(function () use ($institutionId, $plan) {

            $lockedPlan = StudyPlan::query()
                ->whereKey($plan->id)
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                            ->where('status', 'active')
                )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPlan->status !== 'draft') {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'Este plan ya no permite publicación.',
                ]);
            }

            $program = $lockedPlan->studyProgram;

            $total = (int) $program->total_semesters;

            if ($total < 1 || $total > 12) {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'La duración de la carrera es inválida.',
                ]);
            }

            $items = $lockedPlan->planSubjects()
                ->with('subject')
                ->get();

            foreach ($items as $item) {
                if (
                    !$item->subject ||
                    (int) $item->subject->institution_id !== $institutionId ||
                    $item->subject->education_level !== 'university' ||
                    $item->subject->status !== 'active' ||
                    $item->semester < 1 ||
                    $item->semester > $total
                ) {
                    throw ValidationException::withMessages([
                        'selectedPlanId' =>
                            'El plan contiene materias o semestres inválidos.',
                    ]);
                }
            }

            $configured = $items
                ->pluck('semester')
                ->map(fn($value) => (int) $value)
                ->unique();

            $missing = collect(range(1, $total))
                ->reject(
                    fn($number) =>
                        $configured->contains($number)
                );

            if ($missing->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'selectedPlanId' =>
                        'Faltan materias en los semestres: '
                        . $missing->implode(', ') . '.',
                ]);
            }

            $lockedPlan->forceFill([
                'status' => 'published',
                'published_at' => now(),
            ])->save();
        });

        session()->flash(
            'success',
            'El plan de estudios se publicó correctamente.'
        );
    }


}
