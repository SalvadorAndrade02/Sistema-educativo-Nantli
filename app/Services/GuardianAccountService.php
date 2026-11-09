<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class GuardianAccountService
{
    private function institutionId(): int
    {
        return app(InstitutionAccessService::class)
            ->authorize('academic.configure');
    }


    public function register(array $data): array
    {
        $institutionId = $this->institutionId();

        $name = trim($data['name']);
        $email = mb_strtolower(trim($data['email']));

        // Los datos de contraseña se validan también
        // en el servicio, no solamente en Livewire.
        $validated = \Illuminate\Support\Facades\Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $data['password'] ?? null,
                'password_confirmation' =>
                    $data['password_confirmation'] ?? null,
            ],
            [
                'name' => ['required', 'string', 'min:3', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    \Illuminate\Validation\Rules\Password::min(12)
                        ->letters()
                        ->numbers(),
                ],
            ]
        )->validate();

        try {
            $user = DB::transaction(function () use ($institutionId, $validated) {
                $existing = User::query()
                    ->where('email', $validated['email'])
                    ->exists();

                if ($existing) {
                    throw ValidationException::withMessages([
                        'guardianEmail' =>
                            'Este correo ya está registrado.',
                    ]);
                }

                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make(
                        $validated['password']
                    ),
                ]);

                // Mantén aquí la misma lógica de creación
                // de membresías que usa ManageStudents.
                DB::table('institution_memberships')
                    ->insert([
                        'institution_id' => $institutionId,
                        'user_id' => $user->id,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                setPermissionsTeamId($institutionId);

                $user->assignRole('tutor');

                return $user;
            }, 3);
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23000') {
                throw ValidationException::withMessages([
                    'guardianEmail' =>
                        'No se pudo completar el registro. Verifica el correo y la membresía institucional.',
                ]);
            }

            throw $exception;
        }

        return [
            'user' => $user,
        ];
    }

}
