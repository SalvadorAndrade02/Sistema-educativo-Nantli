<div class="mx-auto max-w-6xl space-y-7">

    {{-- Encabezado --}}
    <header class="space-y-2">
        <p class="text-sm font-semibold text-[#145c55]">
            Nantli Education · Espacio docente
        </p>

        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
            Mis clases
        </h1>

        <p class="text-sm text-slate-500">
            Consulta tus grupos, materias y estudiantes asignados.
        </p>
    </header>

    {{-- Resumen --}}
    <div class="grid gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Grupos asignados
            </p>
            <p class="mt-2 text-3xl font-bold text-[#145c55]">
                {{ $totalGroups }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Materias diferentes
            </p>
            <p class="mt-2 text-3xl font-bold text-[#145c55]">
                {{ $totalSubjects }}
            </p>
        </div>
    </div>

    {{-- Controles --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label for="teacher-cycle" class="mb-2 block text-sm font-semibold text-slate-800">
                    Ciclo escolar
                </label>

                <select id="teacher-cycle" wire:model.change="selectedCycleId" class="w-full rounded-xl border border-slate-300 bg-white
                           px-4 py-3 text-sm focus:border-[#145c55]">
                    <option value="">Todos mis ciclos</option>

                    @foreach ($cycles as $cycle)
                        <option value="{{ $cycle->id }}">
                            {{ $cycle->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold text-slate-800">
                    Organizar clases
                </p>

                <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-100 p-1">

                    <button type="button" wire:click="$set('viewMode', 'groups')" @class([
                        'min-h-10 rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-white text-[#145c55] shadow-sm' => $viewMode === 'groups',
                        'text-slate-600 hover:text-slate-900' => $viewMode !== 'groups',
                    ])>
                        Por grupo
                    </button>

                    <button type="button" wire:click="$set('viewMode', 'subjects')" @class([
                        'min-h-10 rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-white text-[#145c55] shadow-sm' => $viewMode === 'subjects',
                        'text-slate-600 hover:text-slate-900' => $viewMode !== 'subjects',
                    ])>
                        Por materia
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Clases --}}
    @if ($filteredAssignments->isEmpty())

        <div class="rounded-2xl border border-dashed border-slate-300
                        bg-white p-10 text-center">
            <h2 class="font-bold text-slate-900">
                No hay clases para mostrar
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Revisa el ciclo seleccionado o consulta con Control Escolar
                si todavía no tienes materias asignadas.
            </p>
        </div>

    @elseif ($viewMode === 'groups')

        <section class="space-y-5">

            @foreach ($groupedByGroup as $groupId => $groupAssignments)
                @php
                    $firstAssignment = $groupAssignments->first();
                    $group = $firstAssignment->schoolGroup;
                    $cycle = $group->academicCycle;
                    $studentCountKey = $group->id . ':' . $cycle->id;
                    $studentCount = $studentCounts->get($studentCountKey, 0);
                @endphp

                <article wire:key="teacher-group-{{ $groupId }}"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 p-5 sm:p-6">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div>
                                <p class="text-xs font-semibold text-[#145c55]">
                                    {{ $cycle->name }}
                                </p>

                                <h2 class="mt-2 text-xl font-bold text-slate-900">
                                    Grupo {{ $group->semester }}-{{ $group->code }}
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $group->studyProgram->name }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-emerald-50 px-4 py-3 text-center">
                                <p class="text-xl font-bold text-[#145c55]">
                                    {{ $studentCount }}
                                </p>
                                <p class="text-xs text-slate-600">
                                    Estudiantes
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">

                        <h3 class="mb-4 text-sm font-semibold text-slate-700">
                            Mis materias en este grupo
                        </h3>

                        <div class="grid gap-3 md:grid-cols-2">

                            @foreach ($groupAssignments as $assignment)
                                        <a wire:key="group-class-{{ $assignment->id }}" href="{{ route('institution.teacher.classroom', [
                                    'assignment' => $assignment->id
                                ]) }}" class="group flex items-center justify-between gap-4
                                                               rounded-xl border border-slate-200
                                                               p-4 transition hover:border-emerald-300
                                                               hover:bg-emerald-50">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">
                                                    {{ $assignment->subject->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ $assignment->subject->code }}
                                                </p>
                                            </div>

                                            <span class="shrink-0 text-xl text-[#145c55]">
                                                &rarr;
                                            </span>
                                        </a>
                            @endforeach

                        </div>
                    </div>
                </article>
            @endforeach
        </section>

    @else

        <section class="grid gap-4 md:grid-cols-2">

            @foreach ($groupedBySubject as $subjectId => $subjectAssignments)
                @php
                    $subject = $subjectAssignments->first()->subject;
                @endphp

                <article wire:key="teacher-subject-{{ $subjectId }}"
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5">
                        <p class="text-xs font-semibold text-[#145c55]">
                            {{ $subject->code }}
                        </p>

                        <h2 class="mt-2 text-lg font-bold text-slate-900">
                            {{ $subject->name }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $subjectAssignments->count() }}
                            {{ $subjectAssignments->count() === 1
                    ? 'grupo asignado'
                    : 'grupos asignados' }}
                        </p>
                    </div>

                    <div class="space-y-2">

                        @foreach ($subjectAssignments as $assignment)
                                @php
                                    $group = $assignment->schoolGroup;
                                @endphp

                                <a wire:key="subject-class-{{ $assignment->id }}" href="{{ route('institution.teacher.classroom', [
                                'assignment' => $assignment->id
                            ]) }}" class="flex items-center justify-between
                                                       gap-3 rounded-xl border border-slate-200
                                                       px-4 py-3 transition
                                                       hover:border-emerald-300
                                                       hover:bg-emerald-50">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">
                                            Grupo {{ $group->semester }}-{{ $group->code }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $group->academicCycle->name }}
                                        </p>
                                    </div>
                                    <span class="text-sm font-semibold text-[#145c55]">
                                        Abrir
                                    </span>
                                </a>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</div>