<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Espacio docente' }} · Nantli Education</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <div class="min-h-screen lg:flex">

        <aside class="bg-[#15213d] text-white lg:w-64 lg:shrink-0">
            <div class="border-b border-white/10 px-6 py-6">
                <p class="text-xl font-bold tracking-tight">
                    Nantli Education
                </p>

                <p class="mt-1 text-xs text-slate-300">
                    Espacio docente
                </p>
            </div>


            <nav class="flex gap-2 overflow-x-auto p-4 lg:flex-col" aria-label="Navegación docente">

                {{-- Panel principal --}}
                <a href="{{ route('teacher.dashboard') }}" @class([
                    'whitespace-nowrap rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-white/10 text-white' => request()->routeIs('teacher.dashboard'),
                    'text-slate-200 hover:bg-white/10' => !request()->routeIs('teacher.dashboard'),
                ])>

        Mi panel
                </a>

                {{-- Grupos y materias asignadas --}}
                <a href="{{ route('teacher.dashboard') }}#mis-asignaciones" @class([
                    'whitespace-nowrap rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-white/10 text-white' => request()->routeIs('teacher.classroom'),
                    'text-slate-200 hover:bg-white/10' => !request()->routeIs('teacher.classroom'),
                ])>

        Mis grupos
                </a>

                {{-- Funcionalidad pendiente --}}
                <span class="cursor-not-allowed whitespace-nowrap rounded-xl px-4 py-3 text-sm text-slate-400"
                    aria-disabled="true">

                    Calificaciones · Próximamente
                </span>

            </nav>

        </aside>

        <div class="min-w-0 flex-1">

            <header class="border-b border-slate-200 bg-white">
                <div class="flex min-h-20 flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">

                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            Mi espacio docente
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Cerrar sesión
                        </button>
                    </form>

                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl p-5 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>

</html>