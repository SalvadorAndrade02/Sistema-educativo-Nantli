<div class="space-y-8">

    <div>
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver al panel
        </a>

        <h1 class="mt-4 text-3xl font-bold tracking-tight">
            Ciclos escolares
        </h1>

        <p class="mt-2 text-slate-500">
            Configura los ciclos académicos de tu institución.
        </p>
    </div>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="border-b border-slate-100 pb-6">
            <p class="text-xs font-semibold uppercase tracking-widest text-sky-700">
                Plantilla académica
            </p>

            <h2 class="mt-2 text-xl font-bold">
                Universidad
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Personaliza las reglas predeterminadas para
                un nuevo ciclo universitario.
            </p>
        </div>

        <section class="space-y-5">

            <h3 class="text-lg font-semibold">
                Información general
            </h3>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="cycle-name" class="mb-2 block text-sm font-semibold">
                        Nombre del ciclo
                    </label>

                    <input id="cycle-name" type="text" wire:model="name" placeholder="Agosto-Diciembre 2027"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cycle-code" class="mb-2 block text-sm font-semibold">
                        Código interno
                    </label>

                    <input id="cycle-code" type="text" wire:model="code" placeholder="UNI-2027-B"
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

            <h3 class="text-lg font-semibold">
                Configuración de evaluación
            </h3>

            <div class="grid gap-5 md:grid-cols-3">

                <div>
                    <label for="periods" class="mb-2 block text-sm font-semibold">
                        Número de periodos
                    </label>

                    <select id="periods" wire:model="periodsCount"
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

                    <option value="direct">
                        Captura directa por periodo
                    </option>

                    <option value="weighted">
                        Actividades ponderadas
                    </option>

                    <option value="mixed">
                        Captura mixta
                    </option>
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
                        Las calificaciones deberán ser aprobadas
                        antes de publicarse.
                    </span>
                </span>
            </label>

        </section>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-7">

            <p class="text-sm text-slate-500">
                El ciclo se guardará como borrador.
            </p>

            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="cursor-pointer rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-60">

                <span wire:loading.remove wire:target="save">
                    Guardar ciclo
                </span>

                <span wire:loading wire:target="save">
                    Guardando...
                </span>
            </button>

        </div>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <h2 class="text-lg font-bold">
                Ciclos registrados
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Historial de ciclos de tu institución.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Ciclo</th>
                        <th class="px-6 py-4">Nivel</th>
                        <th class="px-6 py-4">Fechas</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($cycles as $cycle)
                                        <tr>
                                            <td class="px-6 py-4">
                                                <p class="font-semibold">
                                                    {{ $cycle->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-400">
                                                    {{ $cycle->code }}
                                                </p>
                                            </td>

                                            <td class="px-6 py-4">
                                                {{ $cycle->template?->name ?? 'Sin plantilla' }}
                                            </td>

                                            <td class="px-6 py-4 text-slate-600">
                                                {{ $cycle->starts_at->format('d/m/Y') }}
                                                -
                                                {{ $cycle->ends_at->format('d/m/Y') }}
                                            </td>

                                            <td class="px-6 py-4">
                                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                                    {{ match ($cycle->status) {
                            'draft' => 'Borrador',
                            'active' => 'Activo',
                            'closed' => 'Cerrado',
                            default => 'Desconocido',
                        } }}
                                                </span>
                                            </td>


                                            <td class="px-6 py-4">
                                                <div class="flex flex-wrap items-center gap-2">

                                                    @if ($cycle->status === 'draft')
                                                                                <a href="{{ route('academic.cycles.edit', [
                                                            'cycle' => $cycle->id
                                                        ]) }}" class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-sky-700 transition hover:bg-slate-50">
                                                                                    Editar ciclo
                                                                                </a>
                                                    @endif

                                                    <a href="{{ route('academic.cycles.periods', [
                            'cycle' => $cycle->id
                        ]) }}" class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                                        Ver periodos
                                                    </a>

                                                </div>
                                            </td>


                                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                Todavía no hay ciclos registrados.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </section>

</div>