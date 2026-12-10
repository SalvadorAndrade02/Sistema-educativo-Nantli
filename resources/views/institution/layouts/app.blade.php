<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#145c55">

    <title>
        @yield('title', ($title ?? 'Portal Institucional') . ' | Nantli Education')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @stack('styles')
</head>

@php
$institution = request()->attributes->get('current_institution');
$membership = request()->attributes->get('current_membership');
$user = auth()->user();

$initial = mb_strtoupper(
mb_substr($user->name ?? 'U', 0, 1)
);

$roleLabel = 'Administrador institucional';

$levelLabel = [
'preschool' => 'Preescolar',
'primary' => 'Primaria',
'secondary' => 'Secundaria',
'high_school' => 'Bachillerato',
'university' => 'Universidad',
][$institution?->education_level] ?? 'Institución educativa';

$logoUrl = $institution?->logo_path
? asset('storage/' . $institution->logo_path)
: null;
$canManageAcademic = $institution?->education_level === 'university'
    && $user?->can('academic.configure');
    // Educación básica: preescolar, primaria y secundaria.
$canManageBasicAcademic = in_array(
    $institution?->education_level,
    ['preschool', 'primary', 'secondary'],
    true
) && $user?->can('academic.configure');

// Preparatoria: por ahora únicamente ciclos escolares.
$canManageHighSchoolCycles =
    $institution?->education_level === 'high_school'
    && $user?->can('academic.configure');
$canReviewDocuments = $institution?->education_level === 'university'
    && $user?->can('documents.review');
    $canCorrectGrades = $institution?->education_level === 'university'
    && $user?->can('grades.correct');


$navigationGroups = [
    [
        'title' => 'Inicio',
        'items' => [
            [
                'label' => 'Panel principal',
                'route' => 'institution.dashboard',
                'active' => 'institution.dashboard',
                'icon' => 'dashboard',
            ],
        ],
    ],
];

if ($canManageAcademic) {
    // Personas: consulta y administración de perfiles.
    $navigationGroups[] = [
        'title' => 'Personas',
        'items' => [
            [
                'label' => 'Estudiantes',
                'route' => 'institution.academic.students.index',
                'active' => 'institution.academic.students.*',
                'icon' => 'student',
            ],
            [
                'label' => 'Docentes',
                'route' => 'institution.academic.teachers.index',
                'active' => 'institution.academic.teachers.index',
                'icon' => 'teacher',
            ],
            [
                'label' => 'Padres y tutores',
                'route' => 'institution.academic.guardians.index',
                'active' => 'institution.academic.guardians.*',
                'icon' => 'family',
            ],
        ],
    ];

    $navigationGroups[] = [
    'title' => 'Herramientas',
    'items' => [
        [
            'label' => 'Centro de Gestión Escolar',
            'route' => 'institution.academic.management',
            'active' => 'institution.academic.management',
            'icon' => 'dashboard',
        ],
    ],
];

    // Configuración de la estructura escolar.
    $navigationGroups[] = [
        'title' => 'Organización escolar',
        'items' => [
            [
                'label' => 'Ciclos escolares',
                'route' => 'institution.academic.cycles.index',
                'active' => 'institution.academic.cycles.*',
                'icon' => 'calendar',
            ],
            [
                'label' => 'Programas académicos',
                'route' => 'institution.academic.programs.index',
                'active' => 'institution.academic.programs.*',
                'icon' => 'graduation',
            ],
            [
                'label' => 'Materias',
                'route' => 'institution.academic.subjects.index',
                'active' => 'institution.academic.subjects.*',
                'icon' => 'book',
            ],
            [
                'label' => 'Planes de estudio',
                'route' => 'institution.academic.study-plans.index',
                'active' => 'institution.academic.study-plans.*',
                'icon' => 'layers',
            ],
            [
                'label' => 'Grupos escolares',
                'route' => 'institution.academic.groups.index',
                'active' => 'institution.academic.groups.*',
                'icon' => 'users',
            ],
        ],
    ];

    // Operaciones que relacionan personas con grupos y materias.
    $navigationGroups[] = [
        'title' => 'Asignaciones',
        'items' => [
            [
                'label' => 'Inscribir estudiantes',
                'route' => 'institution.academic.enrollments.index',
                'active' => 'institution.academic.enrollments.*',
                'icon' => 'clipboard',
            ],
            [
                'label' => 'Docentes y materias',
                'route' => 'institution.academic.teachers.assignments',
                'active' => 'institution.academic.teachers.assignments',
                'icon' => 'assignment',
            ],
        ],
    ];

    // Configuración de la evaluación.
    $navigationGroups[] = [
        'title' => 'Evaluación',
        'items' => [
            [
                'label' => 'Reglas de evaluación',
                'route' => 'institution.academic.grading.policy',
                'active' => 'institution.academic.grading.*',
                'icon' => 'chart',
            ],
        ],
    ];
}


