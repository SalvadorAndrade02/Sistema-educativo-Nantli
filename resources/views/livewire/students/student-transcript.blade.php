<div class="mx-auto max-w-6xl space-y-6 pb-10">
    <a href="{{ route('institution.student.dashboard') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
        <span aria-hidden="true">←</span>
        Volver a mi espacio académico
    </a>

    <x-academic.document-identity :institution="$institution" :student="$student" document-title="Kardex académico"
        subtitle="Historial de trayectoria académica" />

    {{-- Estadísticas generales --}}
    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Inscripciones históricas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $history->count() }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Materias cursadas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $totalSubjects }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Materias evaluadas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $evaluatedSubjects }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Materias aprobadas</p>
            <p class="mt-2 text-3xl font-extrabold text-[#145c55]">
                {{ $passedSubjects }}
            </p>
        </div>
    </section>

    {{-- Historial por ciclo e inscripción --}}

    @forelse ($history as $record)

        @php
            $cycle = $record['cycle'];
            $group = $record['group'];
            $rows = $record['gradeRows'];
        @endphp

        <section wire:key="transcript-enrollment-{{ $record['enrollment']->id }}"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50/80 p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#145c55]">
                            Ciclo académico
                        </p>
                        <h2 class="mt-2 text-xl font-extrabold text-slate-900">
                            {{ $cycle->name }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $cycle->code }}
                            · Semestre {{ $group->semester }}
                            · Grupo {{ $group->code }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-slate-700">
                            {{ $group->studyProgram->name }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Plan de estudios: {{ $group->studyPlan->code }}
                        </p>
                    </div>
                    <span @class([
                        'rounded-full px-3 py-2 text-xs font-semibold',
                        'bg-emerald-50 text-emerald-700' => $record['complete'],
                        'bg-amber-50 text-amber-800' => !$record['complete'],
                    ])>
                        {{ $record['complete']
            ? 'Evaluación completa'
            : 'En proceso' }}
                    </span>
                </div>
            </div>

            @if ($rows->isEmpty())
                <div class="p-7 text-sm text-slate-500">
                    No se encontraron materias para esta inscripción.
                </div>
            @else

                {{-- Presentación móvil --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @foreach ($rows as $row)
                        <div class="flex items-center justify-between gap-4 p-5">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-[#145c55]">
                                    {{ $row['subject']->code }}
                                </p>
                                <h3 class="mt-1 font-semibold text-slate-900">
                                    {{ $row['subject']->name }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    @if ($row['status'] === 'passed')
                                        Aprobada
                                    @elseif ($row['status'] === 'failed')
                                        No aprobada
                                    @else
                                        En proceso
                                    @endif
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xl font-extrabold text-[#145c55]">
                                    {{ $row['average'] ?? '—' }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    Final
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Presentación escritorio --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left font-bold text-slate-600">
                                    Clave
                                </th>

                                <th class="px-6 py-4 text-left font-bold text-slate-600">
                                    Asignatura
                                </th>

                                <th class="px-6 py-4 text-center font-bold text-slate-600">
                                    Calificación final
                                </th>

                                <th class="px-6 py-4 text-center font-bold text-slate-600">
                                    Situación académica
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $row['subject']->code }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        {{ $row['subject']->name }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-lg font-extrabold text-[#145c55]">
                                        {{ $row['average'] ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span @class([
                                            'rounded-full px-3 py-1.5 text-xs font-semibold',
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

            <div class="border-t border-slate-100 px-5 py-4 sm:px-7">
                <a href="{{ route('institution.student.report-card', [
            'enrollment' => $record['enrollment']->id,
        ]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
                    Ver boleta de este ciclo
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

    @empty
        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <h2 class="font-bold text-slate-800">
                Aún no hay trayectoria académica
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Tus ciclos aparecerán cuando Control Escolar registre
                tus inscripciones.
            </p>
        </section>
    @endforelse

    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <h3 class="font-semibold text-amber-900">
            Consulta de historial académico
        </h3>
        <p class="mt-2 text-sm leading-6 text-amber-800">
            Este kardex es informativo y no sustituye un documento
            oficial. Solo se consideran finales las materias
            con todas sus evaluaciones publicadas y completas.
            La emisión oficial requerirá autorización
            de Control Escolar.
        </p>
    </div>
</div>