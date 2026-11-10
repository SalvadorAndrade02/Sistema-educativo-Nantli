@props([
    'name' => '',
    'program' => null,
    'group' => null,
    'selected' => false,
])

@php
    $parts = preg_split('/\s+/u', trim($name));

    $initials = collect($parts)
        ->filter()
        ->take(2)
        ->map(function ($part) {
            return mb_strtoupper(
                mb_substr($part, 0, 1)
            );
        })
        ->implode('');
@endphp

<div @class([
    'relative rounded-2xl border p-5 transition-all duration-200',
    'border-[#15213d] bg-slate-50 shadow-md ring-1 ring-[#15213d]' => $selected,
    'border-slate-200 bg-white hover:border-slate-300 hover:shadow-sm' => !$selected,
])>

    <div class="flex items-start justify-between gap-3">

        <div
            class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#15213d] text-sm font-bold text-white">
            {{ $initials }}
        </div>

        @if ($selected)
            <span class="inline-flex size-7 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                ✓
            </span>
        @endif

    </div>

    <div class="mt-4">

        <h3 class="text-base font-bold text-slate-900">
            {{ $name }}
        </h3>

        @if ($program)
            <p class="mt-2 text-sm text-slate-500">
                {{ $program }}
            </p>
        @endif

        @if ($group)
            <p class="mt-1 text-xs font-semibold text-slate-500">
                Grupo {{ $group }}
            </p>
        @endif

    </div>

    <div class="mt-5 border-t border-slate-100 pt-4">

        @if ($selected)
            <span class="text-xs font-bold text-emerald-700">
                Estudiante seleccionado
            </span>
        @else
            <span class="text-xs font-semibold text-[#15213d]">
                Consultar expediente
            </span>
        @endif

    </div>

</div>