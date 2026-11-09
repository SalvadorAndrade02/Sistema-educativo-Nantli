@props([
    'studentName' => '',
    'cycleName' => '',
    'groupName' => '',
    'gradeRows',
    'periods',
    'policy' => null,
    'familyView' => false,
])

@php
    $totalSubjects = $gradeRows->count();
    $publishedPeriods = $periods->count();

    $pendingSubjects = $gradeRows->filter(
        fn($row) => $row['average'] === null
    )->count();

    $finishedSubjects = $totalSubjects - $pendingSubjects;

    $precision = (int) ($policy?->decimal_places ?? 2);
    $passingGrade = $policy?->passing_grade;
@endphp

<section class="space-y-6">

    {{-- Tarjeta principal --}}
    <div class="relative overflow-hidden rounded-3xl bg-[#15213d] p-6 text-white shadow-lg shadow-slate-900/10 sm:p-8">

        {{-- Decoración sutil --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full border border-white/10">
        </div>

        <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-8 h-44 w-44 rounded-full bg-white/5">
        </div>

        <div class="relative z-10">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <span
                    class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-slate-100">

                    {{ $familyView
    ? 'Seguimiento familiar'
    : 'Mi expediente académico' }}
                </span>

                <span class="text-xs font-medium text-slate-300">
                    {{ $cycleName }}
                </span>

            </div>

            <div class="mt-8 max-w-2xl">

                <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-200">
                    Rendimiento académico
                </p>

                <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
                    {{ $studentName }}
                </h2>

                <p class="mt-2 text-sm text-slate-300">
                    {{ $groupName }}
                </p>

            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-3">

                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">

                    <p class="text-2xl font-bold tabular-nums">
                        {{ str_pad($totalSubjects, 2, '0', STR_PAD_LEFT) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-200">
                        Materias
                    </p>

                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">

                    <p class="text-2xl font-bold tabular-nums">
                        {{ str_pad($publishedPeriods, 2, '0', STR_PAD_LEFT) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-200">
                        Parciales publicados
                    </p>

                </div>

                <div class="col-span-2 rounded-2xl border border-white/10 bg-white/10 p-4 lg:col-span-1">

                    <p class="text-2xl font-bold tabular-nums">
                        {{ str_pad($finishedSubjects, 2, '0', STR_PAD_LEFT) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-200">
                        Materias con promedio final
                    </p>

                </div>

            </div>

        </div>
    </div>

    {{-- Encabezado de resultados --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h3 class="text-xl font-bold tracking-tight text-slate-900">
                Detalle de calificaciones
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Consulta los resultados de cada materia.
            </p>
        </div>

        @if ($publishedPeriods > 0)
            <span
                class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                {{ $publishedPeriods }}
                {{ $publishedPeriods === 1
            ? 'parcial publicado'
            : 'parciales publicados' }}
            </span>
        @endif

    </div>

    @if ($periods->isEmpty())

        {{-- Estado vacío --}}
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">

                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">

                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M7 9h10M7 13h6" />

                </svg>

            </div>

            <h4 class="mt-5 text-lg font-bold text-slate-900">
                Aún no hay resultados publicados
            </h4>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                Cuando Control Escolar publique las
                calificaciones de un parcial,
                aparecerán aquí automáticamente.
            </p>

        </div>

    @elseif ($gradeRows->isEmpty())

        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">

            <p class="font-semibold text-slate-800">
                No hay materias disponibles
            </p>

            <p class="mt-2 text-sm text-slate-500">
                La institución todavía no ha configurado
                las asignaturas de este grupo.
            </p>

        </div>

    @else

        {{-- Vista móvil: tarjetas --}}
        <div class="space-y-4 md:hidden">

            @foreach ($gradeRows as $row)

                @php
                    $average = $row['average'];

                    $passed = $average !== null
                        && $passingGrade !== null
                        && (float) $average >= (float) $passingGrade;
                @endphp

                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-100 p-5">

                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">
                            {{ $row['subject']->code }}
                        </p>

                        <h4 class="mt-2 text-base font-bold leading-snug text-slate-900">
                            {{ $row['subject']->name }}
                        </h4>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-4">

                        @foreach ($periods as $period)

                            @php
                                $grade = $row['grades'][$period->id] ?? null;
                            @endphp

                            <div class="rounded-xl bg-slate-50 p-3">

                                <p class="truncate text-xs text-slate-500" title="{{ $period->name }}">
                                    {{ $period->name }}
                                </p>

                                @if ($grade !== null)
                                        <p class="mt-2 text-xl font-bold tabular-nums text-slate-900">
                                            {{ number_format(
                                        (float) $grade,
                                        $precision,
                                        '.',
                                        ''
                                    ) }}
                                        </p>
                                @else
                                    <p class="mt-2 text-sm font-medium text-slate-400">
                                        Pendiente
                                    </p>
                                @endif

                            </div>

                        @endforeach

                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4">

                        <div>
                            <p class="text-xs font-semibold text-slate-500">
                                Promedio final
                            </p>

                            @if ($average !== null)
                                <p class="mt-1 text-2xl font-bold tabular-nums text-[#15213d]">
                                    {{ $average }}
                                </p>
                            @else
                                <p class="mt-1 text-sm font-semibold text-slate-400">
                                    Pendiente
                                </p>
                            @endif
                        </div>

                        @if ($average !== null && $passingGrade !== null)
                            <span @class([
                                'rounded-full px-3 py-1.5 text-xs font-semibold',
                                'bg-emerald-50 text-emerald-700' => $passed,
                                'bg-rose-50 text-rose-700' => !$passed,
                            ])>
                                {{ $passed ? 'Aprobada' : 'No aprobada' }}
                            </span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                                En proceso
                            </span>
                        @endif

                    </div>

                </article>

            @endforeach

        </div>

        {{-- Vista escritorio: tabla --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100 text-sm">

                    <thead class="bg-slate-50">

                        <tr>
                            <th scope="col"
                                class="min-w-56 px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                                Asignatura
                            </th>

                            @foreach ($periods as $period)
                                <th scope="col" class="min-w-28 px-4 py-4 text-center text-xs font-bold text-slate-500">
                                    {{ $period->name }}
                                </th>
                            @endforeach

                            <th scope="col" class="min-w-32 px-5 py-4 text-center text-xs font-bold text-slate-500">
                                Promedio
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($gradeRows as $row)

                            @php
                                $average = $row['average'];

                                $passed = $average !== null
                                    && $passingGrade !== null
                                    && (float) $average >= (float) $passingGrade;
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50/80">

                                <td class="px-5 py-5">

                                    <p class="font-semibold text-slate-900">
                                        {{ $row['subject']->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $row['subject']->code }}
                                    </p>

                                </td>

                                @foreach ($periods as $period)

                                    @php
                                        $grade = $row['grades'][$period->id] ?? null;
                                    @endphp

                                    <td class="px-4 py-5 text-center">

                                        @if ($grade !== null)

                                                        <span
                                                            class="inline-flex min-w-14 justify-center rounded-lg bg-slate-100 px-3 py-2 font-bold tabular-nums text-slate-800">

                                                            {{ number_format(
                                                (float) $grade,
                                                $precision,
                                                '.',
                                                ''
                                            ) }}

                                                        </span>

                                        @else

                                            <span class="text-xs font-medium text-slate-400">
                                                Pendiente
                                            </span>

                                        @endif

                                    </td>

                                @endforeach

                                <td class="px-5 py-5 text-center">

                                    @if ($average !== null)

                                        <p class="text-lg font-bold tabular-nums text-[#15213d]">
                                            {{ $average }}
                                        </p>

                                        @if ($passingGrade !== null)
                                            <span @class([
                                                'mt-1 inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold',
                                                'bg-emerald-50 text-emerald-700' => $passed,
                                                'bg-rose-50 text-rose-700' => !$passed,
                                            ])>
                                                {{ $passed ? 'Aprobada' : 'No aprobada' }}
                                            </span>
                                        @endif

                                    @else

                                        <span class="text-xs font-semibold text-slate-400">
                                            Pendiente
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @endif

    <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">

        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8" class="mt-0.5 shrink-0 text-slate-500" aria-hidden="true">

            <circle cx="12" cy="12" r="10" />
            <path d="M12 11v5M12 7h.01" />

        </svg>

        <p class="text-xs leading-6 text-slate-600">
            Se muestran únicamente los parciales publicados
            por Control Escolar. Los resultados pendientes
            no equivalen a una calificación de cero.
            El promedio final aparece al completar
            todas las evaluaciones requeridas.
        </p>

    </div>

</section>