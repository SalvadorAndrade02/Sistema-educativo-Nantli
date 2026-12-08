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
            'documents.request',
            'documents.review',
            'documents.issue',
            'documents.revoke',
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
                'documents.review',
                'documents.issue',
                'documents.revoke',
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
                'documents.request',
            ],

            'alumno' => [
                'dashboard.view',
                'grades.view',
                'reports.view',
                'documents.request',
            ],
        ];
    }
}
