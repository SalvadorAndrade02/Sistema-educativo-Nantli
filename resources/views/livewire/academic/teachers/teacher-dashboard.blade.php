<div class="space-y-7">

    <header>
        <p class="text-sm font-semibold text-sky-700">
            Panel docente
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Bienvenido, {{ $teacher->user->name }}
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Consulta tus grupos, materias y actividades académicas.
        </p>
    </header>

    <section class="grid gap-4 sm:grid-cols-2">

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-600">
                    Mis grupos
                </p>

                <span class="rounded-lg bg-sky-50 px-3 py-2 text-sky-700">
                    Grupos
                </span>
            </div>

            <p class="mt-5 text-4xl font-bold text-slate-900">
                {{ $totalGroups }}
            </p>

            <p class="mt-2 text-sm text-slate-500">
                Pendientes de asignación.
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-600">
                    Mis materias
                </p>

                <span class="rounded-lg bg-sky-50 px-3 py-2 text-sky-700">
                    Materias
                </span>
            </div>

            <p class="mt-5 text-4xl font-bold text-slate-900">
                {{ $totalSubjects }}
            </p>

            <p class="mt-2 text-sm text-slate-500">
                Pendientes de asignación.
            </p>
        </article>

    </section>

    <section id="mis-asignaciones" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <h2 class="text-xl font-bold text-slate-900">
            Mis asignaciones académicas
        </h2>


        <div class="mt-6 space-y-3">

            @forelse ($assignments as $assignment)

                        <article wire:key="my-assignment-{{ $assignment->id }}" class="rounded-xl border border-slate-200 p-5">

                            <div class="flex flex-wrap items-start justify-between gap-4">

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                                        {{ $assignment->schoolGroup->studyProgram->name }}
                                    </p>

                                    <h3 class="mt-2 text-lg font-bold text-slate-900">
                                        {{ $assignment->subject->name }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $assignment->subject->code }}
                                    </p>

                                    <p class="mt-3 text-sm text-slate-600">
                                        Grupo
                                        {{ $assignment->schoolGroup->semester }}-{{ $assignment->schoolGroup->code }}
                                        · {{ $assignment->schoolGroup->academicCycle->name }}
                                    </p>
                                </div>

                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Asignado
                                </span>

                            </div>


                            <div class="mt-5 border-t border-slate-100 pt-4">

                                <a href="{{ route('teacher.classroom', [
                    'assignment' => $assignment->id,
                ]) }}" class="inline-flex items-center justify-center rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">

                                    Ver mi salón
                                </a>

                            </div>

                        </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="font-semibold text-slate-800">
                        Todavía no tienes materias asignadas
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Cuando Control Escolar te asigne una materia,
                        aparecerá en esta sección.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold">
            Mi información
        </h2>

        <dl class="mt-5 grid gap-5 sm:grid-cols-2">

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Clave de empleado
                </dt>

                <dd class="mt-1 font-medium">
                    {{ $teacher->employee_code }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Institución
                </dt>

                <dd class="mt-1 font-medium">
                    {{ $teacher->institution->name }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Correo de acceso
                </dt>

                <dd class="mt-1 break-all font-medium">
                    {{ $teacher->user->email }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-slate-500">
                    Especialidad
                </dt>

                <dd class="mt-1 font-medium">
                    {{ $teacher->specialty ?: 'No especificada' }}
                </dd>
            </div>

        </dl>
    </section>

</div>