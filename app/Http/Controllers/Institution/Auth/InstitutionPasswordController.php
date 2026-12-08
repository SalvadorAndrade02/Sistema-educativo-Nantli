<?php

namespace App\Http\Controllers\Institution\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InstitutionPasswordController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        if (!$request->user()->must_change_password) {
            return redirect()->route('institution.home');
        }

        return view('institution.auth.change-password', [
            'institution' => $request->attributes->get(
                'current_institution'
            ),
        ]);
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
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $user = $request->user();

        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'La contraseña nueva debe ser diferente de la inicial.',
            ]);
        }

        $user->update([
            'password' => $data['password'],
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('institution.home')
            ->with(
                'success',
                'Tu contraseña se actualizó correctamente.'
            );
    }
}
