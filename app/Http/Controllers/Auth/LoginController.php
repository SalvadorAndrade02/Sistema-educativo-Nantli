<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\InstitutionMembership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $key = 'login:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'email' => 'Demasiados intentos. Intenta más tarde.',
            ])->onlyInput('email');
        }

        if (
            !Auth::attempt([
                'email' => $email,
                'password' => $credentials['password'],
            ])
        ) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'email' => 'Las credenciales no son correctas.',
            ])->onlyInput('email');
        }

        $user = Auth::user();


        $memberships = InstitutionMembership::query()
            ->with('institution')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas('institution', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('id')
            ->get();

        $membership = $memberships->first(function ($membership) use ($user) {

            // Establecer el equipo de la institución candidata.
            setPermissionsTeamId($membership->institution_id);

            // Spatie conserva relaciones cargadas en memoria.
            // Debemos limpiar el estado al cambiar de institución.
            $user->unsetRelation('roles');
            $user->unsetRelation('permissions');

            // Comprobamos que el usuario tenga algún rol
            // asignado en el contexto institucional actual.
            return $user->roles()->exists();
        });


        if (!$membership) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'email' => 'No tienes acceso institucional activo.',
            ])->onlyInput('email');
        }


        $request->session()->regenerate();

        $request->session()->put(
            'institution_id',
            $membership->institution_id
        );

        // Establecer el contexto de permisos institucional.
        setPermissionsTeamId($membership->institution_id);

        // Limpiar los roles y permisos previamente cargados.
        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        RateLimiter::clear($key);

        // Identificar el rol dentro de la institución seleccionada.
        if ($user->hasRole('docente')) {
            return redirect()->route('teacher.dashboard');
        }

        if ($user->hasRole('alumno')) {
            return redirect()->route('student.dashboard');
        }

        if ($user->hasRole('tutor')) {
            return redirect()->route('guardian.dashboard');
        }

        // Los administradores conservan su panel habitual.
        return redirect()->route('dashboard');

    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
