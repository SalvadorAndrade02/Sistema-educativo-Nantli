<?php

namespace App\Http\Controllers\Nantli\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PlatformPasswordController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        if (!$request->user()->must_change_password) {
            return redirect()->route('nantli.dashboard');
        }

        return view('nantli.auth.change-password');
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->must_change_password,
            403
        );

        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        if (
            Hash::check(
                $data['password'],
                $request->user()->password
            )
        ) {
            throw ValidationException::withMessages([
                'password' =>
                    'La nueva contraseña debe ser distinta '
                    . 'de la contraseña inicial.',
            ]);
        }

        $request->user()->update([
            'password' => $data['password'],
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('nantli.dashboard')
            ->with(
                'success',
                'Tu contraseña se actualizó correctamente.'
            );
    }
}
