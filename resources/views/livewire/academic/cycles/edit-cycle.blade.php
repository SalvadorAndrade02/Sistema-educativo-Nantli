<div class="space-y-7">

    <div>
        <a href="{{ route('academic.cycles.create') }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver a ciclos escolares
        </a>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Editar ciclo académico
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

        <section class="space-y-5">
            <div>
                <h2 class="text-xl font-bold">
                    Información general
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    La plantilla académica original se conservará.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="cycle-name" class="mb-2 block text-sm font-semibold">
                        Nombre del ciclo
                    </label>
                    <input id="cycle-name" type="text" wire:model="name"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cycle-code" class="mb-2 block text-sm font-semibold">
                        Código
                    </label>
                    <input id="cycle-code" type="text" wire:model="code"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">
                    @error('code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cycle-start" class="mb-2 block text-sm font-semibold">
                        Fecha de inicio
                    </label>
                    <input id="cycle-start" type="date" wire:model="startsAt"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">
                    @error('startsAt')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cycle-end" class="mb-2 block text-sm font-semibold">
                        Fecha de finalización
                    </label>
                    <input id="cycle-end" type="date" wire:model="endsAt"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">
                    @error('endsAt')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="space-y-5 border-t border-slate-100 pt-7">

            <div>
                <h2 class="text-xl font-bold">
                    Configuración académica
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Configura los periodos y el sistema de evaluación.
                </p>
            </div>

            <div class="rounded-xl bg-sky-50 p-4 text-sm text-sky-900">
                Actualmente existen
                <strong>{{ $registeredPeriods }}</strong>
                periodos registrados.

                Los cambios deben conservar la validez de sus fechas y posiciones.
            </div>

            <div class="grid gap-5 md:grid-cols-3">

                <div>
                    <label for="periods-count" class="mb-2 block text-sm font-semibold">
                        Cantidad de periodos
                    </label>

                    <select id="periods-count" wire:model="periodsCount"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>

                    @error('periodsCount')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="scale" class="mb-2 block text-sm font-semibold">
                        Escala máxima
                    </label>

                    <select id="scale" wire:model="scaleMax"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="10">0 a 10</option>
                        <option value="100">0 a 100</option>
                    </select>

                    @error('scaleMax')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="passing" class="mb-2 block text-sm font-semibold">
                        Mínimo aprobatorio
                    </label>

                    <input id="passing" type="number" min="0" step="0.1" wire:model="passingGrade"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('passingGrade')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="capture-mode" class="mb-2 block text-sm font-semibold">
                    Modalidad de captura
                </label>

                <select id="capture-mode" wire:model="captureMode"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                    <option value="direct">Captura directa</option>
                    <option value="weighted">Actividades ponderadas</option>
                    <option value="mixed">Captura mixta</option>
                </select>

                @error('captureMode')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-start gap-3 rounded-xl bg-slate-50 p-4">
                <input type="checkbox" wire:model="reviewRequired" class="mt-1 size-4 accent-sky-700">

                <span>
                    <span class="block text-sm font-semibold">
                        Revisión institucional obligatoria
                    </span>

                    <span class="mt-1 block text-sm text-slate-500">
                        Control escolar deberá aprobar las
                        calificaciones antes de publicarlas.
                    </span>
                </span>
            </label>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">
            <p class="text-sm text-slate-500">
                Los cambios solo se aplicarán a este ciclo.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('academic.cycles.create') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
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