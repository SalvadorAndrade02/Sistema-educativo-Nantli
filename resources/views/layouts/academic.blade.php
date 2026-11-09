<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Panel académico' }} | Nantli Education</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="min-h-screen bg-[#f6f8fc] text-slate-900 antialiased">

    @php
        $academicCenterActive = request()->routeIs(
            'academic.center',
            'academic.cycles.*',
            'academic.setup',
            'academic.grading.*'
        );

        $dashboardActive = request()->routeIs('dashboard');

        $teachersActive = request()->routeIs(
            'academic.teachers.*'
        );

        $studentsActive = request()->routeIs(
            'academic.students.*'
        );

        $guardiansActive = request()->routeIs(
            'academic.guardians.*'
        );

        $enrollmentsActive = request()->routeIs(
            'academic.enrollments.*'
        );
    @endphp

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen lg:flex">
        {{-- Fondo al abrir el menú móvil --}}
        <div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden" aria-hidden="true">
        </div>
        {{-- Menú lateral --}}
        <aside x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#15213d] text-white shadow-xl transition-transform duration-200 lg:w-64 lg:translate-x-0 lg:shadow-none">
            {{-- Identidad --}}
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-6">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m22 10-10-5L2 10l10 5 10-5Z" />
                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            <path d="M22 10v6" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-base font-bold">
                            Nantli Education
                        </p>
                        <p class="mt-1 text-xs text-slate-300">
                            Gestión académica
                        </p>
                    </div>
                </a>

                <button type="button" @click="sidebarOpen = false" aria-label="Cerrar menú"
                    class="rounded-lg p-2 text-slate-300 hover:bg-white/10 hover:text-white lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navegación --}}
            <nav aria-label="Navegación principal" class="flex-1 space-y-6 overflow-y-auto px-3 py-6">
                {{-- General --}}
                <div class="space-y-1">
                    <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">
                        General
                    </p>
                    <a href="{{ route('dashboard') }}" @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                        'bg-white/10 text-white' => $dashboardActive,
                        'text-slate-300 hover:bg-white/10 hover:text-white' => !$dashboardActive,
                    ])>
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="3" width="7" height="9" rx="1" />
                            <rect x="14" y="3" width="7" height="5" rx="1" />
                            <rect x="14" y="12" width="7" height="9" rx="1" />
                            <rect x="3" y="16" width="7" height="5" rx="1" />
                        </svg>
                        <span>Panel principal</span>
                    </a>
                </div>

                {{-- Gestión académica --}}
                @can('academic.configure')
                    <div class="space-y-1">
                        <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">
                            Gestión académica
                        </p>

                        {{-- Centro académico --}}
                        <a href="{{ route('academic.center') }}" @class([
                            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                            'bg-white/10 font-semibold text-white' => $academicCenterActive,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$academicCenterActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                                <path d="M8 7h8M8 11h8" />
                            </svg>
                            <span>Centro académico</span>
                        </a>
                        {{-- Docentes --}}
                        <a href="{{ route('academic.teachers.index') }}" @class([
                            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                            'bg-white/10 font-semibold text-white' => $teachersActive,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$teachersActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m22 10-10-5L2 10l10 5 10-5Z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                <path d="M22 10v6" />
                            </svg>
                            <span>Docentes</span>
                        </a>

                        {{-- Estudiantes --}}
                        <a href="{{ route('academic.students.index') }}" @class([
                            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                            'bg-white/10 font-semibold text-white' => $studentsActive,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$studentsActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Estudiantes</span>
                        </a>

                        {{-- Padres y tutores --}}
                        <a href="{{ route('academic.guardians.index') }}" @class([
                            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                            'bg-white/10 font-semibold text-white' => $guardiansActive,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$guardiansActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <circle cx="9" cy="7" r="3" />
                                <path d="M3 20v-2a6 6 0 0 1 12 0v2" />
                                <path d="M17 8h4" />
                                <path d="M19 6v4" />
                                <path d="M16 14a4 4 0 0 1 5 4v2" />
                            </svg>
                            <span>Padres y tutores</span>
                        </a>

                        {{-- Inscripciones --}}
                        <a href="{{ route('academic.enrollments.index') }}" @class([
                            'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition',
                            'bg-white/10 font-semibold text-white' => $enrollmentsActive,
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$enrollmentsActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <path d="M8 7h8M8 11h8M8 15h4" />
                                <path d="m14 15 2 2 4-4" />
                            </svg>
                            <span>Inscripciones</span>
                        </a>
                    </div>
                @endcan
            </nav>

            {{-- Pie del menú --}}
            <div class="border-t border-white/10 px-5 py-4">
                <p class="text-xs font-semibold text-slate-200">
                    Nantli Education
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Administración institucional
                </p>
            </div>
        </aside>
        {{-- Contenido principal --}}
        <div class="min-w-0 flex-1 lg:ml-64">
            {{-- Barra superior --}}
            <header class="border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        {{-- Botón móvil --}}
                        <button type="button" @click="sidebarOpen = true" aria-label="Abrir menú de navegación"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-400">
                                Institución activa
                            </p>
                            <p class="truncate font-semibold text-slate-900">
                                {{request()->attributes->get('institution')?->name ?? auth()->user()?->institutions()->where('institutions.id', session('institution_id'))->first()?->name ?? 'Institución'}}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="hidden text-sm text-slate-600 sm:inline">
                            {{ auth()->user()?->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="cursor-pointer rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Contenido Livewire --}}
            <main class="mx-auto max-w-7xl p-5 sm:p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>

</html>