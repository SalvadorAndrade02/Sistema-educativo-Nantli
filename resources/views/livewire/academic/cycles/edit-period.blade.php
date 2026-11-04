<div class="space-y-7">

    <div>
        <a href="{{ route('academic.cycles.periods', [
    'cycle' => $cycle->id
]) }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver a periodos
        </a>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Editar periodo
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    {{ $cycle->name }} · {{ $cycle->code }}
                </p>
            </div>

            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                Borrador
            </span>
        </div>
    </div>

    <form wire:submit="update" class="space-y-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="border-b border-slate-100 pb-6">
            <h2 class="text-xl font-bold">
                Información del periodo
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Modifica la configuración antes de activar
                el ciclo académico.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label for="edit-name" class="mb-2 block text-sm font-semibold">
                    Nombre del periodo
                </label>

                <input id="edit-name" type="text" wire:model="name"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="edit-position" class="mb-2 block text-sm font-semibold">
                    Número del periodo
                </label>

                <select id="edit-position" wire:model="position"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    @for ($i = 1; $i <= $maximum; $i++)
                        <option value="{{ $i }}">
                            Periodo {{ $i }}
                        </option>
                    @endfor
                </select>

                @error('position')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="edit-start" class="mb-2 block text-sm font-semibold">
                    Inicio académico
                </label>

                <input id="edit-start" type="date" wire:model="startsAt" min="{{ $cycle->starts_at->toDateString() }}"
                    max="{{ $cycle->ends_at->toDateString() }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                @error('startsAt')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="edit-end" class="mb-2 block text-sm font-semibold">
                    Fin académico
                </label>

                <input id="edit-end" type="date" wire:model="endsAt" min="{{ $cycle->starts_at->toDateString() }}"
                    max="{{ $cycle->ends_at->toDateString() }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                @error('endsAt')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="border-t border-slate-100 pt-7">

            <h3 class="text-lg font-semibold">
                Ventana de captura
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Establece las fechas permitidas para
                registrar las evaluaciones.
            </p>

            <div class="mt-5 grid gap-5 md:grid-cols-2">

                <div>
                    <label for="edit-capture-start" class="mb-2 block text-sm font-semibold">
                        Inicio de captura
                    </label>

                    <input id="edit-capture-start" type="date" wire:model="captureStartsAt"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('captureStartsAt')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit-capture-end" class="mb-2 block text-sm font-semibold">
                        Fin de captura
                    </label>

                    <input id="edit-capture-end" type="date" wire:model="captureEndsAt"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('captureEndsAt')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

            <p class="text-sm text-slate-500">
                Solo pueden editarse periodos en ciclos borrador.
            </p>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('academic.cycles.periods', [
    'cycle' => $cycle->id
]) }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit" wire:loading.attr="disabled" wire:target="update"
                    class="cursor-pointer rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-60">

                    <span wire:loading.remove wire:target="update">
                        Guardar cambios
                    </span>

                    <span wire:loading wire:target="update">
                        Guardando...
                    </span>
                </button>
            </div>
        </div>

    </form>
</div>