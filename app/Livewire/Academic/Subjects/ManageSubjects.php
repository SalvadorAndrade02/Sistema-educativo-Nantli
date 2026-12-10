<?php

namespace App\Livewire\Academic\Subjects;

use App\Models\Institution;
use App\Services\InstitutionAccessService;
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
        $institutionId = app(
            InstitutionAccessService::class
        )->authorize('academic.configure');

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
            'El catálogo de asignaturas está disponible para preparatoria y universidad.'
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
        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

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
            DB::transaction(function () use ($validated, $institutionId, $educationLevel) {
                Subject::create([
                    'institution_id' => $institutionId,
                    'code' => $validated['code'],
                    'name' => $validated['name'],
                    'description' =>
                        trim($validated['description'] ?? ''),
                    'education_level' => $educationLevel,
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
            'institution.academic.subjects.index',
            navigate: false
        );
    }

    public function render()
    {
        $institutionId = $this->authorizedInstitutionId();
        $educationLevel = (string) Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');

        $subjects = Subject::query()
            ->where('institution_id', $institutionId)
            ->where('education_level', $educationLevel)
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
                'educationLevel' => $educationLevel,
            ]
        )->layout('institution.layouts.app', [
                    'title' => 'Asignaturas',
                ]);

    }
}
