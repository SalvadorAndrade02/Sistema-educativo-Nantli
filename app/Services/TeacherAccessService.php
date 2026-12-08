<?php

namespace App\Services;

use App\Models\InstitutionMembership;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

class TeacherAccessService
{
    public function currentTeacher(): Teacher
    {
        $user = Auth::user();

        abort_unless($user, 401);

        // La contraseña inicial debe cambiarse antes
        // de acceder a la operación académica.
        abort_if($user->must_change_password, 403);

        $institutionId = (int) session('institution_id');
        $membershipId = (int) session(
            'institution_membership_id'
        );

        abort_unless(
            $institutionId > 0 && $membershipId > 0,
            403,
            'La sesión institucional no es válida.'
        );

        // Validar exactamente la membresía que inició sesión.
        $membership = InstitutionMembership::query()
            ->whereKey($membershipId)
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->first();

        abort_unless($membership, 403);

        // Roles específicos de esta institución.
        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless(
            $user->hasRole('docente'),
            403,
            'Esta sección es exclusiva para docentes.'
        );

        // Identificar el expediente docente correspondiente.
        $teacher = Teacher::query()
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->first();

        abort_unless(
            $teacher,
            403,
            'No existe un perfil docente activo.'
        );

        return $teacher;
    }
}
