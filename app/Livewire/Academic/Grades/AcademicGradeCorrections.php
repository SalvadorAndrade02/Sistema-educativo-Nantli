<?php

namespace App\Livewire\Academic\Grades;

use App\Models\AcademicCycle;
use App\Models\GradingPeriod;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;
use App\Services\AcademicGradeCorrectionService;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AcademicGradeCorrections extends Component
{
    public string $cycleId = '';
    public string $enrollmentId = '';
    public string $assignmentId = '';
    public string $periodId = '';
    public string $correctionGrade = '';
    public string $correctionReason = '';

    public function mount(): void
    {
        $institutionId = app(InstitutionAccessService::class)
            ->authorize('grades.correct');

        $cycle = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->orderByDesc('id')
            ->first();

        $this->cycleId = $cycle
            ? (string) $cycle->id
            : '';
    }
    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('grades.correct');
    }

    public function updatedCycleId(): void
    {
        $this->enrollmentId = '';
        $this->updatedEnrollmentId();
    }

    public function updatedEnrollmentId(): void
    {
        $this->enrollmentId = trim($this->enrollmentId);
        $this->assignmentId = '';
        $this->periodId = '';
        $this->clearCorrection();
    }

    public function selectEnrollment(string $id): void
    {
        $this->enrollmentId = ctype_digit($id) ? $id : '';
        $this->assignmentId = '';
        $this->periodId = '';
        $this->clearCorrection();
    }

    public function selectAssignment(string $id): void
    {
        $this->assignmentId = ctype_digit($id) ? $id : '';
        $this->periodId = '';
        $this->clearCorrection();
    }

    public function selectPeriod(string $id): void
    {
        $this->periodId = ctype_digit($id) ? $id : '';
        $this->clearCorrection();
    }

    private function clearCorrection(): void
    {
        $this->correctionGrade = '';
        $this->correctionReason = '';
        $this->resetValidation();
    }

    public function saveCorrection(): void
    {
        $this->institutionId();

        $this->validate([
            'enrollmentId' => ['required', 'integer', 'min:1'],
            'assignmentId' => ['required', 'integer', 'min:1'],
            'periodId' => ['required', 'integer', 'min:1'],
            'correctionGrade' => ['required', 'string'],
            'correctionReason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        app(AcademicGradeCorrectionService::class)
            ->correct(
                (int) $this->assignmentId,
                (int) $this->enrollmentId,
                (int) $this->periodId,
                $this->correctionGrade,
                $this->correctionReason
            );

        $this->clearCorrection();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La calificación fue registrada correctamente '
            . 'y quedó guardada en el historial de auditoría.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->orderByDesc('id')
            ->get(['id', 'name', 'code']);

        $cycle = null;
        $enrollment = null;

        if (ctype_digit($this->cycleId)) {
            $cycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->whereKey((int) $this->cycleId)
                ->where('status', 'active')
                ->first();
        }

        $enrollments = collect();
        $assignments = collect();
        $periods = collect();

        if ($cycle) {
            $enrollments = StudentEnrollment::query()
                ->where('academic_cycle_id', $cycle->id)
                ->where('status', 'active')
                ->whereHas(
                    'student',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active')
                )
                ->whereHas(
                    'schoolGroup.studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->with([
                    'student.user',
                    'schoolGroup',
                ])
                ->get()
                ->sortBy(
                    fn($item) => mb_strtolower(
                        $item->student->user->name
                    )
                );

            $periods = GradingPeriod::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereHas(
                    'academicCycle',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->whereIn(
                    'id',
                    \App\Models\GradePublication::query()
                        ->where('institution_id', $institutionId)
                        ->select('grading_period_id')
                )
                ->orderBy('position')
                ->get();
        }

        if ($cycle && ctype_digit($this->enrollmentId)) {
            $enrollment = StudentEnrollment::query()
                ->whereKey((int) $this->enrollmentId)
                ->where('academic_cycle_id', $cycle->id)
                ->where('status', 'active')
                ->whereHas(
                    'student',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active')
                )
                ->whereHas(
                    'schoolGroup.studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->with('schoolGroup')
                ->first();
        }

        if ($enrollment) {
            $assignments = TeacherAssignment::query()
                ->where('school_group_id', $enrollment->school_group_id)
                ->whereHas(
                    'schoolGroup',
                    fn($query) => $query
                        ->where('academic_cycle_id', $cycle->id)
                )
                ->whereHas(
                    'subject',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                )
                ->with('subject')
                ->orderBy('subject_id')
                ->get();
        }

        $currentGrade = null;

        if (
            $enrollment
            && ctype_digit($this->assignmentId)
            && ctype_digit($this->periodId)
            && $assignments->contains('id', (int) $this->assignmentId)
            && $periods->contains('id', (int) $this->periodId)
        ) {
            $currentGrade = StudentGrade::query()
                ->where(
                    'student_enrollment_id',
                    $enrollment->id
                )
                ->where(
                    'teacher_assignment_id',
                    (int) $this->assignmentId
                )
                ->where(
                    'grading_period_id',
                    (int) $this->periodId
                )
                ->first();
        }

        return view(
            'livewire.academic.grades.academic-grade-corrections',
            compact(
                'cycles',
                'enrollments',
                'assignments',
                'periods',
                'currentGrade',
                'enrollment',
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Corrección extraordinaria',
                ]);
    }
}