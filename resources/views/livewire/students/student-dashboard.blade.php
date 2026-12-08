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

        {{-- Documentos académicos --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#145c55]">
                        Mis documentos académicos
                    </p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        Boleta y kardex
                    </h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Consulta tus calificaciones por ciclo escolar
                        y revisa tu historial académico.
                    </p>
                </div>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ route('institution.student.report-card', [
            'enrollment' => $enrollment->id,
        ]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45]">
                        {{-- Icono boleta --}}
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 3h9l4 4v14H6z" />
                            <path d="M15 3v5h4M9 12h7M9 16h7" />
                        </svg>
                        Ver mi boleta
                    </a>
                    <a href="{{ route('institution.student.transcript') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#145c55] bg-white px-5 py-3 text-sm font-semibold text-[#145c55] transition hover:bg-emerald-50">
                        {{-- Icono kardex --}}
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 5h16v14H4z" />
                            <path d="M8 9h8M8 13h8M8 17h5" />
                        </svg>
                        Consultar kardex
                    </a>
                    <a href="{{ route('institution.student.document-requests') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-[#145c55] hover:text-[#145c55]">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="5" y="4" width="14" height="17" rx="2" />
                            <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h4" />
                        </svg>

                        Solicitar documento oficial
                    </a>
                </div>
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
            <a href="{{ route('institution.student.transcript') }}"
                class="mt-5 inline-flex items-center justify-center rounded-xl border border-[#145c55] px-5 py-3 text-sm font-semibold text-[#145c55] transition hover:bg-emerald-50">
                Consultar mi historial académico
            </a>
        </section>

    @endif

</div>