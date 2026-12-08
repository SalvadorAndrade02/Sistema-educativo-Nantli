@php
    $cycle = $record['cycle'];
    $group = $record['group'];
    $periods = $record['periods'];
    $rows = $record['gradeRows'];
    $policy = $record['policy'];

    $precision = (int) ($policy?->decimal_places ?? 2);

    $finishedCount = $rows->filter(
        fn($row) => $row['average'] !== null
    )->count();

    $passedCount = $rows->filter(
        fn($row) => $row['status'] === 'passed'
    )->count();
@endphp
<div class="mx-auto max-w-6xl space-y-6 pb-10">
    <a href="{{ route('institution.student.dashboard') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
        <span aria-hidden="true">←</span>
        Volver a mi espacio académico
    </a>
    <x-academic.document-identity :institution="$institution" :student="$student"
        document-title="Boleta de calificaciones" :subtitle="$cycle->name . ' · ' . $cycle->code" />
    {{-- Información de la inscripción --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xs text-slate-500">Programa académico</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">
                    {{ $group->studyProgram->name }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Semestre</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">
                    {{ $group->semester }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Grupo</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">
                    {{ $group->code }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Plan de estudios</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">
                    {{ $group->studyPlan->code }}
                </p>
            </div>
        </div>
    </section>
    {{-- Indicadores --}}
    <div class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Materias del semestre</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $rows->count() }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Materias evaluadas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $finishedCount }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Materias aprobadas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $passedCount }}
            </p>
        </div>
    </div>
    {{-- Tabla de calificaciones --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900">
                        Resultados académicos
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Se muestran únicamente las calificaciones
                        de parciales publicados por Control Escolar.
                    </p>
                </div>
                <span @class([
                    'rounded-full px-3 py-2 text-xs font-semibold',
                    'bg-emerald-50 text-emerald-700' => $record['complete'],
                    'bg-amber-50 text-amber-800' => !$record['complete'],
                ])>
                    {{ $record['complete']
    ? 'Evaluación completa'
    : 'Evaluación en proceso' }}
                </span>
            </div>
        </div>
        @if ($rows->isEmpty())
            <div class="p-10 text-center">
                <p class="font-semibold text-slate-800">
                    No hay materias registradas
                </p>
                <p class="mt-2 text-sm text-slate-500">
                    La institución todavía no ha configurado
                    las materias correspondientes a este semestre.
                </p>
            </div>
        @else
            {{-- Vista móvil --}}
            <div class="space-y-3 p-4 md:hidden">
                @foreach ($rows as $row)
                    <article wire:key="report-mobile-{{ $row['subject']->id }}" class="rounded-xl border border-slate-200 p-4">
                        <p class="text-xs font-semibold text-[#145c55]">
                            {{ $row['subject']->code }}
                        </p>
                        <h4 class="mt-1 font-bold text-slate-900">
                            {{ $row['subject']->name }}
                        </h4>
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            @foreach ($periods as $period)
                                    @php
                                        $grade = $row['grades'][$period->id] ?? null;
                                    @endphp
                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xs text-slate-500">
                                            {{ $period->name }}
                                        </p>
                                        <p class="mt-1 font-bold text-slate-900">
                                            {{ $grade !== null
                                ? number_format((float) $grade, $precision, '.', '')
                                : 'Pendiente' }}
                                        </p>

                                    </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="text-sm text-slate-500">
                                Calificación final
                            </span>
                            <span class="text-lg font-extrabold text-[#145c55]">
                                {{ $row['average'] ?? 'Pendiente' }}
                            </span>
                        </div>
                        <p class="mt-2 text-right text-xs font-semibold text-slate-500">
                            @if ($row['status'] === 'passed')
                                Aprobada
                            @elseif ($row['status'] === 'failed')
                                No aprobada
                            @else
                                En proceso
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>
            {{-- Vista escritorio --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-left font-bold text-slate-600">
                                Asignatura
                            </th>
                            @foreach ($periods as $period)
                                <th class="px-4 py-4 text-center font-bold text-slate-600">
                                    {{ $period->name }}
                                </th>
                            @endforeach
                            <th class="px-5 py-4 text-center font-bold text-slate-600">
                                Final
                            </th>
                            <th class="px-5 py-4 text-center font-bold text-slate-600">
                                Estado
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($rows as $row)
                            <tr wire:key="report-row-{{ $row['subject']->id }}">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">
                                        {{ $row['subject']->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $row['subject']->code }}
                                    </p>
                                </td>
                                @foreach ($periods as $period)
                                            @php
                                                $grade = $row['grades'][$period->id] ?? null;
                                            @endphp
                                            <td class="px-4 py-4 text-center font-semibold">
                                                {{ $grade !== null
                                    ? number_format((float) $grade, $precision, '.', '')
                                    : '—' }}
                                            </td>
                                @endforeach
                                <td class="px-5 py-4 text-center font-extrabold text-[#145c55]">
                                    {{ $row['average'] ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span @class([
                                        'rounded-full px-3 py-1 text-xs font-semibold',
                                        'bg-emerald-50 text-emerald-700' => $row['status'] === 'passed',
                                        'bg-rose-50 text-rose-700' => $row['status'] === 'failed',
                                        'bg-slate-100 text-slate-600' => $row['status'] === 'pending',
                                    ])>
                                        @if ($row['status'] === 'passed')
                                            Aprobada
                                        @elseif ($row['status'] === 'failed')
                                            No aprobada
                                        @else
                                            En proceso
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <p class="font-semibold text-amber-900">
            Documento de consulta académica
        </p>
        <p class="mt-2 text-sm leading-6 text-amber-800">
            Esta vista no constituye una boleta oficial emitida.
            La emisión oficial requerirá una solicitud,
            autorización de Control Escolar y generación de folio.
            Las calificaciones pendientes no representan cero.
        </p>
    </div>
</div>