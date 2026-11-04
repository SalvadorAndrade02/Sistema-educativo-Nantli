<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | Nantli Escolar</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f6f8fc] text-slate-900 antialiased">

    <div class="min-h-screen lg:flex">

        <!-- Navegación lateral -->
        <aside class="bg-[#15213d] text-white lg:fixed lg:inset-y-0 lg:w-64">

            <div class="flex h-20 items-center border-b border-white/10 px-6">
                <div class="flex size-10 items-center justify-center rounded-xl bg-white/10 font-bold">
                    N
                </div>

                <div class="ml-3">
                    <p class="font-bold">Nantli Escolar</p>
                    <p class="text-xs text-slate-400">
                        Panel institucional
                    </p>
                </div>
            </div>

            <nav aria-label="Navegación principal" class="p-4">

                <a href="{{ route('dashboard') }}" aria-current="page"
                    class="block rounded-xl bg-white/10 px-4 py-3 text-sm font-semibold">
                    Panel principal
                </a>

                <p class="mb-3 mt-8 px-4 text-xs font-semibold uppercase tracking-widest text-slate-400">
                    Gestión académica
                </p>


                @can('academic.configure')
                    <a href="{{ route('academic.cycles.create') }}"
                        class="block rounded-xl px-4 py-2 text-sm text-slate-200 transition hover:bg-white/10">
                        Ciclos escolares
                    </a>
                @endcan

                @can('academic.configure')
                            <a href="{{ route('academic.groups.index') }}" @if (request()->routeIs('academic.groups.*'))
                            aria-current="page" @endif class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10
                                                                       {{ request()->routeIs('academic.groups.*')
                    ? 'bg-white/10 font-semibold'
                    : 'text-slate-200' }}">

                                Grupos universitarios
                            </a>
                @endcan

                <p class="px-4 py-2 text-sm text-slate-400">
                    Estudiantes
                </p>


                @can('academic.configure')
                            <a href="{{ route('academic.subjects.index') }}" @if (request()->routeIs('academic.subjects.*'))
                            aria-current="page" @endif class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10
                                   {{ request()->routeIs('academic.subjects.*')
                    ? 'bg-white/10 font-semibold'
                    : 'text-slate-200' }}">

                                Asignaturas
                            </a>
                @endcan


                <p class="px-4 py-2 text-sm text-slate-400">
                    Docentes
                </p>

                <p class="px-4 py-2 text-sm text-slate-400">
                    Calificaciones
                </p>

            </nav>
        </aside>

        <!-- Contenido -->
        <div class="min-w-0 flex-1 lg:ml-64">

            <header class="border-b border-slate-200 bg-white px-5 py-5 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Institución activa
                        </p>

                        <h1 class="mt-1 text-lg font-semibold">
                            {{ $institution->name }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-4">

                        <span class="hidden text-sm text-slate-600 sm:inline">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="cursor-pointer rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium transition hover:bg-slate-50">
                                Cerrar sesión
                            </button>
                        </form>

                    </div>

                </div>
            </header>

            <main class="mx-auto max-w-7xl space-y-8 p-5 sm:p-8">

                <div>
                    <h2 class="text-2xl font-bold tracking-tight">
                        Panel principal
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Consulta y administra la operación académica
                        de tu institución.
                    </p>
                </div>

                <!-- Resumen -->
                <section aria-label="Resumen institucional" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    @foreach ([
                            ['Estudiantes', 0],
                            ['Docentes', 0],
                            ['Grupos', 0],
                            ['Periodos activos', 0],
                        ] as [$label, $value])

                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm text-slate-500">
                                {{ $label }}
                            </p>

                            <p class="mt-4 text-3xl font-bold">
                                {{ $value }}
                            </p>
                        </article>

                    @endforeach

                </section>

                <!-- Configuración -->
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    <div class="flex flex-wrap items-start justify-between gap-4">

                        <div>
                            <h3 class="text-xl font-bold">
                                Configuración inicial
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                Prepara la estructura académica antes de
                                registrar calificaciones.
                            </p>
                        </div>

                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                            Pendiente
                        </span>

                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-3">

                        @foreach ([
                                ['01', 'Ciclo escolar', 'Define el periodo académico.'],
                                ['02', 'Estructura académica', 'Configura niveles, grados y grupos.'],
                                ['03', 'Personal y alumnos', 'Prepara las asignaciones escolares.'],
                            ] as [$number, $title, $description])

                            <div class="rounded-xl border border-slate-200 p-5">
                                <p class="text-sm font-bold text-sky-700">
                                    {{ $number }}
                                </p>

                                <h4 class="mt-3 font-semibold">
                                    {{ $title }}
                                </h4>

                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $description }}
                                </p>
                            </div>

                        @endforeach

                    </div>

                    <p class="mt-6 text-xs text-slate-400">
                        El asistente interactivo se habilitará
                        en la siguiente fase.
                    </p>
                </section>

            </main>

        </div>
    </div>

</body>

</html>