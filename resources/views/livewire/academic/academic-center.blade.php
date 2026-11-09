<div class="mx-auto max-w-7xl space-y-7">

    {{-- Encabezado --}}

    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-sky-700">
                Gestión académica
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                Centro académico
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Administra tus ciclos, grupos y operaciones escolares.
            </p>
        </div>


        <a href="{{ route('academic.cycles.index') }}"
            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">
            <span aria-hidden="true">+</span>
            Gestionar ciclos escolares
        </a>


    </header>


    {{-- Selección de ciclo --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <label for="academic-center-cycle" class="mb-2 block text-sm font-semibold text-slate-700">
            Ciclo escolar
        </label>

        <select id="academic-center-cycle" wire:model.change.live="selectedCycleId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm sm:max-w-xl">

            <option value="">Selecciona un ciclo</option>

            @foreach ($cycles as $availableCycle)
                <option value="{{ $availableCycle->id }}">
                    {{ $availableCycle->name }}
                    · {{ $availableCycle->code }}
                </option>
            @endforeach
        </select>

    </section>

    @if ($cycle)

        {{-- Resumen del ciclo --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                        Ciclo seleccionado
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        {{ $cycle->name }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $cycle->code }}
                    </p>
                </div>

                <span @class([
                    'rounded-full px-3 py-1 text-xs font-semibold',
                    'bg-emerald-50 text-emerald-700' => $cycle->status === 'active',
                    'bg-amber-50 text-amber-700' => $cycle->status === 'draft',
                    'bg-slate-100 text-slate-600' => !in_array($cycle->status, ['draft', 'active']),
                ])>
                    {{ match ($cycle->status) { 'draft' => 'En preparación', 'active' => 'Activo', default => 'Finalizado o inactivo', } }}
                </span>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Grupos
                    </p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ $stats['groups'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Periodos
                    </p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ $stats['periods'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Docentes asignados
                    </p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ $stats['teachers'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        Inscripciones activas
                    </p>
                    <p class="mt-2 text-3xl font-bold">
                        {{ $stats['enrollments'] }}
                    </p>
                </div>
            </div>

        </section>

        {{-- Estado de configuración --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <h2 class="text-lg font-bold text-slate-900">
                Estado de configuración
            </h2>

            <div class="mt-5 space-y-3">

                <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">
                    <div>
                        <p class="font-semibold text-sm">
                            Estructura académica
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Grupos y planes de estudio.
                        </p>
                    </div>

                    <span class="text-sm font-semibold text-slate-700">
                        {{ $stats['groups'] }}
                        grupos
                    </span>
                </div>

                <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">
                    <div>
                        <p class="font-semibold text-sm">
                            Reglas de evaluación
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Escala y ponderaciones.
                        </p>
                    </div>

                    <span @class([
                        'rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-emerald-50 text-emerald-700' => $cycle->gradingPolicy,
                        'bg-amber-50 text-amber-700' => !$cycle->gradingPolicy,
                    ])>
                        {{ $cycle->gradingPolicy ? 'Configuradas' : 'Pendientes' }}
                    </span>
                </div>

                @if ($cycle->status === 'draft' && $review)

                    <div
                        class="rounded-xl border p-4{{ $review['ready'] ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50' }}">
                        <p class="font-semibold text-sm{{ $review['ready'] ? 'text-emerald-800' : 'text-amber-800' }}">
                            {{ $review['ready'] ? 'El ciclo cumple los requisitos de activación.' : 'El ciclo requiere ajustes antes de activarse.' }}
                        </p>
                        @if (!$review['ready'])
                            <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-amber-800">
                                @foreach (array_slice($review['errors'], 0, 4) as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                            @if (count($review['errors']) > 4)
                                <p class="mt-2 text-xs text-amber-700">
                                    Revisa todos los detalles en
                                    Activación del ciclo.
                                </p>
                            @endif
                        @endif
                    </div>

                @endif

            </div>
        </section>


        {{-- Navegación contextual del ciclo --}}
        <nav aria-label="Herramientas del ciclo escolar"
            class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">

            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">
                    Administrar este ciclo
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Trabajando con {{ $cycle->code }}
                </p>
            </div>

            <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">

                <a href="{{ route('academic.grading.policy', ['cycle' => $cycle->id]) }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Reglas de evaluación
                </a>

                <a href="{{ route('academic.cycles.activation', ['cycle' => $cycle->id]) }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Activación del ciclo
                </a>

                <a href="{{ route('academic.enrollments.index', ['cycle' => $cycle->id]) }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Inscripciones
                </a>

                <a href="{{ route('academic.cycles.prepare', ['cycle' => $cycle->id,]) }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">
                    {{ $cycle->status === 'draft' ? 'Continuar preparación' : 'Consultar preparación' }}
                </a>

                <a href="{{ route('academic.grades.publications', ['cycle' => $cycle->id,]) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#15213d] px-5 py-3 text-sm font-semibold text-[#15213d] transition hover:bg-slate-50">
                    Publicación de calificaciones
                </a>
            </div>
        </nav>

    @else

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="font-semibold text-slate-800">
                No hay un ciclo seleccionado
            </p>
            <p class="mt-2 text-sm text-slate-500">
                Crea uno desde Configuración académica
                o selecciona un ciclo existente.
            </p>
        </section>

    @endif

    {{-- Acciones administrativas --}}
    <section class="space-y-4">

        <div>
            <h2 class="text-xl font-bold text-slate-900">
                ¿Qué necesitas administrar?
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Accede directamente a las tareas más frecuentes.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <a href="{{ route('academic.setup') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Configuración académica
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Carreras, planes, materias, periodos,
                    grupos y asignaciones docentes.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Abrir configuración
                </p>
            </a>

            <a href="{{ route('academic.grading.policy') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Reglas de evaluación
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Configurar la escala, aprobación
                    y ponderación de los parciales.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Administrar evaluación
                </p>
            </a>

            <a href="{{ route('academic.cycles.activation') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Activación del ciclo
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Revisar pendientes y comenzar
                    las operaciones escolares.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Revisar activación
                </p>
            </a>

            <a href="{{ route('academic.teachers.index') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Personal docente
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Registrar docentes y administrar
                    sus cuentas institucionales.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Gestionar docentes
                </p>
            </a>

            <a href="{{ route('academic.students.index') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Estudiantes
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Registrar alumnos y consultar
                    sus expedientes institucionales.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Gestionar estudiantes
                </p>
            </a>

            <a href="{{ route('academic.enrollments.index') }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-sky-300 hover:shadow-md">

                <p class="font-bold text-slate-900">
                    Inscripciones
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Inscribir estudiantes en los
                    grupos y ciclos correspondientes.
                </p>

                <p class="mt-5 text-sm font-semibold text-sky-700">
                    Administrar inscripciones
                </p>
            </a>

        </div>
    </section>

</div>