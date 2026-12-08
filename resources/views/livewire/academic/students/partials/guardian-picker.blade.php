<div class="space-y-4" wire:key="guardian-existing-picker">
    @php
        $linkedIds = array_map(
            'intval',
            $linkedGuardianUserIds ?? []
        );
    @endphp

    {{-- Buscador --}}
    <div>
        <label for="guardian-directory-search" class="mb-2 block text-sm font-semibold text-slate-800">
            Buscar padre o tutor existente
        </label>

        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400"
                aria-hidden="true">
                &#9906;
            </span>

            <input id="guardian-directory-search" type="search" wire:model.live.debounce.300ms="guardianSearch"
                placeholder="Escribe nombre, usuario o correo..." autocomplete="off" class="w-full rounded-xl border border-slate-300 bg-white
                       py-3 pl-10 pr-4 text-sm outline-none transition
                       focus:border-[#145c55]
                       focus:ring-2 focus:ring-emerald-100">
        </div>

        <p class="mt-2 text-xs text-slate-500">
            Selecciona un familiar de la lista. Puedes buscarlo
            por nombre, correo electrónico o usuario institucional.
        </p>
    </div>

    <div wire:loading wire:target="guardianSearch" class="text-xs font-medium text-[#145c55]">
        Buscando familiares...
    </div>

    {{-- Resultados --}}
    <div class="max-h-80 divide-y divide-slate-100 overflow-y-auto
               rounded-xl border border-slate-200 bg-white">

        @forelse ($guardianOptions as $option)
            @php
                $userId = (int) $option->user_id;

                $alreadyLinked = in_array(
                    $userId,
                    $linkedIds,
                    true
                );

                $isSelected = $selectedGuardianUserId === $userId;

                $studentsCount = (int) ($option->students_count ?? 0);
            @endphp

            <button type="button" wire:key="guardian-option-{{ $userId }}"
                wire:click="selectExistingGuardian({{ $userId }})" @disabled($alreadyLinked) @class([
                    'flex w-full items-center justify-between gap-3
                                 p-4 text-left transition',

                    'hover:bg-emerald-50' => !$alreadyLinked,

                    'bg-emerald-50' => $isSelected && !$alreadyLinked,

                    'cursor-not-allowed bg-slate-50 opacity-60'
                    => $alreadyLinked,
                ])>
                <span class="min-w-0 flex-1">

                    <span class="block font-semibold text-slate-900">
                        {{ $option->display_name }}
                    </span>

                    <span class="mt-1 block text-xs text-slate-500">
                        Usuario: {{ $option->username }}
                    </span>

                    <span class="block break-all text-xs text-slate-500">
                        {{ $option->email }}
                    </span>

                    <span class="mt-2 block text-xs font-medium text-slate-600">
                        {{ $studentsCount }}
                        {{ $studentsCount === 1
            ? 'estudiante vinculado'
            : 'estudiantes vinculados' }}
                    </span>
                </span>

                {{-- Estado del familiar --}}
                <span class="shrink-0">

                    @if ($alreadyLinked)
                        <span class="inline-flex rounded-full bg-slate-200
                                           px-3 py-1.5 text-xs font-semibold
                                           text-slate-600">
                            Ya vinculado
                        </span>

                    @elseif ($isSelected)
                        <span class="inline-flex rounded-full bg-[#145c55]
                                           px-3 py-1.5 text-xs font-semibold
                                           text-white">
                            Seleccionado
                        </span>

                    @else
                        <span class="inline-flex rounded-full border
                                           border-emerald-200 px-3 py-1.5
                                           text-xs font-semibold text-[#145c55]">
                            Elegir
                        </span>
                    @endif

                </span>
            </button>

        @empty
            <div class="p-6 text-center">
                <p class="text-sm font-semibold text-slate-700">
                    No encontramos familiares
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Prueba con otro nombre, usuario o correo electrónico.
                </p>
            </div>
        @endforelse

    </div>

    <p class="text-xs text-slate-500">
        Se muestran hasta 50 resultados.
        Utiliza la búsqueda para encontrar otros familiares registrados.
    </p>

    {{-- Familiar seleccionado --}}
    @if (
            $selectedGuardian && !in_array(
                (int) $selectedGuardian->user_id,
                $linkedIds,
                true
            )
        )
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">

            <p class="text-xs font-semibold uppercase tracking-wide text-[#145c55]">
                Familiar seleccionado
            </p>

            <p class="mt-2 font-semibold text-slate-900">
                {{ $selectedGuardian->display_name }}
            </p>

            <p class="mt-1 text-sm text-slate-600">
                Usuario: {{ $selectedGuardian->username }}
            </p>

            <p class="mt-2 text-xs text-slate-600">
                Al guardar se vinculará este familiar con el estudiante.
                No se creará una nueva cuenta de acceso.
            </p>
        </div>
    @endif

    {{-- Errores de validación --}}
    @error('selectedGuardianUserId')
        <p role="alert" class="text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>