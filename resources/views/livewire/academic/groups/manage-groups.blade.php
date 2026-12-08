<div class="space-y-8">

    <div>
        <a href="{{ route('institution.dashboard') }}" class="text-sm font-semibold text-[#145c55] hover:underline">
            Volver al panel
        </a>

        <h1 class="mt-4 text-3xl font-bold tracking-tight">
            Grupos universitarios
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Organiza los grupos de cada programa y ciclo académico.
        </p>
    </div>


    {{-- Acciones principales --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">

        <a href="{{ route('institution.academic.groups.study-plans') }}" class="inline-flex min-h-11 items-center justify-center
               rounded-xl border border-[#145c55]
               bg-white px-5 py-3 text-sm font-semibold
               text-[#145c55] transition hover:bg-emerald-50">
            Asignar planes de estudio
        </a>

        @if (!$showCreateForm)
            <button type="button" wire:click="openCreateForm" wire:loading.attr="disabled" wire:target="openCreateForm"
                class="inline-flex min-h-11 items-center justify-center
                       gap-2 rounded-xl bg-[#145c55]
                       px-5 py-3 text-sm font-semibold text-white
                       transition hover:bg-[#0f4a43] disabled:opacity-50">
                <span aria-hidden="true">+</span>
                Nuevo grupo
            </button>
        @endif

    </div>

    @if ($showCreateForm)
        <form wire:submit="save" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <div>
                <h2 class="text-xl font-bold">Registrar grupo</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Selecciona un ciclo en borrador y un programa activo.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="group-cycle" class="mb-2 block text-sm font-semibold">
                        Ciclo académico
                    </label>

                    <select id="group-cycle" wire:model.change="cycleId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Selecciona un ciclo</option>

                        @foreach ($cycles->where('status', 'draft') as $cycle)
                            <option value="{{ $cycle->id }}">
                                {{ $cycle->name }} · {{ $cycle->code }}
                            </option>
                        @endforeach
                    </select>

                    @error('cycleId')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="group-program" class="mb-2 block text-sm font-semibold">
                        Programa académico
                    </label>

                    <select id="group-program" wire:model.live="programId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Selecciona una carrera</option>

                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}">
                                {{ $program->name }} ({{ $program->code }})
                            </option>
                        @endforeach
                    </select>

                    @error('programId')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <div>
                    <label for="group-semester" class="mb-2 block text-sm font-semibold">
                        Semestre
                    </label>

                    @php
                        $selectedProgram = $programs->firstWhere(
                            'id',
                            (int) $programId
                        );

                        $totalSemesters = $selectedProgram
                            ? (int) $selectedProgram->total_semesters
                            : 0;
                    @endphp

                    <select id="group-semester" wire:key="semester-select-{{ $programId ?: 'none' }}" wire:model="semester"
                        @disabled(!$selectedProgram)
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 disabled:cursor-not-allowed disabled:bg-slate-100">
                        <option value="">
                            {{ $selectedProgram
            ? 'Selecciona el semestre'
            : 'Primero selecciona una carrera' }}
                        </option>

                        @for ($i = 1; $i <= $totalSemesters; $i++)
                            <option value="{{ $i }}">
                                {{ $i }}.º semestre
                            </option>
                        @endfor
                    </select>

                    @error('semester')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <div>
                    <label for="group-code" class="mb-2 block text-sm font-semibold">
                        Clave del grupo
                    </label>

                    <input id="group-code" type="text" wire:model="code" maxlength="20" placeholder="A"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#145c55]">

                    <p class="mt-1 text-xs text-slate-400">
                        Ejemplo: A, B, C o M1.
                    </p>

                    @error('code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="group-shift" class="mb-2 block text-sm font-semibold">
                        Turno
                    </label>

                    <select id="group-shift" wire:model="shift"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="morning">Matutino</option>
                        <option value="afternoon">Vespertino</option>
                        <option value="mixed">Mixto</option>
                    </select>

                    @error('shift')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>


            <div class="flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-slate-500">
                    El grupo quedará asociado al ciclo seleccionado.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">

                    <button type="button" wire:click="cancelCreateForm" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex min-h-11 items-center justify-center
                           rounded-xl border border-slate-300 bg-white
                           px-5 py-3 text-sm font-semibold text-slate-700
                           transition hover:bg-slate-50 disabled:opacity-50">
                        Cancelar
                    </button>

                    <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex min-h-11 items-center justify-center
                           rounded-xl bg-[#145c55] px-6 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-[#0f4a43]
                           disabled:opacity-60">
                        <span wire:loading.remove wire:target="save">
                            Guardar grupo
                        </span>

                        <span wire:loading wire:target="save">
                            Guardando...
                        </span>
                    </button>

                </div>
            </div>

        </form>
    @endif
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <h2 class="text-xl font-bold">Grupos registrados</h2>
            <p class="mt-1 text-sm text-slate-500">
                Consulta la organización académica por ciclo y programa.
            </p>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <select wire:model.live="filterCycle" aria-label="Filtrar por ciclo"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="">Todos los ciclos</option>
                    @foreach ($cycles as $cycle)
                        <option value="{{ $cycle->id }}">
                            {{ $cycle->code }}
                        </option>
                    @endforeach
                </select>

                <select wire:model.live="filterProgram" aria-label="Filtrar por programa"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="">Todos los programas</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}">
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Grupo</th>
                        <th class="px-6 py-4">Programa</th>
                        <th class="px-6 py-4">Ciclo</th>
                        <th class="px-6 py-4">Turno</th>
                        <th class="px-6 py-4">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($groups as $group)
                                        <tr wire:key="school-group-{{ $group->id }}">
                                            <td class="px-6 py-4">
                                                <p class="font-semibold">
                                                    {{ $group->semester }}-{{ $group->code }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-400">
                                                    {{ $group->semester }}.º semestre
                                                </p>
                                            </td>

                                            <td class="px-6 py-4">
                                                <p>{{ $group->studyProgram->name }}</p>
                                                <p class="mt-1 text-xs text-slate-400">
                                                    {{ $group->studyProgram->code }}
                                                </p>
                                            </td>

                                            <td class="px-6 py-4">
                                                {{ $group->academicCycle->code }}
                                            </td>

                                            <td class="px-6 py-4">
                                                {{ match ($group->shift) {
                            'morning' => 'Matutino',
                            'afternoon' => 'Vespertino',
                            'mixed' => 'Mixto',
                            default => 'Sin definir'
                        } }}
                                            </td>

                                            <td class="px-6 py-4">
                                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    Activo
                                                </span>
                                            </td>
                                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                No hay grupos registrados para estos filtros.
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