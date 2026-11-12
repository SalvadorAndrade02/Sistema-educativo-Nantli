<?php

namespace App\Services;

use App\Models\Institution;
use App\Models\InstitutionMembership;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

class RegisterInstitutionService
{
    public function __construct(
        private readonly InstitutionRoleProvisioner $roleProvisioner
    ) {
    }

    public function register(
        array $data,
        ?UploadedFile $logo = null
    ): Institution {
        $logoPath = null;

        // Guardamos el archivo antes de iniciar la transacción.
        // Si falla la base de datos, eliminaremos el archivo.
        if ($logo) {
            $logoPath = $logo->store(
                'institutions/logos',
                'public'
            );

            if (!$logoPath) {
                throw new \RuntimeException(
                    'No fue posible almacenar el logotipo.'
                );
            }
        }

        try {
            $institution = DB::transaction(function () use ($data, $logoPath) {
                $institution = Institution::create([
                    'name' => $data['institution_name'],
                    'slug' => Str::slug(
                        $data['institution_name']
                    ) . '-' . Str::lower(Str::random(8)),
                    'cct' => $data['cct'],
                    'education_level' => $data['education_level'],
                    'logo_path' => $logoPath,
                    'status' => 'active',
                    'timezone' => 'America/Mexico_City',
                ]);

                $administratorRole = $this
                    ->roleProvisioner
                    ->provision($institution);

                $user = User::create([
                    'name' => $data['representative_name'],
                    'email' => $data['email'],

                    // El modelo User ya aplica el cast "hashed".
                    'password' => $data['password'],

                    'must_change_password' => true,
                ]);

                InstitutionMembership::create([
                    'institution_id' => $institution->id,
                    'user_id' => $user->id,
                    'username' => $data['username'],
                    'status' => 'active',
                    'joined_at' => now(),
                ]);

                $previousTeamId = getPermissionsTeamId();

                try {
                    setPermissionsTeamId($institution->id);

                    $user->unsetRelation('roles');
                    $user->unsetRelation('permissions');

                    $user->assignRole($administratorRole);
                } finally {
                    setPermissionsTeamId($previousTeamId);
                }

                return $institution;
            });

        } catch (Throwable $exception) {
            if ($logoPath !== null) {
                Storage::disk('public')->delete($logoPath);
            }

            app(PermissionRegistrar::class)
                ->forgetCachedPermissions();

            throw $exception;
        }

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return $institution;
    }
}
