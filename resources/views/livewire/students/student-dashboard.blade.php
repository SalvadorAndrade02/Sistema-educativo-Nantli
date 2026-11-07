<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-sky-700">
            Portal del alumno
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Mi espacio académico
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Bienvenido, {{ $student->user->name }}.
            Consulta tus materias y calificaciones escolares.
        </p>
    </header>

    {{-- Información del alumno --}}
    <section class="grid gap-4 sm:grid-cols-2">

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">
                Mi matrícula
            </p>

            <p class="mt-3 text-2xl font-bold text-slate-900">
                {{ $student->student_number }}
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">
                Materias del grupo
            </p>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $gradeRows->count() }}
            </p>
        </article>
    </section>

    {{-- Selector de inscripción --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <label for="student-enrollment" class="mb-2 block text-sm font-semibold text-slate-700">
            Mi ciclo escolar
        </label>

        <select id="student-enrollment" wire:model.change.live="selectedEnrollmentId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-xl">

            <option value="">Selecciona una inscripción</option>

            @foreach ($enrollments as $option)
                <option value="{{ $option->id }}">
                    {{ $option->academicCycle->name }}
                    · Grupo {{ $option->schoolGroup->semester }}-{{ $option->schoolGroup->code }}
                </option>
            @endforeach

        </select>

    </section>

    @if ($enrollment)

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                        Mi inscripción
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        {{ $enrollment->schoolGroup->studyProgram->name }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Grupo
                        {{ $enrollment->schoolGroup->semester }}-{{ $enrollment->schoolGroup->code }}
                        · {{ $enrollment->academicCycle->name }}
                    </p>
                </div>

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    {{ $enrollment->status === 'active'
            ? 'Inscripción activa'
            : 'Inscripción histórica' }}
                </span>
            </div>

        </section>

        {{-- Calificaciones --}}
        <section id="calificaciones" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Mis calificaciones
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Consulta tus resultados por materia y parcial.
                </p>
            </div>

            @if (!$policy)
                <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                    Este ciclo todavía no tiene reglas
                    de evaluación configuradas.
                </div>
            @endif

            @if ($gradeRows->isNotEmpty())

                <div class="overflow-x-auto rounded-xl border border-slate-200">

                    <table class="min-w-full divide-y divide-slate-200 text-sm">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-4 text-left font-semibold text-slate-700">
                                    Materia
                                </th>

                                @foreach ($periods as $period)
                                    <th class="px-4 py-4 text-center font-semibold text-slate-700">
                                        {{ $period->name }}
                                    </th>
                                @endforeach

                                <th class="px-4 py-4 text-center font-semibold text-slate-700">
                                    Promedio
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach ($gradeRows as $row)

                                <tr>
                                    <td class="px-4 py-4">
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

                                        <td class="px-4 py-4 text-center">
                                            @if ($grade !== null)
                                                        <span class="font-semibold text-slate-900">
                                                            {{ number_format(
                                                    (float) $grade,
                                                    $policy?->decimal_places ?? 2
                                                ) }}
                                                        </span>
                                            @else
                                                <span class="text-xs text-slate-400">
                                                    Pendiente
                                                </span>
                                            @endif
                                        </td>

                                    @endforeach

                                    <td class="px-4 py-4 text-center">
                                        @if ($row['average'] !== null)
                                            <span class="font-bold text-[#15213d]">
                                                {{ $row['average'] }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">
                                                Pendiente
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <p class="mt-4 text-xs leading-5 text-slate-500">
                    El promedio se calcula utilizando las ponderaciones
                    del ciclo escolar. Si falta alguna calificación,
                    permanecerá pendiente.
                </p>

            @else

                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">

                    <p class="font-semibold text-slate-800">
                        No hay materias disponibles
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Control Escolar todavía no ha completado
                        la configuración de este grupo.
                    </p>

                </div>

            @endif

        </section>

    @else

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">

            <h2 class="text-lg font-semibold text-slate-800">
                Aún no tienes una inscripción disponible
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Cuando Control Escolar te inscriba
                en un grupo, podrás consultar aquí
                tus materias y calificaciones.
            </p>

        </section>

    @endif

</div>