<div class="space-y-7">

    <header class="space-y-4">

        <a href="{{ route('teacher.dashboard') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-sky-700 hover:underline">
            ← Volver a mi panel
        </a>

        <div>
            <p class="text-sm font-semibold text-sky-700">
                Mis clases
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                {{ $assignment->subject->name }}
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $assignment->subject->code }}
                · {{ $group->studyProgram->name }}
            </p>
        </div>
    </header>

    <section class="grid gap-4 sm:grid-cols-3">

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">
                Grupo
            </p>

            <p class="mt-3 text-2xl font-bold">
                {{ $group->semester }}-{{ $group->code }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                {{ match ($group->shift) {
    'morning' => 'Matutino',
    'afternoon' => 'Vespertino',
    'mixed' => 'Mixto',
    default => 'Sin turno',
} }}
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">
                Estudiantes inscritos
            </p>

            <p class="mt-3 text-2xl font-bold">
                {{ $totalStudents }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Inscripciones activas del grupo
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">
                Ciclo escolar
            </p>

            <p class="mt-3 text-lg font-bold">
                {{ $group->academicCycle->code }}
            </p>

            <p class="mt-1 text-xs text-slate-500">
                {{ $group->academicCycle->status === 'draft'
    ? 'En preparación'
    : 'Activo' }}
            </p>
        </article>

    </section>

    @if ($group->academicCycle->status === 'draft')
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm font-semibold text-amber-800">
                Ciclo escolar en preparación
            </p>

            <p class="mt-1 text-sm text-amber-700">
                Puedes consultar la lista de estudiantes,
                pero todavía no se habilitan calificaciones
                ni asistencia.
            </p>
        </div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="flex flex-wrap items-start justify-between gap-4">

            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    Lista de alumnos
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Estudiantes inscritos actualmente en este grupo.
                </p>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $totalStudents }} estudiantes
            </span>
        </div>

        <div class="mt-6">

            <label for="classroom-search" class="mb-2 block text-sm font-semibold">
                Buscar alumno
            </label>

            <input id="classroom-search" type="search" wire:model.live.debounce.350ms="search"
                placeholder="Escribe nombre o matrícula..." class="w-full rounded-xl border border-slate-300 px-4 py-3">

        </div>

        <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">

            <div
                class="hidden grid-cols-[minmax(0,1fr)_180px_110px] gap-4 bg-slate-50 px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:grid">
                <span>Estudiante</span>
                <span>Matrícula</span>
                <span>Estado</span>
            </div>

            <div class="divide-y divide-slate-100">

                @forelse ($students as $enrollment)

                    <article wire:key="classroom-student-{{ $enrollment->id }}"
                        class="grid gap-3 px-5 py-4 sm:grid-cols-[minmax(0,1fr)_180px_110px] sm:items-center sm:gap-4">

                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900">
                                {{ $enrollment->student->user->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500 sm:hidden">
                                Matrícula:
                                {{ $enrollment->student->student_number }}
                            </p>
                        </div>

                        <p class="hidden text-sm text-slate-600 sm:block">
                            {{ $enrollment->student->student_number }}
                        </p>

                        <div>
                            <span
                                class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Inscrito
                            </span>
                        </div>

                    </article>

                @empty

                    <div class="p-10 text-center">

                        <p class="font-semibold text-slate-800">
                            No se encontraron estudiantes
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            @if (trim($search) !== '')
                                Modifica el texto de búsqueda.
                            @else
                                Todavía no hay alumnos inscritos
                                en este grupo.
                            @endif
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

        <div class="mt-6">
            {{ $students->links() }}
        </div>

    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <h2 class="text-lg font-bold text-slate-900">
            Herramientas del salón
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Las funciones académicas se habilitarán
            progresivamente.
        </p>

        <div class="mt-5 grid gap-3 sm:grid-cols-2">

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="font-semibold text-slate-700">
                    Asistencia
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Próximamente
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                <a href="{{ route('teacher.grades', [
    'assignment' => $assignment->id
]) }}" class="block rounded-xl border border-slate-200 bg-white p-4 transition hover:border-sky-300 hover:bg-sky-50">

                    <p class="font-semibold text-slate-900">
                        Calificaciones
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Consultar y capturar notas por periodo.
                    </p>

                    <p class="mt-3 text-sm font-semibold text-sky-700">
                        Abrir calificaciones
                    </p>
                </a>

            </div>
        </div>

    </section>

</div>