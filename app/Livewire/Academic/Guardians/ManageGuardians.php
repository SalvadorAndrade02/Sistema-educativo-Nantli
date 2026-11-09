<?php

namespace App\Livewire\Academic\Guardians;

use App\Models\Student;
use App\Models\StudentGuardian;
use App\Models\User;
use App\Services\GuardianManagementService;
use App\Services\InstitutionAccessService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\GuardianAccountService;

class ManageGuardians extends Component
{
    use WithPagination;

    public string $guardianSearch = '';
    public string $studentSearch = '';
    public string $guardianUserId = '';
    public string $studentId = '';
    public string $relationship = 'guardian';
    public string $selectedGuardianName = '';
    public string $selectedStudentName = '';
    public string $statusFilter = 'all';
    public bool $confirmVerification = false;
    public string $verificationLinkId = '';
    public string $confirmRevokeId = '';
    public bool $showGuardianRegistration = false;
    public string $guardianName = '';
    public string $guardianEmail = '';
    public string $guardianPassword = '';
    public string $guardianPasswordConfirmation = '';

    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    public function updatedGuardianSearch(): void
    {
        $this->guardianUserId = '';
        $this->selectedGuardianName = '';
    }

    public function updatedStudentSearch(): void
    {
        $this->studentId = '';
        $this->selectedStudentName = '';
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function selectGuardian(int $userId): void
    {
        $institutionId = $this->institutionId();

        $user = User::query()
            ->whereKey($userId)
            ->whereExists(function ($query) use ($institutionId) {
                $query->selectRaw('1')
                    ->from('institution_memberships')
                    ->whereColumn(
                        'institution_memberships.user_id',
                        'users.id'
                    )
                    ->where(
                        'institution_memberships.institution_id',
                        $institutionId
                    )
                    ->where(
                        'institution_memberships.status',
                        'active'
                    );
            })
            ->firstOrFail();

        setPermissionsTeamId($institutionId);
        abort_unless($user->hasRole('tutor'), 403);

        $this->guardianUserId = (string) $user->id;
        $this->selectedGuardianName = $user->name;
        $this->guardianSearch = $user->email;
    }

    public function selectStudent(int $studentId): void
    {
        $student = Student::query()
            ->where('institution_id', $this->institutionId())
            ->where('status', 'active')
            ->with('user')
            ->findOrFail($studentId);

        $this->studentId = (string) $student->id;
        $this->selectedStudentName = $student->user->name;
        $this->studentSearch = $student->student_number;
    }

    public function registerLink(): void
    {
        $this->institutionId();

        $this->validate([
            'guardianUserId' => [
                'required',
                'integer',
                'min:1',
            ],
            'studentId' => [
                'required',
                'integer',
                'min:1',
            ],
            'relationship' => [
                'required',
                'in:mother,father,guardian,other',
            ],
        ]);

        app(GuardianManagementService::class)->register(
            (int) $this->guardianUserId,
            (int) $this->studentId,
            $this->relationship
        );

        $this->reset([
            'guardianSearch',
            'studentSearch',
            'guardianUserId',
            'studentId',
            'selectedGuardianName',
            'selectedStudentName',
        ]);

        $this->relationship = 'guardian';
        $this->resetValidation();

        session()->flash(
            'success',
            'Vínculo registrado. Debe verificarse antes de habilitar el acceso.'
        );
    }


    public function requestVerification(int $linkId): void
    {
        $institutionId = $this->institutionId();

        StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('status', 'pending')
            ->findOrFail($linkId);

        $this->verificationLinkId = (string) $linkId;
        $this->confirmVerification = false;
        $this->resetValidation();
    }

    public function approveLink(int $linkId): void
    {
        $this->institutionId();

        abort_unless(
            $this->verificationLinkId === (string) $linkId,
            403
        );

        if (!$this->confirmVerification) {
            $this->addError(
                'guardianLink',
                'Debes confirmar la verificación de este vínculo.'
            );
            return;
        }

        app(GuardianManagementService::class)->approve($linkId);

        $this->verificationLinkId = '';
        $this->confirmVerification = false;

        session()->flash(
            'success',
            'Tutor autorizado correctamente.'
        );
    }


    public function requestRevoke(int $linkId): void
    {
        $institutionId = $this->institutionId();

        StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->findOrFail($linkId);

        $this->confirmRevokeId = (string) $linkId;
    }

    public function cancelRevoke(): void
    {
        $this->institutionId();

        $this->confirmRevokeId = '';
    }

    public function revokeLink(int $linkId): void
    {
        $this->institutionId();

        abort_unless(
            $this->confirmRevokeId === (string) $linkId,
            403
        );

        app(GuardianManagementService::class)
            ->revoke($linkId);

        $this->confirmRevokeId = '';

        session()->flash(
            'success',
            'Acceso familiar revocado correctamente.'
        );
    }


    public function openGuardianRegistration(): void
    {
        $this->institutionId();

        $this->reset([
            'guardianName',
            'guardianEmail',
            'guardianPassword',
            'guardianPasswordConfirmation',
        ]);

        $this->resetValidation();

        $this->showGuardianRegistration = true;
    }

    public function cancelGuardianRegistration(): void
    {
        $this->institutionId();

        $this->showGuardianRegistration = false;

        $this->resetValidation();
    }


    public function registerGuardian(): void
    {
        $this->institutionId();

        $this->guardianName = trim($this->guardianName);
        $this->guardianEmail = mb_strtolower(
            trim($this->guardianEmail)
        );

        $data = $this->validate([
            'guardianName' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'guardianEmail' => [
                'required',
                'email',
                'max:255',
            ],
            'guardianPassword' => [
                'required',
                'string',
                'confirmed:guardianPasswordConfirmation',
                \Illuminate\Validation\Rules\Password::min(12)
                    ->letters()
                    ->numbers(),
            ],
        ]);

        app(\App\Services\GuardianAccountService::class)
            ->register([
                'name' => $data['guardianName'],
                'email' => $data['guardianEmail'],
                'password' => $data['guardianPassword'],
                'password_confirmation' =>
                    $this->guardianPasswordConfirmation,
            ]);

        $this->reset([
            'guardianName',
            'guardianEmail',
            'guardianPassword',
            'guardianPasswordConfirmation',
        ]);

        $this->showGuardianRegistration = false;

        session()->flash(
            'success',
            'Tutor registrado correctamente. Ya puede iniciar sesión con su correo y contraseña.'
        );
    }



    public function render()
    {
        $institutionId = $this->institutionId();

        $guardianTerm = trim($this->guardianSearch);
        $studentTerm = trim($this->studentSearch);

        $guardianResults = collect();

        if (
            $this->guardianUserId === '' &&
            mb_strlen($guardianTerm) >= 3
        ) {
            $candidates = User::query()
                ->whereExists(function ($query) use ($institutionId) {
                    $query->selectRaw('1')
                        ->from('institution_memberships')
                        ->whereColumn(
                            'institution_memberships.user_id',
                            'users.id'
                        )
                        ->where(
                            'institution_memberships.institution_id',
                            $institutionId
                        )
                        ->where(
                            'institution_memberships.status',
                            'active'
                        );
                })
                ->where(function ($query) use ($guardianTerm) {
                    $query
                        ->where('name', 'like', "%{$guardianTerm}%")
                        ->orWhere(
                            'email',
                            'like',
                            "%{$guardianTerm}%"
                        );
                })
                ->orderBy('name')
                ->limit(30)
                ->get();

            setPermissionsTeamId($institutionId);

            $guardianResults = $candidates
                ->filter(fn($user) => $user->hasRole('tutor'))
                ->take(8);
        }

        $studentResults = collect();

        if (
            $this->studentId === '' &&
            mb_strlen($studentTerm) >= 2
        ) {
            $studentResults = Student::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->where(function ($query) use ($studentTerm) {
                    $query
                        ->where(
                            'student_number',
                            'like',
                            "%{$studentTerm}%"
                        )
                        ->orWhereHas(
                            'user',
                            fn($user) =>
                                $user->where(
                                    'name',
                                    'like',
                                    "%{$studentTerm}%"
                                )
                        );
                })
                ->with('user')
                ->orderBy('student_number')
                ->limit(8)
                ->get();
        }

        $links = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->when(
                in_array(
                    $this->statusFilter,
                    ['pending', 'active', 'revoked'],
                    true
                ),
                fn($query) =>
                    $query->where(
                        'status',
                        $this->statusFilter
                    )
            )
            ->with([
                'guardian:id,name,email',
                'student.user:id,name',
            ])
            ->orderByRaw(
                "CASE status
                    WHEN 'pending' THEN 0
                    WHEN 'active' THEN 1
                    ELSE 2
                 END"
            )
            ->orderByDesc('id')
            ->paginate(10);


        setPermissionsTeamId($institutionId);

        $guardianAccounts = User::query()
            ->whereExists(function ($query) use ($institutionId) {
                $query->selectRaw('1')
                    ->from('institution_memberships')
                    ->whereColumn(
                        'institution_memberships.user_id',
                        'users.id'
                    )
                    ->where(
                        'institution_memberships.institution_id',
                        $institutionId
                    )
                    ->where(
                        'institution_memberships.status',
                        'active'
                    );
            })
            ->role('tutor')
            ->withCount([
                'guardianLinks as linked_students_count' =>
                    fn($query) => $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active'),
            ])
            ->orderBy('name')
            ->paginate(10, ['*'], 'guardiansPage');


        return view(
            'livewire.academic.guardians.manage-guardians',
            compact(
                'guardianResults',
                'studentResults',
                'links',
                'guardianAccounts'
            )
        )->layout('layouts.academic', [
                    'title' => 'Padres y tutores',
                ]);
    }
}
