<div class="space-y-7">

    {{-- Encabezado --}}
    <header>
        <p class="text-sm font-semibold text-sky-700">
            Panel docente
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Bienvenido, {{ $teacher->user->name }}
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Consulta tus materias, grupos y actividades académicas
            desde un solo lugar.
        </p>
    </header>

    {{-- Resumen de asignaciones --}}
    <section class="grid gap-4 sm:grid-cols-2">

        {{-- Total de grupos --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-600">
                    Mis grupos
                </p>

                <span class="rounded-lg bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700">
                    Grupos
                </span>
            </div>

            <p class="mt-5 text-4xl font-bold text-slate-900">
                {{ $totalGroups }}
            </p>

            <p class="mt-2 text-sm text-slate-500">
                {{ $totalGroups === 0
    ? 'Todavía no tienes grupos asignados.'
    : 'Grupos académicos a tu cargo.' }}
            </p>

        </article>

        {{-- Total de materias --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-600">
                    Mis materias
                </p>

                <span class="rounded-lg bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700">
                    Materias
                </span>
            </div>

            <p class="mt-5 text-4xl font-bold text-slate-900">
                {{ $totalSubjects }}
            </p>

            <p class="mt-2 text-sm text-slate-500">
                {{ $totalSubjects === 0
    ? 'Todavía no tienes materias asignadas.'
    : 'Materias que tienes asignadas.' }}
            </p>

        </article>

    </section>

    {{-- Materias asignadas --}}
    <section id="mis-asignaciones"
        class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">
                Mis asignaciones académicas
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Accede a tus grupos, consulta alumnos
                y captura calificaciones por periodo.
            </p>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">

            @forelse ($assignments as $assignment)

                        <article wire:key="my-assignment-{{ $assignment->id }}"
                            class="flex h-full flex-col rounded-xl border border-slate-200 p-5 transition hover:border-slate-300 hover:shadow-sm">

                            {{-- Datos de la asignación --}}
                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div class="min-w-0 flex-1">

                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                                        {{ $assignment->schoolGroup->studyProgram->name }}
                                    </p>

                                    <h3 class="mt-3 text-lg font-bold text-slate-900">
                                        {{ $assignment->subject->name }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $assignment->subject->code }}
                                    </p>

                                </div>

                                <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Asignado
                                </span>

                            </div>

                            {{-- Información del grupo --}}
                            <div class="mt-5 rounded-xl bg-slate-50 p-4">

                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Grupo
                                </p>

                                <p class="mt-1 font-bold text-slate-900">
                                    {{ $assignment->schoolGroup->semester }}-{{ $assignment->schoolGroup->code }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $assignment->schoolGroup->academicCycle->name }}
                                </p>

                            </div>

                            {{-- Acciones --}}
                            <div class="mt-auto grid gap-2 border-t border-slate-100 pt-5 sm:grid-cols-2">

                                {{-- Abrir salón en pestaña de alumnos --}}
                                <a href="{{ route('teacher.classroom', [
                    'assignment' => $assignment->id,
                ]) }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#15213d] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#24365e]">

                                    Ver mi salón
                                </a>

                                {{-- Abrir directamente calificaciones --}}
                                <a href="{{ route('teacher.classroom', [
                    'assignment' => $assignment->id,
                ]) }}?tab=grades"
                                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#15213d] px-4 py-3 text-center text-sm font-semibold text-[#15213d] transition hover:bg-slate-50">

                                    Calificaciones
                                </a>

                            </div>

                        </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center lg:col-span-2">

                    <p class="font-semibold text-slate-800">
                        Todavía no tienes materias asignadas
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Cuando Control Escolar te asigne una materia
                        y un grupo, aparecerán en esta sección.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- Información del docente --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div>
            <h2 class="text-lg font-bold text-slate-900">
                Mi información
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Datos de tu expediente institucional.
            </p>
        </div>

        <dl class="mt-6 grid gap-6 sm:grid-cols-2">

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Clave de empleado
                </dt>

                <dd class="mt-2 font-medium text-slate-900">
                    {{ $teacher->employee_code }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Institución
                </dt>

                <dd class="mt-2 font-medium text-slate-900">
                    {{ $teacher->institution->name }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Correo de acceso
                </dt>

                <dd class="mt-2 break-all font-medium text-slate-900">
                    {{ $teacher->user->email }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Especialidad
                </dt>

                <dd class="mt-2 font-medium text-slate-900">
                    {{ $teacher->specialty ?: 'No especificada' }}
                </dd>
            </div>

        </dl>

    </section>

</div>