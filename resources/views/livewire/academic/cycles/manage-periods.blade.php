<div class="space-y-8">

    <div>
        <a href="{{ route('academic.cycles.create') }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver a ciclos escolares
        </a>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Periodos de evaluación
                </h1>

                <p class="mt-2 text-slate-500">
                    {{ $cycle->name }} · {{ $cycle->code }}
                </p>
            </div>

            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                {{ $cycle->status === 'draft' ? 'Borrador' : 'No editable' }}
            </span>
        </div>
    </div>

    <section class="grid gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Periodos configurados
            </p>

            <p class="mt-3 text-3xl font-bold">
                {{ $periods->count() }}
                <span class="text-base font-normal text-slate-400">
                    / {{ $maximum }}
                </span>
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Inicio del ciclo
            </p>

            <p class="mt-3 text-xl font-bold">
                {{ $cycle->starts_at->format('d/m/Y') }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Fin del ciclo
            </p>

            <p class="mt-3 text-xl font-bold">
                {{ $cycle->ends_at->format('d/m/Y') }}
            </p>
        </div>

    </section>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($cycle->status === 'draft' && $periods->count() < $maximum)

        <form wire:submit="save" class="space-y-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <div>
                <h2 class="text-xl font-bold">
                    Agregar periodo
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Define las fechas académicas y los límites
                    de captura de calificaciones.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="period-name" class="mb-2 block text-sm font-semibold">
                        Nombre del periodo
                    </label>

                    <input id="period-name" type="text" wire:model="name" placeholder="Primer parcial"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="period-position" class="mb-2 block text-sm font-semibold">
                        Número de periodo
                    </label>

                    <select id="period-position" wire:model="position"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                        <option value="">Selecciona un periodo</option>

                        @for ($i = 1; $i <= $maximum; $i++)
                            @if (!$periods->contains('position', $i))
                                <option value="{{ $i }}">
                                    Periodo {{ $i }}
                                </option>
                            @endif
                        @endfor
                    </select>

                    @error('position')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="period-start" class="mb-2 block text-sm font-semibold">
                        Inicio del periodo
                    </label>

                    <input id="period-start" type="date" wire:model="startsAt" min="{{ $cycle->starts_at->toDateString() }}"
                        max="{{ $cycle->ends_at->toDateString() }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('startsAt')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="period-end" class="mb-2 block text-sm font-semibold">
                        Fin del periodo
                    </label>

                    <input id="period-end" type="date" wire:model="endsAt" min="{{ $cycle->starts_at->toDateString() }}"
                        max="{{ $cycle->ends_at->toDateString() }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('endsAt')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="border-t border-slate-100 pt-6">

                <h3 class="text-lg font-semibold">
                    Ventana de captura
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Fechas durante las que los docentes
                    podrán registrar evaluaciones.
                </p>

                <div class="mt-5 grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="capture-start" class="mb-2 block text-sm font-semibold">
                            Inicio de captura
                        </label>

                        <input id="capture-start" type="date" wire:model="captureStartsAt"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('captureStartsAt')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="capture-end" class="mb-2 block text-sm font-semibold">
                            Cierre de captura
                        </label>

                        <input id="capture-end" type="date" wire:model="captureEndsAt"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('captureEndsAt')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

                <p class="text-sm text-slate-500">
                    Se guardará sin activar la captura.
                </p>

                <button type="submit" wire:loading.attr="disabled" wire:target="save"
                    class="cursor-pointer rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-60">

                    <span wire:loading.remove wire:target="save">
                        Guardar periodo
                    </span>

                    <span wire:loading wire:target="save">
                        Guardando...
                    </span>
                </button>

            </div>
        </form>

    @else

        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
            @if ($periods->count() >= $maximum)
                Ya configuraste todos los periodos previstos
                para este ciclo.
            @else
                Este ciclo ya no permite agregar periodos.
            @endif
        </div>

    @endif

    <section class="space-y-4">

        <h2 class="text-xl font-bold">
            Periodos registrados
        </h2>

        @forelse ($periods as $period)

            <article wire:key="grading-period-{{ $period->id }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">
                            Periodo {{ $period->position }}
                        </p>

                        <h3 class="mt-2 text-lg font-bold">
                            {{ $period->name }}
                        </h3>
                    </div>


                    <div class="flex flex-wrap items-center gap-3">

                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                            Borrador
                        </span>

                        @if ($cycle->status === 'draft')
                                        <a href="{{ route('academic.periods.edit', [
                                'period' => $period->id
                            ]) }}" class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-sky-700 transition hover:bg-slate-50">
                                            Editar periodo
                                        </a>
                        @endif

                    </div>

                </div>

                <div class="mt-5 grid gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-400">
                            Fechas académicas
                        </p>

                        <p class="mt-2 text-sm font-medium">
                            {{ $period->starts_at->format('d/m/Y') }}
                            al
                            {{ $period->ends_at->format('d/m/Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Captura de calificaciones
                        </p>

                        <p class="mt-2 text-sm font-medium">
                            {{ $period->capture_starts_at->format('d/m/Y') }}
                            al
                            {{ $period->capture_ends_at->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            </article>

        @empty

            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="font-semibold">
                    Aún no hay periodos
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Utiliza el formulario para registrar el primero.
                </p>
            </div>

        @endforelse

    </section>

</div>