@php
    $sections = [
        [
            'title' => 'Personas y comunidad escolar',
            'description' => 'Administra a las personas que forman parte de la institución.',
            'items' => [
                [
                    'title' => 'Registrar estudiantes',
                    'description' => 'Da de alta alumnos y consulta sus expedientes.',
                    'help' => 'Empieza por registrar al estudiante antes de inscribirlo.',
                    'route' => 'institution.academic.students.index',
                    'keywords' => 'alumno estudiante registrar alta expediente matrícula',
                    'action' => 'Gestionar estudiantes',
                ],
                [
                    'title' => 'Registrar docentes',
                    'description' => 'Administra profesores y sus cuentas institucionales.',
                    'help' => 'Después podrás asignarles materias y grupos.',
                    'route' => 'institution.academic.teachers.index',
                    'keywords' => 'profesor maestro docente registrar alta',
                    'action' => 'Gestionar docentes',
                ],
                [
                    'title' => 'Padres y tutores',
                    'description' => 'Registra familiares y administra su información.',
                    'help' => 'Para relacionarlos con un alumno, consulta también su expediente.',
                    'route' => 'institution.academic.guardians.index',
                    'keywords' => 'padre papá mama mamá familiar tutor vincular hijo',
                    'action' => 'Gestionar familiares',
                ],
            ],
        ],
        [
            'title' => 'Inscripciones y asignaciones',
            'description' => 'Relaciona estudiantes, docentes, materias y grupos.',
            'items' => [
                [
                    'title' => 'Inscribir estudiantes',
                    'description' => 'Asigna estudiantes a un grupo y ciclo escolar.',
                    'help' => 'Necesitas un estudiante registrado y un grupo disponible.',
                    'route' => 'institution.academic.enrollments.index',
                    'keywords' => 'inscribir alumno inscripción ciclo grupo asignar',
                    'action' => 'Abrir inscripciones',
                ],
                [
                    'title' => 'Asignar materias a docentes',
                    'description' => 'Indica qué materia impartirá cada profesor y en qué grupo.',
                    'help' => 'Registra primero al docente, las materias y los grupos.',
                    'route' => 'institution.academic.teachers.assignments',
                    'keywords' => 'asignar materia profesor maestro docente grupo clase',
                    'action' => 'Abrir asignaciones',
                ],
                [
                    'title' => 'Consultar grupos',
                    'description' => 'Revisa los grupos disponibles en la institución.',
                    'help' => 'Los grupos permiten organizar las inscripciones y asignaciones.',
                    'route' => 'institution.academic.groups.index',
                    'keywords' => 'grupo salón carrera materia estudiantes',
                    'action' => 'Gestionar grupos',
                ],
            ],
        ],
        [
            'title' => 'Organización y evaluación',
            'description' => 'Configura la estructura académica y las reglas de calificación.',
            'items' => [
                [
                    'title' => 'Ciclos escolares',
                    'description' => 'Consulta y administra los ciclos de la institución.',
                    'help' => 'Los ciclos organizan grupos, periodos e inscripciones.',
                    'route' => 'institution.academic.cycles.index',
                    'keywords' => 'ciclo escolar parcial periodo calendario',
                    'action' => 'Ver ciclos',
                ],
                [
                    'title' => 'Materias',
                    'description' => 'Administra el catálogo de asignaturas.',
                    'help' => 'Las materias se relacionan con planes y docentes.',
                    'route' => 'institution.academic.subjects.index',
                    'keywords' => 'asignatura clase catálogo programa materia',
                    'action' => 'Ver materias',
                ],
                [
                    'title' => 'Reglas de evaluación',
                    'description' => 'Consulta la escala y las reglas de calificación.',
                    'help' => 'Configura las reglas antes de iniciar la captura de notas.',
                    'route' => 'institution.academic.grading.policy',
                    'keywords' => 'calificación nota promedio evaluación escala aprobar',
                    'action' => 'Ver reglas',
                ],
            ],
        ],
    ];

    $specialActions = [];

    if (auth()->user()?->can('grades.correct')) {
        $specialActions[] = [
            'title' => 'Corregir calificaciones',
            'description' => 'Regulariza notas mediante una corrección autorizada.',
            'help' => 'Las correcciones de periodos publicados requieren motivo y auditoría.',
            'route' => 'institution.academic.grades.corrections',
            'keywords' => 'corregir calificación nota parcial pendiente regularización',
            'action' => 'Abrir correcciones',
        ];
    }

    if (auth()->user()?->can('documents.review')) {
        $specialActions[] = [
            'title' => 'Solicitudes de documentos',
            'description' => 'Revisa solicitudes de boletas y kardex oficiales.',
            'help' => 'Desde esta sección se revisan las solicitudes institucionales.',
            'route' => 'institution.documents.requests',
            'keywords' => 'documento boleta kardex pdf solicitud emitir rechazar',
            'action' => 'Revisar solicitudes',
        ];
    }

    if (count($specialActions) > 0) {
        $sections[] = [
            'title' => 'Operaciones administrativas',
            'description' => 'Herramientas disponibles según tus permisos.',
            'items' => $specialActions,
        ];
    }
