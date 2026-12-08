<?php

namespace App\Http\Middleware;

use App\Models\Institution;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\RedirectResponse;

class EnsureInstitutionAccess
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('institution.login');
        }

        $institutionId = $request->session()->get(
            'institution_id'
        );

        $membershipId = $request->session()->get(
            'institution_membership_id'
        );

        if (!$institutionId || !$membershipId) {
            abort(403, 'No existe un contexto institucional válido.');
        }

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->where('status', 'active')
            ->first();

        if (!$institution) {
            return $this->revokeAccess($request);
        }

        $membership = DB::table('institution_memberships')
            ->where('id', $membershipId)
            ->where('institution_id', $institution->id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$membership) {
            return $this->revokeAccess($request);
        }

        setPermissionsTeamId($institution->id);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        $request->attributes->set(
            'current_institution',
            $institution
        );

        $request->attributes->set(
            'current_membership',
            $membership
        );

        // Bloquear la operación normal hasta que
        // se cambie la contraseña inicial.
        if (
            $user->must_change_password
            && !$request->routeIs(
                'institution.password.edit',
                'institution.password.update',
                'institution.logout'
            )
        ) {
            return redirect()->route('institution.password.edit');
        }

        return $next($request);
    }

    private function revokeAccess(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        setPermissionsTeamId(null);

        return redirect()
            ->route('institution.login')
            ->withErrors([
                'login' => 'El acceso institucional ya no está disponible.',
            ]);
    }
}
