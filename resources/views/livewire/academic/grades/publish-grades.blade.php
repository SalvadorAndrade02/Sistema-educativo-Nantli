<div class="mx-auto max-w-5xl space-y-6">

    <header>
        <a href="{{ route('institution.academic.cycles.index') }}"
            class="text-sm font-semibold text-[#145c55] hover:underline">
            ← Volver a ciclos escolares
        </a>

        <h1 class="mt-5 text-3xl font-bold text-slate-900">
            Publicación de calificaciones
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            {{ $cycle->name }} · {{ $cycle->code }}
        </p>
    </header>

    @error('publication')
        <p role="alert" class="text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        Esta función se encuentra en pruebas. Antes de publicar
        resultados oficiales es necesario revisar notas pendientes
        y bloquear ediciones posteriores de los docentes.
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <h2 class="text-lg font-bold text-slate-900">
            Parciales del ciclo
        </h2>

        <div class="mt-5 space-y-3">
            @forelse ($periods as $period)
                @php
                    $published = in_array(
                        (int) $period->id,
                        $publishedPeriodIds,
                        true
                    );
                @endphp

                <article wire:key="publication-period-{{ $period->id }}" class="rounded-xl border border-slate-200 p-4">

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-slate-900">
                                {{ $period->name }}
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $period->starts_at->format('d/m/Y') }}
                                –
                                {{ $period->ends_at->format('d/m/Y') }}
                            </p>
                        </div>


                        @php
                            $coverage = $gradeCoverage[$period->id] ?? [
                                'expected' => 0,
                                'captured' => 0,
                                'missing' => 0,
                            ];
                        @endphp

                        <div class="mt-3 flex flex-wrap gap-2">

                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                {{ $coverage['captured'] }}
                                / {{ $coverage['expected'] }}
                                calificaciones
                            </span>

                            @if ($coverage['missing'] > 0)
                                <span class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                                    {{ $coverage['missing'] }} pendientes
                                </span>
                            @elseif ($coverage['expected'] > 0)
                                <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    Captura completa
                                </span>
                            @else
                                <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                    Sin calificaciones esperadas
                                </span>
                            @endif

                        </div>


                        @if ($published)
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Publicado
                            </span>
                        @else
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                Sin publicar
                            </span>
                        @endif
                    </div>

                    @if (
                            !$published &&
                            $cycle->status === 'active'
                        )
                        @php
                            $canPublish = $coverage['expected'] > 0
                                && $coverage['captured'] === $coverage['expected']
                                && $coverage['missing'] === 0;
                        @endphp
                        <div class="mt-4 border-t border-slate-100 pt-4">

                            @if ($confirmationPeriodId === (string) $period->id)
                                <div class="rounded-xl bg-slate-50 p-4">
                                    <p class="text-sm font-semibold text-slate-800">
                                        ¿Confirmas la publicación de este parcial?
                                    </p>

                                    <p class="mt-2 text-sm text-slate-600">
                                        Al confirmar, las calificaciones de este parcial
                                        estarán disponibles para las familias autorizadas.
                                        Comprueba que todas las notas sean correctas,
                                        ya que posteriormente no podrán modificarse
                                        mediante la captura docente habitual.
                                    </p>

                                    <div class="mt-4 flex flex-wrap gap-2">
                                        <button type="button" wire:click="publish({{ $period->id }})" wire:loading.attr="disabled"
                                            class="rounded-xl bg-[#145c55] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-50">
                                            Confirmar publicación
                                        </button>

                                        <button type="button" wire:click="cancelPublication"
                                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                            @else
                                <button type="button" @disabled(!$canPublish) wire:click="requestPublication({{ $period->id }})"
                                    class="disabled:cursor-not-allowed disabled:opacity-40 rounded-xl border border-[#145c55] px-4 py-2.5 text-sm font-semibold text-[#145c55]">
                                    Publicar parcial
                                </button>
                            @endif

                        </div>
                    @endif

                </article>
            @empty
                <p class="text-sm text-slate-500">
                    Este ciclo todavía no tiene parciales.
                </p>
            @endforelse
        </div>
    </section>

</div>