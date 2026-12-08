<div class="mx-auto max-w-7xl space-y-7">

    {{-- Encabezado --}}
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <a href="{{ route('institution.dashboard') }}" class="text-sm font-semibold text-[#145c55] hover:underline">
                ← Volver al panel institucional
            </a>

            <p class="mt-5 text-sm font-semibold text-[#145c55]">
                Organización escolar
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                Grados y grupos
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Administra los grupos escolares de
                {{ config('education_levels.' . $institution->education_level . '.name') }}.
            </p>
        </div>

        @if (!$showCreateForm)
            <button type="button" wire:click="openCreateForm" wire:loading.attr="disabled" wire:target="openCreateForm"
                class="inline-flex min-h-11 items-center justify-center gap-2
                           rounded-xl bg-[#145c55] px-5 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-[#0f4a43] disabled:opacity-50">
                <span aria-hidden="true">+</span>
                Nuevo grupo
            </button>
        @endif

    </header>

    {{-- Formulario bajo demanda --}}
    @if ($showCreateForm)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Registrar grupo escolar
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Selecciona el ciclo, grado y turno.
                    El grupo quedará asociado a esta institución.
                </p>
            </div>

            <form wire:submit="save" class="space-y-6">

                <div class="grid gap-5 md:grid-cols-2">

                    {{-- Ciclo --}}
                    <div class="md:col-span-2">
                        <label for="basic-group-cycle" class="mb-2 block text-sm font-semibold text-slate-700">
                            Ciclo escolar
                        </label>

                        <select id="basic-group-cycle" wire:model="cycleId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Selecciona un ciclo</option>

                            @foreach ($cycles->where('status', 'draft') as $cycle)
                                <option value="{{ $cycle->id }}">
                                    {{ $cycle->name }} · {{ $cycle->code }}
                                </option>
                            @endforeach
                        </select>

                        @error('cycleId')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Grado --}}
                    <div>
                        <label for="basic-group-grade" class="mb-2 block text-sm font-semibold text-slate-700">
                            Grado escolar
                        </label>

                        <select id="basic-group-grade" wire:model="grade"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Selecciona el grado</option>

                            @foreach ($grades as $availableGrade)
                                <option value="{{ $availableGrade }}">
                                    {{ $availableGrade }}.º grado
                                </option>
                            @endforeach
                        </select>

                        @error('grade')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Grupo --}}
                    <div>
                        <label for="basic-group-code" class="mb-2 block text-sm font-semibold text-slate-700">
                            Clave del grupo
                        </label>

                        <input id="basic-group-code" type="text" wire:model="code" maxlength="20" placeholder="Ej. A, B, C"
                            class="w-full rounded-xl border border-slate-300
                                       px-4 py-3 uppercase outline-none
                                       focus:border-[#145c55]
                                       focus:ring-2 focus:ring-emerald-100">

                        @error('code')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Turno --}}
                    <div class="md:col-span-2">
                        <label for="basic-group-shift" class="mb-2 block text-sm font-semibold text-slate-700">
                            Turno
                        </label>

                        <select id="basic-group-shift" wire:model="shift"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-sm">
                            <option value="morning">Matutino</option>
                            <option value="afternoon">Vespertino</option>
                            <option value="mixed">Mixto</option>
                        </select>

                        @error('shift')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <button type="button" wire:click="cancelCreateForm" wire:loading.attr="disabled" wire:target="save"
                        class="min-h-11 rounded-xl border border-slate-300
                                   bg-white px-5 py-3 text-sm font-semibold
                                   text-slate-700 transition hover:bg-slate-50">
                        Cancelar
                    </button>

                    <button type="submit" wire:loading.attr="disabled" wire:target="save" class="min-h-11 rounded-xl bg-[#145c55]
                                   px-6 py-3 text-sm font-semibold text-white
                                   transition hover:bg-[#0f4a43]
                                   disabled:opacity-50">
                        <span wire:loading.remove wire:target="save">
                            Guardar grupo
                        </span>

                        <span wire:loading wire:target="save">
                            Guardando...
                        </span>
                    </button>

                </div>

            </form>
        </section>
    @endif

    {{-- Listado permanente --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5 sm:p-7">

            <h2 class="text-xl font-bold text-slate-900">
                Grupos registrados
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Consulta los grupos organizados por ciclo y grado.
            </p>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">

                <select wire:model.live="filterCycle" aria-label="Filtrar por ciclo escolar"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="">Todos los ciclos</option>

                    @foreach ($cycles as $cycle)
                        <option value="{{ $cycle->id }}">
                            {{ $cycle->name }}
                        </option>
                    @endforeach
                </select>

                <select wire:model.live="filterGrade" aria-label="Filtrar por grado escolar"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="">Todos los grados</option>

                    @foreach ($grades as $availableGrade)
                        <option value="{{ $availableGrade }}">
                            {{ $availableGrade }}.º grado
                        </option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Grupo</th>
                        <th class="px-5 py-4 font-semibold">Ciclo escolar</th>
                        <th class="px-5 py-4 font-semibold">Turno</th>
                        <th class="px-5 py-4 font-semibold">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($groups as $group)
                                        <tr wire:key="basic-group-{{ $group->id }}">

                                            <td class="px-5 py-4">
                                                <p class="font-semibold text-slate-900">
                                                    {{ $group->grade }}.º {{ $group->code }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ $group->grade }}.º grado
                                                </p>
                                            </td>

                                            <td class="px-5 py-4 text-slate-600">
                                                {{ $group->academicCycle?->name ?? 'Sin ciclo' }}
                                            </td>

                                            <td class="px-5 py-4 text-slate-600">
                                                {{ match ($group->shift) {
                            'morning' => 'Matutino',
                            'afternoon' => 'Vespertino',
                            'mixed' => 'Mixto',
                            default => 'Sin definir',
                        } }}
                                            </td>

                                            <td class="px-5 py-4">
                                                <span @class([
                                                    'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                                    'bg-emerald-50 text-emerald-700' => $group->status === 'active',
                                                    'bg-slate-100 text-slate-600' => $group->status !== 'active',
                                                ])>
                                                    {{ $group->status === 'active'
                            ? 'Activo'
                            : 'Inactivo' }}
                                                </span>
                                            </td>

                                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center">
                                <p class="font-semibold text-slate-800">
                                    Todavía no hay grupos registrados
                                </p>

                                <p class="mt-2 text-sm text-slate-500">
                                    Utiliza «Nuevo grupo» para comenzar
                                    a organizar este ciclo escolar.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($groups->hasPages())
            <div class="border-t border-slate-100 p-5">
                {{ $groups->links() }}
            </div>
        @endif

    </section>

</div>