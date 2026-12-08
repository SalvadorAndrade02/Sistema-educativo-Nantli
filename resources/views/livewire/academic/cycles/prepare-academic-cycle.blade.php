<div class="mx-auto max-w-6xl space-y-7">

    <header class="space-y-3">
        <a href="{{ request()->routeIs('institution.*')
    ? route('institution.academic.cycles.index')
    : route('academic.cycles.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">
            ← Volver al Centro académico
        </a>

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-emerald-700">
                    Preparación académica
                </p>

                <h1 class="mt-2 text-3xl font-bold text-slate-900">
                    {{ $cycle->name }}
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $cycle->code }}
                </p>
            </div>

            <span
                class="rounded-full px-3 py-1 text-xs font-semibold
                {{ $cycle->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $cycle->status === 'active' ? 'Activo' : 'En preparación' }}
            </span>
        </div>
    </header>

    <section class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Periodos</p>
            <p class="mt-2 text-2xl font-bold">
                {{ $configuredPeriods }}/{{ $requiredPeriods }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Grupos</p>
            <p class="mt-2 text-2xl font-bold">
                {{ $groupCount }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Asignaciones docentes</p>
            <p class="mt-2 text-2xl font-bold">
                {{ $assignmentCount }}
            </p>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <h2 class="text-xl font-bold text-slate-900">
            Preparación del ciclo
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Completa cada etapa antes de activar el ciclo.
        </p>


        {{-- Configuración directa de periodos --}}
        <section class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-sm font-bold text-slate-700">
                            1
                        </span>

                        <h3 class="text-lg font-bold text-slate-900">
                            Periodos de evaluación
                        </h3>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Define los parciales y sus ventanas de captura
                        sin salir de esta pantalla.
                    </p>

                    <p class="mt-2 text-sm font-semibold
                {{ $periodsReady ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $configuredPeriods }} de {{ $requiredPeriods }}
                        periodos configurados
                    </p>
                </div>

                @if (
                        $cycle->status === 'draft' &&
                        $missingPeriodPositions->isNotEmpty() &&
                        !$cycle->gradingPolicy &&
                        !$showPeriodForm
                    )
                    <button type="button" wire:click="openPeriodForm"
                        class="rounded-xl bg-[#145c55] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">

                        + Agregar parcial
                    </button>
                @endif

            </div>

            {{-- Parciales existentes --}}
            <div class="mt-5 space-y-3">

                @forelse ($gradingPeriods as $gradingPeriod)

                    <article wire:key="configured-period-{{ $gradingPeriod->id }}"
                        class="rounded-xl border border-slate-200 bg-white p-4">

                        <div class="flex flex-wrap items-center justify-between gap-3">

                            <div>
                                <p class="font-semibold text-slate-900">
                                    {{ $gradingPeriod->position }}.
                                    {{ $gradingPeriod->name }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Evaluación:
                                    {{ $gradingPeriod->starts_at->format('d/m/Y') }}
                                    –
                                    {{ $gradingPeriod->ends_at->format('d/m/Y') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Captura:
                                    {{ $gradingPeriod->capture_starts_at->format('d/m/Y') }}
                                    –
                                    {{ $gradingPeriod->capture_ends_at->format('d/m/Y') }}
                                </p>
                            </div>

                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Registrado
                            </span>

                        </div>
                    </article>

                @empty

                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center">

                        <p class="font-semibold text-slate-700">
                            Todavía no hay parciales registrados.
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Agrega el primer periodo para comenzar
                            la preparación del calendario.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- Formulario para nuevo parcial --}}
            @if ($showPeriodForm && $cycle->status === 'draft')
                <form wire:submit="savePeriod" class="mt-6 space-y-5 rounded-xl border border-slate-200 bg-white p-5">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">
                            Agregar parcial
                        </h4>
                        <p class="mt-1 text-sm text-slate-500">
                            Todas las fechas deben encontrarse
                            dentro del calendario del ciclo.
                        </p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="period-position" class="mb-2 block text-sm font-semibold">
                                Número de parcial
                            </label>
                            <select id="period-position" wire:model="periodPosition"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                                @foreach ($missingPeriodPositions as $position)
                                    <option value="{{ $position }}">
                                        Parcial {{ $position }}
                                    </option>
                                @endforeach
                            </select>
                            @error('periodPosition')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label for="period-name" class="mb-2 block text-sm font-semibold">
                                Nombre
                            </label>
                            <input id="period-name" type="text" wire:model="periodName" maxlength="100"
                                placeholder="Primer parcial" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('periodName')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label for="period-start" class="mb-2 block text-sm font-semibold">
                                Inicio del parcial
                            </label>
                            <input id="period-start" type="date" wire:model="periodStartsAt"
                                min="{{ $cycle->starts_at->toDateString() }}" max="{{ $cycle->ends_at->toDateString() }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('periodStartsAt')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label for="period-end" class="mb-2 block text-sm font-semibold">
                                Fin del parcial
                            </label>
                            <input id="period-end" type="date" wire:model="periodEndsAt"
                                min="{{ $cycle->starts_at->toDateString() }}" max="{{ $cycle->ends_at->toDateString() }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('periodEndsAt')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label for="capture-start" class="mb-2 block text-sm font-semibold">
                                Inicio de captura de notas
                            </label>
                            <input id="capture-start" type="date" wire:model="periodCaptureStartsAt"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('periodCaptureStartsAt')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label for="capture-end" class="mb-2 block text-sm font-semibold">
                                Fin de captura de notas
                            </label>
                            <input id="capture-end" type="date" wire:model="periodCaptureEndsAt"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('periodCaptureEndsAt')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">
                        Las fechas de captura deben encontrarse dentro
                        de las fechas del parcial.
                        Los periodos no pueden superponerse.
                    </div>
                    <div class="flex flex-wrap justify-end gap-3">
                        <button type="button" wire:click="cancelPeriodForm"
                            class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">
                            Cancelar
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="savePeriod"
                            class="rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white disabled:opacity-50">
                            Guardar parcial
                        </button>
                    </div>
                </form>
            @endif
        </section>

        {{-- Configuración directa de grupos --}}
        <section class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-sm font-bold text-slate-700">
                            2
                        </span>

                        <h3 class="text-lg font-bold text-slate-900">
                            Grupos y planes de estudio
                        </h3>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Reutiliza carreras y planes publicados
                        para registrar los grupos de este ciclo.
                    </p>

                    <p class="mt-2 text-sm font-semibold
                {{ $groupsReady ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $groupCount }}
                        {{ $groupCount === 1 ? 'grupo registrado' : 'grupos registrados' }}
                    </p>
                </div>

                @if (
                        $cycle->status === 'draft' &&
                        $periodsReady &&
                        !$showGroupForm
                    )
                    <button type="button" wire:click="openGroupForm"
                        class="rounded-xl bg-[#145c55] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#0f4a43]">
                        + Crear grupo
                    </button>
                @endif

            </div>

            {{-- Grupos existentes --}}
            <div class="mt-5 grid gap-3 md:grid-cols-2">

                @forelse ($cycleGroups as $schoolGroup)

                                <article wire:key="prepared-group-{{ $schoolGroup->id }}"
                                    class="rounded-xl border border-slate-200 bg-white p-4">

                                    <div class="flex items-start justify-between gap-3">

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">
                                                {{ $schoolGroup->studyProgram->name }}
                                            </p>

                                            <h4 class="mt-2 text-lg font-bold text-slate-900">
                                                Grupo {{ $schoolGroup->semester }}-{{ $schoolGroup->code }}
                                            </h4>

                                            <p class="mt-1 text-sm text-slate-500">
                                                {{ $schoolGroup->studyPlan->name }}
                                            </p>

                                            <p class="mt-2 text-xs text-slate-500">
                                                Turno:
                                                {{ match ($schoolGroup->shift) {
                        'morning' => 'Matutino',
                        'afternoon' => 'Vespertino',
                        'mixed' => 'Mixto',
                        default => $schoolGroup->shift,
                    } }}
                                            </p>
                                        </div>

                                        <span
                                            class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Registrado
                                        </span>

                                    </div>

                                </article>

                @empty

                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center md:col-span-2">
                        <p class="font-semibold text-slate-700">
                            Todavía no hay grupos registrados.
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Cuando termines los parciales,
                            podrás crear el primer grupo.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- Formulario de creación --}}
            @if ($showGroupForm && $cycle->status === 'draft')

                <form wire:submit="saveGroup" class="mt-6 space-y-5 rounded-xl border border-slate-200 bg-white p-5">

                    <div>
                        <h4 class="text-lg font-bold text-slate-900">
                            Crear grupo
                        </h4>

                        <p class="mt-1 text-sm text-slate-500">
                            Selecciona una carrera y un plan ya publicados.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        {{-- Carrera --}}
                        <div>
                            <label for="group-program" class="mb-2 block text-sm font-semibold text-slate-700">
                                Carrera
                            </label>

                            <select id="group-program" wire:model.change.live="studyProgramId"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                                <option value="">Selecciona una carrera</option>

                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}">
                                        {{ $program->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('studyProgramId')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Plan --}}
                        <div>
                            <label for="group-plan" class="mb-2 block text-sm font-semibold text-slate-700">
                                Plan de estudios
                            </label>

                            <select id="group-plan" wire:model.change.live="studyPlanId" @disabled(!$selectedProgram)
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:bg-slate-50">

                                <option value="">Selecciona un plan publicado</option>

                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}">
                                        {{ $plan->name }} (v{{ $plan->version }})
                                    </option>
                                @endforeach

                            </select>

                            @error('studyPlanId')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Semestre --}}
                        <div>
                            <label for="group-semester" class="mb-2 block text-sm font-semibold text-slate-700">
                                Semestre
                            </label>

                            <select id="group-semester" wire:model="groupSemester" @disabled(!$selectedPlan)
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:bg-slate-50">

                                <option value="">Selecciona un semestre</option>

                                @foreach ($availableSemesters as $semester)
                                    <option value="{{ $semester }}">
                                        Semestre {{ $semester }}
                                    </option>
                                @endforeach

                            </select>

                            @error('groupSemester')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Grupo --}}
                        <div>
                            <label for="group-code" class="mb-2 block text-sm font-semibold text-slate-700">
                                Clave del grupo
                            </label>

                            <input id="group-code" type="text" wire:model="groupCode" maxlength="20" placeholder="Ej. A"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 uppercase">

                            @error('groupCode')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Turno --}}
                        <div class="md:col-span-2">
                            <label for="group-shift" class="mb-2 block text-sm font-semibold text-slate-700">
                                Turno
                            </label>

                            <select id="group-shift" wire:model="groupShift"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-sm">

                                <option value="morning">Matutino</option>
                                <option value="afternoon">Vespertino</option>
                                <option value="mixed">Mixto</option>
                            </select>

                            @error('groupShift')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">
                        El grupo se vinculará únicamente al ciclo
                        {{ $cycle->code }}.
                        No se copiarán inscripciones ni calificaciones.
                    </div>

                    <div class="flex flex-wrap justify-end gap-3">

                        <button type="button" wire:click="cancelGroupForm"
                            class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold">
                            Cancelar
                        </button>

                        <button type="submit" wire:loading.attr="disabled" wire:target="saveGroup"
                            class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">
                            Crear grupo
                        </button>

                    </div>

                </form>

            @endif

            @error('groupCode')
                @if (!$showGroupForm)
                    <p class="mt-3 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @endif
            @enderror

        </section>

        @php
            $steps = [
                [
                    'number' => 3,
                    'title' => 'Asignaciones docentes',
                    'description' => 'Asignar profesores a las materias.',
                    'ready' => $teachersAssigned,
                    'route' => 'academic.setup',
                    'params' => [],
                ],
                [
                    'number' => 4,
                    'title' => 'Reglas de evaluación',
                    'description' => 'Configurar escala y ponderaciones.',
                    'ready' => $policyConfigured,
                    'route' => 'academic.grading.policy',
                    'params' => ['cycle' => $cycle->id],
                ],
            ];
        @endphp

        <div class="mt-6 space-y-3">
            @foreach ($steps as $step)
                <article class="flex flex-col gap-4 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center">

                    <div class="flex flex-1 items-start gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-sm font-bold text-slate-700">
                            {{ $step['number'] }}
                        </span>

                        <div>
                            <h3 class="font-semibold text-slate-900">
                                {{ $step['title'] }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $step['description'] }}
                            </p>

                            <p
                                class="mt-2 text-xs font-semibold {{ $step['ready'] ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $step['ready'] ? 'Configuración detectada' : 'Requiere revisión' }}
                            </p>
                        </div>
                    </div>

                    @if ($cycle->status === 'draft')
                        <a href="{{ route($step['route'], $step['params']) }}"
                            class="inline-flex justify-center rounded-xl border border-[#145c55] px-4 py-2.5 text-sm font-semibold text-[#145c55] transition hover:bg-slate-50">
                            {{ $step['ready'] ? 'Revisar' : 'Configurar' }}
                        </a>
                    @endif

                </article>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Reglas de evaluación
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                    Configura la escala de calificaciones,
                    la nota aprobatoria y los porcentajes
                    de los parciales de este ciclo.
                </p>
            </div>

            <a href="{{ route('institution.academic.grading.policy', ['cycle' => $cycle->id]) }}"
                class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
                Configurar evaluación
            </a>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">

        <h2 class="text-lg font-bold text-slate-900">
            Activación del ciclo
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            El sistema verificará la estructura académica,
            los periodos y las reglas de evaluación
            antes de permitir la activación.
        </p>

        <a href="{{ route('institution.academic.cycles.activation', ['cycle' => $cycle->id]) }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
            {{ $cycle->status === 'active'
    ? 'Consultar estado'
    : 'Revisar requisitos de activación' }}
        </a>

    </section>



</div>