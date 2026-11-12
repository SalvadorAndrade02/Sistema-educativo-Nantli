<?php

namespace App\Console\Commands;

use App\Models\PlatformAdmin;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreatePlatformAdmin extends Command
{
    protected $signature = 'nantli:create-admin';

    protected $description =
        'Crear un administrador global de Nantli Soluciones';

    public function handle(): int
    {
        $this->info('Nantli Education - Administrador global');

        $name = trim((string) $this->ask('Nombre completo'));

        $email = Str::lower(
            trim((string) $this->ask('Correo electrónico'))
        );

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
            ],
            [
                'name' => ['required', 'string', 'min:3', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
            ]
        );

        if ($validator->fails()) {
            $this->error(
                $validator->errors()->first()
            );

            return self::FAILURE;
        }

        $password = (string) $this->secret(
            'Contraseña segura (mínimo 12 caracteres)'
        );

        $confirmation = (string) $this->secret(
            'Confirmar contraseña'
        );

        if ($password !== $confirmation) {
            $this->error('Las contraseñas no coinciden.');

            return self::FAILURE;
        }

        $passwordValidator = Validator::make(
            ['password' => $password],
            [
                'password' => [
                    'required',
                    Password::min(12)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols(),
                ],
            ]
        );

        if ($passwordValidator->fails()) {
            $this->error(
                $passwordValidator->errors()->first()
            );

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'must_change_password' => false,
            ]);

            PlatformAdmin::create([
                'user_id' => $user->id,
                'role' => 'owner',
                'status' => 'active',
                'created_by' => null,
            ]);
        });

        $this->info(
            'Administrador global creado correctamente.'
        );

        return self::SUCCESS;
    }
}
