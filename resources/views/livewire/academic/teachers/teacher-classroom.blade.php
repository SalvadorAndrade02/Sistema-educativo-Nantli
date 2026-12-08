<div class="mx-auto max-w-6xl space-y-6" x-data="{ dirty: false, leaving: false }"
    x-on:teacher-grades-synced.window="dirty = false" x-on:beforeunload.window="
        if (dirty) {
            $event.preventDefault();
            $event.returnValue = '';
        }
    ">

    {{-- Regreso al panel --}}
    <a href="{{ route('institution.teacher.dashboard') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline" x-on:click="
        if (dirty) {
            $event.preventDefault();

            if (!leaving) {
                leaving = true;
                const destination = $el.href;

                window.NantliAlerts.confirm({
                    title: 'Salir del aula',
                    message: 'Tienes calificaciones sin guardar. Si sales ahora, perderás los cambios pendientes.',
                    confirmText: 'Sí, salir',
                    danger: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        dirty = false;
                        window.location.assign(destination);
                    }
                }).finally(() => {
                    leaving = false;
                });
            }
        }
    ">
        &larr; Volver a mis clases
    </a>

    {{-- Encabezado de la clase --}}
    <header class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-4">

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#145c55]">
                    Mi espacio docente
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $assignment->subject->name }}
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    {{ $group->studyProgram->name }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Grupo {{ $group->semester }}-{{ $group->code }}
                    · {{ $cycle->name }}
                </p>
            </div>

            <span @class([
                'rounded-full px-3 py-2 text-xs font-semibold',
                'bg-emerald-50 text-emerald-700' => $cycle->status === 'active',
                'bg-amber-50 text-amber-700' => $cycle->status !== 'active',
            ])>
                {{ $cycle->status === 'active'
    ? 'Ciclo activo'
    : 'En preparación' }}
            </span>
        </div>
    </header>

    {{-- Resumen de clase --}}
    <section class="space-y-4">

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <p class="text-xs font-medium text-slate-500 sm:text-sm">
                    Estudiantes
                </p>

                <p class="mt-2 text-3xl font-bold text-[#145c55]">
                    {{ $totalStudents }}
                </p>
            </div>

            @if ($tab === 'grades' && $period)

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">
                        Evaluados
                    </p>

                    <p class="mt-2 text-3xl font-bold text-[#145c55]">
                        {{ $gradedStudents }}
                    </p>
                </div>

                <div class="col-span-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:col-span-1 sm:p-5">
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">
                        Pendientes
                    </p>

                    <p class="mt-2 text-3xl font-bold text-amber-700">
                        {{ $pendingStudents }}
                    </p>
                </div>

            @else

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium text-slate-500 sm:text-sm">
                        Grupo académico
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#145c55]">
                        {{ $group->semester }}-{{ $group->code }}
                    </p>
                </div>

            @endif
        </div>

        @if ($tab === 'grades' && $period)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-slate-800">
                        Avance de captura · {{ $period->name }}
                    </p>

                    <span class="text-sm font-bold text-[#145c55]">
                        {{ $gradingProgress }}%
                    </span>
                </div>

                <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-100" role="progressbar"
                    aria-label="Avance de captura de calificaciones" aria-valuenow="{{ $gradingProgress }}"
                    aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-[#145c55] transition-all" style="width: {{ $gradingProgress }}%">
                    </div>
                </div>

                <p class="mt-3 text-xs text-slate-500">
                    Se consideran únicamente las calificaciones guardadas.
                    @if (trim($search) !== '')
                        Los indicadores corresponden a la búsqueda actual.
                    @endif
                </p>
            </div>
        @endif

    </section>

    {{-- Centro de trabajo --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Navegación --}}
        <div class="border-b border-slate-200 px-4 sm:px-6">

            <nav class="flex gap-5 overflow-x-auto" aria-label="Secciones de la clase">

                <button type="button" @disabled($hasUnsavedGrades) wire:click="switchTab('students')" @class([
                    'whitespace-nowrap border-b-2 px-2 py-4 text-sm font-semibold transition',
                    'border-[#145c55] text-[#145c55]' => $tab === 'students',
                    'border-transparent text-slate-500 hover:text-slate-900' => $tab !== 'students',
                ])>
                    Alumnos
                </button>

                <button type="button" @disabled($hasUnsavedGrades) wire:click="switchTab('grades')" @class([
                    'whitespace-nowrap border-b-2 px-2 py-4 text-sm font-semibold transition',
                    'border-[#145c55] text-[#145c55]' => $tab === 'grades',
                    'border-transparent text-slate-500 hover:text-slate-900' => $tab !== 'grades',
                ])>
                    Calificaciones
                </button>

                <span class="whitespace-nowrap border-b-2 border-transparent
                           px-2 py-4 text-sm text-slate-400" aria-disabled="true">
                    Asistencia · Próximamente
                </span>
            </nav>
        </div>

        <div class="space-y-6 p-4 sm:p-6">

            {{-- Título de sección --}}
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    {{ $tab === 'grades'
    ? 'Captura de calificaciones'
    : 'Lista de alumnos' }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $tab === 'grades'
    ? 'Consulta y registra las notas de cada periodo.'
    : 'Consulta los estudiantes inscritos en tu grupo.' }}
                </p>
            </div>

            {{-- Selección de periodo --}}
            @if ($tab === 'grades')

                @if (!$policy)
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-900">
                            No existen reglas de evaluación
                        </p>

                        <p class="mt-1 text-sm text-amber-800">
                            Solicita a Control Escolar que configure las reglas del ciclo.
                        </p>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">

                    <div>
                        <label for="classroom-period" class="mb-2 block text-sm font-semibold text-slate-800">
                            Periodo de evaluación
                        </label>

                        <select id="classroom-period" @disabled($hasUnsavedGrades) wire:model.change.live="selectedPeriodId"
                            class="w-full rounded-xl border border-slate-300   bg-white px-4 py-3 text-sm  focus:border-[#145c55]"
                            x-bind:disabled="dirty">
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

                    @if ($policy)
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">
                                Reglas de evaluación
                            </p>

                            <p class="mt-2 text-sm font-semibold text-slate-800">
                                Escala:
                                {{ $policy->minimum_grade }}
                                –
                                {{ $policy->maximum_grade }}
                            </p>

                            <p class="mt-1 text-xs text-slate-600">
                                Aprobatoria: {{ $policy->passing_grade }}
                            </p>
                        </div>
                    @endif
                </div>

                @if ($period)
                    <div @class([
                        'rounded-xl border p-4',
                        'border-emerald-200 bg-emerald-50' => $isPeriodPublished,
                        'border-sky-200 bg-sky-50' => $canCaptureGrades,
                        'border-amber-200 bg-amber-50' =>
                            !$isPeriodPublished && !$canCaptureGrades,
                    ])>
                        <p class="text-sm font-bold text-slate-900">
                            {{ $period->name }}
                        </p>

                        <p class="mt-1 text-sm text-slate-700">
                            @if ($isPeriodPublished)
                                Publicado. Las calificaciones son de consulta.
                            @elseif ($canCaptureGrades)
                                Disponible para captura de calificaciones.
                            @else
                                La captura no está disponible.
                            @endif
                        </p>
                    </div>
                @endif
            @endif

            {{-- Filtros de calificaciones --}}
            @if ($tab === 'grades' && $period)

                <div class="space-y-3">

                    <p class="text-sm font-semibold text-slate-800">
                        Mostrar estudiantes
                    </p>

                    <div class="grid grid-cols-3 gap-2 rounded-xl bg-slate-100 p-1">

                        @foreach ([
                                'all' => 'Todos',
                                'graded' => 'Evaluados',
                                'pending' => 'Pendientes',
                            ] as $value => $label)

                            <button type="button" @disabled($hasUnsavedGrades) x-bind:disabled="dirty"
                                wire:click="$set('gradeFilter', '{{ $value }}')" @class([
                                    'min-h-11 rounded-lg px-2 py-3 text-xs font-semibold transition sm:text-sm',
                                    'bg-white text-[#145c55] shadow-sm' => $gradeFilter === $value,
                                    'text-slate-600 hover:text-slate-900' => $gradeFilter !== $value,
                                ])>
                                {{ $label }}
                            </button>

                        @endforeach

                    </div>

                </div>

            @endif

            {{-- Búsqueda --}}
            <div>
                <label for="classroom-search" class="mb-2 block text-sm font-semibold text-slate-800">
                    Buscar estudiante
                </label>

                <input id="classroom-search" @disabled($hasUnsavedGrades) type="search"
                    wire:model.live.debounce.350ms="search" placeholder="Nombre o matrícula..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55]"
                    x-bind:disabled="dirty">
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs text-slate-500">
                        Mostrando
                        <span class="font-semibold text-slate-800">
                            {{ $students->count() }}
                        </span>
                        {{ $students->count() === 1 ? 'estudiante' : 'estudiantes' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Ordenados alfabéticamente
                    </p>

                </div>
            </div>

            @if ($tab === 'grades' && (!$period || !$policy))
                <div class="rounded-xl border border-amber-200
                                                                                bg-amber-50 p-4 text-sm text-amber-800">
                    Selecciona un periodo de evaluación para consultar
                    o capturar calificaciones.

                    Los estudiantes inscritos se muestran igualmente.
                </div>
            @endif

            {{-- Cambios sin guardar --}}
            @if ($tab === 'grades')
                <div x-show="dirty || @js($hasUnsavedGrades)" x-cloak role="status"
                    class="flex flex-col gap-4 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-amber-900">
                            Tienes calificaciones sin guardar
                        </p>

                        <p class="mt-1 text-xs text-amber-800">
                            Guarda o descarta los cambios antes
                            de abandonar esta clase.
                        </p>
                    </div>

                    <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming" x-on:click="
                                if (!confirming) {
                                    confirming = true;

                                    window.NantliAlerts.confirm({
                                        title: 'Descartar calificaciones',
                                        message: 'Tienes calificaciones sin guardar. ¿Deseas descartar todos los cambios realizados?',
                                        confirmText: 'Sí, descartar',
                                        danger: true
                                    }).then(async (result) => {
                                        if (result.isConfirmed) {
                                            await $wire.discardGradeChanges();
                                        }
                                    }).finally(() => {
                                        confirming = false;
                                    });
                                }" wire:loading.attr="disabled" wire:target="discardGradeChanges"
                        class="rounded-xl border border-amber-300 bg-white px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100 disabled:opacity-50">
                        Descartar
                    </button>
                </div>
            @endif

            {{-- Aviso de guardado --}}
            @if ($tab === 'grades' && $canCaptureGrades)
                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                    Los cambios se guardan al pulsar
                    «Guardar calificaciones».
                    Los campos vacíos no eliminan notas existentes.
                    Guarda antes de cambiar de periodo, página o salir.
                </p>
            @endif

            {{-- Lista de estudiantes / libro de calificaciones --}}
            <div class="overflow-hidden rounded-xl border border-slate-200">

                {{-- Encabezado visible en escritorio --}}
                <div class="hidden border-b border-slate-200 bg-slate-50
                        px-5 py-3 md:grid md:grid-cols-[minmax(0,1fr)_150px]
                        md:items-center md:gap-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Estudiante
                    </p>

                    <p class="text-right text-xs font-semibold uppercase tracking-wide text-slate-600">
                        {{ $tab === 'grades' ? 'Calificación' : 'Estado' }}
                    </p>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($students as $enrollment)
                        <article wire:key="classroom-row-{{ $tab }}-{{ $enrollment->id }}" class="grid gap-3 px-4 py-4 transition hover:bg-slate-50 md:grid-cols-[minmax(0,1fr)_150px] md:items-center md:gap-5 md:px-5">
                            {{-- Alumno --}}
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#145c55]" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="break-words text-sm font-semibold text-slate-900">
                                        {{ $enrollment->student->full_name }}
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $enrollment->student->student_number }}
                                    </p>
                                </div>
                            </div>

                            {{-- Estado / nota --}}
                            @if ($tab === 'students')
                                <div class="md:text-right">
                                    <span
                                        class="inline-flex rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                                        Inscrito
                                    </span>
                                </div>
                            @else
                                <div class="flex items-center gap-3 md:justify-end">
                                    <label for="grade-{{ $enrollment->id }}"
                                        class="text-xs font-medium text-slate-600 md:sr-only">
                                        Calificación de
                                        {{ $enrollment->student->full_name }}
                                    </label>
                                    <input id="grade-{{ $enrollment->id }}" type="text" inputmode="decimal" autocomplete="off"
                                        wire:model.blur="gradeInputs.{{ $enrollment->id }}" x-on:input="dirty = true"
                                        placeholder="—" @disabled(!$canCaptureGrades) class="w-28 rounded-xl border border-slate-300 bg-white px-3 py-3 text-center text-sm font-semibold tabular-nums outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100 disabled:cursor-not-allowed disabled:bg-slate-100 md:w-32">
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="p-8 text-center">
                            <p class="font-semibold text-slate-800">
                                @if ($tab === 'grades' && $gradeFilter === 'pending')
                                    No hay estudiantes pendientes.
                                @elseif ($tab === 'grades' && $gradeFilter === 'graded')
                                    No hay estudiantes evaluados con estos filtros.
                                @else
                                    No se encontraron estudiantes.
                                @endif
                            </p>

                            <p class="mt-2 text-sm text-slate-500">
                                Revisa la búsqueda o los filtros seleccionados.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

            {{-- Guardado --}}
            @if ($tab === 'grades')

                <div
                    class="flex flex-col gap-4 border-t  border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-sm text-slate-500">
                        Revisa tus calificaciones antes de guardar.
                    </p>

                    <button type="button" wire:click="saveGrades" wire:loading.attr="disabled" wire:target="saveGrades"
                        @disabled(!$canCaptureGrades)
                        class="min-h-11 rounded-xl bg-[#145c55]  px-6 py-3 text-sm font-semibold  text-white transition hover:bg-[#104b45]  disabled:cursor-not-allowed disabled:opacity-50">
                        <span wire:loading.remove wire:target="saveGrades">
                            Guardar calificaciones
                        </span>

                        <span wire:loading wire:target="saveGrades">
                            Guardando...
                        </span>
                    </button>
                </div>

                @error('gradeInputs')
                    <p role="alert" class="text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @error('gradeInput')
                    <p role="alert" class="text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            @endif
        </div>
    </section>
</div>