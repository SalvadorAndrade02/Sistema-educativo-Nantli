<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\InstitutionMembership;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class ProvisionInstitutionAdmin extends Command
{
    protected $signature = 'institution:admin
        {slug=escuela-demo-nantli : Identificador de la institución}';

    protected $description =
        'Crear un administrador para una institución existente';

    public function handle(): int
    {
        $institution = Institution::where(
            'slug',
            $this->argument('slug')
        )->first();

        if (!$institution || $institution->status !== 'active') {
            $this->error('La institución no existe o está inactiva.');
            return self::FAILURE;
        }

        $this->info("Institución: {$institution->name}");

        $name = trim((string) $this->ask('Nombre del administrador'));
        $email = strtolower(trim(
            (string) $this->ask('Correo electrónico')
        ));

        $password = $this->secret('Contraseña');
        $confirmation = $this->secret('Confirmar contraseña');

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $confirmation,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(12)
                        ->mixedCase()
                        ->numbers()
                        ->symbols(),
                ],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $role = Role::where(
            'name',
            'administrador_institucional'
        )
            ->where('guard_name', 'web')
            ->where('institution_id', $institution->id)
            ->first();

        if (!$role) {
            $this->error(
                'No existe el rol administrador. Ejecuta el seeder.'
            );

            return self::FAILURE;
        }

        DB::transaction(function () use ($institution, $name, $email, $password, $role) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            InstitutionMembership::create([
                'institution_id' => $institution->id,
                'user_id' => $user->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            setPermissionsTeamId($institution->id);

            try {
                $user->assignRole($role);
            } finally {
                setPermissionsTeamId(null);
            }
        });

        $this->info('Administrador creado correctamente.');

        return self::SUCCESS;
    }
}
