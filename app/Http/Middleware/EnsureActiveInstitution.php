<?php

namespace App\Http\Middleware;

use App\Models\InstitutionMembership;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveInstitution
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        $institutionId = $request->session()
            ->get('institution_id');

        if (!$institutionId) {
            abort(403, 'No hay una institución seleccionada.');
        }

        $membership = InstitutionMembership::query()
            ->with('institution')
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->first();

        if (!$membership) {
            abort(403, 'No tienes acceso a esta institución.');
        }

        setPermissionsTeamId($membership->institution_id);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        if (
            !$user->hasAnyRole([
                'administrador_institucional',
                'control_escolar',
                'docente',
                'tutor_academico',
                'familiar',
                'alumno',
            ])
        ) {
            abort(403, 'No tienes un rol institucional válido.');
        }

        $request->attributes->set(
            'institution',
            $membership->institution
        );

        return $next($request);
    }
}
