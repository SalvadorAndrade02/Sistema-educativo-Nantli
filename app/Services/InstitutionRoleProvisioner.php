<?php

namespace App\Services;

use App\Models\Institution;
use App\Support\InstitutionRoleCatalog;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class InstitutionRoleProvisioner
{
    public function provision(Institution $institution): Role
    {
        $roles = InstitutionRoleCatalog::roles();

        $permissionNames = collect($roles)
            ->flatten()
            ->unique()
            ->values();

        foreach ($permissionNames as $permissionName) {
            Permission::findOrCreate(
                $permissionName,
                'web'
            );
        }

        $previousTeamId = getPermissionsTeamId();

        try {
            setPermissionsTeamId($institution->id);

            $administratorRole = null;

            foreach ($roles as $roleName => $rolePermissions) {
                $role = Role::firstOrCreate([
                    'name' => $roleName,
                    'guard_name' => 'web',
                    'institution_id' => $institution->id,
                ]);

                $role->syncPermissions($rolePermissions);

                if ($roleName === 'administrador_institucional') {
                    $administratorRole = $role;
                }
            }

            if (!$administratorRole) {
                throw new \RuntimeException(
                    'No se pudo crear el rol administrador institucional.'
                );
            }

            return $administratorRole;
        } finally {
            setPermissionsTeamId($previousTeamId);
        }
    }
}
