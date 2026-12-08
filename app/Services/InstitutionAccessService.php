<?php

namespace App\Services;

use App\Models\InstitutionMembership;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;

class InstitutionAccessService
{
    public function authorize(string $permission): int
    {
        $user = Auth::user();

        if (!$user) {
            throw new AuthorizationException(
                'Debes iniciar sesión.'
            );
        }

        // El cambio obligatorio debe completarse antes
        // de realizar cualquier operación académica.
        if ($user->must_change_password) {
            throw new AuthorizationException(
                'Debes actualizar tu contraseña antes de continuar.'
            );
        }

        $institutionId = (int) session('institution_id');
        $membershipId = (int) session(
            'institution_membership_id'
        );

        // Exigimos el contexto completo generado
        // por el nuevo inicio de sesión institucional.
        if ($institutionId <= 0 || $membershipId <= 0) {
            throw new AuthorizationException(
                'No existe una sesión institucional válida.'
            );
        }

        // La membresía debe coincidir exactamente
        // con la institución, el usuario y la sesión.
        $membership = InstitutionMembership::query()
            ->whereKey($membershipId)
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->first();

        if (!$membership) {
            throw new AuthorizationException(
                'No tienes acceso a esta institución.'
            );
        }

        // Activamos el contexto correcto de Spatie.
        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        // Ninguna acción debe ejecutarse sin permiso.
        if (!$user->can($permission)) {
            throw new AuthorizationException(
                'No tienes permiso para esta operación.'
            );
        }

        return $institutionId;
    }
}
