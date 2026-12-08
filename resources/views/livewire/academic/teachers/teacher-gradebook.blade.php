<div class="space-y-7">

    <header class="space-y-4">
        <a href="{{ route('institution.teacher.classroom', [
    'assignment' => $assignment->id
]) }}" class="text-sm font-semibold text-[#145c55] hover:underline">

            ← Volver a mi salón
        </a>

        <div>
            <p class="text-sm font-semibold text-sky-700">
                Evaluación académica
            </p>

            <h1 class="mt-2 text-3xl font-bold text-slate-900">
                Calificaciones
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $assignment->subject->name }}
                · Grupo {{ $group->semester }}-{{ $group->code }}
                · {{ $cycle->code }}
            </p>
        </div>
    </header>

    @if (!$policy)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
            <p class="font-semibold text-amber-800">
                No existen reglas de evaluación
            </p>

            <p class="mt-2 text-sm text-amber-700">
                Solicita a Control Escolar que configure
                las reglas del ciclo antes de capturar notas.
            </p>
        </div>
    @else
        <section class="grid gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold text-slate-500">
                    Escala
                </p>
                <p class="mt-2 text-xl font-bold">
                    {{ $policy->minimum_grade }}
                    –
                    {{ $policy->maximum_grade }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold text-slate-500">
                    Calificación aprobatoria
                </p>
                <p class="mt-2 text-xl font-bold">
                    {{ $policy->passing_grade }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold text-slate-500">
                    Estado del ciclo
                </p>
                <p class="mt-2 text-xl font-bold">
                    {{ $cycle->status === 'active'
            ? 'Activo'
            : 'En preparación' }}
                </p>
            </div>
        </section>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label for="gradebook-period" class="mb-2 block text-sm font-semibold">
                    Periodo de evaluación
                </label>

                <select id="gradebook-period" wire:model.change.live="selectedPeriodId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="">Selecciona un periodo</option>

                    @foreach ($periods as $availablePeriod)
                        <option value="{{ $availablePeriod->id }}">
                            {{ $availablePeriod->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="gradebook-search" class="mb-2 block text-sm font-semibold">
                    Buscar estudiante
                </label>

                <input id="gradebook-search" type="search" wire:model.live.debounce.350ms="search"
                    placeholder="Nombre o matrícula..." class="w-full rounded-xl border border-slate-300 px-4 py-3">
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                    <p class="text-xs text-slate-500">
                        Mostrando
                        <span class="font-semibold text-slate-800">
                            {{ $students->count() }}
                        </span>
                        {{ $students->count() === 1 ? 'estudiante' : 'estudiantes' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Ordenados alfabéticamente
                    </p>

                </div>
            </div>
        </div>

        @if ($period && $policy)
            <div class="mt-5 rounded-xl bg-slate-50 p-4">
                <p class="font-semibold text-slate-900">
                    {{ $period->name }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Ponderación:
                    {{ $policy->period_weights[$period->id] ?? 0 }}%
                </p>
            </div>

            <div class="mt-6 space-y-3">

                @forelse ($students as $enrollment)
                    @php
                        $savedGrade = $grades->get($enrollment->id);
                        $isEditing =
                            $editingEnrollmentId === (string) $enrollment->id;
                    @endphp

                    <article wire:key="grade-row-{{ $enrollment->id }}" class="rounded-xl border border-slate-200 p-4">

                        <div class="flex flex-wrap items-center justify-between gap-4">

                            <div class="min-w-0">
                                <h3 class="font-semibold text-slate-900">
                                    {{ $enrollment->student->full_name }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $enrollment->student->student_number }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">

                                @if ($savedGrade)
                                                <span class="text-xl font-bold text-slate-900">
                                                    {{ number_format(
                                        (float) $savedGrade->grade,
                                        $policy->decimal_places
                                    ) }}
                                                </span>
                                @else
                                    <span class="text-sm text-slate-500">
                                        Pendiente
                                    </span>
                                @endif

                                @if (
                                        $cycle->status === 'active' &&
                                        !$isEditing
                                    )
                                    <button type="button" wire:click="editGrade({{ $enrollment->id }})"
                                        class="rounded-xl bg-[#15213d] px-4 py-2 text-sm font-semibold text-white">

                                        {{ $savedGrade ? 'Editar' : 'Capturar' }}
                                    </button>
                                @endif

                            </div>
                        </div>

                        @if ($isEditing)
                            <div class="mt-4 space-y-3 border-t border-slate-100 pt-4">

                                <label for="grade-input-{{ $enrollment->id }}" class="block text-sm font-semibold">

                                    Calificación
                                </label>

                                <input id="grade-input-{{ $enrollment->id }}" type="text" inputmode="decimal"
                                    wire:model="gradeInput" placeholder="Captura la nota"
                                    class="w-full max-w-xs rounded-xl border border-slate-300 px-4 py-3">

                                @error('gradeInput')
                                    <p class="text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="flex flex-wrap gap-2">

                                    <button type="button" wire:click="saveGrade" wire:loading.attr="disabled"
                                        wire:target="saveGrade"
                                        class="rounded-xl bg-emerald-700 px-5 py-2 text-sm font-semibold text-white disabled:opacity-50">

                                        Guardar calificación
                                    </button>

                                    <button type="button" wire:click="cancelEditing"
                                        class="rounded-xl border border-slate-300 px-5 py-2 text-sm font-semibold">

                                        Cancelar
                                    </button>

                                </div>
                            </div>
                        @endif

                    </article>

                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                        <p class="font-semibold">
                            No se encontraron estudiantes
                        </p>
                    </div>
                @endforelse

            </div>

        @else
            <div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                <p class="font-semibold">
                    Selecciona un periodo para consultar sus calificaciones.
                </p>
            </div>
        @endif

    </section>

</div>