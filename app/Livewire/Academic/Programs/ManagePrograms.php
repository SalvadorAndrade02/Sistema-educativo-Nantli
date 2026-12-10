<?php

namespace App\Livewire\Academic\Programs;

use App\Models\Institution;
use App\Services\InstitutionAccessService;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ManagePrograms extends Component
{
    use WithPagination;
    public string $name = '';
    public string $code = '';
    public string $totalSemesters = '8';
    public string $description = '';

    public function mount(): void
    {
        $institutionId = $this->authorizedInstitutionId();

        $educationLevel = Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        $this->totalSemesters = $educationLevel === 'high_school'
            ? '6'
            : '8';
    }
    private function authorizedInstitutionId(): int
    {
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

        // La implementación actual de programas
        // todavía utiliza estructura universitaria.
        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            in_array(
                $institution->education_level,
                ['high_school', 'university'],
                true
            ),
            403,
            'Este módulo está disponible para preparatoria y universidad.'
        );

        return $institutionId;
    }


    public function save(): void
    {
        $institutionId = $this->authorizedInstitutionId();
        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        // Normalizamos la clave antes de validarla.
        $this->code = strtoupper(trim($this->code));

        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'min:4',
                'max:180',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('study_programs', 'code')
                    ->where('institution_id', $institutionId),
            ],

            'totalSemesters' => [
                'required',
                'integer',
                'between:1,12',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'code.regex' =>
                'La clave solo admite letras, números, guiones y guiones bajos.',
            'code.unique' =>
                'Ya existe un programa con esta clave en la institución.',
        ]);

        DB::transaction(function () use ($validated, $institutionId, $educationLevel) {
            StudyProgram::create([
                'institution_id' => $institutionId,

                'name' => trim($validated['name']),
                'code' => $validated['code'],

                'education_level' => $educationLevel,

                'total_semesters' =>
                    (int) $validated['totalSemesters'],

                'description' =>
                    trim($validated['description'] ?? ''),

                'status' => 'active',
            ]);
        });

        session()->flash(
            'success',
            'El programa académico se registró correctamente.'
        );

        $this->redirectRoute(
            'institution.academic.programs.index',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->authorizedInstitutionId();
        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        return view(
            'livewire.academic.programs.manage-programs',
            [
                'programs' => StudyProgram::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', $educationLevel)
                    ->orderBy('name')
                    ->paginate(10),
                    'educationLevel' => $educationLevel,
            ]

        )->layout('institution.layouts.app', [
                    'title' => 'Programas académicos',
                ]);

    }
}
