<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-[#145c55]">
            Portal familiar
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Seguimiento académico
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Consulta la información escolar de tus hijos
            desde un solo lugar.
        </p>
    </header>


    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#145c55]">
                    Portal Familiar
                </p>

                <h2 class="mt-2 text-xl font-bold tracking-tight text-[#173b37] sm:text-2xl">
                    Mis hijos
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Selecciona un estudiante para consultar
                    su expediente y sus calificaciones.
                </p>
            </div>

            <span
                class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">

                {{ $links->count() }}
                {{ $links->count() === 1
    ? 'estudiante vinculado'
    : 'estudiantes vinculados' }}

            </span>

        </div>

        @if ($links->isNotEmpty())

            <div role="group" aria-label="Seleccionar estudiante" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">

                @foreach ($links as $familyLink)

                    @php
                        $student = $familyLink->student;

                        $isSelected =
                            (int) $selectedStudentId ===
                            (int) $familyLink->student_id;
                    @endphp

                    <button type="button" wire:key="guardian-student-card-{{ $familyLink->student_id }}"
                        wire:click="selectStudent({{ (int) $familyLink->student_id }})" wire:loading.attr="disabled"
                        wire:target="selectStudent" aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                        aria-label="Consultar expediente de {{ $student->full_name }}"
                        class="block w-full rounded-2xl text-left outline-none transition-transform duration-200 hover:-translate-y-0.5 focus-visible:ring-2 focus-visible:ring-[#145c55] focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70">

                        <x-portals.student-card :name="$student->full_name" :group="null" :program="null"
                            :selected="$isSelected" />

                        <span class="sr-only">
                            Matrícula: {{ $student->student_number }}
                        </span>

                    </button>

                @endforeach

            </div>

            <p class="mt-5 text-xs leading-5 text-slate-500">
                Solo se muestran estudiantes cuyo vínculo
                familiar ha sido autorizado por Control Escolar.
            </p>

        @else

            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">

                <p class="font-semibold text-slate-800">
                    No tienes estudiantes vinculados
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Solicita a Control Escolar que autorice
                    tu relación familiar.
                </p>

            </div>

        @endif

    </section>


    @if ($link)

        {{-- Navegación del expediente --}}
        <nav aria-label="Secciones del expediente académico"
            class="flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
            @foreach ([
                    'summary' => 'Resumen',
                    'subjects' => 'Materias',
                    'grades' => 'Calificaciones',
                ] as $tab => $label)

                <button type="button" wire:click="changeTab('{{ $tab }}')"
                    aria-current="{{ $activeTab === $tab ? 'page' : 'false' }}" @class([
                        'min-h-11 flex-1 rounded-xl px-4 py-3 text-sm font-semibold transition',
                        'bg-[#145c55] text-white shadow-sm' => $activeTab === $tab,
                        'text-slate-600 hover:bg-slate-100' => $activeTab !== $tab,
                    ])>
                    {{ $label }}
                </button>

            @endforeach
        </nav>

        @if ($activeTab === 'summary')
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#145c55]">
                    Información del estudiante
                </p>

                <h2 class="mt-2 text-xl font-bold text-slate-900">
                    {{ $link->student->full_name }}
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Matrícula:
                    {{ $link->student->student_number }}
                </p>

                @if ($enrollment)

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">
                                Carrera
                            </p>

                            <p class="mt-2 font-semibold text-slate-900">
                                {{ $enrollment->schoolGroup->studyProgram->name }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">
                                Grupo
                            </p>

                            <p class="mt-2 text-xl font-bold text-slate-900">
                                {{ $enrollment->schoolGroup->semester }}-{{ $enrollment->schoolGroup->code }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold text-slate-500">
                                Ciclo escolar
                            </p>

                            <p class="mt-2 font-semibold text-slate-900">
                                {{ $enrollment->academicCycle->name }}
                            </p>
                        </div>

                    </div>

                @else

                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                        Actualmente no se encontró una inscripción activa
                        en un ciclo escolar activo.
                    </p>

                @endif

            </section>
        @endif

        @if ($enrollment)
            @if ($activeTab === 'subjects')
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-slate-900">
                            Materias del ciclo
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Asignaturas que cursa actualmente.
                        </p>
                    </div>

                    <div class="grid gap-3 md:grid-cols-2">
                        @forelse ($subjects as $item)
                            <article class="rounded-xl border border-slate-200 p-4">
                                <p class="font-semibold text-slate-900">
                                    {{ $item->subject->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $item->subject->code }}
                                </p>
                            </article>
                        @empty
                            <p class="text-sm text-slate-500">
                                Todavía no hay materias disponibles.
                            </p>

                        @endforelse
                    </div>
                </section>
            @endif

            @if ($activeTab === 'grades')
                <x-academic.grades-overview :student-name="$link->student->full_name"
                    :cycle-name="$enrollment->academicCycle->name" :group-name=" $enrollment->schoolGroup->studyProgram->name . ' · Grupo ' . $enrollment->schoolGroup->semester
                                . '-'
                                . $enrollment->schoolGroup->code " :grade-rows="$gradeRows"
                    :periods="$periods" :policy="$gradingPolicy" :family-view="true" />
            @endif
        @endif

    @else

        @if ($links->isNotEmpty())
            <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">

                <h2 class="text-lg font-semibold text-slate-900">
                    Selecciona un estudiante
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Elige una tarjeta de la sección Mis hijos
                    para consultar el expediente académico.
                </p>

            </section>
        @endif

    @endif

</div>