<div class="mx-auto max-w-6xl space-y-7">

    <header class="space-y-3">
        <a href="{{ route('institution.academic.teachers.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
            <span aria-hidden="true">←</span>
            Volver a docentes
        </a>

        <div>
            <p class="text-sm font-semibold text-[#145c55]">
                Operación académica
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                Asignaciones docentes
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Organiza los profesores responsables de las
                materias de cada grupo escolar.
            </p>
        </div>
    </header>
@include('institution.partials.community-navigation')

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Seleccionar grupo escolar
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Solo aparecen grupos activos con un plan de
                estudios publicado.
            </p>
        </div>

        <label for="assignment-group" class="mb-2 block text-sm font-semibold text-slate-800">
            Grupo
        </label>

        <select id="assignment-group" wire:model.change.live="groupId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55] focus:outline-none">
            <option value="">Selecciona un grupo</option>

            @foreach ($groups as $group)
                <option value="{{ $group->id }}">
                    {{ $group->academicCycle->code }}
                    · {{ $group->studyProgram->name }}
                    · {{ $group->semester }}-{{ $group->code }}
                </option>
            @endforeach
        </select>

        @error('groupId')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if ($groups->isEmpty())
            <p class="mt-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                No hay grupos disponibles. Comprueba que exista
                un ciclo activo con grupos y planes publicados.
            </p>
        @endif
    </section>

    @if ($selectedGroup)

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Asignar profesor
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $selectedGroup->studyProgram->name }}
                    · Grupo {{ $selectedGroup->semester }}-{{ $selectedGroup->code }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Plan: {{ $selectedGroup->studyPlan->name }}
                </p>
            </div>

            <form wire:submit="assign" class="space-y-5">

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="assignment-subject" class="mb-2 block text-sm font-semibold text-slate-800">
                            Materia
                        </label>

                        <select id="assignment-subject" wire:key="assignment-subject-{{ $selectedGroup->id }}"
                            wire:model.change.live="subjectId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55]">
                            <option value="">Selecciona una materia</option>

                            @foreach ($subjects as $item)
                                @if (!$assignments->has($item->subject_id))
                                    <option value="{{ $item->subject_id }}">
                                        {{ $item->subject->code }}
                                        · {{ $item->subject->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        @error('subjectId')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="assignment-teacher" class="mb-2 block text-sm font-semibold text-slate-800">
                            Docente responsable
                        </label>

                        <select id="assignment-teacher" wire:model="teacherId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55]">
                            <option value="">Selecciona un docente</option>

                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">
                                    {{ $teacher->user->name }}
                                    · {{ $teacher->employee_code }}
                                </option>
                            @endforeach
                        </select>

                        @error('teacherId')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

                @if ($teachers->isEmpty())
                    <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                        No hay docentes activos disponibles.
                        Registra primero un docente.
                    </p>
                @endif

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit" wire:loading.attr="disabled" wire:target="assign" @disabled(
                        $teachers->isEmpty()
                        || $subjects->isEmpty()
                        || $subjects->count() === $assignments->count()
                    )
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:cursor-not-allowed disabled:opacity-40">
                        <span wire:loading.remove wire:target="assign">
                            Asignar docente
                        </span>

                        <span wire:loading wire:target="assign">
                            Guardando...
                        </span>
                    </button>
                </div>

            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Materias del grupo
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Consulta las asignaciones actuales.
                    </p>
                </div>

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                    {{ $assignments->count() }} de {{ $subjects->count() }} asignadas
                </span>
            </div>

            <div class="space-y-3">

                @forelse ($subjects as $item)
                    @php
                        $assignment = $assignments->get($item->subject_id);
                    @endphp

                    <article wire:key="assignment-row-{{ $item->id }}"
                        class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-900">
                                {{ $item->subject->name }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $item->subject->code }}
                            </p>
                        </div>

                        <div class="sm:text-right">
                            @if ($assignment)
                                <p class="text-sm font-semibold text-[#145c55]">
                                    {{ $assignment->teacher->user->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Docente asignado
                                </p>
                            @else
                                <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                    Sin docente
                                </span>
                            @endif
                        </div>
                    </article>

                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                        El plan no tiene materias disponibles para este semestre.
                    </p>
                @endforelse

            </div>
        </section>

    @else

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center sm:p-12">
            <p class="font-semibold text-slate-800">
                Selecciona un grupo para comenzar
            </p>

            <p class="mt-2 text-sm text-slate-500">
                Podrás consultar sus materias y asignar
                los profesores responsables.
            </p>
        </section>

    @endif

</div>