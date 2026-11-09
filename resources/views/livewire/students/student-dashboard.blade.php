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


        @if ($periods->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                <p class="font-semibold text-slate-800">
                    Aún no hay calificaciones publicadas
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Cuando Control Escolar publique los resultados
                    de un parcial, podrás consultarlos aquí.
                </p>

            </div>
        @endif


        {{-- Calificaciones --}}

        <x-academic.grades-overview :student-name="$student->user->name" :cycle-name="$enrollment->academicCycle->name"
            :group-name="
            $enrollment->schoolGroup->studyProgram->name
                . ' · Grupo '
                . $enrollment->schoolGroup->semester
                . '-'
                . $enrollment->schoolGroup->code
        " :grade-rows="$gradeRows" :periods="$periods" :policy="$policy"
            :family-view="false" />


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