<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Nantli Escolar' }} | Nantli Escolar</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="min-h-screen bg-[#f6f8fc] text-slate-900 antialiased">

    <div class="min-h-screen lg:flex">

        <aside class="bg-[#15213d] text-white lg:fixed lg:inset-y-0 lg:w-64">

            <div class="border-b border-white/10 px-6 py-6">
                <p class="text-xl font-bold">Nantli Escolar</p>
                <p class="mt-1 text-xs text-slate-300">
                    Gestión académica
                </p>
            </div>

            <nav class="space-y-1 p-4">

                <a href="{{ route('dashboard') }}"
                    class="block rounded-xl px-4 py-3 text-sm text-slate-200 transition hover:bg-white/10">
                    Panel principal
                </a>

                <a href="{{ route('academic.cycles.create') }}"
                    aria-current="{{ request()->routeIs('academic.cycles.create') ? 'page' : 'false' }}"
                    class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10 {{ request()->routeIs('academic.cycles.create') ? 'bg-white/10 font-semibold' : 'text-slate-200' }}">
                    Ciclos escolares
                </a>

                @can('academic.configure')
                            <a href="{{ route('academic.programs.index') }}" @if (request()->routeIs('academic.programs.*'))
                            aria-current="page" @endif class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10
                                                                                                           {{ request()->routeIs('academic.programs.*')
                    ? 'bg-white/10 font-semibold'
                    : 'text-slate-200' }}">

                                Programas académicos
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

                @can('academic.configure')
                            <a href="{{ route('academic.subjects.index') }}" @if (request()->routeIs('academic.subjects.*'))
                            aria-current="page" @endif class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10
                                                           {{ request()->routeIs('academic.subjects.*')
                    ? 'bg-white/10 font-semibold'
                    : 'text-slate-200' }}">

                                Asignaturas
                            </a>
                @endcan

                @can('academic.configure')
                            <a href="{{ route('academic.study-plans.index') }}" @if (request()->routeIs('academic.study-plans.*'))
                            aria-current="page" @endif class="block rounded-xl px-4 py-3 text-sm transition hover:bg-white/10
                                   {{ request()->routeIs('academic.study-plans.*')
                    ? 'bg-white/10 font-semibold'
                    : 'text-slate-200' }}">
                                Planes de estudio
                            </a>
                @endcan

                <p class="px-4 pt-6 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Próximamente
                </p>

                <p class="px-4 py-2 text-sm text-slate-400">
                    Estudiantes
                </p>

                <p class="px-4 py-2 text-sm text-slate-400">
                    Calificaciones
                </p>
            </nav>
        </aside>

        <div class="min-w-0 flex-1 lg:ml-64">

            <header class="border-b border-slate-200 bg-white px-5 py-5 sm:px-8">

                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <p class="text-xs text-slate-400">
                            Institución activa
                        </p>

                        <p class="font-semibold">
                            {{ request()->attributes->get('institution')?->name
    ?? auth()->user()?->institutions()
        ->where('institutions.id', session('institution_id'))
        ->first()?->name
    ?? 'Institución' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="hidden text-sm text-slate-600 sm:inline">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="cursor-pointer rounded-lg border border-slate-200 px-4 py-2 text-sm hover:bg-slate-50">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>

                </div>
            </header>

            <main class="mx-auto max-w-7xl p-5 sm:p-8">
                {{ $slot }}
            </main>

        </div>
    </div>

    @livewireScripts
</body>

</html>