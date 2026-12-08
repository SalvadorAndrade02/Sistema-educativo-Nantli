@extends('institution.layouts.app')

@section('title', 'Inicio | Nantli Education')
@section('header', 'Panel institucional')

@section('content')

@php
$levelLabel = [
'preschool' => 'Preescolar',
'primary' => 'Primaria',
'secondary' => 'Secundaria',
'high_school' => 'Bachillerato',
'university' => 'Universidad',
][$institution->education_level] ?? 'Institución educativa';
@endphp

<div class="mx-auto w-full max-w-7xl space-y-7">

    <!-- Bienvenida -->
    <section class="relative overflow-hidden rounded-2xl bg-[#145c55] p-6 text-white sm:p-8">

        <div class="relative z-10 max-w-3xl">

            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-100/80">
                Administración institucional
            </p>

            <h2 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">
                Bienvenido, {{ auth()->user()->name }}
            </h2>

            <p class="mt-3 text-sm leading-7 text-emerald-50/85">
                Desde aquí podrás administrar la organización
                académica, los integrantes de tu comunidad escolar
                y los procesos de tu institución.
            </p>

            <div
                class="mt-6 inline-flex max-w-full items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-3">

                <span class="truncate text-sm font-semibold">
                    {{ $institution->name }}
                </span>
            </div>
        </div>

        <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-28 -right-28 size-72 rounded-full border-[55px] border-white/5">
        </div>
    </section>

    <!-- Información general -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-500">
                        Centro de trabajo
                    </p>

                    <p class="mt-3 break-all font-mono text-xl font-bold tracking-wide text-[#173b37]">
                        {{ $institution->cct }}
                    </p>
                </div>

                <div class="rounded-xl bg-emerald-50 p-3 text-[#145c55]">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 11h2M13 11h2M9 15h2M13 15h2" />
                    </svg>
                </div>
            </div>

            <p class="mt-4 text-xs text-slate-400">
                Clave de identificación institucional
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-500">
                        Nivel educativo
                    </p>

                    <p class="mt-3 text-xl font-bold text-[#173b37]">
                        {{ $levelLabel }}
                    </p>
                </div>

                <div class="rounded-xl bg-emerald-50 p-3 text-[#145c55]">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="m2 10 10-6 10 6-10 6zM6 13v5c4 3 8 3 12 0v-5M22 10v7" />
                    </svg>
                </div>
            </div>

            <p class="mt-4 text-xs text-slate-400">
                Configurado desde Nantli Soluciones
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-500">
                        Estado institucional
                    </p>

                    <div class="mt-3">
                        <span
                            class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-700">
                            Activa
                        </span>
                    </div>
                </div>

                <div class="rounded-xl bg-emerald-50 p-3 text-[#145c55]">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
                    </svg>
                </div>
            </div>

            <p class="mt-4 text-xs text-slate-400">
                Acceso institucional habilitado
            </p>
        </article>
    </section>

    <!-- Módulos -->
    <section class="space-y-5">

        <div>
            <h3 class="text-xl font-bold text-[#173b37]">
                Administración escolar
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Los módulos se habilitarán progresivamente
                conforme configuremos tu institución.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            @foreach ([
            [
            'title' => 'Estructura académica',
            'description' => 'Configura ciclos, periodos, programas, planes de estudio y grupos.',
            ],
            [
            'title' => 'Comunidad escolar',
            'description' => 'Organiza estudiantes, docentes, administrativos y familiares.',
            ],
            [
            'title' => 'Inscripciones',
            'description' => 'Asigna estudiantes a grupos, programas y materias.',
            ],
            [
            'title' => 'Asignaciones docentes',
            'description' => 'Gestiona profesores, grupos y materias impartidas.',
            ],
            [
            'title' => 'Evaluaciones',
            'description' => 'Administra calificaciones, criterios de aprobación y publicación.',
            ],
            [
            'title' => 'Documentos académicos',
            'description' => 'Consulta boletas, kardex e historial escolar.',
            ],
            ] as $module)

            <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between gap-3">

                    <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-[#145c55]">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <path d="M8 9h8M8 13h8M8 17h5" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">
                        Próximamente
                    </span>
                </div>

                <h4 class="mt-5 text-base font-bold text-[#173b37]">
                    {{ $module['title'] }}
                </h4>

                <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                    {{ $module['description'] }}
                </p>
            </article>
            @endforeach
        </div>
    </section>

</div>

@endsection