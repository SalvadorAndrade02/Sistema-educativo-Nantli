<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-sky-700">
            Gestión académica
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Configuración de carreras
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Sigue los pasos para organizar tu carrera,
            su plan de estudios y sus asignaturas.
        </p>
    </header>

    <!-- Indicador de progreso -->
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
        <div class="rounded-xl border p-4
            {{ $step === 1
    ? 'border-sky-300 bg-sky-50'
    : 'border-emerald-200 bg-emerald-50' }}">

            <p class="text-xs font-semibold text-slate-500">
                PASO 1
            </p>

            <p class="mt-1 font-semibold">Carrera</p>

            <p class="mt-1 text-xs text-slate-500">
                {{ $selectedProgram ? 'Seleccionada' : 'Pendiente' }}
            </p>
        </div>

        <div class="rounded-xl border p-4
            {{ $step === 2
    ? 'border-sky-300 bg-sky-50'
    : 'border-slate-200 bg-white' }}">

            <p class="text-xs font-semibold text-slate-500">
                PASO 2
            </p>

            <p class="mt-1 font-semibold">Plan de estudios</p>

            <p class="mt-1 text-xs text-slate-500">
                {{ $selectedPlan ? 'Seleccionado' : 'Pendiente' }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold text-slate-500">
                PASO 3
            </p>

            <p class="mt-1 font-semibold">Semestres y materias</p>

            <p class="mt-1 text-xs text-slate-500">
                @if ($selectedPlan)
                    {{ $configuredSemesters }}
                    / {{ $selectedProgram->total_semesters }} semestres
                @else
                    Pendiente
                @endif
            </p>
        </div>


        <div class="rounded-xl border p-4
    {{ $step === 4
    ? 'border-sky-300 bg-sky-50'
    : 'border-slate-200 bg-white' }}">

            <p class="text-xs font-semibold text-slate-500">
                PASO 4
            </p>

            <p class="mt-1 font-semibold">
                Calendario escolar
            </p>

            <p class="mt-1 text-xs text-slate-500">
                @if ($selectedCycle)
                    {{ $gradingPeriods->count() }}
                    / {{ $maximumPeriods }} periodos
                @else
                    Pendiente
                @endif
            </p>
        </div>

        <div class="rounded-xl border p-4
            {{ $step === 5
    ? 'border-sky-300 bg-sky-50'
    : 'border-slate-200 bg-white' }}">

            <p class="text-xs font-semibold text-slate-500">
                PASO 5
            </p>

            <p class="mt-1 font-semibold">
                Grupos
            </p>

            <p class="mt-1 text-xs text-slate-500">
                @if ($setupGroups->isNotEmpty())
                    {{ $setupGroups->count() }}
                    registrados
                @else
                    Pendiente
                @endif
            </p>
        </div>


        <div class="rounded-xl border p-4
            {{ $step === 6
    ? 'border-sky-300 bg-sky-50'
    : 'border-slate-200 bg-white' }}">

            <p class="text-xs font-semibold text-slate-500">
                PASO 6
            </p>

            <p class="mt-1 font-semibold">
                Docentes
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Asignación de materias
            </p>
        </div>

    </div>

    @if ($step === 1)

        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <div>
                <h2 class="text-xl font-bold">
                    1. Selecciona una carrera
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Puedes continuar con una carrera existente
                    o registrar una nueva.
                </p>
            </div>

            <div>
                <label for="existing-program" class="mb-2 block text-sm font-semibold">
                    Carreras de tu institución
                </label>

                <select id="existing-program" wire:model.change.live="selectedProgramId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="">Selecciona una carrera</option>

                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}">
                            {{ $program->name }} · {{ $program->code }}
                        </option>
                    @endforeach
                </select>

                @error('selectedProgramId')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if ($selectedProgram)
                    <div class="mt-4 rounded-xl bg-sky-50 p-4">
                        <p class="font-semibold text-slate-900">
                            {{ $selectedProgram->name }}
                        </p>

                        <p class="mt-1 text-sm text-slate-600">
                            {{ $selectedProgram->total_semesters }}
                            semestres · {{ $selectedProgram->code }}
                        </p>
                    </div>
                @endif
            </div>

            <div class="flex justify-end">
                <button type="button" wire:click="continueToPlans" @disabled(!$selectedProgram || $selectedProgram->status !== 'active')
                    class="rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">

                    Continuar con esta carrera
                </button>
            </div>

            <div class="border-t border-slate-100 pt-7">
                <h3 class="text-lg font-bold">
                    ¿Tu carrera aún no existe?
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Regístrala aquí para continuar automáticamente.
                </p>
            </div>

            <form wire:submit="createProgram" class="space-y-5">

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="new-program-name" class="mb-2 block text-sm font-semibold">
                            Nombre de la carrera
                        </label>

                        <input id="new-program-name" wire:model="programName" type="text"
                            placeholder="Ingeniería en Informática"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('programName')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-program-code" class="mb-2 block text-sm font-semibold">
                            Clave de la carrera
                        </label>

                        <input id="new-program-code" wire:model="programCode" type="text" placeholder="IINF"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('programCode')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-program-semesters" class="mb-2 block text-sm font-semibold">
                            Duración
                        </label>

                        <select id="new-program-semesters" wire:model="programSemesters"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}">
                                    {{ $i }}
                                    {{ $i === 1 ? 'semestre' : 'semestres' }}
                                </option>
                            @endfor
                        </select>

                        @error('programSemesters')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="new-program-description" class="mb-2 block text-sm font-semibold">
                        Descripción (opcional)
                    </label>

                    <textarea id="new-program-description" wire:model="programDescription" rows="2"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" wire:target="createProgram"
                        class="rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white disabled:opacity-50">

                        Crear carrera y continuar
                    </button>
                </div>
            </form>
        </section>

    @elseif ($step === 2 && $selectedProgram)

        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <button type="button" wire:click="backToPrograms" class="text-sm font-semibold text-sky-700 hover:underline">
                Volver a carreras
            </button>

            <div>
                <h2 class="text-xl font-bold">
                    2. Configura el plan de estudios
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $selectedProgram->name }}
                    · {{ $selectedProgram->total_semesters }} semestres
                </p>
            </div>

            <div>
                <label for="existing-plan" class="mb-2 block text-sm font-semibold">
                    Planes existentes
                </label>

                <select id="existing-plan" wire:model.change.live="selectedPlanId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="">Selecciona un plan</option>

                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}">
                            {{ $plan->name }}
                            · Versión {{ $plan->version }}
                            · {{ $plan->status === 'draft' ? 'Borrador' : 'Publicado' }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($selectedPlan)

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-bold">
                            {{ $selectedPlan->name }}
                        </h3>

                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold">
                            {{ $selectedPlan->status === 'draft'
                    ? 'En preparación'
                    : 'Publicado' }}
                        </span>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-lg bg-white p-4">
                            <p class="text-xs text-slate-500">
                                Semestres con materias
                            </p>

                            <p class="mt-2 text-2xl font-bold">
                                {{ $configuredSemesters }}
                                / {{ $selectedProgram->total_semesters }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-white p-4">
                            <p class="text-xs text-slate-500">
                                Materias del plan
                            </p>

                            <p class="mt-2 text-2xl font-bold">
                                {{ $selectedPlan->planSubjects()->count() }}
                            </p>
                        </div>
                    </div>

                    <button type="button" wire:click="continueToSemesters"
                        class="mt-5 rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">

                        Continuar a semestres y materias
                    </button>
                </div>
            @endif

            <div class="border-t border-slate-100 pt-6">

                <h3 class="text-lg font-bold">
                    Crear una nueva versión del plan
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Si todavía no existe un plan para esta carrera,
                    puedes crearlo aquí.
                </p>
            </div>

            <form wire:submit="createPlan" class="space-y-5">

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="new-plan-name" class="mb-2 block text-sm font-semibold">
                            Nombre del plan
                        </label>

                        <input id="new-plan-name" wire:model="planName" type="text" placeholder="Plan de estudios 2027"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('planName')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-plan-code" class="mb-2 block text-sm font-semibold">
                            Clave del plan
                        </label>

                        <input id="new-plan-code" wire:model="planCode" type="text" placeholder="IINF-2027"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('planCode')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="new-plan-description" class="mb-2 block text-sm font-semibold">
                        Descripción (opcional)
                    </label>

                    <textarea id="new-plan-description" wire:model="planDescription" rows="2"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" wire:target="createPlan"
                        class="rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white disabled:opacity-50">

                        Crear plan de estudios
                    </button>
                </div>
            </form>
        </section>


    @elseif ($step === 3 && $selectedProgram && $selectedPlan)

        <section class="space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <button type="button" wire:click="backToPlans" class="text-sm font-semibold text-sky-700 hover:underline">

                Volver al plan de estudios
            </button>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-sky-700">
                    Paso 3 · Configuración de materias
                </p>

                <h2 class="mt-2 text-2xl font-bold">
                    {{ $selectedProgram->name }}
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $selectedPlan->name }}
                    · Versión {{ $selectedPlan->version }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold">
                            Progreso del plan
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $configuredSemesters }}
                            de
                            {{ $selectedProgram->total_semesters }}
                            semestres configurados
                        </p>
                    </div>

                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold">
                        {{ $selectedPlan->status === 'draft'
            ? 'En preparación'
            : 'Publicado' }}
                    </span>
                </div>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full bg-sky-700" style="width: {{ $selectedProgram->total_semesters > 0
            ? ($configuredSemesters / $selectedProgram->total_semesters) * 100
            : 0 }}%">
                    </div>
                </div>

                @if ($missingSemesters->isNotEmpty())
                    <p class="mt-3 text-xs text-amber-700">
                        Pendientes:
                        semestres {{ $missingSemesters->implode(', ') }}.
                    </p>
                @else
                    <p class="mt-3 text-xs text-emerald-700">
                        Todos los semestres tienen materias.
                    </p>
                @endif
            </div>

            <div>
                <h3 class="mb-3 text-lg font-bold">
                    Selecciona un semestre
                </h3>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @for ($i = 1; $i <= $selectedProgram->total_semesters; $i++)

                            <button type="button" wire:key="semester-button-{{ $i }}" wire:click="selectSemester({{ $i }})" class="rounded-xl border p-4 text-left transition
                                                                                                                                                                                                                                                                                                {{ $selectedSemester === $i
                        ? 'border-sky-500 bg-sky-50'
                        : 'border-slate-200 hover:bg-slate-50' }}">

                                <p class="text-sm font-bold">
                                    Semestre {{ $i }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $missingSemesters->contains($i)
                        ? 'Sin materias'
                        : 'Con materias' }}
                                </p>
                            </button>

                    @endfor
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">

                <h3 class="text-xl font-bold">
                    Semestre {{ $selectedSemester }}
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Materias asignadas a este semestre.
                </p>

                <div class="mt-5 divide-y divide-slate-100">
                    @forelse ($semesterSubjects as $item)

                        <div wire:key="semester-item-{{ $item->id }}"
                            class="flex flex-wrap items-center justify-between gap-3 py-4">

                            <div>
                                <p class="font-semibold">
                                    {{ $item->subject->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $item->subject->code }}
                                </p>
                            </div>

                            @if ($selectedPlan->status === 'draft')
                                <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming" x-on:click="
                                                                                                if (!confirming) {
                                                                                                    confirming = true;

                                                                                                    window.NantliAlerts.confirm({
                                                                                                        title: 'Retirar materia',
                                                                                                        message: '¿Deseas retirar esta materia del semestre? Esta acción modificará la estructura del plan.',
                                                                                                        confirmText: 'Sí, retirar',
                                                                                                        danger: true
                                                                                                    }).then((result) => {
                                                                                                        if (result.isConfirmed) {
                                                                                                            return $wire.removeSemesterSubject({{ $item->id }});
                                                                                                        }
                                                                                                    }).finally(() => {
                                                                                                        confirming = false;
                                                                                                    });
                                                                                                    }" wire:loading.attr="disabled"
                                    wire:target="removeSemesterSubject({{ $item->id }})"
                                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50 disabled:opacity-50">
                                    Quitar
                                </button>
                            @endif
                        </div>

                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm font-semibold">
                                Este semestre todavía no tiene materias.
                            </p>

                            <p class="mt-2 text-xs text-slate-500">
                                Crea una materia o agrega una existente.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($selectedPlan->status === 'draft')

                <div class="grid gap-5 lg:grid-cols-2">

                    <form wire:submit="createSubjectInSemester" class="space-y-4 rounded-xl border border-slate-200 p-5">

                        <h3 class="text-lg font-bold">
                            Crear materia
                        </h3>

                        <p class="text-sm text-slate-500">
                            Se agregará automáticamente al semestre
                            {{ $selectedSemester }}.
                        </p>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Nombre
                            </label>

                            <input type="text" wire:model="subjectName" placeholder="Programación I"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            @error('subjectName')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Clave
                            </label>

                            <input type="text" wire:model="subjectCode" placeholder="PROG-101"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            @error('subjectCode')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Descripción (opcional)
                            </label>

                            <textarea wire:model="subjectDescription" rows="2"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="createSubjectInSemester"
                            class="w-full rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white disabled:opacity-50">

                            Crear y agregar materia
                        </button>
                    </form>

                    <form wire:submit="addExistingSubject" class="space-y-4 rounded-xl border border-slate-200 p-5">

                        <h3 class="text-lg font-bold">
                            Agregar materia existente
                        </h3>

                        <p class="text-sm text-slate-500">
                            Reutiliza una asignatura registrada
                            previamente en la institución.
                        </p>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Materia disponible
                            </label>

                            <select wire:model="existingSubjectId"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                                <option value="">
                                    Selecciona una materia
                                </option>

                                @foreach ($existingSubjects as $subject)
                                    <option value="{{ $subject->id }}">
                                        {{ $subject->code }}
                                        · {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('existingSubjectId')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" wire:loading.attr="disabled" wire:target="addExistingSubject"
                            @disabled($existingSubjects->isEmpty())
                            class="w-full rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-50 disabled:opacity-50">

                            Agregar al semestre
                        </button>

                        <p class="text-xs text-slate-500">
                            No se duplicará la materia en el catálogo.
                        </p>
                    </form>

                </div>
            @endif

            @error('selectedPlanId')
                <p class="text-sm font-semibold text-red-600">
                    {{ $message }}
                </p>
            @enderror

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

                <p class="text-sm text-slate-500">
                    Los cambios se guardan al agregar cada materia.
                </p>

                <div class="flex flex-wrap gap-3">
                    @if ($selectedSemester < $selectedProgram->total_semesters)
                        <button type="button" wire:click="nextSemester"
                            class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white">

                            Siguiente semestre
                        </button>
                    @endif
                    @if (
                            $selectedPlan->status === 'draft' &&
                            $missingSemesters->isEmpty()
                        )
                        <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming" x-on:click="
                                                    if (!confirming) {
                                                        confirming = true;

                                                        window.NantliAlerts.confirm({
                                                            title: 'Publicar plan de estudios',
                                                            message: '¿Confirmas que todos los semestres y materias están correctamente configurados? Después de publicar el plan no podrás modificar sus materias.',
                                                            confirmText: 'Sí, publicar',
                                                            danger: false
                                                        }).then((result) => {
                                                            if (result.isConfirmed) {
                                                                return $wire.publishSelectedPlan();
                                                            }
                                                        }).finally(() => {
                                                            confirming = false;
                                                        });
                                                    }" wire:loading.attr="disabled" wire:target="publishSelectedPlan"
                            class="rounded-xl bg-emerald-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 disabled:opacity-50">
                            Publicar plan
                        </button>
                    @endif

                    @if ($selectedPlan->status === 'published')
                        <button type="button" wire:click="continueToCycle" wire:loading.attr="disabled"
                            wire:target="continueToCycle"
                            class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-50">

                            Continuar a calendario escolar
                        </button>
                    @endif

                </div>
            </div>
        </section>

    @elseif ($step === 4 && $selectedProgram && $selectedPlan)

        <section class="space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <button type="button" wire:click="backToSemesters" class="text-sm font-semibold text-sky-700 hover:underline">
                Volver a semestres
            </button>

            <header>
                <p class="text-xs font-bold uppercase tracking-wider text-sky-700">
                    Paso 4 · Calendario escolar
                </p>

                <h2 class="mt-2 text-2xl font-bold">
                    Configurar ciclo escolar
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Selecciona un ciclo universitario existente
                    o crea uno nuevo para configurar sus periodos.
                </p>
            </header>

            <div>
                <label for="setup-cycle" class="mb-2 block text-sm font-semibold">
                    Ciclos escolares existentes
                </label>

                <select id="setup-cycle" wire:model.change.live="selectedCycleId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="">Selecciona un ciclo</option>

                    @foreach ($cycles as $cycle)
                            <option value="{{ $cycle->id }}">
                                {{ $cycle->name }} · {{ $cycle->code }}
                                · {{ $cycle->status === 'draft'
                        ? 'Borrador'
                        : 'No editable' }}
                            </option>
                    @endforeach
                </select>
            </div>

            @if (!$selectedCycle)

                <form wire:submit="createCycle" class="space-y-5 rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div>
                        <h3 class="text-lg font-bold">
                            Crear ciclo escolar
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Usaremos la plantilla universitaria predeterminada.
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="cycle-name" class="mb-2 block text-sm font-semibold">
                                Nombre
                            </label>

                            <input id="cycle-name" wire:model="cycleName" type="text" placeholder="Agosto–Diciembre 2027"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            @error('cycleName')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cycle-code" class="mb-2 block text-sm font-semibold">
                                Código
                            </label>

                            <input id="cycle-code" wire:model="cycleCode" type="text" placeholder="UNI-2027-B"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            @error('cycleCode')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cycle-start" class="mb-2 block text-sm font-semibold">
                                Inicio del ciclo
                            </label>

                            <input id="cycle-start" wire:model="cycleStartsAt" type="date"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            @error('cycleStartsAt')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cycle-end" class="mb-2 block text-sm font-semibold">
                                Fin del ciclo
                            </label>

                            <input id="cycle-end" wire:model="cycleEndsAt" type="date"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            @error('cycleEndsAt')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" wire:loading.attr="disabled" wire:target="createCycle"
                            class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">
                            Crear ciclo y continuar
                        </button>
                    </div>
                </form>

            @else

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-bold">
                                {{ $selectedCycle->name }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $selectedCycle->code }}
                                · {{ $selectedCycle->starts_at->format('d/m/Y') }}
                                al
                                {{ $selectedCycle->ends_at->format('d/m/Y') }}
                            </p>
                        </div>

                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold">
                            {{ $selectedCycle->status === 'draft'
                    ? 'Borrador'
                    : 'No editable' }}
                        </span>
                    </div>

                    <div class="mt-5">
                        <p class="text-sm font-semibold">
                            {{ $gradingPeriods->count() }}
                            de {{ $maximumPeriods }} periodos configurados
                        </p>

                        @if ($missingPeriodPositions->isNotEmpty())
                            <p class="mt-2 text-sm text-amber-700">
                                Faltan los periodos:
                                {{ $missingPeriodPositions->implode(', ') }}.
                            </p>
                        @else
                            <p class="mt-2 text-sm text-emerald-700">
                                Los periodos requeridos están registrados.
                            </p>
                        @endif
                    </div>
                </div>


                @if ($selectedCycle->status === 'draft')
                    <form wire:submit="updatePeriodsCount" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                            <div class="flex-1 space-y-3">
                                <div>
                                    <h3 class="text-base font-bold text-[#15213d]">
                                        Cantidad de periodos de evaluación
                                    </h3>

                                    <p class="mt-1 text-sm leading-6 text-slate-500">
                                        Define cuántos parciales tendrá este ciclo escolar.
                                        Puedes modificar la cantidad durante su preparación,
                                        sin perder los periodos registrados.
                                    </p>
                                </div>

                                <div class="max-w-xs">
                                    <label for="setup-periods-count" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Número de periodos
                                    </label>

                                    <select id="setup-periods-count" wire:model="newPeriodsCount"
                                        class="w-full rounded-xl border border-slate-300
                                                                                                                   bg-white px-4 py-3 text-sm
                                                                                                                   focus:border-[#15213d]
                                                                                                                   focus:outline-none focus:ring-2
                                                                                                                   focus:ring-[#15213d]/10">
                                        <option value="">
                                            Selecciona una cantidad
                                        </option>

                                        @for ($number = 1; $number <= 6; $number++)
                                            <option value="{{ $number }}" @disabled(
                                                $number < $gradingPeriods->count() ||
                                                $number < (int) ($gradingPeriods->max('position') ?? 0)
                                            )>
                                                {{ $number }}
                                                {{ $number === 1 ? 'periodo' : 'periodos' }}
                                            </option>
                                        @endfor
                                    </select>

                                    @error('newPeriodsCount')
                                        <p class="mt-2 text-sm font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="shrink-0">
                                <button type="submit" wire:loading.attr="disabled" wire:target="updatePeriodsCount" class="w-full rounded-xl bg-[#15213d] px-5 py-3
                                                                                                               text-sm font-semibold text-white
                                                                                                               transition hover:bg-[#24375e]
                                                                                                               disabled:cursor-not-allowed disabled:opacity-50
                                                                                                               sm:w-auto">
                                    Guardar cantidad
                                </button>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-slate-50 px-4 py-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-medium text-slate-600">
                                    Configuración actual del ciclo
                                </p>

                                <span class="text-sm font-bold text-[#15213d]">
                                    {{ $gradingPeriods->count() }}
                                    de
                                    {{ $maximumPeriods }}
                                    periodos
                                </span>
                            </div>

                            <div class="mt-3 flex gap-1.5">
                                @for ($number = 1; $number <= $maximumPeriods; $number++)
                                    <div class="h-2 flex-1 rounded-full
                                                                                                                                            {{ $gradingPeriods->contains('position', $number)
                                    ? 'bg-[#15213d]'
                                    : 'bg-slate-200' }}"></div>
                                @endfor
                            </div>

                            <p class="mt-2 text-xs text-slate-500">
                                Los cambios se aplican únicamente al ciclo seleccionado.
                            </p>
                        </div>
                    </form>
                @endif


                <div class="space-y-3">
                    <h3 class="text-lg font-bold">
                        Periodos de evaluación
                    </h3>

                    @forelse ($gradingPeriods as $period)
                        <div wire:key="setup-period-{{ $period->id }}" class="rounded-xl border border-slate-200 p-4">

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="font-semibold">
                                    {{ $period->position }}.
                                    {{ $period->name }}
                                </p>

                                <span class="text-xs text-slate-500">
                                    {{ $period->status }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm text-slate-500">
                                Periodo:
                                {{ $period->starts_at->format('d/m/Y') }}
                                al
                                {{ $period->ends_at->format('d/m/Y') }}
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Captura:
                                {{ $period->capture_starts_at->format('d/m/Y') }}
                                al
                                {{ $period->capture_ends_at->format('d/m/Y') }}
                            </p>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                            Este ciclo todavía no tiene periodos registrados.
                        </div>
                    @endforelse
                </div>

                @if (
                        $selectedCycle->status === 'draft' &&
                        $gradingPeriods->count() < $maximumPeriods
                    )

                    <form wire:submit="addGradingPeriod" class="space-y-5 rounded-xl border border-slate-200 p-5">

                        <h3 class="text-lg font-bold">
                            Agregar periodo
                        </h3>

                        <div class="grid gap-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Nombre del periodo
                                </label>

                                <input type="text" wire:model="periodName" placeholder="Primer parcial"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('periodName')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Número de periodo
                                </label>

                                <select wire:model="periodPosition"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                                    <option value="">Selecciona</option>

                                    @foreach ($missingPeriodPositions as $number)
                                        <option value="{{ $number }}">
                                            Periodo {{ $number }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('periodPosition')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Inicio del periodo
                                </label>

                                <input type="date" wire:model="periodStartsAt" min="{{ $selectedCycle->starts_at->toDateString() }}"
                                    max="{{ $selectedCycle->ends_at->toDateString() }}"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('periodStartsAt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Fin del periodo
                                </label>

                                <input type="date" wire:model="periodEndsAt" min="{{ $selectedCycle->starts_at->toDateString() }}"
                                    max="{{ $selectedCycle->ends_at->toDateString() }}"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('periodEndsAt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Inicio de captura
                                </label>

                                <input type="date" wire:model="periodCaptureStartsAt"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('periodCaptureStartsAt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Fin de captura
                                </label>

                                <input type="date" wire:model="periodCaptureEndsAt"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('periodCaptureEndsAt')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" wire:loading.attr="disabled" wire:target="addGradingPeriod"
                                class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">
                                Guardar periodo
                            </button>
                        </div>
                    </form>
                @endif

                @if (
                        $selectedCycle->status === 'draft' &&
                        $maximumPeriods >= 1 &&
                        $missingPeriodPositions->isEmpty()
                    )
                    <div
                        class="mt-6 flex flex-wrap items-center
                                                                                                                                                                                                        justify-between gap-4
                                                                                                                                                                                                        border-t border-slate-100 pt-6">

                        <div>
                            <p class="text-sm font-semibold text-emerald-700">
                                Calendario escolar configurado
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Todos los periodos están registrados.
                                Continúa con la creación de grupos.
                            </p>
                        </div>

                        <button type="button" wire:click="continueToGroups" wire:loading.attr="disabled"
                            wire:target="continueToGroups"
                            class="rounded-xl bg-[#15213d]
                                                                                                                                                                                                           px-6 py-3 text-sm font-semibold
                                                                                                                                                                                                           text-white transition
                                                                                                                                                                                                           hover:bg-[#24365e]
                                                                                                                                                                                                           disabled:opacity-50">

                            <span wire:loading.remove wire:target="continueToGroups">
                                Continuar a grupos →
                            </span>

                            <span wire:loading wire:target="continueToGroups">
                                Cargando...
                            </span>
                        </button>
                    </div>
                @endif
            @endif
        </section>

    @elseif ($step === 5 && $selectedProgram && $selectedPlan && $selectedCycle)

        <section class="space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <button type="button" wire:click="backToCycle" class="text-sm font-semibold text-sky-700 hover:underline">

                Volver al calendario
            </button>

            <header>
                <p class="text-xs font-bold uppercase tracking-wider text-sky-700">
                    Paso 5 · Organización de grupos
                </p>

                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    Configurar grupos
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Los grupos quedarán vinculados automáticamente
                    al plan de estudios seleccionado.
                </p>
            </header>

            <div class="grid gap-3 sm:grid-cols-3">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Carrera</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedProgram->name }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Plan publicado</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedPlan->code }}
                        · v{{ $selectedPlan->version }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Ciclo escolar</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedCycle->code }}
                    </p>
                </div>
            </div>

            <form wire:submit="createGroup" class="space-y-5 rounded-xl border border-slate-200 p-5">

                <div>
                    <h3 class="text-lg font-bold">
                        Registrar un grupo
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Selecciona el semestre, la clave y el turno.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-3">

                    <div>
                        <label for="setup-group-semester" class="mb-2 block text-sm font-semibold">
                            Semestre
                        </label>

                        <select id="setup-group-semester" wire:model="groupSemester"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            <option value="">Selecciona un semestre</option>

                            @for (
                                    $i = 1;
                                    $i <= $selectedProgram->total_semesters;
                                    $i++
                                )
                                <option value="{{ $i }}">
                                    {{ $i }}.º semestre
                                </option>
                            @endfor
                        </select>

                        @error('groupSemester')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="setup-group-code" class="mb-2 block text-sm font-semibold">
                            Clave del grupo
                        </label>

                        <input id="setup-group-code" type="text" wire:model="groupCode" maxlength="20" placeholder="A"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('groupCode')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="setup-group-shift" class="mb-2 block text-sm font-semibold">
                            Turno
                        </label>

                        <select id="setup-group-shift" wire:model="groupShift"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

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

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">

                    <p class="text-sm text-slate-500">
                        El plan se asignará automáticamente.
                    </p>

                    <button type="submit" wire:loading.attr="disabled" wire:target="createGroup"
                        class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-50">

                        <span wire:loading.remove wire:target="createGroup">
                            Crear grupo
                        </span>

                        <span wire:loading wire:target="createGroup">
                            Guardando...
                        </span>
                    </button>
                </div>

            </form>

            <div class="space-y-4">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold">
                            Grupos registrados
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Grupos de esta carrera y ciclo escolar.
                        </p>
                    </div>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $setupGroups->count() }} grupos
                    </span>
                </div>

                @forelse ($setupGroups as $group)

                        <article wire:key="setup-group-{{ $group->id }}"
                            class="flex flex-wrap items-start justify-between gap-4 rounded-xl border border-slate-200 p-5">

                            <div>
                                <p class="text-lg font-bold">
                                    {{ $group->semester }}-{{ $group->code }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ match ($group->shift) {
                        'morning' => 'Matutino',
                        'afternoon' => 'Vespertino',
                        'mixed' => 'Mixto',
                        default => 'Sin definir',
                    } }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    Plan:
                                    {{ $group->studyPlan?->name ?? 'Sin asignar' }}
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                                                                                                                                                                                                    {{ $group->study_plan_id
                        ? 'bg-emerald-50 text-emerald-700'
                        : 'bg-amber-50 text-amber-700' }}">

                                {{ $group->study_plan_id
                        ? 'Plan asignado'
                        : 'Pendiente' }}
                            </span>

                        </article>

                @empty

                    <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">

                        <p class="font-semibold">
                            Todavía no hay grupos registrados
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Utiliza el formulario para crear el primero.
                        </p>
                    </div>

                @endforelse

            </div>


            @if ($setupGroups->isNotEmpty())
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

                    <div>
                        <p class="font-semibold text-slate-900">
                            Grupos registrados correctamente
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Ahora puedes asignar profesores a sus materias.
                        </p>
                    </div>

                    <button type="button" wire:click="continueToTeacherAssignments" wire:loading.attr="disabled"
                        wire:target="continueToTeacherAssignments"
                        class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">

                        Continuar a docentes
                    </button>
                </div>
            @endif

            @error('assignmentGroupId')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror


        </section>

    @elseif (
            $step === 6 &&
            $selectedProgram &&
            $selectedPlan &&
            $selectedCycle
        )

        <section class="space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <button type="button" wire:click="backToGroups" class="text-sm font-semibold text-sky-700 hover:underline">
                Volver a grupos
            </button>

            <header>
                <p class="text-xs font-bold uppercase tracking-wider text-sky-700">
                    Paso 6 · Asignaciones docentes
                </p>

                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    Asignar docentes a materias
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Selecciona un grupo y asigna un docente registrado
                    a cada materia del semestre.
                </p>
            </header>

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Carrera</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedProgram->name }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Plan de estudios</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedPlan->code }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Ciclo escolar</p>
                    <p class="mt-2 text-sm font-semibold">
                        {{ $selectedCycle->code }}
                    </p>
                </div>
            </div>

            <div>
                <label for="assignment-group" class="mb-2 block text-sm font-semibold">
                    Selecciona el grupo
                </label>

                <select id="assignment-group" wire:model.change.live="assignmentGroupId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="">Selecciona un grupo</option>

                    @foreach ($assignmentGroups as $group)
                                <option value="{{ $group->id }}">
                                    {{ $group->semester }}-{{ $group->code }}
                                    · {{ match ($group->shift) {
                            'morning' => 'Matutino',
                            'afternoon' => 'Vespertino',
                            'mixed' => 'Mixto',
                            default => 'Sin turno',
                        } }}
                                </option>
                    @endforeach
                </select>
            </div>

            @if ($selectedAssignmentGroup)

                <div class="space-y-4">

                    <h3 class="text-lg font-bold">
                        Materias del grupo
                        {{ $selectedAssignmentGroup->semester }}-{{ $selectedAssignmentGroup->code }}
                    </h3>

                    @forelse ($assignmentSubjects as $item)
                        @php
                            $currentAssignment = $item->currentTeacherAssignment;
                        @endphp

                        <article wire:key="assignment-subject-{{ $item->id }}" class="rounded-xl border border-slate-200 p-5">

                            <div class="flex flex-wrap items-start justify-between gap-4">

                                <div>
                                    <h4 class="font-semibold text-slate-900">
                                        {{ $item->subject->name }}
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $item->subject->code }}
                                    </p>

                                    @if ($currentAssignment)
                                        <p class="mt-3 text-sm text-emerald-700">
                                            Docente:
                                            {{ $currentAssignment->teacher->user->name }}
                                        </p>
                                    @else
                                        <p class="mt-3 text-sm text-amber-700">
                                            Sin docente asignado
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-2">

                                    <button type="button" wire:click="selectAssignmentSubject({{ $item->subject_id }})"
                                        class="rounded-xl bg-[#15213d] px-4 py-2 text-sm font-semibold text-white">

                                        {{ $currentAssignment
                            ? 'Cambiar docente'
                            : 'Asignar docente' }}
                                    </button>
                                    @if ($currentAssignment)
                                        <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming" x-on:click="
                                                            if (!confirming) {
                                                                confirming = true;

                                                                window.NantliAlerts.confirm({
                                                                    title: 'Retirar asignación docente',
                                                                    message: '¿Deseas retirar al docente de esta materia? El docente permanecerá registrado en la institución.',
                                                                    confirmText: 'Sí, retirar',
                                                                    danger: true
                                                                }).then((result) => {
                                                                    if (result.isConfirmed) {
                                                                        return $wire.removeTeacherAssignment({{ $currentAssignment->id }});
                                                                    }
                                                                }).finally(() => {
                                                                    confirming = false;
                                                                });
                                                            }" wire:loading.attr="disabled"
                                            wire:target="removeTeacherAssignment({{ $currentAssignment->id }})"
                                            class="rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50 disabled:opacity-50">
                                            Retirar
                                        </button>
                                    @endif
                                </div>
                            </div>

                            @if (
                                    $assignmentSubjectId === (string) $item->subject_id
                                )

                                <div class="mt-5 space-y-4 border-t border-slate-100 pt-5">

                                    <label for="teacher-search-{{ $item->id }}" class="block text-sm font-semibold">
                                        Buscar docente
                                    </label>

                                    <input id="teacher-search-{{ $item->id }}" type="search"
                                        wire:model.live.debounce.350ms="teacherSearch" placeholder="Escribe nombre, correo o clave..."
                                        autocomplete="off" class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                    @if (mb_strlen(trim($teacherSearch)) >= 2)
                                        <div class="space-y-2">

                                            @forelse ($teacherResults as $teacher)
                                                <button type="button" wire:key="teacher-result-{{ $teacher->id }}"
                                                    wire:click="selectTeacher({{ $teacher->id }})"
                                                    class="flex w-full flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4 text-left transition hover:bg-slate-50">

                                                    <span>
                                                        <span class="block text-sm font-semibold">
                                                            {{ $teacher->user->name }}
                                                        </span>

                                                        <span class="mt-1 block text-xs text-slate-500">
                                                            {{ $teacher->employee_code }}
                                                            · {{ $teacher->user->email }}
                                                        </span>
                                                    </span>

                                                    <span class="text-xs font-semibold text-sky-700">
                                                        Seleccionar
                                                    </span>
                                                </button>

                                            @empty
                                                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                                                    No encontramos docentes con ese criterio.
                                                </p>
                                            @endforelse
                                        </div>
                                    @endif

                                    @if ($selectedAssignmentTeacher)
                                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                                            <p class="text-xs font-semibold text-emerald-700">
                                                Docente seleccionado
                                            </p>

                                            <p class="mt-1 font-semibold text-slate-900">
                                                {{ $selectedAssignmentTeacher->user->name }}
                                            </p>
                                        </div>
                                    @endif

                                    @error('selectedTeacherId')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror

                                    <button type="button" wire:click="saveTeacherAssignment" wire:loading.attr="disabled"
                                        wire:target="saveTeacherAssignment" @disabled(!$selectedAssignmentTeacher)
                                        class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white disabled:opacity-40">

                                        Guardar asignación
                                    </button>
                                </div>

                            @endif

                        </article>

                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                            <p class="font-semibold">
                                Este grupo no tiene materias disponibles.
                            </p>
                        </div>
                    @endforelse

                </div>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="font-semibold">
                        Selecciona un grupo para continuar
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Aquí aparecerán sus materias y los docentes asignados.
                    </p>
                </div>
            @endif

        </section>

    @endif
</div>