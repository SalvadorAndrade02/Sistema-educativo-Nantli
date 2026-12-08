<?php

namespace App\Livewire\Institution;

use App\Models\AcademicDocumentRequest;
use App\Services\InstitutionAccessService;
use Livewire\Component;
use Livewire\WithPagination;

class AcademicDocumentRequests extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = 'pending';

    public string $typeFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $institutionId = app(InstitutionAccessService::class)
            ->authorize('documents.review');

        $status = in_array(
            $this->statusFilter,
            ['pending', 'rejected', 'issued'],
            true
        ) ? $this->statusFilter : '';

        $type = in_array(
            $this->typeFilter,
            ['report_card', 'transcript'],
            true
        ) ? $this->typeFilter : '';

        $search = trim($this->search);

        // Evita que los caracteres comodín alteren
        // el significado de la búsqueda.
        $search = addcslashes($search, '%_\\');

        $baseQuery = AcademicDocumentRequest::query()
            ->where('institution_id', $institutionId);

        $counts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $requests = (clone $baseQuery)
            ->with([
                'student.user',
                'academicCycle',
                'studentEnrollment.schoolGroup',
                'requester',
                'reviewer',
                'document',
            ])
            ->when(
                $status !== '',
                fn($query) => $query
                    ->where('status', $status)
            )
            ->when(
                $type !== '',
                fn($query) => $query
                    ->where('type', $type)
            )
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query
                            ->whereHas(
                                'student',
                                fn($student) => $student
                                    ->where(
                                        'student_number',
                                        'like',
                                        "%{$search}%"
                                    )
                            )
                            ->orWhereHas(
                                'student.user',
                                fn($user) => $user
                                    ->where(
                                        'name',
                                        'like',
                                        "%{$search}%"
                                    )
                            );
                    });
                }
            )
            ->latest('id')
            ->paginate(10);

        return view(
            'livewire.institution.academic-document-requests',
            compact('requests', 'counts')
        )->layout('institution.layouts.app', [
                    'title' => 'Solicitudes académicas',
                ]);
    }
}