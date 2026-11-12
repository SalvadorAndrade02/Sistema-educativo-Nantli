@extends('nantli.layouts.app')

@section('title', 'Dashboard | Nantli Soluciones')
@section('header', 'Resumen general')

@section('content')

    @if (session('success'))
        <div role="status"
            class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif


    <div class="space-y-8">

        <!-- Introducción -->
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-sky-700">
                    Vista general
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d] sm:text-4xl">
                    Panel de control
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                    Bienvenido a tu espacio de administración.
                    Consulta el estado de las instituciones y supervisa
                    el crecimiento de Nantli Education.
                </p>
            </div>

            <div
                class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Consola operativa
            </div>
        </div>

        <!-- Indicadores -->
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <!-- Total -->
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="rounded-xl bg-slate-100 p-3 text-[#15213d]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        Total
                    </span>
                </div>

                <p class="mt-6 text-sm font-semibold text-slate-500">
                    Instituciones registradas
                </p>

                <p class="mt-2 text-4xl font-bold tracking-tight text-[#15213d]">
                    {{ number_format($totalInstitutions) }}
                </p>
            </article>

            <!-- Activas -->
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="rounded-xl bg-emerald-50 p-3 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Activas
                    </span>
                </div>

                <p class="mt-6 text-sm font-semibold text-slate-500">
                    Instituciones habilitadas
                </p>

                <p class="mt-2 text-4xl font-bold tracking-tight text-[#15213d]">
                    {{ number_format($activeInstitutions) }}
                </p>
            </article>

            <!-- Suspendidas -->
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        Suspendidas
                    </span>
                </div>

                <p class="mt-6 text-sm font-semibold text-slate-500">
                    Instituciones sin acceso
                </p>

                <p class="mt-2 text-4xl font-bold tracking-tight text-[#15213d]">
                    {{ number_format($suspendedInstitutions) }}
                </p>
            </article>

        </div>

        <!-- Zona principal -->
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">

            <!-- Instituciones recientes -->
            <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-[#15213d]">
                            Instituciones recientes
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Últimos registros en la plataforma.
                        </p>
                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500">
                        Últimas 5
                    </span>
                </div>

                @forelse ($recentInstitutions as $institution)
                            <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 px-6 py-5 last:border-b-0">

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#edf1f7] text-[#15213d]">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 21h18M5 21V5l7-3 7 3v16M10 21v-4h4v4" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-[#15213d]">
                                        {{ $institution->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        CCT: {{ $institution->cct ?? 'Sin registrar' }}
                                    </p>
                                </div>

                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold
                                                            {{ $institution->status === 'active'
                        ? 'bg-emerald-50 text-emerald-700'
                        : ($institution->status === 'suspended'
                            ? 'bg-amber-50 text-amber-700'
                            : 'bg-slate-100 text-slate-600') }}">
                                    {{ match ($institution->status) {
                        'active' => 'Activa',
                        'suspended' => 'Suspendida',
                        'archived' => 'Archivada',
                        default => 'Otro estado',
                    } }}
                                </span>
                            </div>
                @empty
                    <div class="flex min-h-72 flex-col items-center justify-center px-6 py-12 text-center">

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#edf1f7] text-[#15213d]">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 21h18M5 21V5l7-3 7 3v16M10 21v-4h4v4" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#15213d]">
                            Aún no hay instituciones
                        </h3>

                        <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">
                            Las escuelas que registremos desde el
                            módulo de instituciones aparecerán aquí.
                        </p>
                    </div>
                @endforelse
            </section>

            <!-- Panel lateral informativo -->
            <div class="space-y-6">

                <section class="rounded-2xl bg-[#15213d] p-6 text-white">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-white/10">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                        </svg>
                    </div>

                    <h2 class="text-lg font-bold">
                        Control centralizado
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Nantli Soluciones controla las instituciones
                        y sus administradores. Cada escuela gestiona
                        su información académica por separado.
                    </p>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-bold text-[#15213d]">
                        Próximas herramientas
                    </h2>

                    <div class="mt-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-sky-500"></div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">
                                    Gestión de instituciones
                                </p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Altas, edición y suspensión.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-sky-500"></div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">
                                    Equipo Nantli
                                </p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Usuarios internos y permisos.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="mt-1 h-2 w-2 shrink-0 rounded-full bg-sky-500"></div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">
                                    Registro de actividad
                                </p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Trazabilidad administrativa.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>

@endsection