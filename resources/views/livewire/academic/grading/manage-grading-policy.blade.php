<div class="mx-auto max-w-5xl space-y-7">


    <a href="{{ route('academic.center', [
    'cycle' => $selectedCycleId ?: null,
]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-700 transition hover:text-sky-900">

        <span aria-hidden="true">←</span>
        Volver al Centro académico
    </a>


    <header>
        <p class="text-sm font-semibold text-sky-700">
            Gestión académica
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Reglas de evaluación
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Configura la escala de calificaciones, la nota
            aprobatoria y la ponderación de cada periodo.
        </p>
    </header>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <label for="grading-cycle" class="mb-2 block text-sm font-semibold text-slate-900">
            Ciclo escolar
        </label>

        <select id="grading-cycle" wire:model.change.live="selectedCycleId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

            <option value="">Selecciona un ciclo</option>

            @foreach ($cycles as $availableCycle)
                <option value="{{ $availableCycle->id }}">
                    {{ $availableCycle->name }}
                    · {{ $availableCycle->code }}
                </option>
            @endforeach
        </select>

    </section>

    @if ($cycle)

        <form wire:submit="save" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <div class="flex flex-wrap items-start justify-between gap-3">

                <div>
                    <h2 class="text-xl font-bold">
                        Configuración del ciclo
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $cycle->name }}
                    </p>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $cycle->status === 'draft'
            ? 'bg-amber-50 text-amber-700'
            : 'bg-emerald-50 text-emerald-700' }}">
                    {{ $cycle->status === 'draft'
            ? 'En preparación'
            : 'Ciclo activo' }}
                </span>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div>
                    <label for="grading-min" class="mb-2 block text-sm font-semibold">
                        Calificación mínima
                    </label>

                    <input id="grading-min" type="number" min="0" max="9999" step="0.01" wire:model="minimumGrade"
                        @disabled(!$canEditPolicy)
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 disabled:bg-slate-50">

                    @error('minimumGrade')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="grading-max" class="mb-2 block text-sm font-semibold">
                        Calificación máxima
                    </label>

                    <input id="grading-max" type="number" min="0" max="9999" step="0.01" wire:model="maximumGrade"
                        @disabled(!$canEditPolicy)
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 disabled:bg-slate-50">

                    @error('maximumGrade')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="grading-pass" class="mb-2 block text-sm font-semibold">
                        Nota aprobatoria
                    </label>

                    <input id="grading-pass" type="number" min="0" max="9999" step="0.01" wire:model="passingGrade"
                        @disabled(!$canEditPolicy)
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 disabled:bg-slate-50">

                    @error('passingGrade')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="grading-decimals" class="mb-2 block text-sm font-semibold">
                        Decimales
                    </label>

                    <select id="grading-decimals" wire:model="decimalPlaces" @disabled(!$canEditPolicy)
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:bg-slate-50">

                        <option value="0">Sin decimales</option>
                        <option value="1">1 decimal</option>
                        <option value="2">2 decimales</option>
                    </select>

                    @error('decimalPlaces')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-slate-100 pt-6">

                <h3 class="text-lg font-bold text-slate-900">
                    Ponderación de periodos
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Define qué porcentaje representa cada periodo
                    en el promedio final.
                </p>

                <div class="mt-5 space-y-3">

                    @forelse (
                            $cycle->gradingPeriods->sortBy('id') as $period
                        )

                        <div wire:key="policy-period-{{ $period->id }}"
                            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">

                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900">
                                    {{ $period->name }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">

                                <input type="number" min="0" max="100" step="1" aria-label="Ponderación de {{ $period->name }}"
                                    wire:model="periodWeights.{{ $period->id }}" @disabled(!$canEditPolicy)
                                    class="w-24 rounded-xl border border-slate-300 px-3 py-2 text-right disabled:bg-slate-50">

                                <span class="text-sm text-slate-500">
                                    %
                                </span>
                            </div>

                        </div>

                    @empty

                        <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                            Este ciclo todavía no tiene periodos configurados.
                        </p>

                    @endforelse
                </div>

                @error('periodWeights')
                    <p class="mt-3 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @error('periodWeights.*')
                    <p class="mt-3 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                <div class="mt-5 flex items-center justify-between rounded-xl bg-slate-50 p-4">

                    <span class="text-sm font-semibold">
                        Ponderación total
                    </span>

                    <span class="text-lg font-bold text-slate-900">
                        {{ array_sum(array_map('intval', $periodWeights)) }}%
                    </span>
                </div>
            </div>

            @if (!$canEditPolicy)

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="font-semibold text-amber-800">
                        Configuración de solo lectura
                    </p>

                    <p class="mt-2 text-sm text-amber-700">
                        El ciclo ya está activo y sus reglas
                        de evaluación no pueden modificarse.
                    </p>
                </div>

            @else

                <div class="flex justify-end border-t border-slate-100 pt-6">

                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">

                        Guardar reglas de evaluación
                    </button>
                </div>

            @endif

        </form>

    @else

        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">

            <p class="font-semibold">
                Selecciona un ciclo escolar
            </p>

            <p class="mt-2 text-sm text-slate-500">
                Aquí aparecerán las reglas y los periodos
                que podrás configurar.
            </p>
        </div>

    @endif

</div>