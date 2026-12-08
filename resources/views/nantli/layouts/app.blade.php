<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15213d">

    <title>@yield('title', 'Nantli Soluciones')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-900 antialiased">
@include('components.nantli-flash')
    @php
        $platformAdmin = request()->attributes->get('platform_admin');
        $isOwner = $platformAdmin?->role === 'owner';
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- Sidebar -->
        <aside class="hidden w-64 shrink-0 flex-col bg-[#15213d] text-white lg:sticky lg:top-0 lg:flex lg:h-screen">

            <!-- Marca -->
            <div class="flex items-center gap-3 border-b border-white/10 px-6 py-7">
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-xl font-black">
                    N
                </div>

                <div>
                    <p class="font-bold tracking-tight">Nantli Soluciones</p>
                    <p class="mt-0.5 text-xs text-slate-300">
                        Consola administrativa
                    </p>
                </div>
            </div>

            <div class="nantli-sidebar-scroll min-h-0 flex-1 overflow-y-auto px-4 py-6">

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-widest text-slate-400">
                    General
                </p>

                <nav aria-label="Menú principal" class="space-y-1.5 nantli-sidebar-scroll">

                    <a href="{{ route('nantli.dashboard') }}"
                        aria-current="{{ request()->routeIs('nantli.dashboard') ? 'page' : 'false' }}"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                       {{ request()->routeIs('nantli.dashboard') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        Resumen general
                    </a>


                    <a href="{{ route('nantli.institutions.index') }}"
                        aria-current="{{ request()->routeIs('nantli.institutions.*') ? 'page' : 'false' }}"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('nantli.institutions.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4" />
                        </svg>

                        Instituciones
                    </a>


                    @if ($isOwner)
                        <a href="{{ route('nantli.users.index') }}" title="Equipo Nantli"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('nantli.users.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <svg width="20" height="20" class="shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Equipo Nantli</span>
                        </a>
                    @endif

                    @if ($isOwner)
                        <a href="{{ route('nantli.audit.index') }}"
                            class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('nantli.audit.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <svg width="20" height="20" class="shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2M12 3a9 9 0 1 1-9 9" />
                            </svg>

                            <span>Registro de actividad</span>
                        </a>
                    @endif
                </nav>

                <div class="my-7 border-t border-white/10"></div>

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-widest text-slate-400">
                    Plataforma
                </p>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <p class="text-xs font-bold text-white">
                            Consola disponible
                        </p>
                    </div>

                    <p class="text-xs leading-5 text-slate-300">
                        Administra la operación central de Nantli Education.
                    </p>
                </div>
            </div>

            <!-- Cuenta -->
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky-300 font-bold text-[#15213d]">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-slate-300">
                            {{ $platformAdmin?->role === 'owner' ? 'Administrador principal' : ($platformAdmin?->role
    === 'admin' ? 'Administrador Nantli' : 'Operador Nantli') }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('nantli.logout') }}" class="mt-3">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl border border-white/10 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Área de contenido -->
        <div class="flex min-w-0 flex-1 flex-col">

            <!-- Header -->
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-5 sm:px-8">

                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#15213d] font-bold text-white lg:hidden">
                            N
                        </div>

                        <div>
                            <p class="text-sm font-bold text-[#15213d]">
                                @yield('header', 'Panel administrativo')
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Nantli Soluciones
                            </p>
                        </div>
                    </div>


                    <!-- Menú de cuenta del encabezado -->
                    <details class="group relative">
                        <summary
                            class="flex cursor-pointer list-none items-center gap-3 rounded-xl px-2 py-1.5 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15213d]"
                            aria-label="Abrir menú de mi cuenta">
                            <div class="hidden text-right sm:block">
                                <p class="max-w-44 truncate text-sm font-semibold text-slate-700">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $isOwner ? 'Administrador principal' : 'Equipo Nantli' }}
                                </p>
                            </div>

                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 font-bold text-[#15213d]">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <svg width="15" height="15"
                                class="shrink-0 text-slate-400 transition-transform group-open:rotate-180" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>

                        <div
                            class="absolute right-0 top-full z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white py-2 shadow-xl">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-[#15213d]">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="mt-1 truncate text-xs text-slate-500">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>

                            <nav aria-label="Opciones de mi cuenta" class="p-2">

                                <a href="{{ route('nantli.profile.edit') }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-[#15213d]">
                                    <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                    </svg>

                                    Mi perfil
                                </a>

                                <a href="{{ route('nantli.profile.password.edit') }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-[#15213d]">
                                    <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="11" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 10V7a4 4 0 0 1 8 0v3" />
                                    </svg>

                                    Cambiar contraseña
                                </a>

                            </nav>

                            <div class="border-t border-slate-100 p-2">
                                <form method="POST" action="{{ route('nantli.logout') }}">
                                    @csrf

                                    <button type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                        <svg width="19" height="19" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                                        </svg>

                                        Cerrar sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>

                </div>


                <!-- Navegación compacta -->
                <div class="border-t border-slate-100 lg:hidden">

                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-center
                            justify-between gap-3 px-5 py-3.5
                            text-sm font-semibold text-[#15213d]
                            ">
                            <span class="flex items-center gap-2">
                                <svg width="20" height="20" class="shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>

                                Menú de navegación
                            </span>

                            <svg width="16" height="16" class="shrink-0 transition-transform group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>

                        <nav aria-label="Navegación compacta"
                            class="space-y-1 border-t border-slate-100 bg-white px-4 py-3 nantli-sidebar-scroll">
                            <a href="{{ route('nantli.dashboard') }}"
                                aria-current="{{ request()->routeIs('nantli.dashboard') ? 'page' : 'false' }}" class="block rounded-xl px-4 py-3 text-sm font-semibold
                                {{ request()->routeIs('nantli.dashboard')
    ? 'bg-[#edf1f7] text-[#15213d]'
    : 'text-slate-600 hover:bg-slate-50' }}">
                                Resumen general
                            </a>

                            <a href="{{ route('nantli.institutions.index') }}"
                                aria-current="{{ request()->routeIs('nantli.institutions.*') ? 'page' : 'false' }}"
                                class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('nantli.institutions.*') ? 'bg-[#edf1f7] text-[#15213d]' : 'text-slate-600 hover:bg-slate-50' }}">
                                Instituciones
                            </a>

                            @if ($isOwner)
                                <a href="{{ route('nantli.users.index') }}"
                                    class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('nantli.users.*') ? 'bg-[#edf1f7] text-[#15213d]' : 'text-slate-600 hover:bg-slate-50' }}">
                                    Equipo Nantli
                                </a>
                            @endif

                            @if ($isOwner)
                                <a href="{{ route('nantli.audit.index') }}"
                                    class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('nantli.audit.*') ? 'bg-[#edf1f7] text-[#15213d]' : 'text-slate-600 hover:bg-slate-50' }}">
                                    Registro de actividad
                                </a>
                            @endif

                            <div class="mt-2 border-t border-slate-100 pt-3">
                                <form method="POST" action="{{ route('nantli.logout') }}">
                                    @csrf

                                    <button type="submit" class="w-full rounded-xl px-4 py-3
                                        text-left text-sm font-semibold
                                        text-red-600 hover:bg-red-50">
                                        Cerrar sesión
                                    </button>
                                </form>
                            </div>
                        </nav>
                    </details>
                </div>

            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-5 py-8 sm:px-8 lg:py-10">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 px-5 py-5 text-center text-xs text-slate-400">
                Nantli Education · Consola de administración central
            </footer>
        </div>
    </div>
</body>

</html>