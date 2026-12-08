<div class="mx-auto max-w-5xl space-y-7">


    <a href="{{ route('institution.academic.cycles.index') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
        <span aria-hidden="true">←</span>
        Volver a ciclos escolares
    </a>


    <header>
        <p class="text-sm font-semibold text-emerald-700">
            Gestión académica
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Activación del ciclo escolar
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Revisa que la estructura académica esté preparada
            antes de comenzar las operaciones del ciclo.
        </p>
    </header>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold">
            Seleccionar ciclo escolar
        </h2>

        <label for="activation-cycle" class="mt-5 mb-2 block text-sm font-semibold">
            Ciclo
        </label>

        <select id="activation-cycle" wire:model.change.live="selectedCycleId"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

            <option value="">Selecciona un ciclo</option>

            @foreach ($cycles as $availableCycle)
                    <option value="{{ $availableCycle->id }}">
                        {{ $availableCycle->name }}
                        · {{ $availableCycle->code }}
                        · {{ $availableCycle->status === 'active'
                ? 'Activo'
                : 'Borrador' }}
                    </option>
            @endforeach
        </select>
    </section>

    @if ($cycle && $review)

        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h2 class="text-xl font-bold">
                        Resultado de la revisión
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $cycle->name }}
                        · {{ $cycle->code }}
                    </p>
                </div>

                @if ($cycle->status === 'active')
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Ciclo activo
                    </span>
                @elseif ($review['ready'])
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Listo para activar
                    </span>
                @else
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        Requiere correcciones
                    </span>
                @endif

            </div>

            <div class="grid gap-4 sm:grid-cols-3">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">
                        Grupos registrados
                    </p>

                    <p class="mt-2 text-3xl font-bold">
                        {{ $review['groups_count'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">
                        Periodos requeridos
                    </p>

                    <p class="mt-2 text-3xl font-bold">
                        {{ $review['periods_expected'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">
                        Periodos configurados
                    </p>

                    <p class="mt-2 text-3xl font-bold">
                        {{ $review['periods_configured'] }}
                    </p>
                </div>
            </div>

            @if (count($review['errors']) > 0)

                <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                    <h3 class="font-bold text-red-800">
                        Problemas que impiden la activación
                    </h3>

                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-red-700">
                        @foreach ($review['errors'] as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            @else

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                    <p class="font-semibold text-emerald-800">
                        La estructura académica cumple las comprobaciones obligatorias.
                    </p>
                </div>

            @endif

            @if (count($review['warnings']) > 0)

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <h3 class="font-bold text-amber-800">
                        Pendientes operativos
                    </h3>

                    <p class="mt-2 text-sm text-amber-700">
                        Estos pendientes no impiden activar el ciclo.
                    </p>

                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-amber-700">
                        @foreach ($review['warnings'] as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                </div>

            @endif

            @error('activation')
                <p class="text-sm text-red-700" role="alert">
                    {{ $message }}
                </p>
            @enderror

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">

                <p class="max-w-lg text-sm text-slate-500">
                    Una vez activado, el ciclo quedará habilitado
                    para las siguientes etapas de operación académica.
                </p>

                <button type="button" x-data="{ confirming: false }"
                    x-bind:disabled="confirming || @js(!$review['ready'] || $cycle->status !== 'draft')" x-on:click="
            if (!confirming) {
                confirming = true;

                window.NantliAlerts.confirm({
                    title: 'Activar ciclo escolar',
                    message: '¿Confirmas que la configuración académica está completa? Al activar este ciclo comenzará su operación y algunas configuraciones quedarán bloqueadas.',
                    confirmText: 'Sí, activar ciclo',
                    danger: false
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        await $wire.activate();
                    }
                }).finally(() => {
                    confirming = false;
                });
            }
        " wire:loading.attr="disabled" wire:target="activate" @disabled(!$review['ready'] || $cycle->status !== 'draft')
                    class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:cursor-not-allowed disabled:opacity-40">

                    <span wire:loading.remove wire:target="activate">
                        {{ $cycle->status === 'active'
            ? 'Ciclo activado'
            : 'Activar ciclo escolar' }}
                    </span>

                    <span wire:loading wire:target="activate">
                        Activando ciclo...
                    </span>
                </button>
            </div>

        </section>

    @else

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">

            <p class="font-semibold text-slate-800">
                Selecciona un ciclo para revisar su configuración
            </p>

            <p class="mt-2 text-sm text-slate-500">
                El sistema mostrará los requisitos obligatorios
                y los pendientes que todavía puedes resolver.
            </p>
        </section>

    @endif

</div>