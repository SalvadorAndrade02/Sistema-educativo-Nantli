<?php

namespace App\Http\Middleware;

use App\Models\PlatformAdmin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlatformAdmin
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        abort_unless($user, 401);

        $platformAdmin = PlatformAdmin::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereIn('role', [
                'owner',
                'admin',
                'operator',
            ])
            ->first();

        abort_unless(
            $platformAdmin,
            403,
            'No tienes acceso a la consola de Nantli Soluciones.'
        );

        // Esta consola no trabaja bajo una institución.
        setPermissionsTeamId(null);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        $request->session()->forget('institution_id');

        $request->attributes->set(
            'platform_admin',
            $platformAdmin
        );

        // Los usuarios con contraseña inicial pendiente
        // solo pueden cambiarla o cerrar sesión.
        if (
            $user->must_change_password
            && !$request->routeIs(
                'nantli.password.edit',
                'nantli.password.update',
                'nantli.logout'
            )
        ) {
            return redirect()->route('nantli.password.edit');
        }

        return $next($request);
    }
}
