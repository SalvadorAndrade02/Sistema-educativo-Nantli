<?php

namespace App\Livewire\Academic;

use App\Services\InstitutionAccessService;
use Livewire\Component;

class SchoolManagementCenter extends Component
{
    public function mount(): void
    {
        app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function render()
    {
        app(InstitutionAccessService::class)
            ->authorize('academic.configure');

        return view('livewire.academic.school-management-center')
            ->layout('institution.layouts.app', [
                'title' => 'Centro de Gestión Escolar',
            ]);
    }
}
