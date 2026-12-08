<?php

return [
    'preschool' => [
        'name' => 'Preescolar',
        'organization' => 'grade',
        'grade_label' => 'Grado',
        'grades' => [1, 2, 3],
        'uses_study_programs' => false,
        'uses_semesters' => false,
        'evaluation_type' => 'qualitative',
    ],

    'primary' => [
        'name' => 'Primaria',
        'organization' => 'grade',
        'grade_label' => 'Grado',
        'grades' => [1, 2, 3, 4, 5, 6],
        'uses_study_programs' => false,
        'uses_semesters' => false,
        'evaluation_type' => 'numeric',
    ],

    'secondary' => [
        'name' => 'Secundaria',
        'organization' => 'grade',
        'grade_label' => 'Grado',
        'grades' => [1, 2, 3],
        'uses_study_programs' => false,
        'uses_semesters' => false,
        'evaluation_type' => 'numeric',
    ],

    'high_school' => [
        'name' => 'Preparatoria',
        'organization' => 'semester',
        'grade_label' => 'Semestre',
        'grades' => [],
        'uses_study_programs' => true,
        'uses_semesters' => true,
        'evaluation_type' => 'numeric',
    ],

    'university' => [
        'name' => 'Universidad',
        'organization' => 'semester',
        'grade_label' => 'Semestre',
        'grades' => [],
        'uses_study_programs' => true,
        'uses_semesters' => true,
        'evaluation_type' => 'numeric',
    ],
];
