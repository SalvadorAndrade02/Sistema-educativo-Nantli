<div class="space-y-8">

    <div>
        <a href="{{ request()->routeIs('institution.*') ? route('institution.dashboard') : route('dashboard') }}"
            class="text-sm font-semibold text-[#145c55] hover:underline">
            Volver al panel
        </a>

        <div class="mt-5">
            <h1 class="text-3xl font-bold tracking-tight">
                Programas académicos
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                @if ($educationLevel === 'high_school')
                    Administra los programas de bachillerato
                    disponibles en tu institución.
                @else
                    Administra las carreras universitarias
                    disponibles en tu institución.
                @endif
            </p>
        </div>
    </div>

    <form wire:submit="save" class="space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="border-b border-slate-100 pb-5">
            <h2 class="text-xl font-bold">
                Registrar programa
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Los programas podrán utilizarse en diferentes
                ciclos académicos.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label for="program-name" class="mb-2 block text-sm font-semibold">
                    {{ $educationLevel === 'high_school'
    ? 'Nombre del programa'
    : 'Nombre de la carrera' }}
                </label>

                <input id="program-name" type="text" wire:model="name"
                    placeholder="{{ $educationLevel === 'high_school' ? 'Ej. Bachillerato General' : 'Ej. Ingeniería en Sistemas Computacionales' }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#145c55]">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="program-code" class="mb-2 block text-sm font-semibold">
                    Clave del programa
                </label>

                <input id="program-code" type="text" wire:model="code"
                    placeholder="{{ $educationLevel === 'high_school' ? 'BACH' : 'ISC' }}"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#145c55]">

                @error('code')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="program-semesters" class="mb-2 block text-sm font-semibold">
                    Duración en semestres
                </label>

                <select id="program-semesters" wire:model="totalSemesters"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">
                            {{ $i }} {{ $i === 1 ? 'semestre' : 'semestres' }}
                        </option>
                    @endfor
                </select>

                @error('totalSemesters')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <div>
            <label for="program-description" class="mb-2 block text-sm font-semibold">
                Descripción (opcional)
            </label>

            <textarea id="program-description" wire:model="description" rows="3"
                placeholder="Descripción general del programa académico..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#145c55]"></textarea>

            @error('description')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

            <p class="text-sm text-slate-500">
                El programa se registrará como activo.
            </p>

            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="cursor-pointer rounded-xl bg-[#145c55] px-6 py-3 font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-60">

                <span wire:loading.remove wire:target="save">
                    Guardar programa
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
                Programas registrados
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ $educationLevel === 'high_school'
    ? 'Programas de bachillerato registrados en esta institución.'
    : 'Carreras disponibles en esta institución.' }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Programa</th>
                        <th class="px-6 py-4">Clave</th>
                        <th class="px-6 py-4">Duración</th>
                        <th class="px-6 py-4">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($programs as $program)
                        <tr wire:key="program-{{ $program->id }}">
                            <td class="px-6 py-4">
                                <p class=" font-semibold">
                                    {{ $program->name }}
                                </p>

                                @if ($program->description)
                                    <p class="mt-1 max-w-sm text-xs text-slate-400">
                                        {{ $program->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                {{ $program->code }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $program->total_semesters }}
                                semestres
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Activo
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                                Todavía no hay programas académicos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($programs->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $programs->links() }}
        </div> @endif
    </section>

</div>