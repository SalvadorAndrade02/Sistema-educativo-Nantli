@extends('layouts.academic')

@section('content')
    <div class="space-y-8">

        <header>
            <p class="text-sm font-semibold text-sky-700">
                Nantli Education
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                Panel principal
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Administra la configuración académica de tu institución.
            </p>
        </header>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold">
                        Configuración inicial
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Prepara la estructura académica antes de iniciar
                        las operaciones escolares.
                    </p>
                </div>

                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                    En preparación
                </span>
            </div>

            <div class="mt-7 grid gap-4 md:grid-cols-3">

                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-bold text-sky-700">01</p>
                    <h3 class="mt-3 font-semibold">Ciclo escolar</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Define el calendario y los periodos de evaluación.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-bold text-sky-700">02</p>
                    <h3 class="mt-3 font-semibold">Estructura académica</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Configura carreras, planes, semestres y materias.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-bold text-sky-700">03</p>
                    <h3 class="mt-3 font-semibold">Personal y alumnos</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Prepara grupos, docentes e inscripciones.
                    </p>
                </div>

            </div>

            @can('academic.configure')
                <div class="mt-7 flex flex-wrap gap-3">

                    <a href="{{ route('academic.setup') }}"
                        class="inline-flex items-center rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">
                        Configurar estructura académica
                    </a>

                    <a href="{{ route('academic.cycles.create') }}"
                        class="inline-flex items-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Gestionar ciclos escolares
                    </a>

                </div>
            @endcan
        </section>

    </div>
@endsection