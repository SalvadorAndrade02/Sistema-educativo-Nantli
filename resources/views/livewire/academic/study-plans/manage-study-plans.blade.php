<div class="space-y-8">

    <header>
        <a href="{{ route('institution.academic.programs.index') }}"
            class="text-sm font-semibold text-[#145c55] hover:underline">
            Volver al panel
        </a>

        <h1 class="mt-4 text-3xl font-bold tracking-tight">
            Planes de estudio
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Organiza las asignaturas de cada programa académico por semestre.
        </p>
    </header>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="text-xl font-bold">Crear plan de estudios</h2>

        <p class="mt-2 text-sm text-slate-500">
            Cada versión conservará su propia estructura académica.
        </p>

        <form wire:submit="savePlan" class="mt-6 space-y-5">

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="plan-program" class="mb-2 block text-sm font-semibold">
                        {{ $educationLevel === 'high_school' ? 'Programa de bachillerato' : 'Carrera' }}
                    </label>

                    <select id="plan-program" wire:model="programId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">{{ $educationLevel === 'high_school' ? 'Selecciona un programa' : 'Selecciona una carrera' }}</option>

                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}">
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('programId')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="plan-name" class="mb-2 block text-sm font-semibold">
                        Nombre del plan
                    </label>

                    <input id="plan-name" wire:model="name" type="text" placeholder="Plan de estudios 2027"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="plan-code" class="mb-2 block text-sm font-semibold">
                        Clave
                    </label>

                    <input id="plan-code" wire:model="code" type="text" placeholder="ISC-2027"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="plan-version" class="mb-2 block text-sm font-semibold">
                        Versión
                    </label>

                    <input id="plan-version" wire:model="version" type="number" min="1" max="9999"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('version')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="plan-description" class="mb-2 block text-sm font-semibold">
                    Descripción (opcional)
                </label>

                <textarea id="plan-description" wire:model="description" rows="2"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" wire:loading.attr="disabled" wire:target="savePlan"
                    class="cursor-pointer rounded-xl bg-[#145c55] px-6 py-3 font-semibold text-white disabled:opacity-50">
                    <span wire:loading.remove wire:target="savePlan">
                        Crear plan
                    </span>
                    <span wire:loading wire:target="savePlan">
                        Guardando...
                    </span>
                </button>
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <h2 class="text-xl font-bold">Configurar asignaturas</h2>

        <p class="mt-2 text-sm text-slate-500">
            Selecciona un plan y agrega sus materias por semestre.
        </p>

        <div class="mt-6">
            <label for="selected-plan" class="mb-2 block text-sm font-semibold">
                Plan de estudios
            </label>

            <select id="selected-plan" wire:model.live.change="selectedPlanId"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                <option value="">Selecciona un plan</option>

                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}">
                        {{ $plan->studyProgram->name }}
                        · {{ $plan->name }}
                        (v{{ $plan->version }})
                    </option>
                @endforeach
            </select>
        </div>

        @if ($selectedPlan)

            <div class="mt-6 rounded-xl bg-slate-50 p-4">
                <p class="font-semibold">
                    {{ $selectedPlan->name }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $selectedPlan->studyProgram->name }}
                    · {{ $selectedPlan->studyProgram->total_semesters }} semestres
                    · Estado: {{ $selectedPlan->status === 'draft' ? 'Borrador' : 'Publicado' }}
                </p>
            </div>

            @if ($selectedPlan->status === 'draft')

                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <h3 class="text-base font-bold text-slate-900">
                        Materias autorizadas para el programa
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        El plan solo podrá utilizar materias vinculadas
                        con {{ $selectedPlan->studyProgram->name }}.
                    </p>

                    <div class="mt-4 flex flex-col gap-3 sm:flex-row">

                        <div class="min-w-0 flex-1">
                            <label for="catalog-subject" class="mb-2 block text-sm font-semibold">
                                Vincular materia del catálogo
                            </label>

                            <select id="catalog-subject" wire:model="catalogSubjectId"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                                <option value="">
                                    Selecciona una materia
                                </option>

                                @foreach ($unlinkedSubjects as $subject)
                                    <option value="{{ $subject->id }}">
                                        {{ $subject->code }}
                                        · {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('catalogSubjectId')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex items-end">
                            <button type="button" wire:click="linkSubjectToProgram" wire:loading.attr="disabled"
                                wire:target="linkSubjectToProgram"
                                class="w-full rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-100 disabled:opacity-50 sm:w-auto">

                                Vincular al programa
                            </button>
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Vincular una materia no la agrega automáticamente
                        a ningún semestre del plan.
                    </p>

                </div>

                <form wire:submit="addSubject" class="mt-6 grid gap-4 md:grid-cols-3 md:items-end">

                    <div>
                        <label for="plan-subject" class="mb-2 block text-sm font-semibold">
                            Asignatura
                        </label>

                        <select id="plan-subject" wire:key="plan-subject-select-{{ $selectedPlan->id }}" wire:model="subjectId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                            <option value="">
                                Selecciona una materia del programa
                            </option>

                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}">
                                    {{ $subject->code }} · {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>


                        @error('subjectId')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="plan-semester" class="mb-2 block text-sm font-semibold">
                            Semestre
                        </label>

                        <select id="plan-semester" wire:model="semester"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Selecciona el semestre</option>

                            @for ($i = 1; $i <= $selectedPlan->studyProgram->total_semesters; $i++)
                                <option value="{{ $i }}">
                                    {{ $i }}.º semestre
                                </option>
                            @endfor
                        </select>

                        @error('semester')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled" wire:target="addSubject"
                        class="cursor-pointer rounded-xl bg-[#145c55] px-5 py-3 font-semibold text-white disabled:opacity-50">
                        Agregar materia
                    </button>
                </form>
            @endif


            @php
                $totalSemesters = (int) $selectedPlan
                    ->studyProgram
                    ->total_semesters;

                $configured = $selectedPlan
                    ->planSubjects
                    ->pluck('semester')
                    ->unique()
                    ->count();

                $missingSemesters = collect(range(1, $totalSemesters))
                    ->diff(
                        $selectedPlan->planSubjects
                            ->pluck('semester')
                            ->all()
                    )->values();

                $isComplete = $missingSemesters->isEmpty();
            @endphp

            <div class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Revisión del plan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Comprueba la cobertura de semestres antes de publicar.
                        </p>
                    </div>

                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $configured }} de {{ $totalSemesters }} semestres
                    </span>
                </div>

                <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full bg-[#145c55] transition-all"
                        style="width: {{ $totalSemesters > 0 ? ($configured / $totalSemesters) * 100 : 0 }}%">
                    </div>
                </div>

                @if (!$isComplete)
                    <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-900">
                            El plan todavía no está completo
                        </p>

                        <p class="mt-2 text-sm text-amber-800">
                            Faltan asignaturas en los semestres:
                            {{ $missingSemesters->implode(', ') }}.
                        </p>
                    </div>
                @else
                    <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="text-sm font-semibold text-emerald-800">
                            Todos los semestres tienen asignaturas registradas.
                        </p>
                    </div>
                @endif

                @error('selectedPlanId')
                    <p class="mt-4 text-sm font-medium text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if ($selectedPlan->status === 'draft')
                            <div class="mt-5 flex justify-end">
                                <button type="button" x-on:click="
                        window.NantliAlerts.confirm({
                            title: 'Publicar plan de estudios',
                            message: '¿Confirmas que el plan está completo? Después de publicarlo no podrás modificar sus asignaturas.',
                            confirmText: 'Sí, publicar',
                            danger: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $wire.publishPlan();
                            }
                        })
                    " wire:loading.attr="disabled" wire:target="publishPlan" @disabled(!$isComplete)
                                    class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:cursor-not-allowed disabled:opacity-40">

                                    <span wire:loading.remove wire:target="publishPlan">
                                        Publicar plan de estudios
                                    </span>

                                    <span wire:loading wire:target="publishPlan">
                                        Publicando...
                                    </span>
                                </button>
                            </div>
                @else
                    <p class="mt-5 text-sm font-semibold text-emerald-700">
                        Plan publicado. Su estructura ya no admite modificaciones.
                    </p>
                @endif

            </div>


            @error('selectedPlanId')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div class="mt-8 space-y-4">
                <h3 class="font-bold">Materias del plan</h3>

                @forelse ($selectedPlan->planSubjects->groupBy('semester') as $semesterNumber => $items)
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="bg-slate-50 px-5 py-3 font-semibold">
                            {{ $semesterNumber }}.º semestre
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach ($items as $item)

                                <div wire:key="plan-subject-{{ $item->id }}"
                                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">

                                    <div>
                                        <p class="text-sm font-medium text-slate-800">
                                            {{ $item->subject->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $item->subject->code }}
                                        </p>
                                    </div>

                                    @if ($selectedPlan->status === 'draft')
                                        <button
                                            type="button"
                                            x-on:click="
                                                window.NantliAlerts.confirm({
                                                    title: 'Retirar asignatura',
                                                    message: '¿Deseas retirar esta asignatura del plan de estudios? Esta operación modificará su estructura académica.',
                                                    confirmText: 'Sí, retirar',
                                                    danger: true
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        $wire.removeSubject({{ $item->id }});
                                                    }
                                                })
                                            "
                                            wire:loading.attr="disabled"
                                            wire:target="removeSubject({{ $item->id }})"
                                            class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50 disabled:opacity-50">
                                            Quitar
                                        </button>
                                    @endif
                                </div>

                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                        Este plan todavía no tiene asignaturas.
                    </div>
                @endforelse
            </div>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="text-xl font-bold">Planes registrados</h2>

        <div class="mt-5 space-y-3">
            @forelse ($plans as $plan)
                <div wire:key="plan-{{ $plan->id }}"
                    class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">
                    <div>
                        <p class="font-semibold">{{ $plan->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $plan->studyProgram->name }}
                            · {{ $plan->code }}
                            · v{{ $plan->version }}
                        </p>
                    </div>

                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        {{ $plan->status === 'draft' ? 'Borrador' : 'Publicado' }}
                    </span>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">
                    Todavía no hay planes de estudio.
                </p>
            @endforelse
        </div>
    </section>
</div>