<?php

namespace App\Livewire\Academic\Teachers;

use App\Models\InstitutionMembership;
use App\Models\Teacher;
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
use App\Models\Institution;

class ManageTeachers extends Component
{
    use WithPagination;

    public string $search = '';
    public string $name = '';
    public string $employeeCode = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $specialty = '';
    public string $academicDegree = '';
    public bool $showCreateForm = false;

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
            array_key_exists(
                $institution->education_level,
                config('education_levels', [])
            ),
            403,
            'El nivel educativo de esta institución no está configurado.'
        );

        return $institutionId;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }


    public function openCreateForm(): void
    {
        $this->institutionId();

        $this->reset([
            'name',
            'employeeCode',
            'username',
            'email',
            'password',
            'password_confirmation',
            'specialty',
            'academicDegree',
        ]);

        $this->resetValidation();

        $this->showCreateForm = true;
    }

    public function cancelCreateForm(): void
    {
        $this->institutionId();

        $this->reset([
            'name',
            'employeeCode',
            'username',
            'email',
            'password',
            'password_confirmation',
            'specialty',
            'academicDegree',
        ]);

        $this->resetValidation();

        $this->showCreateForm = false;
    }


    public function createTeacher(): void
    {
        $institutionId = $this->institutionId();

        $this->name = trim($this->name);
        $this->employeeCode = Str::upper(
            trim($this->employeeCode)
        );
        $this->username = Str::lower(trim($this->username));
        $this->email = Str::lower(trim($this->email));

        $data = $this->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'employeeCode' => [
                'required',
                'string',
                'max:40',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('teachers', 'employee_code')
                    ->where('institution_id', $institutionId),
            ],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:60',
                'regex:/^[a-z0-9._-]+$/',
                Rule::unique(
                    'institution_memberships',
                    'username'
                )->where('institution_id', $institutionId),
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
            'specialty' => [
                'nullable',
                'string',
                'max:150',
            ],
            'academicDegree' => [
                'nullable',
                'string',
                'max:120',
            ],
        ]);

        try {
            DB::transaction(function () use ($institutionId, $data) {
                // Confirmar que el rol existe.
                $role = Role::query()
                    ->where('name', 'docente')
                    ->where('guard_name', 'web')
                    ->firstOrFail();

                // Cuenta global de acceso.
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'must_change_password' => true,
                ]);


                // Membresía institucional.
                InstitutionMembership::create([
                    'institution_id' => $institutionId,
                    'user_id' => $user->id,
                    'username' => $data['username'],
                    'status' => 'active',
                    'joined_at' => now(),
                ]);


                // Rol dentro de la institución.
                $previousTeamId = getPermissionsTeamId();

                try {
                    setPermissionsTeamId($institutionId);

                    $user->unsetRelation('roles');
                    $user->unsetRelation('permissions');

                    $user->assignRole($role);
                } finally {
                    setPermissionsTeamId($previousTeamId);
                }

                // Expediente institucional del docente.
                Teacher::create([
                    'institution_id' => $institutionId,
                    'user_id' => $user->id,
                    'employee_code' =>
                        $data['employeeCode'],
                    'specialty' =>
                        trim($data['specialty'] ?? ''),
                    'academic_degree' =>
                        trim($data['academicDegree'] ?? ''),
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
                        'El correo o la clave de empleado ya está registrado.',
                ]);
            }

            throw $exception;
        }

        $this->reset([
            'name',
            'employeeCode',
            'username',
            'email',
            'password',
            'password_confirmation',
            'specialty',
            'academicDegree',
        ]);

        $this->resetPage();

        $this->showCreateForm = false;

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Docente y cuenta de acceso creados correctamente.'
        );
    }

    public function render()
    {
        $institutionId = $this->institutionId();
        $term = trim($this->search);

        $teachers = Teacher::query()
            ->where('institution_id', $institutionId)
            ->with('user')
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search
                        ->where('employee_code', 'like', "%{$term}%")
                        ->orWhereHas('user', function ($userQuery) use ($term) {
                            $userQuery
                                ->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%");
                        });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15);
        $institutionLevel = Institution::query()
            ->whereKey($institutionId)
            ->value('education_level');
        return view(
            'livewire.academic.teachers.manage-teachers',
            compact('teachers', 'institutionLevel')
        )->layout('institution.layouts.app', [
                    'title' => 'Docentes',
                ]);
    }
}

