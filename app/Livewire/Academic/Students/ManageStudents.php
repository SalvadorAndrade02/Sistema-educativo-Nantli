<?php

namespace App\Livewire\Academic\Students;

use App\Models\InstitutionMembership;
use App\Models\Student;
use App\Models\User;
use App\Services\InstitutionAccessService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class ManageStudents extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';

    public string $name = '';
    public string $studentNumber = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public string $birthDate = '';
    public string $phone = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function createStudent(): void
    {
        $institutionId = $this->institutionId();

        $this->name = trim($this->name);
        $this->studentNumber = Str::upper(
            trim($this->studentNumber)
        );
        $this->email = Str::lower(trim($this->email));

        $data = $this->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'studentNumber' => [
                'required',
                'string',
                'max:40',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('students', 'student_number')
                    ->where('institution_id', $institutionId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'birthDate' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:25',
            ],
        ]);

        try {
            DB::transaction(function () use ($institutionId, $data) {
                $role = Role::query()
                    ->where('name', 'alumno')
                    ->where('guard_name', 'web')
                    ->firstOrFail();

                // 1. Crear la cuenta de acceso.
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make(
                        $data['password']
                    ),
                ]);

                // 2. Registrar la pertenencia institucional.
                InstitutionMembership::create([
                    'institution_id' => $institutionId,
                    'user_id' => $user->id,
                    'status' => 'active',
                ]);

                // 3. Asignar el rol en el contexto institucional.
                $previousTeamId = getPermissionsTeamId();

                try {
                    setPermissionsTeamId($institutionId);

                    $user->unsetRelation('roles');
                    $user->unsetRelation('permissions');

                    $user->assignRole($role);
                } finally {
                    setPermissionsTeamId($previousTeamId);
                }

                // 4. Crear el expediente del alumno.
                Student::create([
                    'institution_id' => $institutionId,
                    'user_id' => $user->id,
                    'student_number' => $data['studentNumber'],
                    'birth_date' => $data['birthDate'] ?: null,
                    'phone' => trim($data['phone'] ?? '') ?: null,
                    'status' => 'active',
                ]);
            });
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'email' =>
                        'El correo o la matrícula ya está registrado.',
                ]);
            }

            throw $exception;
        }

        $this->reset([
            'name',
            'studentNumber',
            'email',
            'password',
            'password_confirmation',
            'birthDate',
            'phone',
        ]);

        $this->resetPage();

        session()->flash(
            'success',
            'Estudiante registrado con su cuenta de acceso.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();
        $term = trim($this->search);

        $students = Student::query()
            ->where('institution_id', $institutionId)
            ->with('user')
            ->when(
                $this->statusFilter !== 'all',
                fn($query) => $query->where(
                    'status',
                    $this->statusFilter
                )
            )
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search
                        ->where(
                            'student_number',
                            'like',
                            "%{$term}%"
                        )
                        ->orWhereHas(
                            'user',
                            fn($userQuery) => $userQuery
                                ->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%")
                        );
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view(
            'livewire.academic.students.manage-students',
            compact('students')
        )->layout('layouts.academic', [
                    'title' => 'Estudiantes',
                ]);
    }
}
