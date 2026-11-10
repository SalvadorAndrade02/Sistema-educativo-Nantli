<div class="space-y-6">

    <header class="space-y-3">
        <a href="{{ route('teacher.dashboard') }}#mis-asignaciones"
            class="text-sm font-semibold text-sky-700 hover:underline">
            ← Volver a mis materias
        </a>

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-sky-700">
                    Mi espacio docente
                </p>

                <h1 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">
                    {{ $assignment->subject->name }}
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $group->studyProgram->name }}
                    · Grupo {{ $group->semester }}-{{ $group->code }}
                    · {{ $cycle->code }}
                </p>
            </div>

            <span class="rounded-full px-3 py-1 text-xs font-semibold
                {{ $cycle->status === 'active'
    ? 'bg-emerald-50 text-emerald-700'
    : 'bg-amber-50 text-amber-700' }}">
                {{ $cycle->status === 'active'
    ? 'Ciclo activo'
    : 'En preparación' }}
            </span>
        </div>
    </header>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Estudiantes en esta consulta
            </p>
            <p class="mt-2 text-3xl font-bold">
                {{ $totalStudents }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Grupo asignado
            </p>
            <p class="mt-2 text-3xl font-bold">
                {{ $group->semester }}-{{ $group->code }}
            </p>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-4 pt-4 sm:px-6">
            <div class="flex gap-2 overflow-x-auto" aria-label="Secciones del salón">

                <button type="button" wire:click="switchTab('students')"
                    class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition
                    {{ $tab === 'students' ? 'border-[#15213d] text-[#15213d]' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
                    Alumnos
                </button>

                <button type="button" wire:click="switchTab('grades')"
                    class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition
                    {{ $tab === 'grades' ? 'border-[#15213d] text-[#15213d]' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
                    Calificaciones
                </button>

                <span class="whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm text-slate-400">
                    Asistencia · Próximamente
                </span>
            </div>
        </div>

        <div class="space-y-5 p-4 sm:p-6">

            @if ($tab === 'grades')
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold">
                            Captura de calificaciones
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Edita varias notas y guarda todos los cambios.
                        </p>
                    </div>

                    @if ($policy)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            Escala:
                            {{ $policy->minimum_grade }}
                            –
                            {{ $policy->maximum_grade }}
                        </span>
                    @endif
                </div>

                @if (!$policy)
                    <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                        Este ciclo no tiene reglas de evaluación.
                        Contacta a Control Escolar.
                    </div>
                @endif

                <div>
                    <label for="classroom-period" class="mb-2 block text-sm font-semibold">
                        Periodo de evaluación
                    </label>

                    <select id="classroom-period" wire:model.change.live="selectedPeriodId @disabled(!$canCaptureGrades)"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-sm">

                        <option value="">Selecciona un periodo</option>

                        @foreach ($periods as $availablePeriod)
                            <option value="{{ $availablePeriod->id }}">
                                {{ $availablePeriod->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('selectedPeriodId')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                @if ($period && $policy)
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="font-semibold text-slate-900">
                            {{ $period->name }}
                        </p>
                        <p class="mt-1 text-sm text-slate-600">
                            Ponderación:
                            {{ $policy->period_weights[$period->id] ?? 0 }}%
                            · Aprobatoria:
                            {{ $policy->passing_grade }}
                        </p>
                    </div>
                @endif
            @else
                <div>
                    <h2 class="text-lg font-bold">
                        Lista de alumnos
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Estudiantes inscritos en este grupo.
                    </p>
                </div>
            @endif

            <div>
                <label for="classroom-search" class="mb-2 block text-sm font-semibold">
                    Buscar estudiante
                </label>

                <input id="classroom-search" type="search" wire:model.live.debounce.350ms="search @disabled(!$canCaptureGrades)"
                    placeholder="Nombre o matrícula..." class="w-full rounded-xl border border-slate-300 px-4 py-3">
            </div>

            @if ($tab === 'grades' && (!$period || !$policy))
                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                    <p class="font-semibold text-slate-700">
                        Selecciona un parcial con reglas de evaluación
                    </p>
                </div>
            @else

                @if ($tab === 'grades')
                    <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 text-sm text-sky-800">
                        Las notas se guardan únicamente al pulsar
                        «Guardar calificaciones». Los campos vacíos
                        no reemplazan calificaciones existentes.
                        Guarda antes de cambiar de parcial o salir.
                    </div>
                @endif

                <div class="space-y-2">
                    @forelse ($students as $enrollment)
                        <article wire:key="classroom-{{ $tab }}-{{ $enrollment->id }}"
                            class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">

                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-slate-900">
                                    {{ $enrollment->student->user->name }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $enrollment->student->student_number }}
                                </p>
                            </div>

                            @if ($tab === 'students')
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Inscrito
                                </span>
                            @else
                                <div class="w-full sm:w-28">
                                    <label for="grade-{{ $enrollment->id }}"
                                        class="mb-1 block text-xs text-slate-500 sm:text-right">
                                        Calificación
                                    </label>

                                    <input id="grade-{{ $enrollment->id }}" type="text" inputmode="decimal" autocomplete="off"
                                        @disabled(!$canCaptureGrades) wire:model="gradeInputs.{{ $enrollment->id }}" placeholder="Pendiente "
                                        @disabled($cycle->status !== 'active')
                                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-right font-semibold disabled:bg-slate-50">
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="font-semibold">
                                No hay estudiantes para mostrar.
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Revisa la búsqueda o las inscripciones.
                            </p>
                        </div>
                    @endforelse
                </div>


                @if ($isPeriodPublished)

                    <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">

                        <div class="flex items-start gap-3">

                            <div
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">

                                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">

                                    <rect x="5" y="10" width="14" height="11" rx="2" />
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />

                                </svg>

                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-emerald-900">
                                    Parcial publicado y bloqueado
                                </h3>

                                <p class="mt-2 text-sm leading-6 text-emerald-800">
                                    Las calificaciones de este parcial
                                    ya están disponibles para los alumnos
                                    y sus tutores autorizados.

                                    Puedes consultarlas, pero no modificarlas.
                                    Para realizar una corrección, contacta
                                    a Control Escolar.
                                </p>
                            </div>

                        </div>

                    </div>

                @elseif ($canCaptureGrades)

                    <div class="rounded-xl border border-sky-200 bg-sky-50 p-4">

                        <p class="text-sm font-semibold text-sky-900">
                            Parcial disponible para captura
                        </p>

                        <p class="mt-1 text-sm text-sky-800">
                            Puedes registrar y actualizar las
                            calificaciones antes de su publicación.
                        </p>

                    </div>

                @endif


                <div class="pt-2">
                    {{ $students->links() }}
                </div>

                @if ($tab === 'grades' && $cycle->status === 'active')
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                        <p class="text-sm text-slate-500">
                            Revisa las notas antes de confirmar.
                        </p>

                        <button type="button" wire:click="saveGrades" wire:loading.attr="disabled" wire:target="saveGrades"
                            class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50 @disabled(!$canCaptureGrades)">
                            Guardar calificaciones
                        </button>
                    </div>

                    @error('gradeInputs')
                        <p role="alert" class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                @elseif ($tab === 'grades')
                    <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                        El ciclo debe estar activo para capturar notas.
                    </p>
                @endif

            @endif
        </div>
    </section>
</div>