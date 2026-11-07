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
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function updatedSelectedCycleId(): void
    {
        $this->selectedGroupId = '';
        $this->selectedStudentId = '';
        $this->studentSearch = '';
        $this->resetPage();
        $this->resetValidation();
    }

    public function updatedSelectedGroupId(): void
    {
        $this->resetPage();
        $this->resetValidation();
    }

    public function updatedStudentSearch(): void
    {
        $this->selectedStudentId = '';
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

        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->where('education_level', 'university')
            ->find((int) $this->selectedCycleId);
    }

    private function selectedGroup(): ?SchoolGroup
    {
        $cycle = $this->selectedCycle();

        if (!$cycle || !ctype_digit($this->selectedGroupId)) {
            return null;
        }

        return SchoolGroup::query()
            ->where('academic_cycle_id', $cycle->id)
            ->where('status', 'active')
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $this->institutionId()
                    )
            )
            ->whereHas(
                'studyPlan',
                fn($query) =>
                    $query->where('status', 'published')
            )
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

        $this->selectedStudentId = (string) $student->id;
        $this->studentSearch = $student->user->name;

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

        try {
            DB::transaction(function () use ($institutionId, $data) {
                $cycle = AcademicCycle::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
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

                $group = SchoolGroup::query()
                    ->whereKey((int) $data['selectedGroupId'])
                    ->where('academic_cycle_id', $cycle->id)
                    ->where('status', 'active')
                    ->whereHas(
                        'studyProgram',
                        fn($query) =>
                            $query->where(
                                'institution_id',
                                $institutionId
                            )
                    )
                    ->whereHas(
                        'studyPlan',
                        fn($query) =>
                            $query->where('status', 'published')
                    )
                    ->firstOrFail();

                if (
                    (int) $group->studyProgram->id !==
                    (int) $group->studyPlan->study_program_id
                ) {
                    throw ValidationException::withMessages([
                        'selectedGroupId' =>
                            'El grupo tiene un plan incompatible.',
                    ]);
                }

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

        $this->resetPage();

        session()->flash(
            'success',
            'Estudiante inscrito correctamente.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->whereIn('status', ['draft', 'active'])
            ->orderByDesc('starts_at')
            ->get();

        $cycle = $this->selectedCycle();

        $groups = $cycle
            ? SchoolGroup::query()
                ->where('academic_cycle_id', $cycle->id)
                ->where('status', 'active')
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $institutionId
                        )
                )
                ->whereHas(
                    'studyPlan',
                    fn($query) =>
                        $query->where('status', 'published')
                )
                ->with('studyProgram')
                ->orderBy('semester')
                ->orderBy('code')
                ->get()
            : collect();

        $group = $this->selectedGroup();

        $studentResults = collect();
        $selectedStudent = null;

        if (
            $cycle &&
            mb_strlen(trim($this->studentSearch)) >= 2
        ) {
            $term = trim($this->studentSearch);

            $studentResults = Student::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->whereDoesntHave(
                    'enrollments',
                    fn($query) =>
                        $query->where('academic_cycle_id', $cycle->id)
                )
                ->where(function ($query) use ($term) {
                    $query->where(
                        'student_number',
                        'like',
                        "%{$term}%"
                    )->orWhereHas(
                            'user',
                            fn($userQuery) =>
                                $userQuery
                                    ->where('name', 'like', "%{$term}%")
                                    ->orWhere('email', 'like', "%{$term}%")
                        );
                })
                ->with('user')
                ->orderBy('student_number')
                ->limit(8)
                ->get();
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
            ->when(
                $listTerm !== '',
                fn($query) =>
                    $query->whereHas(
                        'student',
                        fn($students) =>
                            $students
                                ->where(
                                    'student_number',
                                    'like',
                                    "%{$listTerm}%"
                                )
                                ->orWhereHas(
                                    'user',
                                    fn($users) =>
                                        $users->where(
                                            'name',
                                            'like',
                                            "%{$listTerm}%"
                                        )
                                )
                    )
            )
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
                'enrollments'
            )
        )->layout('layouts.academic', [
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
            ->where('education_level', 'university')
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
