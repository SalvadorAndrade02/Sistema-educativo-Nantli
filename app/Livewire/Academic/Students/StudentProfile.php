<?php

namespace App\Livewire\Academic\Students;

use App\Models\Institution;
use App\Models\Student;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use App\Models\InstitutionMembership;
use App\Models\StudentGuardian;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use App\Models\GuardianProfile;
use App\Services\GuardianDirectoryService;
use App\Models\StudentEnrollment;
use App\Services\AcademicRecordService;

class StudentProfile extends Component
{
    #[Locked]
    public int $studentId;
    public string $firstName = '';
    public string $paternalSurname = '';
    public string $maternalSurname = '';
    public string $curp = '';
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
    public string $country = '';
    public string $emergencyContactName = '';
    public string $emergencyContactPhone = '';
    public string $emergencyContactRelationship = '';
    public string $guardianMode = 'new';
    public string $guardianRelationship = 'mother';
    public string $guardianName = '';
    public string $guardianUsername = '';
    public string $guardianEmail = '';
    public string $guardianPassword = '';
    public string $guardianPassword_confirmation = '';
    public string $existingGuardianUsername = '';
    #[Locked]
    public ?int $editingGuardianLinkId = null;
    public string $guardianProfileName = '';
    public string $guardianProfilePhone = '';
    public string $guardianProfileAlternatePhone = '';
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
            $institution->education_level === 'university',
            403
        );

        return $institutionId;
    }

    private function student(): Student
    {
        return Student::query()
            ->where('institution_id', $this->institutionId())
            ->with('user')
            ->findOrFail($this->studentId);
    }

    public function mount(int $student): void
    {
        $this->studentId = $student;

        $record = $this->student();

        $fields = [
            'firstName' => 'first_name',
            'paternalSurname' => 'paternal_surname',
            'maternalSurname' => 'maternal_surname',
            'curp' => 'curp',
            'phone' => 'phone',
            'street' => 'street',
            'exteriorNumber' => 'exterior_number',
            'interiorNumber' => 'interior_number',
            'neighborhood' => 'neighborhood',
            'postalCode' => 'postal_code',
            'city' => 'city',
            'municipality' => 'municipality',
            'state' => 'state',
            'country' => 'country',
            'emergencyContactName' => 'emergency_contact_name',
            'emergencyContactPhone' => 'emergency_contact_phone',
            'emergencyContactRelationship' => 'emergency_contact_relationship',
        ];

        foreach ($fields as $property => $column) {
            $this->{$property} = (string) ($record->{$column} ?? '');
        }

        $this->birthDate = $record->birth_date
            ? $record->birth_date->format('Y-m-d')
            : '';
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
            'selectedGuardianUserId',
        ]);

        $this->guardianRelationship = 'mother';
        $this->guardianSearch = '';
        $this->selectedGuardianUserId = null;
    }

    public function save(): void
    {
        $record = $this->student();

        $this->firstName = trim($this->firstName);
        $this->paternalSurname = trim($this->paternalSurname);
        $this->maternalSurname = trim($this->maternalSurname);
        $this->curp = Str::upper(trim($this->curp));

        $data = $this->validate([
            'firstName' => [
                'nullable',
                'required_with:paternalSurname',
                'string',
                'max:100',
            ],
            'paternalSurname' => [
                'nullable',
                'required_with:firstName',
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
            'birthDate' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'phone' => ['nullable', 'string', 'max:25'],

            'street' => ['nullable', 'string', 'max:150'],
            'exteriorNumber' => ['nullable', 'string', 'max:20'],
            'interiorNumber' => ['nullable', 'string', 'max:20'],
            'neighborhood' => ['nullable', 'string', 'max:120'],
            'postalCode' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:120'],
            'municipality' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:100'],

            'emergencyContactName' => ['nullable', 'string', 'max:150'],
            'emergencyContactPhone' => ['nullable', 'string', 'max:25'],
            'emergencyContactRelationship' => ['nullable', 'string', 'max:60'],
        ]);

        $nullable = fn($value) =>
            trim((string) ($value ?? '')) ?: null;

        DB::transaction(function () use ($record, $data, $nullable) {
            $record->update([
                'first_name' => $nullable($data['firstName']),
                'paternal_surname' => $nullable($data['paternalSurname']),
                'maternal_surname' => $nullable($data['maternalSurname']),
                'curp' => $nullable($data['curp']),
                'birth_date' => $nullable($data['birthDate']),
                'phone' => $nullable($data['phone']),

                'street' => $nullable($data['street']),
                'exterior_number' => $nullable($data['exteriorNumber']),
                'interior_number' => $nullable($data['interiorNumber']),
                'neighborhood' => $nullable($data['neighborhood']),
                'postal_code' => $nullable($data['postalCode']),
                'city' => $nullable($data['city']),
                'municipality' => $nullable($data['municipality']),
                'state' => $nullable($data['state']),
                'country' => $nullable($data['country']),

                'emergency_contact_name' =>
                    $nullable($data['emergencyContactName']),
                'emergency_contact_phone' =>
                    $nullable($data['emergencyContactPhone']),
                'emergency_contact_relationship' =>
                    $nullable($data['emergencyContactRelationship']),
            ]);

            // Mantener la compatibilidad con el directorio
            // cuando ya tenemos nombres y apellidos separados.
            if (
                filled($data['firstName'])
                && filled($data['paternalSurname'])
            ) {
                $fullName = implode(' ', array_filter([
                    $data['firstName'],
                    $data['paternalSurname'],
                    $data['maternalSurname'],
                ], fn($value) => filled($value)));

                $record->user?->update([
                    'name' => $fullName,
                ]);
            }
        });

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'El expediente del estudiante se actualizó correctamente.'
        );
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
            throw \Illuminate\Validation\ValidationException::withMessages([
                'selectedGuardianUserId' =>
                    'El familiar seleccionado ya no está disponible.',
            ]);
        }
        $alreadyLinked = StudentGuardian::query()
            ->where('institution_id', $this->institutionId())
            ->where('student_id', $this->studentId)
            ->where('guardian_user_id', $userId)
            ->whereIn('status', ['pending', 'active'])
            ->exists();

        if ($alreadyLinked) {
            throw ValidationException::withMessages([
                'selectedGuardianUserId' =>
                    'Este familiar ya está vinculado al estudiante.',
            ]);
        }

        $this->selectedGuardianUserId = $userId;
        $this->resetValidation('selectedGuardianUserId');
    }

    public function addGuardian(): void
    {
        $student = $this->student();
        $institutionId = $this->institutionId();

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
            'guardianMode' => [
                'required',
                Rule::in(['new', 'existing']),
            ],
            'guardianRelationship' => [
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

        try {
            DB::transaction(function () use ($student, $institutionId, $data) {
                // Confirmar nuevamente el expediente
                // dentro de la institución.
                Student::query()
                    ->whereKey($student->id)
                    ->where('institution_id', $institutionId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($data['guardianMode'] === 'new') {
                    $guardianRole = Role::query()
                        ->where('name', 'familiar')
                        ->where('guard_name', 'web')
                        ->firstOrFail();

                    $guardian = User::create([
                        'name' => $data['guardianName'],
                        'email' => $data['guardianEmail'],
                        'password' => Hash::make(
                            $data['guardianPassword']
                        ),
                        'must_change_password' => true,
                    ]);

                    InstitutionMembership::create([
                        'institution_id' => $institutionId,
                        'user_id' => $guardian->id,
                        'username' => $data['guardianUsername'],
                        'status' => 'active',
                        'joined_at' => now(),
                    ]);

                    GuardianProfile::create([
                        'institution_id' => $institutionId,
                        'user_id' => $guardian->id,
                        'full_name' => $data['guardianName'],
                        'phone' => null,
                        'alternate_phone' => null,
                    ]);

                    $previousTeamId = getPermissionsTeamId();

                    try {
                        setPermissionsTeamId($institutionId);

                        $guardian->unsetRelation('roles');
                        $guardian->unsetRelation('permissions');

                        $guardian->assignRole($guardianRole);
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
                            'selectedGuardianUserId' =>
                                'No se encontró un familiar activo con ese usuario.',
                        ]);
                    }

                    $guardian = $membership->user;

                    $previousTeamId = getPermissionsTeamId();

                    try {
                        setPermissionsTeamId($institutionId);

                        $guardian->unsetRelation('roles');
                        $guardian->unsetRelation('permissions');

                        if (!$guardian->hasRole('familiar')) {
                            throw ValidationException::withMessages([
                                'selectedGuardianUserId' =>
                                    'La cuenta no tiene el rol familiar.',
                            ]);
                        }
                    } finally {
                        setPermissionsTeamId($previousTeamId);
                    }
                }

                // Evitar duplicar vínculos, incluso si uno
                // fue revocado anteriormente.
                $alreadyLinked = StudentGuardian::query()
                    ->where('institution_id', $institutionId)
                    ->where('student_id', $student->id)
                    ->where('guardian_user_id', $guardian->id)
                    ->exists();

                if ($alreadyLinked) {
                    throw ValidationException::withMessages([
                        'guardianMode' =>
                            'Este familiar ya tiene un vínculo con el estudiante.',
                    ]);
                }

                StudentGuardian::create([
                    'institution_id' => $institutionId,
                    'student_id' => $student->id,
                    'guardian_user_id' => $guardian->id,
                    'relationship' => $data['guardianRelationship'],
                    'status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000'
                && (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'guardianMode' =>
                        'La cuenta o el vínculo ya existe. Revisa los datos.',
                ]);
            }

            throw $exception;
        }

        $this->reset([
            'guardianName',
            'guardianUsername',
            'guardianEmail',
            'guardianPassword',
            'guardianPassword_confirmation',
            'selectedGuardianUserId',
        ]);

        $this->guardianMode = 'new';
        $this->guardianRelationship = 'mother';
        $this->resetValidation();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'Familiar vinculado correctamente. '
            . 'La relación está pendiente de verificación.'
        );
        $this->guardianSearch = '';
        $this->selectedGuardianUserId = null;
    }


    public function verifyGuardian(int $guardianLinkId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $guardianLinkId) {
            $student = Student::query()
                ->whereKey($this->studentId)
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->firstOrFail();

            $link = StudentGuardian::query()
                ->whereKey($guardianLinkId)
                ->where('institution_id', $institutionId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($link->status !== 'pending') {
                return;
            }

            $link->update([
                'status' => 'active',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);
        });

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La relación familiar fue verificada correctamente.'
        );
    }

    public function revokeGuardian(int $guardianLinkId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $guardianLinkId) {
            $student = Student::query()
                ->whereKey($this->studentId)
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->firstOrFail();

            $link = StudentGuardian::query()
                ->whereKey($guardianLinkId)
                ->where('institution_id', $institutionId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($link->status === 'revoked') {
                return;
            }

            $link->update([
                'status' => 'revoked',
            ]);
        });

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La relación familiar fue revocada. La cuenta del familiar se conserva.'
        );
    }


    public function editGuardianProfile(int $guardianLinkId): void
    {
        $institutionId = $this->institutionId();

        $link = StudentGuardian::query()
            ->whereKey($guardianLinkId)
            ->where('institution_id', $institutionId)
            ->where('student_id', $this->studentId)
            ->where('status', '!=', 'revoked')
            ->with('guardian')
            ->firstOrFail();

        $profile = GuardianProfile::query()
            ->where('institution_id', $institutionId)
            ->where('user_id', $link->guardian_user_id)
            ->first();

        $this->editingGuardianLinkId = $link->id;

        $this->guardianProfileName = (string) (
            $profile?->full_name
            ?? $link->guardian?->name
            ?? ''
        );

        $this->guardianProfilePhone = (string) (
            $profile?->phone ?? ''
        );

        $this->guardianProfileAlternatePhone = (string) (
            $profile?->alternate_phone ?? ''
        );

        $this->resetValidation();
    }


    public function saveGuardianProfile(): void
    {
        if ($this->editingGuardianLinkId === null) {
            abort(404);
        }

        $institutionId = $this->institutionId();

        $this->guardianProfileName = trim(
            $this->guardianProfileName
        );

        $this->guardianProfilePhone = trim(
            $this->guardianProfilePhone
        );

        $this->guardianProfileAlternatePhone = trim(
            $this->guardianProfileAlternatePhone
        );

        $data = $this->validate([
            'guardianProfileName' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'guardianProfilePhone' => [
                'nullable',
                'string',
                'max:25',
            ],
            'guardianProfileAlternatePhone' => [
                'nullable',
                'string',
                'max:25',
            ],
        ]);

        DB::transaction(function () use ($institutionId, $data) {

            $link = StudentGuardian::query()
                ->whereKey($this->editingGuardianLinkId)
                ->where('institution_id', $institutionId)
                ->where('student_id', $this->studentId)
                ->where('status', '!=', 'revoked')
                ->lockForUpdate()
                ->firstOrFail();

            GuardianProfile::query()->updateOrCreate(
                [
                    'institution_id' => $institutionId,
                    'user_id' => $link->guardian_user_id,
                ],
                [
                    'full_name' => $data['guardianProfileName'],
                    'phone' => $data['guardianProfilePhone'] ?: null,
                    'alternate_phone' =>
                        $data['guardianProfileAlternatePhone'] ?: null,
                ]
            );
        });

        $this->cancelGuardianProfileEdit();

        $this->dispatch(
            'nantli:notify',
            type: 'success',
            message: 'La información del familiar se actualizó correctamente.'
        );
    }

    public function cancelGuardianProfileEdit(): void
    {
        $this->editingGuardianLinkId = null;

        $this->reset([
            'guardianProfileName',
            'guardianProfilePhone',
            'guardianProfileAlternatePhone',
        ]);

        $this->resetValidation();
    }


    public function render()
    {
        $student = $this->student();
        $institutionId = $this->institutionId();

        $academicEnrollment = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
            ->whereHas(
                'schoolGroup.studyProgram',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
            ->with([
                'academicCycle',
                'schoolGroup.studyProgram',
                'schoolGroup.studyPlan',
            ])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->first();

        $academicRecord = null;
        $academicRecordUnavailable = false;

        if ($academicEnrollment) {
            if ($academicEnrollment->schoolGroup?->studyPlan) {
                $academicRecord = app(AcademicRecordService::class)
                    ->forEnrollment(
                        $institutionId,
                        (int) $academicEnrollment->id
                    );
            } else {
                $academicRecordUnavailable = true;
            }
        }


        $guardians = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('student_id', $student->id)
            ->with('guardian')
            ->orderByDesc('created_at')
            ->get();
        $activeGuardians = $guardians
            ->whereIn('status', ['active', 'pending']);

        $revokedGuardians = $guardians
            ->where('status', 'revoked');
        $linkedGuardianUserIds = $guardians
            ->whereIn('status', ['pending', 'active'])
            ->pluck('guardian_user_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $guardianProfiles = GuardianProfile::query()
            ->where('institution_id', $institutionId)
            ->whereIn(
                'user_id',
                $guardians->pluck('guardian_user_id')->unique()
            )
            ->get()
            ->keyBy('user_id');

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
            'livewire.academic.students.student-profile',
            compact(
                'student',
                'guardians',
                'guardianProfiles',
                'guardianOptions',
                'selectedGuardian',
                'linkedGuardianUserIds',
                'activeGuardians',
                'revokedGuardians',
                'academicEnrollment',
                'academicRecord',
                'academicRecordUnavailable',
            )
        )->layout('institution.layouts.app', [
                    'title' => 'Expediente del estudiante',
                ]);
    }

}
