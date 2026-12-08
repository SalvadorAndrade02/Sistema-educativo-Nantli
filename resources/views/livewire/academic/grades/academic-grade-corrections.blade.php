<div class="mx-auto max-w-5xl space-y-6 pb-10">
    <header>
        <p class="text-xs font-bold uppercase tracking-widest text-[#145c55]">
            Control Escolar · Evaluación académica
        </p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
            Corrección extraordinaria
        </h1>
        <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-500">
            Registra calificaciones faltantes o corrige resultados
            de parciales publicados. Cada modificación queda
            asociada al usuario responsable y su justificación.
        </p>
    </header>

    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 size-5 shrink-0 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" aria-hidden="true">
                <path d="M12 3 2 21h20L12 3Z" />
                <path d="M12 9v5M12 17h.01" />
            </svg>
            <div>
                <p class="font-bold text-amber-900">
                    Operación administrativa protegida
                </p>
                <p class="mt-1 text-sm leading-6 text-amber-800">
                    Esta función modifica calificaciones de periodos
                    ya publicados. Verifica la alumna, asignatura,
                    parcial y valor antes de confirmar.
                    No elimina la publicación del periodo.
                </p>
            </div>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-extrabold text-slate-900">
            Identificar la calificación
        </h2>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            {{-- Ciclo --}}
            <div>
                <label for="correction-cycle" class="mb-2 block text-sm font-semibold text-slate-700">
                    Ciclo escolar
                </label>

                <select id="correction-cycle" wire:model.change="cycleId"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55]">
                    <option value="">Selecciona un ciclo</option>

                    @foreach ($cycles as $cycle)
                        <option value="{{ $cycle->id }}">
                            {{ $cycle->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Alumna --}}
            <div>
                <label for="correction-enrollment" class="mb-2 block text-sm font-semibold text-slate-700">
                    Estudiante
                </label>

                <div wire:key="student-selector-{{ $cycleId ?: 'none' }}">
                    <select id="correction-enrollment" wire:change="selectEnrollment($event.target.value)"
                        @disabled($cycleId === '')
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm disabled:cursor-not-allowed disabled:bg-slate-100">
                        <option value="" @selected($enrollmentId === '')>
                            Selecciona una inscripción
                        </option>
                        @foreach ($enrollments as $optionEnrollment)
                            <option value="{{ $optionEnrollment->id }}" @selected($enrollmentId === (string) $optionEnrollment->id)>
                                {{ $optionEnrollment->student->full_name }}
                                · {{ $optionEnrollment->student->student_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('enrollmentId')
                    <p class="mt-2 text-sm text-rose-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Materia --}}
            <div>
                <label for="correction-assignment" class="mb-2 block text-sm font-semibold text-slate-700">
                    Asignatura
                </label>
                <div wire:key="assignment-selector-{{ $enrollmentId ?: 'none' }}">
                    <select id="correction-assignment" wire:change="selectAssignment($event.target.value)"
                        @disabled($enrollmentId === '')
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm disabled:cursor-not-allowed disabled:bg-slate-100">
                        <option value="" @selected($assignmentId === '')>
                            Selecciona una asignatura
                        </option>
                        @foreach ($assignments as $assignment)
                            <option value="{{ $assignment->id }}" @selected($assignmentId === (string) $assignment->id)>
                                {{ $assignment->subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-2 rounded-lg bg-slate-100 p-3 text-xs text-slate-700">
                    <p>Inscripción seleccionada: {{ $enrollmentId ?: 'Ninguna' }}</p>
                    <p>Asignaturas encontradas: {{ $assignments->count() }}</p>
                    <p>
                        Grupo encontrado:
                        {{ $enrollment?->school_group_id ?? 'Ninguno' }}
                    </p>

                    @foreach ($assignments as $assignment)
                        <p>
                            {{ $assignment->id }} -
                            {{ $assignment->subject?->name ?? 'Sin nombre' }}
                        </p>
                    @endforeach
                </div>

                @if ($enrollmentId !== '' && $assignments->isEmpty())
                    <p class="mt-2 text-sm text-amber-700">
                        No hay asignaturas docentes registradas para este grupo.
                    </p>
                @endif

                @error('assignmentId')
                    <p class="mt-2 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Parcial --}}
            <div>
                <label for="correction-period" class="mb-2 block text-sm font-semibold text-slate-700">
                    Parcial publicado
                </label>
                <div wire:key="period-selector-{{ $enrollmentId ?: 'none' }}-{{ $assignmentId ?: 'none' }}">
                    <select id="correction-period" wire:change="selectPeriod($event.target.value)"
                        @disabled($assignmentId === '')
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm disabled:cursor-not-allowed disabled:bg-slate-100">
                        <option value="" @selected($periodId === '')>
                            Selecciona el parcial
                        </option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected($periodId === (string) $period->id)>
                                {{ $period->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('periodId')
                    <p class="mt-2 text-sm text-rose-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>
    </section>
    @if (
            $currentGrade !== null || (
                $enrollmentId !== ''
                && $assignmentId !== ''
                && $periodId !== ''
            )
        )

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-xl font-extrabold text-slate-900">
                Registrar corrección
            </h2>
            <div class="mt-5 rounded-xl bg-slate-50 p-5">
                <p class="text-sm text-slate-500">
                    Calificación actual
                </p>
                @if ($currentGrade)
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $currentGrade->grade }}
                    </p>
                @else
                    <p class="mt-2 text-lg font-bold text-amber-700">
                        Sin capturar
                    </p>
                @endif
            </div>
            <form x-data="{ confirming: false }" x-on:submit.prevent="
                            if (!confirming) {
                                confirming = true;

                                window.NantliAlerts.confirm({
                                    title: 'Confirmar corrección de calificación',
                                    message: 'Estás modificando una calificación de un periodo publicado. Esta operación quedará registrada en el historial de auditoría. ¿Deseas continuar?',
                                    confirmText: 'Sí, guardar corrección',
                                    danger: true
                                }).then(async (result) => {
                                    if (result.isConfirmed) {
                                        await $wire.saveCorrection();
                                    }
                                }).finally(() => {
                                    confirming = false;
                                });
                            }" class="mt-6 space-y-5">
                <div>
                    <label for="correction-grade" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nueva calificación
                    </label>
                    <input id="correction-grade" type="text" inputmode="decimal" wire:model="correctionGrade"
                        placeholder="Ejemplo: 9.0"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm sm:max-w-xs">
                    @error('correctionGrade')
                        <p role="alert" class="mt-2 text-sm text-rose-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="correction-reason" class="mb-2 block text-sm font-semibold text-slate-700">
                        Motivo de la corrección
                    </label>
                    <textarea id="correction-reason" wire:model="correctionReason" rows="4" maxlength="1000"
                        placeholder="Explica por qué se realiza esta corrección..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm"></textarea>
                    @error('correctionReason')
                        <p role="alert" class="mt-2 text-sm text-rose-700">
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-slate-500">
                        El motivo debe tener entre 10 y 1000 caracteres.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                    <p class="max-w-lg text-xs leading-5 text-slate-500">
                        Esta operación quedará registrada con tu usuario
                        y la fecha de modificación.
                    </p>
                    <button type="submit" x-bind:disabled="confirming" wire:loading.attr="disabled"
                        wire:target="saveCorrection"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45] disabled:opacity-50">
                        <span wire:loading.remove wire:target="saveCorrection">
                            Guardar corrección
                        </span>
                        <span wire:loading wire:target="saveCorrection">
                            Guardando...
                        </span>
                    </button>
                </div>
            </form>
        </section>
    @endif
</div>