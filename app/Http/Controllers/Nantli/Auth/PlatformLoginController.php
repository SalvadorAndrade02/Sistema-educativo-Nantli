<?php

namespace App\Http\Controllers\Nantli\Auth;

use App\Http\Controllers\Controller;
use App\Models\PlatformAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlatformLoginController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            $hasAccess = PlatformAdmin::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'active')
                ->whereIn('role', ['owner', 'admin', 'operator'])
                ->exists();

            if ($hasAccess) {
                return redirect()->route('nantli.dashboard');
            }
        }

        return view('nantli.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(
            trim($credentials['email'])
        );

        $key = 'nantli-login:' . sha1(
            $email . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors([
                    'email' =>
                        'Demasiados intentos. Intenta nuevamente más tarde.',
                ])
                ->onlyInput('email');
        }

        $authenticated = Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
        ]);

        if (!$authenticated) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' =>
                        'Las credenciales no son correctas.',
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        $hasPlatformAccess = PlatformAdmin::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereIn('role', [
                'owner',
                'admin',
                'operator',
            ])
            ->exists();

        if (!$hasPlatformAccess) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' =>
                        'Las credenciales no son correctas.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // El administrador global no selecciona instituciones.
        $request->session()->forget('institution_id');

        setPermissionsTeamId(null);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        RateLimiter::clear($key);

        if ($user->must_change_password) {
            return redirect()->route('nantli.password.edit');
        }

        return redirect()->route('nantli.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        setPermissionsTeamId(null);

        return redirect()->route('nantli.login');
    }
}
