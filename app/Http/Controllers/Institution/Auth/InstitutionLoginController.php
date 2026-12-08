<?php

namespace App\Http\Controllers\Institution\Auth;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InstitutionLoginController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            if (
                $request->session()->has('institution_id')
                && $request->session()->has('institution_membership_id')
            ) {
                return redirect()->route('institution.home');
            }

            return redirect()->route('nantli.dashboard');
        }

        return view('institution.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        // Evitamos cambiar de contexto sin cerrar
        // primero la sesión existente.
        if (Auth::check()) {
            if (
                $request->session()->has('institution_id')
                && $request->session()->has('institution_membership_id')
            ) {
                return redirect()->route('institution.home');
            }

            return redirect()->route('nantli.dashboard');
        }

        $data = $request->validate([
            'cct' => ['required', 'string', 'size:10'],
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $cct = Str::upper(trim($data['cct']));
        $username = trim($data['username']);

        $key = 'institution-login:' . hash(
            'sha256',
            $cct . '|' . $username . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'login' => 'Demasiados intentos. Inténtalo más tarde.',
            ]);
        }

        $institution = Institution::query()
            ->where('cct', $cct)
            ->where('status', 'active')
            ->first();

        $membership = $institution
            ? DB::table('institution_memberships')
                ->where('institution_id', $institution->id)
                ->where('username', $username)
                ->where('status', 'active')
                ->first()
            : null;

        $user = $membership
            ? User::find($membership->user_id)
            : null;

        if (
            !$institution
            || !$membership
            || !$user
            || !Hash::check($data['password'], $user->password)
        ) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'login' => 'Los datos de acceso son incorrectos o la cuenta no está disponible.',
            ]);
        }

        RateLimiter::clear($key);

        Auth::login($user);

        $request->session()->regenerate();

        $request->session()->put(
            'institution_id',
            $institution->id
        );

        $request->session()->put(
            'institution_membership_id',
            $membership->id
        );

        setPermissionsTeamId($institution->id);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        return redirect()->route(
            $user->must_change_password
            ? 'institution.password.edit'
            : $this->homeRouteFor($user, (int) $institution->id)
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        setPermissionsTeamId(null);

        return redirect()->route('institution.login');
    }

    private function homeRouteFor(User $user, int $institutionId): string
    {
        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        if ($user->hasRole('administrador_institucional')) {
            return 'institution.dashboard';
        }

        if ($user->hasRole('docente')) {
            return 'institution.teacher.dashboard';
        }

        // Entrada provisional para los demás roles,
        // mientras migramos sus respectivos portales.
        return 'institution.profile.edit';
    }
}
