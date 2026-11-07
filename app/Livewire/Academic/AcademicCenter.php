<?php

namespace App\Livewire\Academic;

use App\Models\AcademicCycle;
use App\Models\SchoolGroup;
use App\Models\StudentEnrollment;
use App\Models\TeacherAssignment;
use App\Services\AcademicCycleActivationService;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use Livewire\Attributes\Url;

class AcademicCenter extends Component
{
    #[Url(as: 'cycle', except: '')]
    public string $selectedCycleId = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }


    public function mount(): void
    {
        $institutionId = $this->institutionId();

        // Si la URL contiene un ciclo válido de la institución,
        // respetamos esa selección.
        if (
            $this->selectedCycleId !== '' &&
            ctype_digit($this->selectedCycleId)
        ) {
            $exists = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->whereKey((int) $this->selectedCycleId)
                ->exists();

            if ($exists) {
                return;
            }
        }

        // Si no hay selección válida, utilizamos el último ciclo.
        $cycle = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->first();

        $this->selectedCycleId = $cycle
            ? (string) $cycle->id
            : '';
    }


    public function render()
    {
        $institutionId = $this->institutionId();

        $cycles = AcademicCycle::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->get();

        $cycle = null;

        if (
            $this->selectedCycleId !== '' &&
            ctype_digit($this->selectedCycleId)
        ) {
            $cycle = AcademicCycle::query()
                ->where('institution_id', $institutionId)
                ->where('education_level', 'university')
                ->with('gradingPolicy')
                ->find((int) $this->selectedCycleId);
        }

        $stats = [
            'groups' => 0,
            'periods' => 0,
            'teachers' => 0,
            'enrollments' => 0,
        ];

        $review = null;

        if ($cycle) {
            $groupIds = SchoolGroup::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereHas(
                    'studyProgram',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $institutionId
                        )
                )
                ->pluck('id');

            $stats['groups'] = $groupIds->count();

            $stats['periods'] = $cycle
                ->gradingPeriods()
                ->count();

            $stats['teachers'] = TeacherAssignment::query()
                ->whereIn('school_group_id', $groupIds)
                ->whereHas(
                    'teacher',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $institutionId
                        )
                )
                ->distinct()
                ->count('teacher_id');

            $stats['enrollments'] = StudentEnrollment::query()
                ->where('academic_cycle_id', $cycle->id)
                ->whereIn('school_group_id', $groupIds)
                ->where('status', 'active')
                ->whereHas(
                    'student',
                    fn($query) =>
                        $query->where(
                            'institution_id',
                            $institutionId
                        )
                )
                ->count();

            if ($cycle->status === 'draft') {
                $review = app(
                    AcademicCycleActivationService::class
                )->review($cycle);
            }
        }

        return view(
            'livewire.academic.academic-center',
            compact(
                'cycles',
                'cycle',
                'stats',
                'review'
            )
        )->layout('layouts.academic', [
                    'title' => 'Centro académico',
                ]);
    }
}
