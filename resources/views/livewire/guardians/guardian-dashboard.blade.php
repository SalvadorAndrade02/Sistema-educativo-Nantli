<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-sky-700">
            Portal familiar
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Seguimiento académico
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Consulta la información escolar de tus hijos
            desde un solo lugar.
        </p>
    </header>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <label for="guardian-student" class="mb-2 block text-sm font-semibold text-slate-700">
            Seleccionar hijo
        </label>

        <select id="guardian-student" wire:model.change.live="selectedStudentId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-xl">

            <option value="">Selecciona un estudiante</option>

            @foreach ($links as $familyLink)
                <option value="{{ $familyLink->student_id }}">
                    {{ $familyLink->student->user->name }}
                    · {{ $familyLink->student->student_number }}
                </option>
            @endforeach

        </select>
    </section>

    @if ($link)

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                Información del estudiante
            </p>

            <h2 class="mt-2 text-xl font-bold text-slate-900">
                {{ $link->student->user->name }}
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Matrícula:
                {{ $link->student->student_number }}
            </p>

            @if ($enrollment)

                <div class="mt-5 grid gap-3 sm:grid-cols-3">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold text-slate-500">
                            Carrera
                        </p>

                        <p class="mt-2 font-semibold text-slate-900">
                            {{ $enrollment->schoolGroup->studyProgram->name }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold text-slate-500">
                            Grupo
                        </p>

                        <p class="mt-2 text-xl font-bold text-slate-900">
                            {{ $enrollment->schoolGroup->semester }}-{{ $enrollment->schoolGroup->code }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold text-slate-500">
                            Ciclo escolar
                        </p>

                        <p class="mt-2 font-semibold text-slate-900">
                            {{ $enrollment->academicCycle->name }}
                        </p>
                    </div>

                </div>

            @else

                <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                    Actualmente no se encontró una inscripción activa
                    en un ciclo escolar activo.
                </p>

            @endif

        </section>

        @if ($enrollment)

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900">
                        Materias del ciclo
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Asignaturas que cursa actualmente.
                    </p>
                </div>

                <div class="grid gap-3 md:grid-cols-2">

                    @forelse ($subjects as $item)

                        <article class="rounded-xl border border-slate-200 p-4">

                            <p class="font-semibold text-slate-900">
                                {{ $item->subject->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $item->subject->code }}
                            </p>

                        </article>

                    @empty

                        <p class="text-sm text-slate-500">
                            Todavía no hay materias disponibles.
                        </p>

                    @endforelse

                </div>

            </section>

        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <h2 class="text-lg font-bold text-slate-900">
                Calificaciones
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Las calificaciones se mostrarán cuando
                Control Escolar habilite su publicación oficial.
            </p>

            <span class="mt-4 inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                Consulta próximamente
            </span>

        </section>

    @else

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">

            <h2 class="text-lg font-semibold text-slate-900">
                No hay estudiantes vinculados
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Solicita a Control Escolar que verifique
                y autorice tu vínculo familiar.
            </p>

        </section>

    @endif

</div>