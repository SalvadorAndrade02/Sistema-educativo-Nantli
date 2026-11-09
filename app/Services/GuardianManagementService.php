<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentGuardian;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GuardianManagementService
{
    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }

    private function validGuardian(
        int $institutionId,
        int $userId
    ): User {
        $user = User::query()
            ->whereKey($userId)
            ->whereHas('institutionMemberships', function ($query) use ($institutionId) {
                $query->where(
                    'institution_id',
                    $institutionId
                )->where('status', 'active');
            })
            ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'guardianUserId' =>
                    'La cuenta no pertenece a esta institución.',
            ]);
        }

        setPermissionsTeamId($institutionId);

        if (!$user->hasRole('tutor')) {
            throw ValidationException::withMessages([
                'guardianUserId' =>
                    'La cuenta no tiene el rol institucional de tutor.',
            ]);
        }

        return $user;
    }

    public function register(
        int $guardianUserId,
        int $studentId,
        string $relationship
    ): void {
        $institutionId = $this->institutionId();

        if (
            !in_array($relationship, [
                'mother',
                'father',
                'guardian',
                'other',
            ], true)
        ) {
            throw ValidationException::withMessages([
                'relationship' => 'Selecciona un parentesco válido.',
            ]);
        }

        DB::transaction(function () use ($institutionId, $guardianUserId, $studentId, $relationship) {
            $this->validGuardian(
                $institutionId,
                $guardianUserId
            );

            $student = Student::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->findOrFail($studentId);

            // Serializamos los cambios sobre el estudiante.
            $student = Student::query()
                ->whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $link = StudentGuardian::query()
                ->where('institution_id', $institutionId)
                ->where('guardian_user_id', $guardianUserId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->first();

            if ($link && $link->status === 'active') {
                throw ValidationException::withMessages([
                    'guardianUserId' =>
                        'Este tutor ya tiene acceso al estudiante.',
                ]);
            }

            if ($link && $link->status === 'pending') {
                throw ValidationException::withMessages([
                    'guardianUserId' =>
                        'Este vínculo ya está pendiente de verificación.',
                ]);
            }

            // Un vínculo revocado no recupera el acceso
            // automáticamente: vuelve a estado pendiente.
            if ($link) {
                $link->update([
                    'relationship' => $relationship,
                    'status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                ]);

                return;
            }

            StudentGuardian::create([
                'institution_id' => $institutionId,
                'guardian_user_id' => $guardianUserId,
                'student_id' => $student->id,
                'relationship' => $relationship,
                'status' => 'pending',
            ]);
        });
    }

    public function approve(int $linkId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $linkId) {
            $link = StudentGuardian::query()
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->findOrFail($linkId);

            if ($link->status !== 'pending') {
                throw ValidationException::withMessages([
                    'guardianLink' =>
                        'Solo se pueden aprobar vínculos pendientes.',
                ]);
            }

            $this->validGuardian(
                $institutionId,
                $link->guardian_user_id
            );

            Student::query()
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->findOrFail($link->student_id);

            $link->update([
                'status' => 'active',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);
        });
    }

    public function revoke(int $linkId): void
    {
        $institutionId = $this->institutionId();

        DB::transaction(function () use ($institutionId, $linkId) {
            $link = StudentGuardian::query()
                ->where('institution_id', $institutionId)
                ->lockForUpdate()
                ->findOrFail($linkId);

            if ($link->status === 'revoked') {
                return;
            }

            $link->update([
                'status' => 'revoked',
            ]);
        });
    }
}
