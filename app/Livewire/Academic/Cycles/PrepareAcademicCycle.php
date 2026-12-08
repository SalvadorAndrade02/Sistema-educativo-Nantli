<?php

namespace App\Livewire\Academic\Cycles;

use App\Models\AcademicCycle;
use App\Models\SchoolGroup;
use App\Models\TeacherAssignment;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use App\Services\AcademicPeriodService;
use Illuminate\Validation\ValidationException;
use App\Models\StudyProgram;
use App\Models\StudyPlan;
use App\Services\AcademicGroupService;
use App\Models\Institution;

class PrepareAcademicCycle extends Component
{
    public int $cycleId;
    public bool $showPeriodForm = false;
    public string $periodName = '';
    public string $periodPosition = '';
    public string $periodStartsAt = '';
    public string $periodEndsAt = '';
    public string $periodCaptureStartsAt = '';
    public string $periodCaptureEndsAt = '';
    public bool $showGroupForm = false;
    public string $studyProgramId = '';
    public string $studyPlanId = '';
    public string $groupSemester = '';
    public string $groupCode = '';
    public string $groupShift = 'morning';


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
            'La preparación académica todavía no está habilitada para este nivel.'
        );

        return $institutionId;
    }


    private function authorizedCycle(): AcademicCycle
    {
        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->with('gradingPolicy')
            ->findOrFail($this->cycleId);
    }

    public function mount(int $cycle): void
    {
        $this->cycleId = $cycle;

        // También valida el acceso desde la URL.
        $this->authorizedCycle();
    }


    public function openPeriodForm(): void
    {
        $cycle = $this->authorizedCycle();

        abort_unless($cycle->status === 'draft', 403);

        if ($cycle->gradingPolicy()->exists()) {
            throw ValidationException::withMessages([
                'periodName' =>
                    'Este ciclo ya tiene reglas de evaluación configuradas.',
            ]);
        }

        $maximum = (int) data_get(
            $cycle->configuration,
            'periods_count',
            0
        );

        $registered = $cycle->gradingPeriods()
            ->pluck('position')
            ->map(fn($value) => (int) $value)
            ->all();

        $missing = $maximum >= 1 && $maximum <= 6
            ? array_values(array_diff(
                range(1, $maximum),
                $registered
            ))
            : [];

        if (empty($missing)) {
            throw ValidationException::withMessages([
                'periodPosition' =>
                    'No hay posiciones disponibles para nuevos parciales.',
            ]);
        }

        $this->resetPeriodForm();

        $this->periodPosition = (string) $missing[0];

        $this->periodName = match ((int) $missing[0]) {
            1 => 'Primer parcial',
            2 => 'Segundo parcial',
            3 => 'Tercer parcial',
            4 => 'Cuarto parcial',
            5 => 'Quinto parcial',
            6 => 'Sexto parcial',
        };

        $this->showPeriodForm = true;
    }

    public function cancelPeriodForm(): void
    {
        $this->authorizedCycle();

        $this->showPeriodForm = false;

        $this->resetPeriodForm();
    }

    private function resetPeriodForm(): void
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

    public function savePeriod(): void
    {
        $institutionId = $this->institutionId();

        $cycle = $this->authorizedCycle();

        abort_unless($cycle->status === 'draft', 403);

        app(AcademicPeriodService::class)->create(
            $institutionId,
            $cycle->id,
            [
                'periodName' => $this->periodName,
                'periodPosition' => $this->periodPosition,
                'periodStartsAt' => $this->periodStartsAt,
                'periodEndsAt' => $this->periodEndsAt,
                'periodCaptureStartsAt' =>
                    $this->periodCaptureStartsAt,
                'periodCaptureEndsAt' =>
                    $this->periodCaptureEndsAt,
            ]
        );

        $this->showPeriodForm = false;

        $this->resetPeriodForm();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Parcial registrado correctamente.'
        );
    }


    public function openGroupForm(): void
    {
        $cycle = $this->authorizedCycle();

        abort_unless($cycle->status === 'draft', 403);

        $maximum = (int) data_get(
            $cycle->configuration,
            'periods_count',
            0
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
            throw \Illuminate\Validation\ValidationException::withMessages([
                'groupCode' =>
                    'Primero configura todos los parciales del ciclo.',
            ]);
        }

        $this->resetGroupForm();

        $this->showGroupForm = true;
    }

    public function cancelGroupForm(): void
    {
        $this->authorizedCycle();

        $this->showGroupForm = false;

        $this->resetGroupForm();
    }

    private function resetGroupForm(): void
    {
        $this->reset([
            'studyProgramId',
            'studyPlanId',
            'groupSemester',
            'groupCode',
        ]);

        $this->groupShift = 'morning';

        $this->resetValidation();
    }

    public function updatedStudyProgramId(): void
    {
        $this->studyPlanId = '';
        $this->groupSemester = '';

        $this->resetValidation();
    }

    public function updatedStudyPlanId(): void
    {
        $this->groupSemester = '';

        $this->resetValidation();
    }

    public function saveGroup(): void
    {
        $institutionId = $this->institutionId();

        $cycle = $this->authorizedCycle();

        abort_unless($cycle->status === 'draft', 403);

        $this->groupCode = strtoupper(
            trim($this->groupCode)
        );

        app(AcademicGroupService::class)->create(
            $institutionId,
            $cycle->id,
            [
                'studyProgramId' => $this->studyProgramId,
                'studyPlanId' => $this->studyPlanId,
                'groupSemester' => $this->groupSemester,
                'groupCode' => $this->groupCode,
                'groupShift' => $this->groupShift,
            ]
        );

        $this->resetGroupForm();

        $this->showGroupForm = false;

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Grupo creado correctamente para este ciclo escolar.'
        );
    }


    public function render()
    {
        $cycle = $this->authorizedCycle();

        $institutionId = $cycle->institution_id;

        $programs = StudyProgram::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $selectedProgram = $programs->firstWhere(
            'id',
            (int) $this->studyProgramId
        );

        $plans = $selectedProgram
            ? StudyPlan::query()
                ->where('study_program_id', $selectedProgram->id)
                ->where('status', 'published')
                ->orderByDesc('version')
                ->get()
            : collect();

        $selectedPlan = $plans->firstWhere(
            'id',
            (int) $this->studyPlanId
        );

        $availableSemesters = collect();

        if ($selectedProgram && $selectedPlan) {
            $availableSemesters = $selectedPlan
                ->planSubjects()
                ->whereBetween('semester', [
                    1,
                    (int) $selectedProgram->total_semesters,
                ])
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query
                            ->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                            ->where('status', 'active')
                )
                ->distinct()
                ->orderBy('semester')
                ->pluck('semester');
        }

        $cycleGroups = SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query->where('institution_id', $institutionId)
            )
            ->with([
                'studyProgram:id,name',
                'studyPlan:id,name,code',
            ])
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        $requiredPeriods = (int) data_get(
            $cycle->configuration,
            'periods_count',
            0
        );

        $gradingPeriods = $cycle
            ->gradingPeriods()
            ->orderBy('position')
            ->get();

        $configuredPeriods = $gradingPeriods->count();

        $groupIds = SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $cycle->institution_id
                    )
            )
            ->pluck('id');

        $groupCount = $groupIds->count();

        $assignmentCount = TeacherAssignment::query()
            ->whereIn('school_group_id', $groupIds)
            ->whereHas(
                'teacher',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $cycle->institution_id
                    )
            )
            ->count();


        $registeredPositions = $gradingPeriods
            ->pluck('position')
            ->map(fn($position) => (int) $position)
            ->all();

        $periodsReady =
            $requiredPeriods >= 1 &&
            $requiredPeriods <= 6 &&
            $registeredPositions === range(1, $requiredPeriods);

        $missingPeriodPositions =
            $requiredPeriods >= 1 &&
            $requiredPeriods <= 6
            ? collect(range(1, $requiredPeriods))
                ->diff($registeredPositions)
                ->values()
            : collect();


        $groupsReady = $groupCount > 0;
        $teachersAssigned = $assignmentCount > 0;
        $policyConfigured = $cycle->gradingPolicy !== null;

        return view(
            'livewire.academic.cycles.prepare-academic-cycle',
            compact(
                'cycle',
                'requiredPeriods',
                'configuredPeriods',
                'groupCount',
                'assignmentCount',
                'periodsReady',
                'groupsReady',
                'teachersAssigned',
                'policyConfigured',
                'gradingPeriods',
                'missingPeriodPositions',
                'programs',
                'plans',
                'availableSemesters',
                'cycleGroups',
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Preparar ciclo escolar',
                ]);
    }
}
