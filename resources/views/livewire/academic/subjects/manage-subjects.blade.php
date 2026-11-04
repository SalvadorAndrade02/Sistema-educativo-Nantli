<div class="space-y-8">

    <div>
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-sky-700 hover:underline">
            Volver al panel
        </a>

        <h1 class="mt-4 text-3xl font-bold tracking-tight">
            Catálogo de asignaturas
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Administra las materias disponibles
            en tu institución.
        </p>
    </div>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div>
            <h2 class="text-xl font-bold">
                Registrar asignatura
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Registra la materia una sola vez.
                Después podrás vincularla a distintos planes de estudio.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label for="subject-code" class="mb-2 block text-sm font-semibold">
                    Clave de la asignatura
                </label>

                <input id="subject-code" type="text" wire:model="code" maxlength="50" placeholder="PROG-101"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">

                @error('code')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="subject-name" class="mb-2 block text-sm font-semibold">
                    Nombre
                </label>

                <input id="subject-name" type="text" wire:model="name" maxlength="180" placeholder="Programación I"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600">

                @error('name')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </div>

        <div>
            <label for="subject-description" class="mb-2 block text-sm font-semibold">
                Descripción (opcional)
            </label>

            <textarea id="subject-description" wire:model="description" rows="3"
                placeholder="Descripción general de la materia..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-600"></textarea>

            @error('description')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

            <p class="text-sm text-slate-500">
                La asignatura quedará activa en el catálogo.
            </p>

            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="cursor-pointer rounded-xl bg-[#15213d] px-6 py-3 font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-60">

                <span wire:loading.remove wire:target="save">
                    Guardar asignatura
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
                Asignaturas registradas
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Busca materias por clave o nombre.
            </p>

            <div class="mt-5">
                <label for="subject-search" class="sr-only">
                    Buscar asignaturas
                </label>

                <input id="subject-search" type="search" wire:model.live.debounce.350ms="search"
                    placeholder="Buscar asignatura..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-600 sm:max-w-sm">
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Clave</th>
                        <th class="px-6 py-4">Asignatura</th>
                        <th class="px-6 py-4">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($subjects as $subject)

                        <tr wire:key="subject-{{ $subject->id }}">

                            <td class="px-6 py-4 font-semibold">
                                {{ $subject->code }}
                            </td>

                            <td class="px-6 py-4">

                                <p class="font-medium">
                                    {{ $subject->name }}
                                </p>

                                @if ($subject->description)
                                    <p class="mt-1 max-w-lg text-xs text-slate-400">
                                        {{ $subject->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Activa
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-slate-400">

                                No se encontraron asignaturas.

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        @if ($subjects->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $subjects->links() }}
            </div>
        @endif

    </section>

</div>