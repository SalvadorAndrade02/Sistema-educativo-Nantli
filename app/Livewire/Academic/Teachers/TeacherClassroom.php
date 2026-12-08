<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\GradingPeriod;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use App\Services\StudentGradeService;
use App\Services\TeacherAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use App\Services\GradePeriodLockService;

class TeacherClassroom extends Component
{

    public int $assignmentId;
    public string $tab = 'students';
    public string $search = '';
    public string $selectedPeriodId = '';
    public string $gradeFilter = 'all';

    // Clave: ID de inscripción.
    // Valor: calificación escrita o previamente guardada.
    public array $gradeInputs = [];
    public array $savedGradeInputs = [];
    public bool $hasUnsavedGrades = false;

    public function updatedGradeFilter(): void
    {
        if (
            !in_array(
                $this->gradeFilter,
                ['all', 'graded', 'pending'],
                true
            )
        ) {
            $this->gradeFilter = 'all';
        }
    }

    private function authorizedAssignment(): TeacherAssignment
    {
        $teacher = app(TeacherAccessService::class)
            ->currentTeacher();

        return TeacherAssignment::query()
            ->whereKey($this->assignmentId)
            ->where('teacher_id', $teacher->id)
            ->whereHas(
                'subject',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $teacher->institution_id
                    )
            )
            ->whereHas(
                'schoolGroup',
                fn($query) =>
                    $query->where('status', 'active')
                        ->whereHas(
                            'academicCycle',
                            fn($cycle) =>
                                $cycle->where(
                                    'institution_id',
                                    $teacher->institution_id
                                )->whereIn('status', ['draft', 'active'])
                        )
                        ->whereHas(
                            'studyProgram',
                            fn($program) =>
                                $program->where(
                                    'institution_id',
                                    $teacher->institution_id
                                )
                        )
            )
            ->with([
                'subject',
                'schoolGroup.academicCycle.gradingPolicy',
                'schoolGroup.studyProgram',
            ])
            ->firstOrFail();
    }

    public function mount(int $assignment): void
    {
        $this->assignmentId = $assignment;

        $this->authorizedAssignment();

        if (request()->query('tab') === 'grades') {
            $this->tab = 'grades';
        }
    }

    public function switchTab(string $tab): void
    {
        $this->authorizedAssignment();
        if ($this->hasUnsavedGrades) {
            throw ValidationException::withMessages([
                'gradeInputs' =>
                    'Primero guarda o descarta las calificaciones pendientes.',
            ]);
        }

        abort_unless(in_array(
            $tab,
            ['students', 'grades'],
            true
        ), 404);

        if ($this->tab !== $tab) {
            $this->tab = $tab;
            $this->search = '';
            $this->resetValidation();
        }
    }

    public function updatedSearch(): void
    {
        // Livewire actualiza automáticamente la consulta
        // mediante la propiedad search.
    }

    public function updatedSelectedPeriodId(): void
    {
        $this->authorizedAssignment();
        $this->loadGradeInputs();
        $this->resetValidation();
        $this->gradeFilter = 'all';
    }

    public function discardGradeChanges(): void
    {
        $this->authorizedAssignment();
        $this->loadGradeInputs();
        $this->resetValidation();
        $this->dispatch('teacher-grades-synced');
    }

    private function loadGradeInputs(): void
    {
        $assignment = $this->authorizedAssignment();
        $cycle = $assignment->schoolGroup->academicCycle;

        $this->gradeInputs = [];
        $this->savedGradeInputs = [];
        $this->hasUnsavedGrades = false;

        if (
            !ctype_digit($this->selectedPeriodId) ||
            !GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereKey((int) $this->selectedPeriodId)
                ->exists()
        ) {
            $this->selectedPeriodId = '';
            return;
        }

        // Solo se cargan calificaciones de esta materia.
        $grades = StudentGrade::query()
            ->where('teacher_assignment_id', $assignment->id)
            ->where('grading_period_id', (int) $this->selectedPeriodId)
            ->whereHas(
                'enrollment',
                fn($query) =>
                    $query->where(
                        'school_group_id',
                        $assignment->school_group_id
                    )->where(
                            'academic_cycle_id',
                            $cycle->id
                        )
            )
            ->get(['student_enrollment_id', 'grade']);

        foreach ($grades as $grade) {
            $this->gradeInputs[
                (string) $grade->student_enrollment_id
            ] = number_format(
                (float) $grade->grade,
                (int) $cycle->gradingPolicy->decimal_places,
                '.',
                ''
            );
        }
        $this->savedGradeInputs = $this->gradeInputs;
        $this->hasUnsavedGrades = false;
    }

    public function updatedGradeInputs(): void
    {
        $ids = array_unique(array_merge(
            array_keys($this->savedGradeInputs),
            array_keys($this->gradeInputs)
        ));

        $this->hasUnsavedGrades = false;

        foreach ($ids as $id) {
            $current = trim((string) (
                $this->gradeInputs[$id] ?? ''
            ));

            $saved = trim((string) (
                $this->savedGradeInputs[$id] ?? ''
            ));

            if ($current !== $saved) {
                $this->hasUnsavedGrades = true;
                break;
            }
        }
    }

    public function saveGrades(): void
    {
        $assignment = $this->authorizedAssignment();
        $cycle = $assignment->schoolGroup->academicCycle;

        if ($cycle->status !== 'active') {
            throw ValidationException::withMessages([
                'gradeInputs' => 'El ciclo escolar no está activo.',
            ]);
        }

        if (!$cycle->gradingPolicy) {
            throw ValidationException::withMessages([
                'gradeInputs' => 'No existen reglas de evaluación.',
            ]);
        }

        if (
            !ctype_digit($this->selectedPeriodId) ||
            !GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereKey((int) $this->selectedPeriodId)
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'selectedPeriodId' => 'Selecciona un periodo válido.',
            ]);
        }

        if (!is_array($this->gradeInputs)) {
            throw ValidationException::withMessages([
                'gradeInputs' => 'Formato de notas no válido.',
            ]);
        }


        // Verificación anticipada para mostrar un mensaje claro.
        // La protección definitiva continúa en StudentGradeService.
        if (
            app(GradePeriodLockService::class)->isPublished(
                (int) $cycle->institution_id,
                (int) $this->selectedPeriodId
            )
        ) {
            throw ValidationException::withMessages([
                'gradeInputs' =>
                    'Este parcial ya fue publicado. '
                    . 'No se pueden modificar sus calificaciones.',
            ]);
        }


        $processed = app(StudentGradeService::class)
            ->saveBatch(
                $assignment->id,
                (int) $this->selectedPeriodId,
                $this->gradeInputs
            );

        // Volver a consultar las notas efectivamente guardadas.
        $this->loadGradeInputs();
        $this->resetValidation();
        $this->dispatch('teacher-grades-synced');

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: "Se procesaron {$processed} calificaciones correctamente."
        );
    }

    public function render()
    {
        $assignment = $this->authorizedAssignment();

        $group = $assignment->schoolGroup;
        $cycle = $group->academicCycle;
        $policy = $cycle->gradingPolicy;

        $periods = $cycle->gradingPeriods()
            ->orderBy('id')
            ->get();

        $period = $periods->firstWhere(
            'id',
            (int) $this->selectedPeriodId
        );


        $isPeriodPublished = $period !== null
            && app(GradePeriodLockService::class)->isPublished(
                (int) $cycle->institution_id,
                (int) $period->id
            );

        $canCaptureGrades = $period !== null
            && $cycle->status === 'active'
            && $policy !== null
            && !$isPeriodPublished;


        $term = trim($this->search);

        $baseQuery = StudentEnrollment::query()
            ->where('student_enrollments.school_group_id', $group->id)
            ->where('student_enrollments.academic_cycle_id', $cycle->id)
            ->where('student_enrollments.status', 'active')
            ->whereHas('student', function ($query) use ($cycle, $term) {
                $query->where(
                    'institution_id',
                    $cycle->institution_id
                )->where('status', 'active');

                if ($term !== '') {
                    $query->where(function ($search) use ($term) {
                        $like = "%{$term}%";

                        $search
                            ->where(
                                'students.student_number',
                                'like',
                                $like
                            )
                            ->orWhereRaw(
                                "CONCAT_WS(' ',
                    students.first_name,
                    students.paternal_surname,
                    students.maternal_surname
                ) LIKE ?",
                                [$like]
                            )
                            ->orWhereHas('user', function ($user) use ($like) {
                                $user
                                    ->where('name', 'like', $like)
                                    ->orWhere('email', 'like', $like);
                            });
                    });
                }
            });

        $totalStudents = (clone $baseQuery)
            ->whereHas('student')
            ->count();

        // Calificaciones registradas en el periodo seleccionado.
        // Se consideran únicamente las inscripciones activas
        // que cumplen los filtros de la consulta actual.
        $gradedStudents = 0;

        if ($period) {
            $gradedStudents = StudentGrade::query()
                ->where('teacher_assignment_id', $assignment->id)
                ->where('grading_period_id', $period->id)
                ->whereIn(
                    'student_enrollment_id',
                    (clone $baseQuery)->select('id')
                )
                ->distinct()
                ->count('student_enrollment_id');
        }

        $pendingStudents = max(
            0,
            $totalStudents - $gradedStudents
        );

        $gradingProgress = $totalStudents > 0
            ? round(($gradedStudents / $totalStudents) * 100)
            : 0;

        // Aplicar el filtro únicamente en calificaciones,
        // cuando existe un periodo seleccionado.
        if ($this->tab === 'grades' && $period) {

            $gradedEnrollmentIds = StudentGrade::query()
                ->select('student_enrollment_id')
                ->where('teacher_assignment_id', $assignment->id)
                ->where('grading_period_id', $period->id);

            if ($this->gradeFilter === 'graded') {
                $baseQuery->whereIn(
                    'student_enrollments.id',
                    $gradedEnrollmentIds
                );
            }

            if ($this->gradeFilter === 'pending') {
                $baseQuery->whereNotIn(
                    'student_enrollments.id',
                    $gradedEnrollmentIds
                );
            }
        }

        $students = $baseQuery
            ->with('student')
            ->join(
                'students as s',
                'student_enrollments.student_id',
                '=',
                's.id'
            )
            ->select('student_enrollments.*')
            ->orderBy('s.first_name')
            ->orderBy('s.paternal_surname')
            ->orderBy('s.maternal_surname')
            ->orderBy('student_enrollments.id')
            ->get();


        return view(
            'livewire.academic.teachers.teacher-classroom',
            compact(
                'assignment',
                'group',
                'cycle',
                'policy',
                'periods',
                'period',
                'students',
                'totalStudents',
                'isPeriodPublished',
                'canCaptureGrades',
                'gradedStudents',
                'pendingStudents',
                'gradingProgress',
            )
        )->layout('layouts.teacher', [
                    'title' => 'Mi salón',
                ]);

    }
}
