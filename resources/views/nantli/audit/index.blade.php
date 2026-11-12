@extends('nantli.layouts.app')

@section('title', 'Registro de actividad | Nantli Soluciones')
@section('header', 'Registro de actividad')

@section('content')

    @php
        $actionLabels = [
            'institution.suspended' => 'Institución suspendida',
            'institution.reactivated' => 'Institución reactivada',
            'institution.archived' => 'Institución archivada',
        ];
    @endphp

    <div class="space-y-7">

        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-sky-700">
                Seguridad y trazabilidad
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Registro de actividad
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                Consulta las operaciones administrativas registradas
                en la consola de Nantli Soluciones.
            </p>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-[#15213d]">
                    Historial administrativo
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Las fechas se muestran en horario del centro de México.
                </p>
            </div>

            <form method="GET" action="{{ route('nantli.audit.index') }}"
                class="grid gap-3 border-b border-slate-100 p-5 sm:p-6 lg:grid-cols-4">
                <div>
                    <label for="action" class="mb-2 block text-xs font-semibold text-slate-600">
                        Acción
                    </label>
                    <select id="action" name="action"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                        <option value="all">Todas las acciones</option>

                        @foreach ($actionLabels as $value => $label)
                            <option value="{{ $value }}" @selected($action === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="mb-2 block text-xs font-semibold text-slate-600">
                        Desde
                    </label>
                    <input id="date_from" name="date_from" type="date" value="{{ $dateFrom }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="date_to" class="mb-2 block text-xs font-semibold text-slate-600">
                        Hasta
                    </label>
                    <input id="date_to" name="date_to" type="date" value="{{ $dateTo }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                        class="w-full rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                        Aplicar filtros
                    </button>
                </div>
            </form>

            <div class="divide-y divide-slate-100">

                @forelse ($logs as $log)
                    <article class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-start sm:px-6">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#edf1f7] text-[#15213d]">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2M12 3a9 9 0 1 1-9 9" />
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="font-bold text-[#15213d]">
                                {{ $actionLabels[$log->action] ?? $log->action }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-600">
                                Responsable:
                                <span class="font-semibold">
                                    {{ $log->actor?->name ?? 'Usuario no disponible' }}
                                </span>
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2 text-xs text-slate-500">

                                <span class="rounded-lg bg-slate-100 px-3 py-1.5">
                                    {{ $log->subject_type === 'institution' ? 'Institución' : 'Registro administrativo' }}
                                    #{{ $log->subject_id }}
                                </span>

                                @if (!empty($log->details['cct']))
                                    <span class="rounded-lg bg-slate-100 px-3 py-1.5">
                                        CCT: {{ $log->details['cct'] }}
                                    </span>
                                @endif

                                @if (!empty($log->details['previous_status']) && !empty($log->details['new_status']))
                                    <span class="rounded-lg bg-slate-100 px-3 py-1.5">
                                        {{ $log->details['previous_status'] }}
                                        →
                                        {{ $log->details['new_status'] }}
                                    </span>
                                @endif

                            </div>
                        </div>

                        <div class="shrink-0 text-xs text-slate-500 sm:text-right">
                            <p class="font-semibold">
                                {{ $log->created_at?->copy()->timezone('America/Mexico_City')->format('d/m/Y') }}
                            </p>

                            <p class="mt-1">
                                {{ $log->created_at?->copy()->timezone('America/Mexico_City')->format('h:i A') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="px-6 py-14 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf1f7] text-[#15213d]">
                            <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2M12 3a9 9 0 1 1-9 9" />
                            </svg>
                        </div>

                        <h3 class="mt-5 font-bold text-[#15213d]">
                            No hay movimientos registrados
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Aquí aparecerán las actividades administrativas
                            realizadas después de activar la auditoría.
                        </p>
                    </div>
                @endforelse
            </div>

            @if ($logs->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $logs->links() }}
                </div>
            @endif
        </section>
    </div>

@endsection