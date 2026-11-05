<div class="space-y-8">

    <header>
        <a href="{{ route('academic.groups.index') }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver a grupos
        </a>

        <h1 class="mt-4 text-3xl font-bold tracking-tight">
            Asignación de planes de estudio
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Vincula cada grupo con la versión del plan
            académico que utilizará.
        </p>
    </header>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div>
            <h2 class="text-xl font-bold">
                Asignar plan a un grupo
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Solo están disponibles los planes publicados
                de la misma carrera.
            </p>
        </div>

        <form wire:submit="assign" class="mt-6 space-y-5">

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="assignment-group" class="mb-2 block text-sm font-semibold">
                        Grupo universitario
                    </label>

                    <select id="assignment-group" wire:model.change.live="groupId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                        <option value="">Selecciona un grupo</option>

                        @foreach ($groups as $group)
                            @if (
                                    $group->academicCycle->status === 'draft' &&
                                    $group->study_plan_id === null
                                )
                                <option value="{{ $group->id }}">
                                    {{ $group->studyProgram->code }}
                                    · {{ $group->semester }}-{{ $group->code }}
                                    · {{ $group->academicCycle->code }}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @error('groupId')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="assignment-plan" class="mb-2 block text-sm font-semibold">
                        Plan de estudios
                    </label>

                    <select id="assignment-plan" wire:key="assignment-plan-{{ $groupId ?: 'none' }}" wire:model="planId"
                        @disabled(!$selectedGroup)
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:bg-slate-100">

                        <option value="">
                            {{ $selectedGroup
    ? 'Selecciona un plan publicado'
    : 'Primero selecciona un grupo' }}
                        </option>

                        @foreach ($availablePlans as $plan)
                            <option value="{{ $plan->id }}">
                                {{ $plan->name }}
                                · v{{ $plan->version }}
                            </option>
                        @endforeach
                    </select>

                    @error('planId')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            @if ($selectedGroup)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                    <p class="text-sm font-semibold text-slate-800">
                        Grupo seleccionado
                    </p>

                    <p class="mt-2 text-sm text-slate-600">
                        {{ $selectedGroup->studyProgram->name }}
                        · Semestre {{ $selectedGroup->semester }}
                        · Grupo {{ $selectedGroup->code }}
                    </p>

                    @if ($availablePlans->isEmpty())
                        <p class="mt-3 text-sm text-amber-700">
                            No existen planes publicados disponibles
                            para este grupo.
                        </p>
                    @endif
                </div>
            @endif

            <div class="flex justify-end border-t border-slate-100 pt-5">

                <button type="submit" wire:loading.attr="disabled" wire:target="assign" @disabled(!$selectedGroup || $availablePlans->isEmpty())
                    class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:cursor-not-allowed disabled:opacity-40">

                    <span wire:loading.remove wire:target="assign">
                        Asignar plan
                    </span>

                    <span wire:loading wire:target="assign">
                        Guardando...
                    </span>
                </button>
            </div>
        </form>
    </section>

    <section class="space-y-5">

        <div>
            <h2 class="text-xl font-bold">
                Grupos con plan asignado
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Consulta qué materias corresponden a cada grupo.
            </p>
        </div>

        @forelse ($assignments as $group)
            <article wire:key="assignment-{{ $group->id }}"
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-wrap items-start justify-between gap-3 p-5 sm:p-6">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">
                            {{ $group->academicCycle->code }}
                        </p>

                        <h3 class="mt-2 text-lg font-bold">
                            {{ $group->studyProgram->name }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Semestre {{ $group->semester }}
                            · Grupo {{ $group->code }}
                        </p>
                    </div>

                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Plan asignado
                    </span>
                </div>

                <div class="border-t border-slate-100 bg-slate-50 px-5 py-4 sm:px-6">
                    <p class="text-sm font-semibold">
                        {{ $group->studyPlan->name }}
                        · Versión {{ $group->studyPlan->version }}
                    </p>
                </div>

                <div class="divide-y divide-slate-100">

                    @foreach (
                            $group->studyPlan->planSubjects
                                ->where('semester', $group->semester)
                            as $item
                        )
                        <div wire:key="group-{{ $group->id }}-subject-{{ $item->id }}"
                            class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">

                            <span class="text-sm font-medium">
                                {{ $item->subject->name }}
                            </span>

                            <span class="text-xs text-slate-500">
                                {{ $item->subject->code }}
                            </span>
                        </div>
                    @endforeach

                </div>
            </article>

        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">

                <p class="font-semibold">
                    No hay planes asignados todavía
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Selecciona un grupo y un plan publicado
                    para comenzar.
                </p>
            </div>
        @endforelse

    </section>

</div>