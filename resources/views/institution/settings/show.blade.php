@extends('institution.layouts.app')

@section('title', 'Mi institución | Nantli Education')
@section('header', 'Mi institución')

@section('content')

    @php
        $levelLabel = [
            'preschool' => 'Preescolar',
            'primary' => 'Primaria',
            'secondary' => 'Secundaria',
            'high_school' => 'Bachillerato / Preparatoria',
            'university' => 'Universidad',
        ][$institution->education_level] ?? 'No definido';

        $statusLabel = [
            'active' => 'Activa',
            'suspended' => 'Suspendida',
            'archived' => 'Archivada',
        ][$institution->status] ?? $institution->status;

        $logoUrl = $institution->logo_path
            ? asset('storage/' . ltrim($institution->logo_path, '/'))
            : null;
    @endphp

    <div class="mx-auto w-full max-w-6xl space-y-7">

        <!-- Título -->
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#145c55]">
                Configuración institucional
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#173b37]">
                Mi institución
            </h2>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Consulta los datos oficiales de tu institución
                y administra su identidad visual.
            </p>
        </div>

        <!-- Errores -->
        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">

                <p class="font-bold">No se pudo completar la operación.</p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Encabezado institucional -->
        <section
            class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center">

            <div
                class="flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 p-3">

                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logotipo de {{ $institution->name }}" class="h-full w-full object-contain">
                @else
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                        class="text-[#145c55]" aria-hidden="true">
                        <path d="m3 10 9-7 9 7" />
                        <path d="M5 9v12h14V9" />
                        <path d="M9 21v-7h6v7" />
                    </svg>
                @endif
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="break-words text-xl font-bold text-[#173b37]">
                    {{ $institution->name }}
                </h3>

                <p class="mt-2 font-mono text-sm text-slate-500">
                    CCT: {{ $institution->cct }}
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2">

                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                        {{ $statusLabel }}
                    </span>

                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        {{ $levelLabel }}
                    </span>
                </div>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-5">

            <!-- Datos generales -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-3">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-lg font-bold text-[#173b37]">
                        Información general
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Datos de identificación registrados por Nantli Soluciones.
                    </p>
                </div>

                <dl class="divide-y divide-slate-100 px-6">

                    <div class="py-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nombre de la institución
                        </dt>
                        <dd class="mt-2 break-words text-sm font-semibold text-slate-800">
                            {{ $institution->name }}
                        </dd>
                    </div>

                    <div class="py-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Clave de Centro de Trabajo
                        </dt>
                        <dd class="mt-2 font-mono text-sm font-semibold text-slate-800">
                            {{ $institution->cct }}
                        </dd>
                    </div>

                    <div class="py-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nivel educativo
                        </dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $levelLabel }}
                        </dd>
                    </div>

                    <div class="py-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Estado institucional
                        </dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $statusLabel }}
                        </dd>
                    </div>

                    <div class="py-5">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Zona horaria
                        </dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-800">
                            {{ $institution->timezone ?: 'No configurada' }}
                        </dd>
                    </div>
                </dl>

                <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <p class="text-xs leading-6 text-slate-500">
                        Para solicitar una corrección del nombre oficial,
                        CCT o nivel educativo, contacta al administrador
                        de Nantli Soluciones.
                    </p>
                </div>
            </section>

            <!-- Identidad visual -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="text-lg font-bold text-[#173b37]">
                        Identidad visual
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Personaliza el logotipo utilizado en tu portal.
                    </p>
                </div>

                <div class="space-y-6 p-6">

                    <div
                        class="flex min-h-44 items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6">

                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logotipo actual" class="max-h-36 max-w-full object-contain">
                        @else
                            <div class="text-center">
                                <p class="text-sm font-semibold text-slate-600">
                                    Sin logotipo registrado
                                </p>

                                <p class="mt-2 text-xs text-slate-400">
                                    Puedes agregar uno desde aquí.
                                </p>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('institution.settings.logo.update') }}"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label for="logo" class="mb-2 block text-sm font-semibold text-slate-700">
                                Seleccionar logotipo
                            </label>

                            <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" required
                                class="block w-full rounded-xl border border-slate-300 bg-white p-3 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:font-semibold file:text-[#145c55]">

                            <p class="mt-2 text-xs leading-5 text-slate-500">
                                JPG, PNG o WebP. Máximo 2 MB.
                                Recomendamos un logotipo cuadrado con buena resolución.
                            </p>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
                            Guardar logotipo
                        </button>
                    </form>

                    @if ($institution->logo_path)
                        <form method="POST" action="{{ route('institution.settings.logo.remove') }}"
                            class="space-y-3 border-t border-slate-100 pt-5">
                            @csrf
                            @method('DELETE')

                            <label class="flex items-start gap-2 text-xs leading-5 text-slate-600">
                                <input type="checkbox" name="confirm_remove" value="1" required
                                    class="mt-1 rounded border-slate-300">

                                <span>
                                    Confirmo que quiero quitar el logotipo
                                    actual de esta institución.
                                </span>
                            </label>

                            <button type="submit"
                                class="w-full rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                Quitar logotipo
                            </button>
                        </form>
                    @endif

                </div>
            </section>
        </div>
    </div>

@endsection