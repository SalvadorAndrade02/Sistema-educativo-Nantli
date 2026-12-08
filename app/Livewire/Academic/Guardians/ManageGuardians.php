<?php

namespace App\Livewire\Academic\Guardians;

use App\Models\Institution;
use App\Models\StudentGuardian;
use App\Services\GuardianDirectoryService;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageGuardians extends Component
{
    use WithPagination;

    public string $search = '';

    private function institutionId(): int
    {
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        // Por ahora seguimos el alcance del módulo
        // académico universitario ya implementado.
        abort_unless(
            $institution->education_level === 'university',
            403
        );

        return $institutionId;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $guardians = app(
            GuardianDirectoryService::class
        )->paginate(
                $institutionId,
                $this->search,
                15
            );

        $guardianIds = $guardians
            ->getCollection()
            ->pluck('user_id')
            ->map(fn($id) => (int) $id)
            ->all();

        // Cargar las relaciones de los familiares
        // que aparecen en la página actual.
        $linksByGuardian = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->whereIn('guardian_user_id', $guardianIds)
            ->whereIn('status', ['pending', 'active'])
            ->with([
                'student' => function ($query) use ($institutionId) {
                    $query->where(
                        'institution_id',
                        $institutionId
                    )->with('user');
                },
            ])
            ->orderBy('student_id')
            ->get()
            ->groupBy('guardian_user_id');

        return view(
            'livewire.academic.guardians.manage-guardians',
            compact('guardians', 'linksByGuardian')
        )->layout('institution.layouts.app', [
                    'title' => 'Padres y tutores',
                ]);
    }
}