if ($canManageBasicAcademic || $canManageHighSchoolCycles) {
    $navigationGroups[] = [
        'title' => 'Personas',
        'items' => [
            [
                'label' => 'Docentes',
                'route' => 'institution.academic.teachers.index',
                'active' => 'institution.academic.teachers.index',
                'icon' => 'teacher',
            ],
            [
                'label' => 'Estudiantes',
                'route' => 'institution.academic.students.index',
                'active' => 'institution.academic.students.*',
                'icon' => 'student',
            ],
        ],
    ];
}

// Inscripciones para educación básica y preparatoria.
// Universidad ya cuenta con esta opción en su navegación.
if ($canManageBasicAcademic || $canManageHighSchoolCycles) {
    $navigationGroups[] = [
        'title' => 'Asignaciones',
        'items' => [
            [
                'label' => 'Inscribir estudiantes',
                'route' => 'institution.academic.enrollments.index',
                'active' => 'institution.academic.enrollments.*',
                'icon' => 'clipboard',
            ],
        ],
    ];
}

if ($canManageBasicAcademic) {
    $navigationGroups[] = [
        'title' => 'Organización escolar',
        'items' => [
            [
                'label' => 'Ciclos escolares',
                'route' => 'institution.academic.cycles.index',
                'active' => 'institution.academic.cycles.*',
                'icon' => 'calendar',
            ],
            [
                'label' => 'Grados y grupos',
                'route' => 'institution.academic.groups.basic',
                'active' => 'institution.academic.groups.basic',
                'icon' => 'users',
            ],
        ],
    ];
}

// Preparatoria utilizará una organización semestral,
// distinta de los grados de educación básica.
if ($canManageHighSchoolCycles) {
    $navigationGroups[] = [
        'title' => 'Organización escolar',
        'items' => [
            [
                'label' => 'Ciclos escolares',
                'route' => 'institution.academic.cycles.index',
                'active' => 'institution.academic.cycles.*',
                'icon' => 'calendar',
            ],
            [
                'label' => 'Programas académicos',
                'route' => 'institution.academic.programs.index',
                'active' => 'institution.academic.programs.*',
                'icon' => 'graduation',
            ],
            [
                'label' => 'Materias',
                'route' => 'institution.academic.subjects.index',
                'active' => 'institution.academic.subjects.*',
                'icon' => 'book',
            ],
            [
                'label' => 'Planes de estudio',
                'route' => 'institution.academic.study-plans.index',
                'active' => 'institution.academic.study-plans.*',
                'icon' => 'layers',
            ],
        ],
    ];
}


if ($canCorrectGrades) {
    // Operación sensible: disponible solo con permiso de corrección.
    $navigationGroups[] = [
        'title' => 'Correcciones académicas',
        'items' => [
            [
                'label' => 'Corregir calificaciones',
                'route' => 'institution.academic.grades.corrections',
                'active' => 'institution.academic.grades.corrections',
                'icon' => 'clipboard',
            ],
        ],
    ];
}

if ($canReviewDocuments) {
    // Operación sensible: disponible solo con permiso de revisión.
    $navigationGroups[] = [
        'title' => 'Documentos escolares',
        'items' => [
            [
                'label' => 'Solicitudes de documentos',
                'route' => 'institution.documents.requests',
                'active' => 'institution.documents.*',
                'icon' => 'documents',
            ],
        ],
    ];
}

// Configuración general de la institución.
$navigationGroups[] = [
    'title' => 'Configuración',
    'items' => [
        [
            'label' => 'Mi institución',
            'route' => 'institution.settings.show',
            'active' => 'institution.settings.*',
            'icon' => 'building',
        ],
    ],
];

@endphp

