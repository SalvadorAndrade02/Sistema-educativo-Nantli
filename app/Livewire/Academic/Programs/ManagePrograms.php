<?php

namespace App\Livewire\Academic\Programs;

use App\Models\InstitutionMembership;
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

    private function authorizedInstitutionId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $institutionId = (int) session('institution_id');

        abort_unless($institutionId > 0, 403);

        $membership = InstitutionMembership::query()
            ->where('user_id', $user->id)
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        abort_unless($membership, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless(
            $user->can('academic.configure'),
            403
        );

        return $institutionId;
    }

    public function save(): void
    {
        $institutionId = $this->authorizedInstitutionId();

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

        DB::transaction(function () use ($validated, $institutionId) {
            StudyProgram::create([
                'institution_id' => $institutionId,

                'name' => trim($validated['name']),
                'code' => $validated['code'],

                'education_level' => 'university',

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
            'academic.programs.index',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->authorizedInstitutionId();

        return view(
            'livewire.academic.programs.manage-programs',
            [
                'programs' => StudyProgram::query()
                    ->where('institution_id', $institutionId)
                    ->where('education_level', 'university')
                    ->orderBy('name')
                    ->paginate(10),
            ]
        )->layout('layouts.academic', [
                    'title' => 'Programas académicos',
                ]);
    }
}
