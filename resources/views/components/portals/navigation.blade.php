@props([
    'profile' => 'student',
])

@php
    $isGuardian = $profile === 'guardian';

    $dashboardRoute = $isGuardian
        ? 'guardian.dashboard'
        : 'student.dashboard';

    $portalName = $isGuardian
        ? 'Portal Familiar'
        : 'Portal del Alumno';

    $currentUser = auth()->user();

    $displayName = $currentUser?->name ?? 'Usuario';

    $initial = mb_strtoupper(
        mb_substr(trim($displayName), 0, 1)
    );
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-xl">

    <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- Identidad del sistema --}}
        <a href="{{ route($dashboardRoute) }}" class="flex min-w-0 items-center gap-3"
            aria-label="Ir al inicio de {{ $portalName }}">

            <span
                class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[#15213d] text-xl font-extrabold text-white shadow-sm">
                N
            </span>

            <span class="min-w-0">
                <span class="block truncate text-base font-extrabold tracking-tight text-[#15213d]">
                    Nantli Education
                </span>

                <span class="block text-xs font-medium text-slate-500">
                    {{ $portalName }}
                </span>
            </span>

        </a>

        {{-- Navegación de escritorio --}}
        <nav aria-label="Navegación principal" class="hidden items-center gap-2 md:flex">

            <a href="{{ route($dashboardRoute) }}" @class([
                'rounded-xl px-4 py-2.5 text-sm font-semibold transition',
                'bg-[#15213d] text-white' =>
                    request()->routeIs($dashboardRoute),
                'text-slate-600 hover:bg-slate-100 hover:text-[#15213d]' =>
                    !request()->routeIs($dashboardRoute),
            ])>
                Inicio
            </a>

            <a href="#contenido-academico"
                class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-[#15213d]">
                Expediente académico
            </a>

        </nav>

        {{-- Usuario y cierre de sesión --}}
        <div class="hidden items-center gap-3 md:flex">

            <div class="max-w-40 text-right lg:max-w-52">
                <p class="truncate text-sm font-semibold text-slate-800" title="{{ $displayName }}">
                    {{ $displayName }}
                </p>

                <p class="text-xs text-slate-500">
                    {{ $isGuardian ? 'Padre o tutor' : 'Estudiante' }}
                </p>
            </div>

            <span aria-hidden="true"
                class="flex size-10 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-slate-100 text-sm font-bold text-[#15213d]">
                {{ $initial }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                    aria-label="Cerrar sesión">
                    Salir
                </button>
            </form>

        </div>

        {{-- Menú móvil sin dependencias adicionales --}}
        <details class="group relative md:hidden">

            <summary
                class="flex size-11 cursor-pointer list-none items-center justify-center rounded-xl border border-slate-200 text-[#15213d] transition hover:bg-slate-50 [&::-webkit-details-marker]:hidden"
                aria-label="Abrir menú de navegación">

                <svg xmlns="http://www.w3.org/2000/svg" class="size-5 group-open:hidden" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>

                <svg xmlns="http://www.w3.org/2000/svg" class="hidden size-5 group-open:block" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>

            </summary>

            <div
                class="absolute right-0 top-14 z-50 w-[min(19rem,calc(100vw-2rem))] rounded-2xl border border-slate-200 bg-white p-3 shadow-xl shadow-slate-900/10">

                <div class="flex items-center gap-3 border-b border-slate-100 px-2 pb-3">

                    <span
                        class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-[#15213d]">
                        {{ $initial }}
                    </span>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            {{ $displayName }}
                        </p>

                        <p class="text-xs text-slate-500">
                            {{ $portalName }}
                        </p>
                    </div>

                </div>

                <nav aria-label="Navegación móvil" class="mt-3 space-y-1">

                    <a href="{{ route($dashboardRoute) }}"
                        class="block rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Inicio
                    </a>

                    <a href="#contenido-academico"
                        class="block rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Expediente académico
                    </a>

                </nav>

                <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-slate-100 pt-3">

                    @csrf

                    <button type="submit"
                        class="w-full rounded-xl bg-slate-100 px-3 py-3 text-left text-sm font-semibold text-slate-700 hover:bg-slate-200">
                        Cerrar sesión
                    </button>

                </form>

            </div>

        </details>

    </div>

</header>