<body class="min-h-screen bg-[#f4f7f7] font-sans text-slate-900 antialiased">
@include('components.nantli-flash')
    <div class="min-h-screen lg:flex">

        <!-- SIDEBAR DE ESCRITORIO -->
        <aside class="hidden w-64 shrink-0 flex-col bg-[#145c55] text-white lg:sticky lg:top-0 lg:flex lg:h-screen">

            <!-- Identidad institucional -->
            <div class="border-b border-white/10 px-5 py-6">

                <div class="flex items-center gap-3">

                    @if ($logoUrl)
                    <div
                        class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1.5">
                        <img src="{{ $logoUrl }}" alt="Logotipo de {{ $institution->name }}"
                            class="h-full w-full object-contain">
                    </div>
                    @else
                    <div
                        class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/15 font-bold text-white">
                        N
                    </div>
                    @endif

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold leading-5">
                            {{ $institution->name }}
                        </p>

                        <p class="mt-1 text-xs text-emerald-100/80">
                            Nantli Education
                        </p>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-white/10 bg-white/5 px-3 py-3">

                    <p class="text-xs font-semibold text-emerald-100/80">
                        {{ $levelLabel }}
                    </p>

                    <p class="mt-1 font-mono text-xs tracking-wide text-white">
                        CCT: {{ $institution->cct }}
                    </p>
                </div>
            </div>

            <!-- Navegación con scroll oculto -->
            <div class="nantli-sidebar-scroll min-h-0 flex-1 overflow-y-auto px-4 py-6">

                <nav class="space-y-7" aria-label="Navegación institucional">
                    @include('institution.partials.navigation-links', [
                        'mobile' => false,
                    ])
                </nav>
            </div>

            <!-- Usuario y cierre de sesión -->
            <div class="shrink-0 border-t border-white/10 p-4">

                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold">
                        {{ $initial }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">
                            {{ $user->name }}
                        </p>

                        <p class="truncate text-xs text-emerald-100/70">
                            {{ $roleLabel }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('institution.logout') }}" class="mt-3">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-xl border border-white/15 px-4 py-2.5 text-left text-sm font-semibold text-emerald-50 transition hover:bg-white/10">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="min-w-0 flex-1">

            <!-- Encabezado -->
            <header class="relative z-20 border-b border-slate-200 bg-white">

                <div class="flex min-h-20 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">

                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#145c55]">
                            Nantli Education
                        </p>

                        <h1 class="mt-1 truncate text-base font-bold text-[#173b37] sm:text-lg">
                            @yield('header', $title ?? 'Panel institucional')
                        </h1>
                    </div>

                    <!-- Menú del avatar -->
                    <details class="group relative shrink-0">

                        <summary aria-label="Abrir menú de cuenta"
                            class="flex cursor-pointer list-none items-center gap-2 rounded-xl px-2 py-1.5 transition hover:bg-slate-50">
                            <div class="hidden text-right sm:block">
                                <p class="max-w-44 truncate text-sm font-semibold text-slate-700">
                                    {{ $user->name }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $roleLabel }}
                                </p>
                            </div>

                            <div
                                class="flex size-10 items-center justify-center rounded-full bg-emerald-50 font-bold text-[#145c55]">
                                {{ $initial }}
                            </div>

                            <svg width="15" height="15" class="text-slate-400 transition group-open:rotate-180"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>

                        <div
                            class="absolute right-0 top-full z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white py-2 shadow-xl">

                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-[#173b37]">
                                    {{ $user->name }}
                                </p>

                                <p class="mt-1 truncate text-xs text-slate-500">
                                    {{ $user->email }}
                                </p>
                            </div>

                            <div class="px-4 py-3">
                                <p class="text-xs font-semibold text-[#145c55]">
                                    {{ $institution->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $membership->username ?? '' }}
                                </p>
                            </div>


                            <!-- Opciones personales -->
                            <nav aria-label="Opciones de mi cuenta" class="border-t border-slate-100 p-2">
                                <a href="{{ route('institution.profile.edit') }}"
                                    @class([ 'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition'
                                    , 'bg-emerald-50 text-[#145c55]'=> request()->routeIs('institution.profile.edit'),
                                    'text-slate-700 hover:bg-slate-50 hover:text-[#145c55]' =>
                                    !request()->routeIs('institution.profile.edit'),
                                    ])
                                    >
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                    </svg>

                                    Mi perfil
                                </a>

                                <a href="{{ route('institution.profile.password.edit') }}"
                                    @class([ 'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition'
                                    , 'bg-emerald-50 text-[#145c55]'=>
                                    request()->routeIs('institution.profile.password.*'),
                                    'text-slate-700 hover:bg-slate-50 hover:text-[#145c55]' =>
                                    !request()->routeIs('institution.profile.password.*'),
                                    ])
                                    >
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="11" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 10V7a4 4 0 0 1 8 0v3" />
                                    </svg>

                                    Cambiar contraseña
                                </a>
                            </nav>


                            <div class="border-t border-slate-100 p-2">
                                <form method="POST" action="{{ route('institution.logout') }}">
                                    @csrf

                                    <button type="submit"
                                        class="w-full rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                        Cerrar sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>
                </div>

                <!-- Menú móvil -->
                <details class="border-t border-slate-100 lg:hidden">

                    <summary
                        class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-[#145c55] sm:px-6">
                        Menú institucional

                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </summary>
                    <nav aria-label="Navegación móvil" class="max-h-[65vh] space-y-6 overflow-y-auto border-t border-slate-100 bg-white px-4 py-5 sm:px-6">
                        @include('institution.partials.navigation-links', [
                            'mobile' => true,
                        ])
                    </nav>
                </details>
            </header>

            <!-- Contenido de cada módulo -->
            <main class="px-4 py-7 sm:px-6 lg:px-8 lg:py-9">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    @livewireScripts
</body>

</html>