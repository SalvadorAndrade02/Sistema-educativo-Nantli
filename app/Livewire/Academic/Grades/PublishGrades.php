<?php

namespace App\Livewire\Academic\Grades;

use App\Models\AcademicCycle;
use App\Models\GradePublication;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class PublishGrades extends Component
{
    public int $cycleId;

    public string $confirmationPeriodId = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    private function cycle(): AcademicCycle
    {
        return AcademicCycle::query()
            ->where('institution_id', $this->institutionId())
            ->findOrFail($this->cycleId);
    }

    public function mount(int $cycle): void
    {
        $this->cycleId = $cycle;
        $this->cycle();
    }

    public function requestPublication(int $periodId): void
    {
        $cycle = $this->cycle();

        abort_unless($cycle->status === 'active', 403);

        $cycle->gradingPeriods()
            ->findOrFail($periodId);

        $this->confirmationPeriodId = (string) $periodId;
    }

    public function cancelPublication(): void
    {
        $this->institutionId();

        $this->confirmationPeriodId = '';
    }

    public function publish(int $periodId): void
    {
        $institutionId = $this->institutionId();

        abort_unless(
            $this->confirmationPeriodId === (string) $periodId,
            403
        );

        DB::transaction(function () use ($institutionId, $periodId) {
            $cycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->whereKey($this->cycleId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'publication' =>
                        'Solo se publican resultados de ciclos activos.',
                ]);
            }

            if (!$cycle->gradingPolicy()->exists()) {
                throw ValidationException::withMessages([
                    'publication' =>
                        'Configura primero la política de evaluación.',
                ]);
            }

            $period = $cycle->gradingPeriods()
                ->findOrFail($periodId);

            if (
                GradePublication::query()
                    ->where('grading_period_id', $period->id)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'publication' =>
                        'Este parcial ya está publicado.',
                ]);
            }

            GradePublication::create([
                'institution_id' => $institutionId,
                'grading_period_id' => $period->id,
                'published_by' => auth()->id(),
                'published_at' => now(),
            ]);
        });

        $this->confirmationPeriodId = '';

        session()->flash(
            'success',
            'Los resultados del parcial ya están disponibles para consulta familiar.'
        );
    }

    public function render()
    {
        $cycle = $this->cycle();

        $periods = $cycle->gradingPeriods()
            ->orderBy('position')
            ->get();


        $gradeCoverage = [];

        foreach ($periods as $period) {
            $expected = DB::table('teacher_assignments as ta')
                ->join(
                    'school_groups as sg',
                    'sg.id',
                    '=',
                    'ta.school_group_id'
                )
                ->join(
                    'student_enrollments as se',
                    function ($join) {
                        $join->on(
                            'se.school_group_id',
                            '=',
                            'sg.id'
                        )
                            ->on(
                                'se.academic_cycle_id',
                                '=',
                                'sg.academic_cycle_id'
                            );
                    }
                )
                ->where(
                    'sg.academic_cycle_id',
                    $cycle->id
                )
                ->where('se.status', 'active')
                ->count();

            $captured = DB::table('student_grades as grades')
                ->join(
                    'teacher_assignments as ta',
                    'ta.id',
                    '=',
                    'grades.teacher_assignment_id'
                )
                ->join(
                    'school_groups as sg',
                    'sg.id',
                    '=',
                    'ta.school_group_id'
                )
                ->join(
                    'student_enrollments as se',
                    'se.id',
                    '=',
                    'grades.student_enrollment_id'
                )
                ->where(
                    'sg.academic_cycle_id',
                    $cycle->id
                )
                ->where(
                    'se.academic_cycle_id',
                    $cycle->id
                )
                ->whereColumn(
                    'se.school_group_id',
                    'sg.id'
                )
                ->where('se.status', 'active')
                ->where(
                    'grades.grading_period_id',
                    $period->id
                )
                ->count();

            $gradeCoverage[$period->id] = [
                'expected' => $expected,
                'captured' => $captured,
                'missing' => max(0, $expected - $captured),
            ];
        }


        $publishedPeriodIds = GradePublication::query()
            ->where('institution_id', $cycle->institution_id)
            ->whereIn('grading_period_id', $periods->pluck('id'))
            ->pluck('grading_period_id')
            ->map(fn($id) => (int) $id)
            ->all();

        return view(
            'livewire.academic.grades.publish-grades',
            compact(
                'cycle',
                'periods',
                'publishedPeriodIds',
                'gradeCoverage',
            )
        )->layout('layouts.academic', [
                    'title' => 'Publicación de calificaciones',
                ]);
    }
}
