<?php

namespace App\Livewire\Academic\Subjects;

use App\Models\InstitutionMembership;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class ManageSubjects extends Component
{
    use WithPagination;

    public string $code = '';
    public string $name = '';
    public string $description = '';

    public string $search = '';

    private function authorizedInstitutionId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $institutionId = (int) session('institution_id');

        abort_unless($institutionId > 0, 403);

        $membershipExists = InstitutionMembership::query()
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        abort_unless($membershipExists, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless(
            $user->can('academic.configure'),
            403
        );

        return $institutionId;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $institutionId = $this->authorizedInstitutionId();

        $this->code = strtoupper(trim($this->code));
        $this->name = trim($this->name);

        $validated = $this->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('subjects', 'code')
                    ->where('institution_id', $institutionId),
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:180',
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
                'Ya existe una asignatura con esta clave.',
        ]);

        try {
            DB::transaction(function () use ($validated, $institutionId) {
                Subject::create([
                    'institution_id' => $institutionId,
                    'code' => $validated['code'],
                    'name' => $validated['name'],
                    'description' =>
                        trim($validated['description'] ?? ''),
                    'education_level' => 'university',
                    'status' => 'active',
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && ($exception->errorInfo[1] ?? null) === 1062
            ) {
                throw ValidationException::withMessages([
                    'code' =>
                        'Esta clave ya fue registrada.',
                ]);
            }

            throw $exception;
        }

        session()->flash(
            'success',
            'La asignatura se registró correctamente.'
        );

        $this->redirectRoute(
            'academic.subjects.index',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->authorizedInstitutionId();

        $subjects = Subject::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', 'university')
            ->when(
                trim($this->search) !== '',
                function ($query) {
                    $term = trim($this->search);

                    $query->where(function ($subquery) use ($term) {
                        $subquery
                            ->where('name', 'like', "%{$term}%")
                            ->orWhere('code', 'like', "%{$term}%");
                    });
                }
            )
            ->orderBy('name')
            ->paginate(10);

        return view(
            'livewire.academic.subjects.manage-subjects',
            [
                'subjects' => $subjects,
            ]
        )->layout('layouts.academic', [
                    'title' => 'Asignaturas',
                ]);
    }
}