@endphp

<div class="mx-auto max-w-7xl space-y-7 pb-8" x-data="{ query: '' }">
    {{-- Encabezado --}}
    <header class="space-y-3">
        <nav aria-label="Ruta de navegación" class="text-sm text-slate-500">
            <a href="{{ route('institution.dashboard') }}" class="hover:text-[#145c55]">
                Inicio
            </a>
            <span aria-hidden="true" class="mx-2">/</span>
            <span class="font-medium text-slate-700">
                Centro de Gestión Escolar
            </span>
        </nav>

        <div>
            <p class="text-sm font-semibold text-[#145c55]">
                Gestión institucional
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                ¿Qué necesitas hacer hoy?
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Encuentra las tareas más frecuentes y conoce qué necesitas
                antes de realizarlas.
            </p>
        </div>
    </header>

    {{-- Buscador de funciones --}}
    <section aria-label="Buscar funciones escolares"
        class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <label for="school-action-search" class="mb-2 block text-sm font-semibold text-slate-800">
            Buscar una función
        </label>

        <div class="relative">
            <svg class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m16 16 5 5"></path>
            </svg>

            <input id="school-action-search" type="search" x-model.debounce.150ms="query"
                placeholder="Ej. asignar docente, vincular padre, calificaciones..." autocomplete="off"
                class="min-h-12 w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#145c55] focus:ring-2 focus:ring-[#145c55]/15">
        </div>

        <p class="mt-2 text-xs text-slate-500">
            Puedes buscar por actividad o por palabras como alumno,
            materia, docente, familiar o boleta.
        </p>
    </section>

    {{-- Secciones --}}
    @foreach ($sections as $section)
        <section aria-labelledby="management-section-{{ $loop->index }}" class="space-y-4">
            <div class="space-y-1">
                <h2 id="management-section-{{ $loop->index }}" class="text-lg font-bold text-slate-900 sm:text-xl">
                    {{ $section['title'] }}
                </h2>

                <p class="text-sm text-slate-500">
                    {{ $section['description'] }}
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($section['items'] as $item)
                    <a href="{{ route($item['route']) }}" x-show="
                                    query.trim() === '' ||
                                    @js(mb_strtolower(
                                        $item['title'] . ' ' .
                                        $item['description'] . ' ' .
                                        $item['keywords']
                                    )).includes(query.trim().toLocaleLowerCase('es'))
                                "
                        class="group flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#145c55]/40 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#145c55]">
                        <div>
                            <div class="mb-4 flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-[#145c55]">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="5" width="16" height="14" rx="2"></rect>
                                    <path d="M8 10h8M8 14h5"></path>
                                </svg>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 group-hover:text-[#145c55]">
                                {{ $item['title'] }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                {{ $item['description'] }}
                            </p>

                            <p class="mt-4 border-l-2 border-emerald-200 pl-3 text-xs leading-5 text-slate-500">
                                {{ $item['help'] }}
                            </p>
                        </div>

                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#145c55]">
                            {{ $item['action'] }}
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Orientación para nuevos usuarios --}}
    <aside class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5 sm:p-6">
        <h2 class="text-base font-bold text-[#145c55]">
            ¿Es tu primera vez configurando una escuela?
        </h2>

        <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-700">
            Primero configura el ciclo, las materias y los grupos.
            Después registra a docentes y alumnos, realiza las
            asignaciones e inscripciones y finalmente comienza
            las evaluaciones.
        </p>
    </aside>
</div>