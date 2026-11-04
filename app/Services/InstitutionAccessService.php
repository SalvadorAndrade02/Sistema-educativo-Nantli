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

        $institutionId = (int) session('institution_id');

        if ($institutionId <= 0) {
            throw new AuthorizationException(
                'No hay una institución activa.'
            );
        }

        $membership = InstitutionMembership::query()
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        if (!$membership) {
            throw new AuthorizationException(
                'No tienes acceso a esta institución.'
            );
        }

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        if (!$user->can($permission)) {
            throw new AuthorizationException(
                'No tienes permiso para esta operación.'
            );
        }

        return $institutionId;
    }
}
