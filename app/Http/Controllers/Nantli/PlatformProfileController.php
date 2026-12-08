<?php

namespace App\Http\Controllers\Nantli;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PlatformProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('nantli.profile.edit', [
            'user' => $request->user(),
            'platformAdmin' => $request->attributes->get(
                'platform_admin'
            ),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),
            'email' => mb_strtolower(trim(
                (string) $request->input('email', '')
            )),
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ]);

        $emailChanged = $data['email'] !== $user->email;

        // Cambiar el correo requiere verificar
        // nuevamente la identidad del usuario.
        if ($emailChanged) {
            $request->validate([
                'current_password' => [
                    'required',
                    'current_password',
                ],
            ]);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];

        if ($emailChanged) {
            // Si posteriormente habilitamos la verificación
            // de correo, tendrá que verificarse otra vez.
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('nantli.profile.edit')
            ->with(
                'success',
                'Tu información personal se actualizó correctamente.'
            );
    }

    public function editPassword(Request $request): View
    {
        return view('nantli.profile.password');
    }

    public function updatePassword(
        Request $request
    ): RedirectResponse {
        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $user = $request->user();

        if (
            Hash::check(
                $data['password'],
                $user->password
            )
        ) {
            throw ValidationException::withMessages([
                'password' =>
                    'La nueva contraseña debe ser diferente '
                    . 'de tu contraseña actual.',
            ]);
        }

        $user->password = $data['password'];
        $user->save();

        $request->session()->regenerate();

        return redirect()
            ->route('nantli.profile.password.edit')
            ->with(
                'success',
                'Tu contraseña se actualizó correctamente.'
            );
    }
}
