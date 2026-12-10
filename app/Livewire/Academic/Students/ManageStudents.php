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
use App\Models\Institution;
use App\Services\StudentNumberService;
use App\Models\StudentGuardian;
use App\Models\GuardianProfile;
use App\Services\GuardianDirectoryService;
use Livewire\Attributes\Locked;

class ManageStudents extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $firstName = '';
    public string $paternalSurname = '';
    public string $maternalSurname = '';
    public string $curp = '';
    public string $accountMode = 'with';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $birthDate = '';
    public string $phone = '';
    public string $street = '';
    public string $exteriorNumber = '';
    public string $interiorNumber = '';
    public string $neighborhood = '';
    public string $postalCode = '';
    public string $city = '';
    public string $municipality = '';
    public string $state = '';
    public string $country = 'México';
    public string $emergencyContactName = '';
    public string $emergencyContactPhone = '';
    public string $emergencyContactRelationship = '';
    public string $guardianMode = 'new';
    public string $guardianName = '';
    public string $guardianRelationship = 'mother';
    public string $guardianUsername = '';
    public string $guardianEmail = '';
    public string $guardianPassword = '';
    public string $guardianPassword_confirmation = '';
    public string $existingGuardianUsername = '';
    public string $guardianSearch = '';
    #[Locked]
    public ?int $selectedGuardianUserId = null;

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

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedAccountMode(): void
    {
        $this->reset([
            'username',
            'email',
            'password',
            'password_confirmation',
        ]);

        $this->resetValidation();
    }
    public function updatedGuardianMode(): void
    {
        $this->resetValidation();

        $this->reset([
            'guardianName',
            'guardianUsername',
            'guardianEmail',
            'guardianPassword',
            'guardianPassword_confirmation',
            'existingGuardianUsername',
            'guardianSearch',
        ]);

        $this->selectedGuardianUserId = null;
        $this->guardianRelationship = 'mother';
    }

    public function updatedGuardianSearch(): void
    {
        $this->selectedGuardianUserId = null;
        $this->resetValidation('selectedGuardianUserId');
    }

    public function selectExistingGuardian(int $userId): void
    {
        $guardian = app(GuardianDirectoryService::class)
            ->find($this->institutionId(), $userId);

        if (!$guardian) {
            throw ValidationException::withMessages([
                'selectedGuardianUserId' =>
                    'El familiar seleccionado no está disponible.',
            ]);
        }

        $this->selectedGuardianUserId = $userId;
        $this->resetValidation('selectedGuardianUserId');
    }

    public function createStudent(): void
    {
        $institutionId = $this->institutionId();

        $this->firstName = trim($this->firstName);
        $this->paternalSurname = trim($this->paternalSurname);
        $this->maternalSurname = trim($this->maternalSurname);

        $this->curp = Str::upper(
            trim($this->curp)
        );

        $this->username = Str::lower(
            trim($this->username)
        );

        $this->email = Str::lower(
            trim($this->email)
        );

        $this->guardianName = trim($this->guardianName);

        $this->guardianUsername = Str::lower(
            trim($this->guardianUsername)
        );
        $this->guardianEmail = Str::lower(
            trim($this->guardianEmail)
        );
        $this->existingGuardianUsername = Str::lower(
            trim($this->existingGuardianUsername)
        );

        $data = $this->validate([
            'firstName' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
            'accountMode' => [
                'required',
                Rule::in(['with', 'without']),
            ],
            'paternalSurname' => [
                'required',
                'string',
                'max:100',
            ],
            'maternalSurname' => [
                'nullable',
                'string',
                'max:100',
            ],
            'curp' => [
                'nullable',
                'string',
                'size:18',
                'regex:/^[A-Z0-9]{18}$/',
            ],
            'username' => [
                Rule::excludeIf($this->accountMode !== 'with'),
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
                Rule::excludeIf($this->accountMode !== 'with'),
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                Rule::excludeIf($this->accountMode !== 'with'),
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
            'street' => ['nullable', 'string', 'max:150'],
            'exteriorNumber' => ['nullable', 'string', 'max:20'],
            'interiorNumber' => ['nullable', 'string', 'max:20'],
            'neighborhood' => ['nullable', 'string', 'max:120'],
            'postalCode' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:120'],
            'municipality' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:100'],

            'emergencyContactName' => [
                'nullable',
                'string',
                'max:150',
            ],
            'emergencyContactPhone' => [
                'nullable',
                'string',
                'max:25',
            ],
            'emergencyContactRelationship' => [
                'nullable',
                'string',
                'max:60',
            ],
            'guardianMode' => [
                'required',
                Rule::in(['new', 'existing', 'none']),
            ],
            'guardianRelationship' => [
                'exclude_if:guardianMode,none',
                'required',
                Rule::in(['mother', 'father', 'guardian', 'other']),
            ],
            'guardianName' => [
                'exclude_unless:guardianMode,new',
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'guardianUsername' => [
                'exclude_unless:guardianMode,new',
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
            'guardianEmail' => [
                'exclude_unless:guardianMode,new',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'guardianPassword' => [
                'exclude_unless:guardianMode,new',
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'selectedGuardianUserId' => [
                'exclude_unless:guardianMode,existing',
                'required',
                'integer',
            ],
        ]);

        if (
            $data['guardianMode'] === 'new' &&
            $data['accountMode'] === 'with'
        ) {
            if ($data['guardianUsername'] === $data['username']) {
                throw ValidationException::withMessages([
                    'guardianUsername' =>
                        'El tutor y el alumno deben tener usuarios diferentes.',
                ]);
            }

            if ($data['guardianEmail'] === $data['email']) {
                throw ValidationException::withMessages([
                    'guardianEmail' =>
                        'El tutor necesita un correo distinto al del alumno.',
                ]);
            }
        }

        $fullName = implode(' ', array_filter([
            $data['firstName'],
            $data['paternalSurname'],
            $data['maternalSurname'] ?? null,
        ], fn($value) => filled($value)));

        try {
            $studentNumber = DB::transaction(function () use ($institutionId, $data, $fullName) {
                // La cuenta del estudiante es opcional.
                $user = null;

                if ($data['accountMode'] === 'with') {
                    $role = Role::query()
                        ->where('name', 'alumno')
                        ->where('guard_name', 'web')
                        ->firstOrFail();

                    // Crear la cuenta de acceso.
                    $user = User::create([
                        'name' => $fullName,
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'must_change_password' => true,
                    ]);

                    // Registrar la pertenencia institucional.
                    InstitutionMembership::create([
                        'institution_id' => $institutionId,
                        'user_id' => $user->id,
                        'username' => $data['username'],
                        'status' => 'active',
                        'joined_at' => now(),
                    ]);

                    // Asignar el rol correspondiente.
                    $previousTeamId = getPermissionsTeamId();

                    try {
                        setPermissionsTeamId($institutionId);

                        $user->unsetRelation('roles');
                        $user->unsetRelation('permissions');

                        $user->assignRole($role);
                    } finally {
                        setPermissionsTeamId($previousTeamId);
                    }
                }

                $generatedNumber = app(
                    StudentNumberService::class
                )->generate(
                        $institutionId,
                        $data['firstName'],
                        $data['paternalSurname'],
                        $data['maternalSurname'] ?? null
                    );

                // 4. Crear el expediente del alumno.

                $student = Student::create([
                    'institution_id' => $institutionId,
                    'user_id' => $user?->id,

                    'student_number' => $generatedNumber,

                    'first_name' => $data['firstName'],
                    'paternal_surname' => $data['paternalSurname'],
                    'maternal_surname' => $data['maternalSurname'] ?: null,
                    'curp' => $data['curp'] ?: null,

                    'birth_date' => $data['birthDate'] ?: null,

                    'street' => trim($data['street'] ?? '') ?: null,
                    'exterior_number' => trim($data['exteriorNumber'] ?? '') ?: null,
                    'interior_number' => trim($data['interiorNumber'] ?? '') ?: null,
                    'neighborhood' => trim($data['neighborhood'] ?? '') ?: null,
                    'postal_code' => trim($data['postalCode'] ?? '') ?: null,
                    'city' => trim($data['city'] ?? '') ?: null,
                    'municipality' => trim($data['municipality'] ?? '') ?: null,
                    'state' => trim($data['state'] ?? '') ?: null,
                    'country' => trim($data['country'] ?? '') ?: null,

                    'emergency_contact_name' =>
                        trim($data['emergencyContactName'] ?? '') ?: null,

                    'emergency_contact_phone' =>
                        trim($data['emergencyContactPhone'] ?? '') ?: null,

                    'emergency_contact_relationship' =>
                        trim($data['emergencyContactRelationship'] ?? '') ?: null,


                    'status' => 'active',
                ]);


                if ($data['guardianMode'] !== 'none') {

                    if ($data['guardianMode'] === 'new') {

                        $guardianRole = Role::query()
                            ->where('name', 'familiar')
                            ->where('guard_name', 'web')
                            ->firstOrFail();

                        $guardianUser = User::create([
                            'name' => $data['guardianName'],
                            'email' => $data['guardianEmail'],
                            'password' => Hash::make(
                                $data['guardianPassword']
                            ),
                            'must_change_password' => true,
                        ]);

                        InstitutionMembership::create([
                            'institution_id' => $institutionId,
                            'user_id' => $guardianUser->id,
                            'username' => $data['guardianUsername'],
                            'status' => 'active',
                            'joined_at' => now(),
                        ]);

                        GuardianProfile::create([
                            'institution_id' => $institutionId,
                            'user_id' => $guardianUser->id,
                            'full_name' => $data['guardianName'],
                            'phone' => null,
                            'alternate_phone' => null,
                        ]);

                        $previousTeamId = getPermissionsTeamId();

                        try {
                            setPermissionsTeamId($institutionId);

                            $guardianUser->unsetRelation('roles');
                            $guardianUser->unsetRelation('permissions');

                            $guardianUser->assignRole($guardianRole);
                        } finally {
                            setPermissionsTeamId($previousTeamId);
                        }

                    } else {

                        $membership = InstitutionMembership::query()
                            ->where('institution_id', $institutionId)
                            ->where(
                                'user_id',
                                $data['selectedGuardianUserId']
                            )
                            ->where('status', 'active')
                            ->with('user')
                            ->first();

                        if (!$membership || !$membership->user) {
                            throw ValidationException::withMessages([
                                'existingGuardianUsername' =>
                                    'No se encontró un familiar activo con ese usuario.',
                            ]);
                        }

                        $guardianUser = $membership->user;

                        // Comprobar el rol en el contexto institucional.
                        $previousTeamId = getPermissionsTeamId();

                        try {
                            setPermissionsTeamId($institutionId);

                            $guardianUser->unsetRelation('roles');
                            $guardianUser->unsetRelation('permissions');

                            if (!$guardianUser->hasRole('familiar')) {
                                throw ValidationException::withMessages([
                                    'existingGuardianUsername' =>
                                        'La cuenta seleccionada no tiene el rol familiar.',
                                ]);
                            }
                        } finally {
                            setPermissionsTeamId($previousTeamId);
                        }
                    }

                    $alreadyLinked = StudentGuardian::query()
                        ->where('institution_id', $institutionId)
                        ->where('student_id', $student->id)
                        ->where('guardian_user_id', $guardianUser->id)
                        ->exists();

                    if ($alreadyLinked) {
                        throw ValidationException::withMessages([
                            'guardianMode' =>
                                'Este familiar ya está vinculado al estudiante.',
                        ]);
                    }

                    StudentGuardian::create([
                        'institution_id' => $institutionId,
                        'student_id' => $student->id,
                        'guardian_user_id' => $guardianUser->id,
                        'relationship' => $data['guardianRelationship'],
                        'status' => 'pending',
                        'verified_by' => null,
                        'verified_at' => null,
                    ]);
                }
                return $generatedNumber;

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
            'accountMode',
            'firstName',
            'paternalSurname',
            'maternalSurname',
            'curp',
            'username',
            'email',
            'password',
            'password_confirmation',
            'birthDate',
            'phone',
            'street',
            'exteriorNumber',
            'interiorNumber',
            'neighborhood',
            'postalCode',
            'city',
            'municipality',
            'state',
            'country',
            'emergencyContactName',
            'emergencyContactPhone',
            'emergencyContactRelationship',
        ]);

        $this->guardianMode = 'new';
        $this->guardianRelationship = 'mother';
        $this->resetPage();
        $this->country = 'México';
        $message = 'Estudiante registrado correctamente. Matrícula: '
            . $studentNumber;

        $this->guardianSearch = '';
        $this->selectedGuardianUserId = null;

        if ($data['guardianMode'] === 'new') {
            $message .= '. Cuenta familiar creada; vínculo pendiente de verificación.';
        } elseif ($data['guardianMode'] === 'existing') {
            $message .= '. Tutor existente vinculado; pendiente de verificación.';
        }

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: $message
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
                        ->where('student_number', 'like', "%{$term}%")
                        ->orWhereRaw(
                            "CONCAT_WS(' ', first_name, paternal_surname, maternal_surname) LIKE ?",
                            ["%{$term}%"]
                        )
                        ->orWhereHas('user', function ($userQuery) use ($term) {
                            $userQuery
                                ->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%");
                        });
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);
        $guardianDirectory = app(GuardianDirectoryService::class);

        $guardianOptions = $this->guardianMode === 'existing'
            ? $guardianDirectory->search(
                $institutionId,
                $this->guardianSearch
            )
            : collect();

        $selectedGuardian = $this->selectedGuardianUserId !== null
            ? $guardianDirectory->find(
                $institutionId,
                $this->selectedGuardianUserId
            )
            : null;

        return view(
            'livewire.academic.students.manage-students',
            compact(
                'students',
                'guardianOptions',
                'selectedGuardian'
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Estudiantes',
                ]);
    }
}
