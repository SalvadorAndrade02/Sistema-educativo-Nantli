<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InstitutionProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('institution.profile.edit', [
            'user' => $request->user(),
            'institution' => $request->attributes->get(
                'current_institution'
            ),
            'membership' => $request->attributes->get(
                'current_membership'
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
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $emailChanged = $data['email'] !== $user->email;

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
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('institution.profile.edit')
            ->with(
                'success',
                'Tu información personal se actualizó correctamente.'
            );
    }

    public function editPassword(Request $request): View
    {
        return view('institution.profile.password');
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

        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'La nueva contraseña debe ser diferente de la actual.',
            ]);
        }

        // El modelo User ya tiene el cast "hashed".
        $user->password = $data['password'];
        $user->save();

        $request->session()->regenerate();

        return redirect()
            ->route('institution.profile.password.edit')
            ->with(
                'success',
                'Tu contraseña se actualizó correctamente.'
            );
    }
}
