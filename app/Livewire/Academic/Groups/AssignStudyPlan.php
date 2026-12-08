<?php

namespace App\Livewire\Academic\Groups;

use App\Models\SchoolGroup;
use App\Models\StudyPlan;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use App\Models\Institution;

class AssignStudyPlan extends Component
{
    public string $groupId = '';
    public string $planId = '';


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
            403
        );

        return $institutionId;
    }


    public function updatedGroupId(): void
    {
        $this->planId = '';
    }

    public function assign(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'groupId' => ['required', 'integer', 'min:1'],
            'planId' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($institutionId, $data) {
            // Bloqueamos primero el ciclo para mantener
            // un orden consistente con otras operaciones.
            $group = SchoolGroup::query()
                ->whereKey($data['groupId'])
                ->whereHas(
                    'academicCycle',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                )
                ->whereHas(
                    'studyProgram',
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                )
                ->first();

            if (!$group) {
                throw ValidationException::withMessages([
                    'groupId' => 'Selecciona un grupo válido.',
                ]);
            }

            $cycle = $group->academicCycle()
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $cycle->institution_id !== $institutionId ||
                $cycle->status !== 'draft'
            ) {
                throw ValidationException::withMessages([
                    'groupId' =>
                        'El ciclo del grupo ya no permite cambios.',
                ]);
            }

            $group = SchoolGroup::query()
                ->whereKey($group->id)
                ->where('academic_cycle_id', $cycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            $plan = StudyPlan::query()
                ->whereKey($data['planId'])
                ->where('study_program_id', $group->study_program_id)
                ->where('status', 'published')
                ->first();

            if (!$plan) {
                throw ValidationException::withMessages([
                    'planId' =>
                        'Selecciona un plan publicado de la misma carrera.',
                ]);
            }

            // El plan tiene que contener materias del
            // semestre al que pertenece este grupo.
            $hasSubjects = $plan->planSubjects()
                ->where('semester', $group->semester)
                ->whereHas(
                    'subject',
                    fn($query) =>
                        $query
                            ->where('institution_id', $institutionId)
                            ->where('education_level', 'university')
                            ->where('status', 'active')
                )
                ->exists();

            if (!$hasSubjects) {
                throw ValidationException::withMessages([
                    'planId' =>
                        'El plan no tiene materias activas para este semestre.',
                ]);
            }

            if (
                $group->study_plan_id !== null &&
                (int) $group->study_plan_id !== (int) $plan->id
            ) {
                // De momento evitamos reemplazar silenciosamente
                // una asignación existente.
                throw ValidationException::withMessages([
                    'groupId' =>
                        'El grupo ya tiene un plan asignado. '
                        . 'La reasignación tendrá un flujo específico.',
                ]);
            }

            $group->update([
                'study_plan_id' => $plan->id,
            ]);
        });

        session()->flash(
            'success',
            'El plan de estudios se asignó correctamente.'
        );

        $this->redirectRoute(
            'institution.academic.groups.study-plans',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $groups = SchoolGroup::query()
            ->whereHas(
                'academicCycle',
                fn($query) =>
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
            )
            ->whereHas(
                'studyProgram',
                fn($query) =>
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
            )
            ->with([
                'academicCycle:id,name,code,status',
                'studyProgram:id,name,code',
                'studyPlan.planSubjects' => fn($query) =>
                    $query->with('subject')
                        ->orderBy('semester')
                        ->orderBy('position'),
            ])
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        $selectedGroup = $groups->firstWhere(
            'id',
            (int) $this->groupId
        );

        $availablePlans = collect();

        if ($selectedGroup) {
            $availablePlans = StudyPlan::query()
                ->where(
                    'study_program_id',
                    $selectedGroup->study_program_id
                )
                ->where('status', 'published')
                ->whereHas(
                    'planSubjects',
                    fn($query) =>
                        $query->where(
                            'semester',
                            $selectedGroup->semester
                        )
                )
                ->orderByDesc('version')
                ->get();
        }

        $assignments = $groups->filter(
            fn($group) => $group->study_plan_id !== null
        );

        return view(
            'livewire.academic.groups.assign-study-plan',
            compact(
                'groups',
                'selectedGroup',
                'availablePlans',
                'assignments'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Asignación de planes',
                ]);

    }
}
