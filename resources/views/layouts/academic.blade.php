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


            <nav class="space-y-1">
                {{-- Gestión académica --}}
                @can('academic.configure')
                    <div class="mt-6 space-y-1">
                        <p class="px-4 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Gestión académica
                        </p>
                        @php
                            $academicCenterActive = request()->routeIs(
                                'academic.center',
                                'academic.cycles.index',
                                'academic.setup',
                                'academic.grading.policy',
                                'academic.cycles.activation'
                            );
                        @endphp
                        {{-- Centro académico --}}
                        <a href="{{ route('academic.center') }}" @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white' => $academicCenterActive,'text-slate-200 hover:bg-white/10' => !$academicCenterActive,])>
                            <span>Centro académico</span>
                        </a>

                        {{-- Docentes --}}
                        <a href="{{ route('academic.teachers.index') }}" @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white' => $academicCenterActive,'text-slate-200 hover:bg-white/10' => !$academicCenterActive,])>
                            <span>Docentes</span>
                        </a>

                        {{-- Estudiantes --}}
                        <a href="{{ route('academic.students.index') }}" @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white' => $academicCenterActive,'text-slate-200 hover:bg-white/10' => !$academicCenterActive,])>
                            <span>Estudiantes</span>
                        </a>

                        {{-- Inscripciones --}}
                        <a href="{{ route('academic.enrollments.index') }}" @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white' => $academicCenterActive,'text-slate-200 hover:bg-white/10' => !$academicCenterActive,])>
                            <span>Inscripciones</span>
                        </a>
                    </div>
                @endcan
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
                            {{ request()->attributes->get('institution')?->name ?? auth()->user()?->institutions()->where('institutions.id', session('institution_id'))->first()?->name ?? 'Institución' }}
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
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>

</html>