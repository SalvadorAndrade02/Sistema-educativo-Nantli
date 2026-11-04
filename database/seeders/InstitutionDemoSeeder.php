<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class InstitutionDemoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $institution = Institution::firstOrCreate(
            ['slug' => 'escuela-demo-nantli'],
            [
                'name' => 'Escuela Demostración Nantli',
                'code' => 'NANTLI-DEMO',
                'status' => 'active',
                'timezone' => 'America/Mexico_City',
            ]
        );

        $permissions = [
            'dashboard.view',
            'institution.configure',

            'users.view',
            'users.create',
            'users.update',

            'academic.configure',
            'academic.view',

            'students.view',
            'students.create',
            'students.update',

            'teachers.view',
            'teachers.assign',

            'grades.view',
            'grades.capture',
            'grades.submit',
            'grades.review',
            'grades.publish',
            'grades.correct',

            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'administrador_institucional' => $permissions,

            'control_escolar' => [
                'dashboard.view',
                'academic.view',
                'students.view',
                'students.create',
                'students.update',
                'teachers.view',
                'grades.view',
                'grades.review',
                'grades.publish',
                'grades.correct',
                'reports.view',
            ],

            'docente' => [
                'dashboard.view',
                'academic.view',
                'students.view',
                'grades.view',
                'grades.capture',
                'grades.submit',
            ],

            'tutor_academico' => [
                'dashboard.view',
                'academic.view',
                'students.view',
                'grades.view',
                'reports.view',
            ],

            'familiar' => [
                'dashboard.view',
                'grades.view',
                'reports.view',
            ],

            'alumno' => [
                'dashboard.view',
                'grades.view',
                'reports.view',
            ],
        ];

        foreach ($roles as $name => $rolePermissions) {
            $role = Role::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
                'institution_id' => $institution->id,
            ]);

            $role->syncPermissions($rolePermissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command->info(
            "Institución y roles configurados: {$institution->name}"
        );
    }
}
