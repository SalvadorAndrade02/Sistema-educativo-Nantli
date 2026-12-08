<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Mi espacio docente' }} · Nantli Education</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @include('components.nantli-flash')
    <div class="min-h-screen lg:flex">

        {{-- Navegación lateral --}}
        <aside class="bg-[#145c55] text-white lg:w-64 lg:shrink-0">
            <div class="border-b border-white/15 px-5 py-5 lg:px-6 lg:py-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                rounded-xl bg-white/15 text-xl font-bold">
                        N
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold tracking-tight">
                            Nantli Education
                        </p>
                        <p class="mt-1 text-xs text-emerald-100">
                            Portal del docente
                        </p>
                    </div>
                </div>
            </div>

            <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-col lg:gap-1 lg:p-4" aria-label="Navegación docente">
                <a href="{{ route('institution.teacher.dashboard') }}" @class([
                    'inline-flex min-h-11 shrink-0 items-center rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-white text-[#145c55]' =>
                        request()->routeIs('institution.teacher.dashboard'),
                    'text-emerald-50 hover:bg-white/10' =>
                        !request()->routeIs('institution.teacher.dashboard'),
                ])>
                    Mis clases
                </a>

                <a href="{{ route('institution.teacher.dashboard') }}" @class([
                    'inline-flex min-h-11 shrink-0 items-center rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-white text-[#145c55]' =>
                        request()->routeIs('institution.teacher.classroom'),
                    'text-emerald-50 hover:bg-white/10' =>
                        !request()->routeIs('institution.teacher.classroom'),
                ])>
                    Mis grupos
                </a>

                <a href="{{ route('institution.profile.edit') }}" @class([
                    'inline-flex min-h-11 shrink-0 items-center rounded-xl px-4 py-3 text-sm font-semibold transition',
                    'bg-white text-[#145c55]' =>
                        request()->routeIs('institution.profile.*'),
                    'text-emerald-50 hover:bg-white/10' =>
                        !request()->routeIs('institution.profile.*'),
                ])>
                    Mi perfil
                </a>
            </nav>

            <div class="hidden border-t border-white/15 p-5 lg:block">
                <p class="text-xs leading-5 text-emerald-100">
                    Espacio de trabajo exclusivo para las
                    materias y grupos que tienes asignados.
                </p>
            </div>
        </aside>

        {{-- Área principal --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex min-h-20 w-full max-w-7xl
                            flex-wrap items-center justify-between
                            gap-4 px-5 py-4 sm:px-8">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900">
                            Mi espacio docente
                        </p>
                        <p class="mt-1 truncate text-xs text-slate-500">
                            {{ auth()->user()?->name }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('institution.profile.edit') }}" class="hidden rounded-xl border border-slate-200
                                   px-4 py-2 text-sm font-semibold
                                   text-slate-700 transition
                                   hover:bg-slate-50 sm:inline-flex">
                            Mi perfil
                        </a>
                        <form action="{{ route('institution.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex min-h-10 items-center
                                       justify-center rounded-xl
                                       border border-slate-200
                                       px-4 py-2 text-sm font-semibold
                                       text-slate-700 transition
                                       hover:bg-slate-50">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            <main class="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
            <footer class="border-t border-slate-200 bg-white px-5 py-4">
                <p class="text-center text-xs text-slate-500">
                    Nantli Education · Portal institucional docente
                </p>
            </footer>
        </div>
    </div>
    @livewireScripts
</body>

</html>