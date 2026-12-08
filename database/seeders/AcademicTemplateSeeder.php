<?php

namespace Database\Seeders;

use App\Models\AcademicTemplate;
use Illuminate\Database\Seeder;

class AcademicTemplateSeeder extends Seeder
{
    public function run(): void
    {

        // Preescolar utiliza un modelo de evaluación cualitativa.
        // No se le asigna una escala numérica ni una nota aprobatoria.
        AcademicTemplate::firstOrCreate(
            ['code' => 'PRESCHOOL_DEFAULT'],
            [
                'name' => 'Preescolar',
                'education_level' => 'preschool',
                'description' =>
                    'Plantilla inicial de evaluación cualitativa para preescolar.',
                'version' => 1,
                'is_active' => true,
                'configuration' => [
                    'periods_count' => 3,

                    'assessment' => [
                        'type' => 'qualitative',
                        'review_required' => true,
                    ],

                    'criteria' => [
                        'enabled' => true,
                        'items' => [],
                    ],
                ],
            ]
        );
        $templates = [
            [
                'code' => 'PRIMARY_DEFAULT',
                'name' => 'Primaria',
                'level' => 'primary',
                'periods' => 3,
                'scale_max' => 10,
                'passing_grade' => 6,
                'capture_mode' => 'direct',
            ],
            [
                'code' => 'SECONDARY_DEFAULT',
                'name' => 'Secundaria',
                'level' => 'secondary',
                'periods' => 3,
                'scale_max' => 10,
                'passing_grade' => 6,
                'capture_mode' => 'mixed',
            ],
            [
                'code' => 'HIGH_SCHOOL_DEFAULT',
                'name' => 'Preparatoria',
                'level' => 'high_school',
                'periods' => 3,
                'scale_max' => 10,
                'passing_grade' => 6,
                'capture_mode' => 'weighted',
            ],
            [
                'code' => 'UNIVERSITY_DEFAULT',
                'name' => 'Universidad',
                'level' => 'university',
                'periods' => 2,
                'scale_max' => 100,
                'passing_grade' => 70,
                'capture_mode' => 'weighted',
            ],
        ];

        foreach ($templates as $template) {
            AcademicTemplate::firstOrCreate(
                ['code' => $template['code']],
                [
                    'name' => $template['name'],
                    'education_level' => $template['level'],
                    'description' => 'Plantilla inicial personalizable.',
                    'version' => 1,
                    'is_active' => true,
                    'configuration' => [
                        'periods_count' => $template['periods'],

                        'grading' => [
                            'scale_min' => 0,
                            'scale_max' => $template['scale_max'],
                            'passing_grade' => $template['passing_grade'],
                            'decimal_places' => 1,
                            'rounding_mode' => 'half_up',
                            'capture_mode' => $template['capture_mode'],
                            'review_required' => true,
                        ],

                        'criteria' => [
                            'enabled' => $template['capture_mode']
                                !== 'direct',
                            'items' => [],
                        ],
                    ],
                ]
            );
        }

        $this->command->info(
            'Plantillas académicas iniciales disponibles.'
        );
    }
}

