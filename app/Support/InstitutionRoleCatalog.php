<?php

namespace App\Support;

final class InstitutionRoleCatalog
{
    public static function roles(): array
    {
        $allPermissions = [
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

        return [
            'administrador_institucional' => $allPermissions,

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
    }
}
