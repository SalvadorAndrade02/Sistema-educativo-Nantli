<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        {{ $title ?? 'Portal del alumno' }} | Nantli Escolar
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">

    <div class="min-h-screen">

        <header class="bg-[#15213d] text-white">

            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">

                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 font-bold">
                        N
                    </span>

                    <span>
                        <span class="block text-base font-bold">
                            Nantli Escolar
                        </span>

                        <span class="block text-xs text-slate-300">
                            Portal del alumno
                        </span>
                    </span>

                </a>

                <div class="flex flex-wrap items-center gap-3">

                    <span class="hidden text-sm text-slate-200 sm:inline">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="rounded-xl border border-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">
                            Cerrar sesión
                        </button>
                    </form>

                </div>

            </div>

        </header>

        <nav class="border-b border-slate-200 bg-white">

            <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-4 py-3 sm:px-6">

                <a href="{{ route('student.dashboard') }}"
                    class="whitespace-nowrap rounded-xl bg-[#15213d] px-4 py-2.5 text-sm font-semibold text-white">
                    Mi inicio
                </a>

                <a href="{{ route('student.dashboard') }}#calificaciones"
                    class="whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                    Mis calificaciones
                </a>

            </div>

        </nav>

        <main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10">
            {{ $slot }}
        </main>

        <footer class="border-t border-slate-200 bg-white py-5">
            <p class="text-center text-xs text-slate-500">
                Nantli Escolar · Plataforma de gestión académica
            </p>
        </footer>

    </div>

    @livewireScripts
</body>

</html>