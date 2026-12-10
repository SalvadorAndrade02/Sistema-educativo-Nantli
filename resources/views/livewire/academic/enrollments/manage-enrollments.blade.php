<div class="mx-auto max-w-6xl space-y-7">
    <a href="{{ route('institution.academic.cycles.index') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] transition hover:text-sky-900">
        <span aria-hidden="true">←</span>
        ← Volver a ciclos escolares
    </a>
    <header>
        <p class="text-sm font-semibold text-[#145c55]">
            Control Escolar
        </p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Inscripciones
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            Asigna estudiantes registrados a los grupos
            disponibles durante cada ciclo escolar.
        </p>
    </header>
    <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div>
            <h2 class="text-xl font-bold">
                Nueva inscripción
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Selecciona el ciclo y grupo antes de buscar un alumno.
            </p>
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="enrollment-cycle" class="mb-2 block text-sm font-semibold">
                    Ciclo escolar
                </label>
                <select id="enrollment-cycle" wire:model.change.live="selectedCycleId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                    <option value="">Selecciona un ciclo</option>
                    @foreach ($cycles as $availableCycle)
                        <option value="{{ $availableCycle->id }}">
                            {{ $availableCycle->name }}
                            · {{ $availableCycle->code }}
                        </option>
                    @endforeach
                </select>
                @error('selectedCycleId')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div>
                <label for="enrollment-group" class="mb-2 block text-sm font-semibold">
                    Grupo
                </label>
                <select id="enrollment-group" wire:key="enrollment-group-{{ $selectedCycleId ?: 'none' }}"
                    wire:model.change.live="selectedGroupId" @disabled(!$cycle)
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:opacity-50">
                    <option value="">Selecciona un grupo</option>
                    @foreach ($groups as $availableGroup)
                        <option value="{{ $availableGroup->id }}">
                            @if ($isGradeOrganized)
                                {{ $availableGroup->grade }}° grado
                                · Grupo {{ $availableGroup->code }}
                            @else
                                {{ $availableGroup->studyProgram?->code }}
                                · Semestre {{ $availableGroup->semester }}
                                · Grupo {{ $availableGroup->code }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('selectedGroupId')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>
        @if ($group)
            <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                @if ($isGradeOrganized)
                    <p class="font-semibold text-slate-900">
                        {{ $group->grade }}° grado
                        · Grupo {{ $group->code }}
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Educación básica · {{ $cycle->name }}
                    </p>
                @else
                    <p class="font-semibold text-slate-900">
                        {{ $group->studyProgram?->name }}
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Semestre {{ $group->semester }}
                        · Grupo {{ $group->code }}
                        · Plan {{ $group->studyPlan?->code }}
                    </p>
                @endif
                @if ($cycle?->status === 'draft')
                    <p class="mt-2 text-xs text-amber-700">
                        Inscripción preparatoria: el ciclo aún está en borrador.
                    </p>
                @endif
            </div>
            <div class="space-y-4">
                <div>
                    <label for="student-enrollment-search" class="mb-2 block text-sm font-semibold">
                        Buscar estudiante
                    </label>
                    <input id="student-enrollment-search" type="search" wire:model.live.debounce.350ms="studentSearch"
                        placeholder="Escribe nombre, matrícula o correo..." autocomplete="off"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">
                    <p class="mt-2 text-xs text-slate-500">
                        Selecciona un estudiante de la lista
                        o utiliza el buscador para encontrarlo.
                    </p>
                </div>
                <div class="space-y-3">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-medium text-slate-600">
                                {{ $studentResults->total() }}
                                {{ $studentResults->total() === 1 ? 'estudiante disponible' : 'estudiantes disponibles' }}
                            </p>
                            <span class="text-xs text-slate-500">
                                Orden alfabético
                            </span>
                        </div>
                        @forelse ($studentResults as $student)
                            @php
                                $isSelected = (string) $selectedStudentId === (string) $student->id;
                            @endphp
                            <button type="button" wire:key="available-student-{{ $student->id }}"
                                wire:click="selectStudent({{ $student->id }})"
                                aria-pressed="{{ $isSelected ? 'true' : 'false' }}" @class([
                                    'flex w-full flex-wrap items-center justify-between gap-3 rounded-xl border-2 p-4 text-left transition',
                                    'border-[#145c55] bg-emerald-50/60' => $isSelected,
                                    'border-slate-200 bg-white hover:border-emerald-300 hover:bg-slate-50' => !$isSelected,
                                ])>
                                <span class="min-w-0">
                                    <span class="block break-words font-semibold text-slate-900">
                                        {{ $student->full_name }}
                                    </span>
                                    <span class="mt-1 block break-all text-xs text-slate-500">
                                        {{ $student->student_number }}
                                        · {{ $student->user?->email ?? 'Sin cuenta de acceso' }}
                                    </span>
                                </span>
                                @if ($isSelected)
                                    <span class="inline-flex items-center gap-1 text-sm font-semibold text-[#145c55]">
                                        ✓ Seleccionado
                                    </span>
                                @else
                                    <span class="text-sm font-semibold text-[#145c55]">
                                        Seleccionar
                                    </span>
                                @endif
                            </button>
                        @empty
                            <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                                No encontramos estudiantes disponibles con esa búsqueda.
                            </div>
                        @endforelse
                        @if ($studentResults->hasPages())
                            <div class="border-t border-slate-100 pt-4">
                                {{ $studentResults->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                @if ($selectedStudent)
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <div>
                            <p class="text-xs font-semibold text-emerald-700">
                                Estudiante seleccionado
                            </p>
                            <p class="mt-1 font-semibold">
                                {{ $selectedStudent->full_name }}
                            </p>
                            <p class="text-xs text-slate-600">
                                {{ $selectedStudent->student_number }}
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-emerald-700">
                            Listo para inscribir
                        </span>
                    </div>
                @endif
                @error('selectedStudentId')
                    <p class="text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
                <div class="flex justify-end">
                    <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming"
                        x-on:click=" if (!confirming) { confirming = true; window.NantliAlerts.confirm({ title: 'Confirmar inscripción', message: '¿Confirmas que deseas inscribir a este estudiante en el grupo seleccionado?', confirmText: 'Sí, inscribir', danger: false }).then(async (result) => {if (result.isConfirmed) { await $wire.enrollStudent();}}).finally(() => {confirming = false;});}"
                        wire:loading.attr="disabled" wire:target="enrollStudent" @disabled(!$selectedStudent)
                        class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45] disabled:opacity-40">
                        <span wire:loading.remove wire:target="enrollStudent">
                            Confirmar inscripción
                        </span>
                        <span wire:loading wire:target="enrollStudent">
                            Inscribiendo...
                        </span>
                    </button>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-7 text-center">
                <p class="font-semibold">
                    Selecciona un ciclo y un grupo
                </p>
                <p class="mt-2 text-sm text-slate-500">
                    Después podrás buscar estudiantes y registrarlos.
                </p>
            </div>
        @endif
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold">
                    Inscripciones registradas
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Consulta los estudiantes inscritos y sus grupos.
                </p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $enrollments->total() }} registros
            </span>
        </div>
        <div class="mt-5">
            <label for="enrollment-list-search" class="mb-2 block text-sm font-semibold">
                Buscar inscripción
            </label>
            <input id="enrollment-list-search" type="search" wire:model.live.debounce.350ms="listSearch"
                placeholder="Nombre o matrícula del alumno..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3">
        </div>
        <div class="mt-5 space-y-3">
            @forelse ($enrollments as $enrollment)
                <article wire:key="enrollment-{{ $enrollment->id }}"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">
                    <div>
                        <h3 class="font-semibold">
                            {{ $enrollment->student->full_name }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $enrollment->student->student_number }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500">
                            @if ($isGradeOrganized)
                                {{ $enrollment->schoolGroup->grade }}° grado
                                · Grupo {{ $enrollment->schoolGroup->code }}
                            @else
                                {{ $enrollment->schoolGroup->studyProgram?->name ?? 'Programa no disponible' }} · Semestre
                                {{ $enrollment->schoolGroup->semester }} · Grupo {{ $enrollment->schoolGroup->code }}
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $enrollment->academicCycle->name }}
                        </p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        {{ $enrollment->status === 'active' ? 'Inscrito' : 'No activo' }}
                    </span>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                    <p class="font-semibold">
                        No se encontraron inscripciones
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Selecciona un grupo o modifica tu búsqueda.
                    </p>
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $enrollments->links() }}
        </div>
    </section>
</div>