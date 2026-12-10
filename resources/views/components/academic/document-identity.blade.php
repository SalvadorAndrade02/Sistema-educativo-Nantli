@props([
    'institution',
    'student',
    'documentTitle',
    'subtitle' => '',
])

@php
    $logoUrl = $institution->logo_path
        ? asset('storage/' . $institution->logo_path)
        : null;
@endphp

<header class="overflow-hidden rounded-3xl bg-[#145c55] text-white shadow-sm">

    <div class="p-5 sm:p-8">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

            <div
                class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-2 shadow-sm">

                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logotipo de {{ $institution->name }}"
                        class="h-full w-full object-contain">
                @else
                    <span class="text-3xl font-extrabold text-[#145c55]">
                        N
                    </span>
                @endif

            </div>

            <div class="min-w-0 flex-1">

                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-100">
                    Nantli Education
                </p>

                <h1 class="mt-2 text-xl font-extrabold leading-tight sm:text-2xl">
                    {{ $institution->name }}
                </h1>

                <p class="mt-2 text-sm text-emerald-100">
                    Clave de Centro de Trabajo: {{ $institution->cct }}
                </p>

            </div>

        </div>

        <div class="my-6 border-t border-white/20"></div>

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

            <div>

                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">
                    Documento académico
                </p>

                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">
                    {{ $documentTitle }}
                </h2>

                @if ($subtitle)
                    <p class="mt-2 text-sm text-emerald-100">
                        {{ $subtitle }}
                    </p>
                @endif

            </div>

            <span
                class="inline-flex w-fit rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold">
                Consulta no oficial
            </span>

        </div>

    </div>

</header>

<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

    <p class="text-xs font-bold uppercase tracking-wider text-[#145c55]">
        Identificación del estudiante
    </p>

    <div class="mt-4 grid gap-5 sm:grid-cols-2">

        <div>
            <p class="text-xs text-slate-500">Nombre completo</p>
            <p class="mt-1 font-semibold text-slate-900">
                {{ $student->full_name
                ?: ($student->user?->name ?? 'Nombre no registrado') }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-500">Matrícula institucional</p>
            <p class="mt-1 font-semibold text-slate-900">
                {{ $student->student_number }}
            </p>
        </div>

    </div>

</section>