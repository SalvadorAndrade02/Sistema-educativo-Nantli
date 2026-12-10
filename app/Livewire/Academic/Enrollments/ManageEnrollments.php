<?php

namespace App\Livewire\Academic\Enrollments;

use App\Models\AcademicCycle;
use App\Models\SchoolGroup;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Services\InstitutionAccessService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Builder;

class ManageEnrollments extends Component
{
    use WithPagination;

    public string $selectedCycleId = '';
    public string $selectedGroupId = '';
    public string $studentSearch = '';
    public string $selectedStudentId = '';
    public string $listSearch = '';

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
            array_key_exists(
                $institution->education_level,
                config('education_levels', [])
            ),
            403,
            'El nivel educativo de esta institución no está configurado.'
        );

        return $institutionId;
    }

    public function updatedSelectedCycleId(): void
    {
        $this->selectedGroupId = '';
        $this->selectedStudentId = '';
        $this->studentSearch = '';
        $this->resetPage();
        $this->resetValidation();
        $this->resetPage('availablePage');
    }

    public function updatedSelectedGroupId(): void
    {
        $this->selectedStudentId = '';
        $this->studentSearch = '';

        $this->resetPage('availablePage');
        $this->resetPage();

        $this->resetValidation();
    }

    public function updatedStudentSearch(): void
    {
        $this->selectedStudentId = '';

        $this->resetPage('availablePage');
    }

    public function updatedListSearch(): void
    {
        $this->resetPage();
    }

    private function selectedCycle(): ?AcademicCycle
    {
        if (!ctype_digit($this->selectedCycleId)) {
            return null;
        }

        $institutionId = $this->institutionId();

        $educationLevel = Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        return AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', $educationLevel)
            ->whereIn('status', ['draft', 'active'])
            ->find((int) $this->selectedCycleId);
    }
    private function eligibleGroupsQuery(AcademicCycle $cycle): Builder
    {
        $level = (string) $cycle->education_level;

        $organization = config(
            "education_levels.{$level}.organization"
        );

        $query = SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->where('status', 'active');

        // Preescolar, primaria y secundaria.
        if ($organization === 'grade') {
            return $query
                ->whereIn(
                    'grade',
                    config("education_levels.{$level}.grades", [])
                )
                ->whereNull('study_program_id')
                ->whereNull('study_plan_id')
                ->whereNull('semester');
        }

        // Preparatoria y universidad.
        if ($organization === 'semester') {
            return $query
                ->whereNotNull('semester')
                ->whereHas(
                    'studyProgram',
                    fn(Builder $program) => $program
                        ->where('institution_id', $cycle->institution_id)
                        ->where('education_level', $level)
                        ->where('status', 'active')
                )
                ->whereHas(
                    'studyPlan',
                    fn(Builder $plan) => $plan
                        ->where('status', 'published')
                        ->whereColumn(
                            'study_plans.study_program_id',
                            'school_groups.study_program_id'
                        )
                );
        }

        // No aceptar organizaciones académicas desconocidas.
        return $query->whereRaw('1 = 0');
    }


    private function selectedGroup(): ?SchoolGroup
    {
        $cycle = $this->selectedCycle();

        if (
            !$cycle ||
            !ctype_digit($this->selectedGroupId)
        ) {
            return null;
        }

        return $this->eligibleGroupsQuery($cycle)
            ->with(['studyProgram', 'studyPlan'])
            ->find((int) $this->selectedGroupId);
    }


    public function selectStudent(int $studentId): void
    {
        $institutionId = $this->institutionId();

        $student = Student::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->with('user')
            ->findOrFail($studentId);

        $cycle = $this->selectedCycle();
        $group = $this->selectedGroup();

        abort_unless($cycle && $group, 403);

        $alreadyEnrolled = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->where('academic_cycle_id', $cycle->id)
            ->exists();

        if ($alreadyEnrolled) {
            throw ValidationException::withMessages([
                'selectedStudentId' =>
                    'Este estudiante ya está inscrito en el ciclo seleccionado.',
            ]);
        }

        $this->selectedStudentId = (string) $student->id;
        $this->resetValidation();
    }

    public function enrollStudent(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'selectedCycleId' => ['required', 'integer'],
            'selectedGroupId' => ['required', 'integer'],
            'selectedStudentId' => ['required', 'integer'],
        ]);
        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        try {
            DB::transaction(function () use ($institutionId, $data, $educationLevel) {
                $cycle = AcademicCycle::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', $educationLevel)
                    ->whereKey((int) $data['selectedCycleId'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Permitimos inscripciones de preparación,
                // pero no para ciclos cerrados.
                if (
                    !in_array(
                        $cycle->status,
                        ['draft', 'active'],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'selectedCycleId' =>
                            'Este ciclo no permite inscripciones.',
                    ]);
                }

                $group = $this->eligibleGroupsQuery($cycle)
                    ->whereKey((int) $data['selectedGroupId'])
                    ->firstOrFail();

                $student = Student::query()
                    ->where('institution_id', $institutionId)
                    ->where('status', 'active')
                    ->whereKey((int) $data['selectedStudentId'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $alreadyEnrolled = StudentEnrollment::query()
                    ->where('student_id', $student->id)
                    ->where('academic_cycle_id', $cycle->id)
                    ->exists();

                if ($alreadyEnrolled) {
                    throw ValidationException::withMessages([
                        'selectedStudentId' =>
                            'Este estudiante ya tiene una inscripción '
                            . 'en el ciclo seleccionado.',
                    ]);
                }

                StudentEnrollment::create([
                    'student_id' => $student->id,
                    'academic_cycle_id' => $cycle->id,
                    'school_group_id' => $group->id,
                    'status' => 'active',
                    'enrolled_at' => now(),
                    'enrolled_by' => auth()->id(),
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000' &&
                (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'selectedStudentId' =>
                        'El estudiante ya está inscrito en este ciclo.',
                ]);
            }

            throw $exception;
        }

        $this->selectedStudentId = '';
        $this->studentSearch = '';
        $this->resetPage('availablePage');

        $this->resetPage();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Estudiante inscrito correctamente.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $educationLevel = Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', $educationLevel)
            ->whereIn('status', ['draft', 'active'])
            ->orderByDesc('starts_at')
            ->get();

        $cycle = $this->selectedCycle();

        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        $isGradeOrganized = config(
            "education_levels.{$educationLevel}.organization"
        ) === 'grade';

        $groups = $cycle
            ? $this->eligibleGroupsQuery($cycle)
                ->with(['studyProgram', 'studyPlan'])
                ->orderBy(
                    $isGradeOrganized ? 'grade' : 'semester'
                )
                ->orderBy('code')
                ->get()
            : collect();


        $group = $this->selectedGroup();

        $studentResults = collect();
        $selectedStudent = null;

        if ($cycle && $group) {
            $term = trim($this->studentSearch);

            $studentResults = Student::query()
                ->where('students.institution_id', $institutionId)
                ->where('students.status', 'active')
                ->whereDoesntHave(
                    'enrollments',
                    fn($query) => $query->where(
                        'academic_cycle_id',
                        $cycle->id
                    )
                )
                ->when($term !== '', function ($query) use ($term) {
                    $like = "%{$term}%";

                    $query->where(function ($search) use ($like) {
                        $search
                            ->where('students.student_number', 'like', $like)
                            ->orWhereRaw(
                                "CONCAT_WS(' ', students.first_name, students.paternal_surname, students.maternal_surname) LIKE ?",
                                [$like]
                            )
                            ->orWhereHas('user', function ($user) use ($like) {
                                $user
                                    ->where('name', 'like', $like)
                                    ->orWhere('email', 'like', $like);
                            });
                    });
                })
                ->select('students.*')
                ->with('user')
                ->orderBy('students.first_name')
                ->orderBy('students.paternal_surname')
                ->orderBy('students.maternal_surname')
                ->orderBy('students.id')
                ->paginate(20, ['*'], 'availablePage');
        }

        if (ctype_digit($this->selectedStudentId)) {
            $selectedStudent = Student::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->with('user')
                ->find((int) $this->selectedStudentId);
        }

        $listTerm = trim($this->listSearch);

        $enrollments = StudentEnrollment::query()
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query->where('institution_id', $institutionId)
            )
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where('institution_id', $institutionId)
            )
            ->when(
                $cycle,
                fn($query) =>
                    $query->where('academic_cycle_id', $cycle->id)
            )
            ->when(
                $group,
                fn($query) =>
                    $query->where('school_group_id', $group->id)
            )
            ->when($listTerm !== '', function ($query) use ($listTerm) {
                $like = "%{$listTerm}%";

                $query->whereHas('student', function ($students) use ($like) {
                    $students->where(function ($search) use ($like) {
                        $search
                            ->where('students.student_number', 'like', $like)
                            ->orWhereRaw(
                                "CONCAT_WS(' ', students.first_name, students.paternal_surname, students.maternal_surname) LIKE ?",
                                [$like]
                            )
                            ->orWhereHas('user', function ($users) use ($like) {
                                $users
                                    ->where('name', 'like', $like)
                                    ->orWhere('email', 'like', $like);
                            });
                    });
                });
            })
            ->with([
                'student.user',
                'schoolGroup.studyProgram',
                'academicCycle',
            ])
            ->orderByDesc('enrolled_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view(
            'livewire.academic.enrollments.manage-enrollments',
            compact(
                'cycles',
                'cycle',
                'groups',
                'group',
                'studentResults',
                'selectedStudent',
                'enrollments',
                'isGradeOrganized'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Inscripciones',
                ]);
    }


    public function mount(): void
    {
        $cycleId = request()->query('cycle');

        if (
            !is_string($cycleId) ||
            !ctype_digit($cycleId)
        ) {
            return;
        }

        $institutionId = $this->institutionId();

        $exists = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where(
                'education_level',
                Institution::query()
                    ->whereKey($institutionId)
                    ->value('education_level')
            )
            ->whereIn('status', ['draft', 'active'])
            ->whereKey((int) $cycleId)
            ->exists();

        if (!$exists) {
            return;
        }

        $this->selectedCycleId = $cycleId;

        // Limpiar selecciones dependientes.
        $this->updatedSelectedCycleId();
    }

}
