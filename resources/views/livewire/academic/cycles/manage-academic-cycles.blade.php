<div class="mx-auto max-w-7xl space-y-7">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <a href="{{ route('institution.dashboard') }}" class="text-sm font-semibold text-[#145c55] hover:underline">
                ← Volver al panel institucional
            </a>
            <p class="mt-5 text-sm font-semibold text-[#145c55]">
                Gestión académica
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                Ciclos escolares
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Crea, consulta y prepara los ciclos de tu institución.
            </p>
        </div>

        @if (!$showCreateForm)
            <button type="button" wire:click="openCreateForm"
                class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
                + Nuevo ciclo escolar
            </button>
        @endif
    </header>

    {{-- Formulario de creación --}}
    @if ($showCreateForm)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Crear ciclo escolar
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Registra los datos generales. Los grupos, parciales
                    y docentes se configurarán después.
                </p>
            </div>

            <form wire:submit="createCycle" class="space-y-6">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="cycle-name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre del ciclo
                        </label>

                        <input id="cycle-name" type="text" wire:model="name" maxlength="150"
                            placeholder="Ej. Ciclo Escolar 2027-B"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cycle-code" class="mb-2 block text-sm font-semibold text-slate-700">
                            Clave del ciclo
                        </label>
                        <input id="cycle-code" type="text" wire:model="code" maxlength="30" placeholder="Ej. 2027-B"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 uppercase">

                        <p class="mt-2 text-xs text-slate-500">
                            La clave debe ser única dentro de tu institución.
                        </p>
                        @error('code')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cycle-start" class="mb-2 block text-sm font-semibold text-slate-700">
                            Fecha de inicio
                        </label>
                        <input id="cycle-start" type="date" wire:model="startsAt"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">
                        @error('startsAt')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cycle-end" class="mb-2 block text-sm font-semibold text-slate-700">
                            Fecha de término
                        </label>
                        <input id="cycle-end" type="date" wire:model="endsAt"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('endsAt')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cycle-periods" class="mb-2 block text-sm font-semibold text-slate-700">
                            Número de periodos de evaluación
                        </label>
                        <select id="cycle-periods" wire:model="periodsCount"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-xs">
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}">
                                    {{ $i }}
                                    {{ $i === 1 ? 'periodo' : 'periodos' }}
                                </option>
                            @endfor
                        </select>
                        @error('periodsCount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                    <p class="text-sm font-semibold text-emerald-900">
                        ¿Qué sucederá al guardar?
                    </p>
                    <p class="mt-2 text-sm leading-6 text-emerald-800">
                        El ciclo se registrará como borrador usando
                        la configuración académica de tu institución.

                        @if ($institution->education_level === 'university')
                            Podrás reutilizar carreras y planes existentes.
                        @else
                            La configuración de grados, grupos y evaluaciones
                            se habilitará conforme completemos el soporte de este nivel.
                        @endif

                        No se copiarán alumnos ni calificaciones.
                    </p>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                    <button type="button" wire:click="cancelCreateForm"
                        class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">
                        Cancelar
                    </button>

                    <button type="submit" wire:loading.attr="disabled" wire:target="createCycle"
                        class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-50">
                        Crear ciclo escolar
                    </button>
                </div>
            </form>
        </section>
    @endif

    {{-- Listado de ciclos --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">
                Ciclos registrados
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Selecciona un ciclo para consultar su configuración.
            </p>
        </div>

        <div class="space-y-3">
            @forelse ($cycles as $cycle)
                <article wire:key="academic-cycle-{{ $cycle->id }}"
                    class="rounded-xl border border-slate-200 p-4 transition hover:border-slate-300 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-slate-900">
                                {{ $cycle->name }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $cycle->code }}
                            </p>

                            <p class="mt-3 text-xs text-slate-500">
                                {{ $cycle->starts_at?->format('d/m/Y') }}
                                –
                                {{ $cycle->ends_at?->format('d/m/Y') }}
                            </p>
                        </div>

                        <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-emerald-50 text-emerald-700' => $cycle->status === 'active', 'bg-amber-50 text-amber-800' => $cycle->status === 'draft', 'bg-slate-100 text-slate-700' => !in_array($cycle->status, ['draft', 'active']),])>
                            {{ match ($cycle->status) { 'active' => 'Activo', 'draft' => 'En preparación', default => 'Inactivo', } }}
                        </span>
                    </div>

                    <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                        @if ($institution->education_level === 'university')
                                    <a href="{{ route('institution.academic.cycles.prepare', ['cycle' => $cycle->id]) }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-[#145c55] px-4 py-2.5 text-sm font-semibold text-[#145c55]  transition hover:bg-emerald-50">
                                        {{ $cycle->status === 'draft'
                            ? 'Continuar configuración'
                            : 'Administrar ciclo' }}
                                    </a>
                        @else
                            <span class="inline-flex items-center rounded-xl  bg-slate-100 px-4 py-2.5  text-xs font-semibold text-slate-600">
                                Configuración académica pendiente
                            </span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <p class="font-semibold text-slate-800">
                        Todavía no existen ciclos escolares
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Comienza creando el primer ciclo
                        de tu institución.
                    </p>
                </div>
            @endforelse
        </div>
    </section>
</div>