@extends('nantli.layouts.app')

@section('title', 'Instituciones | Nantli Soluciones')
@section('header', 'Instituciones')

@section('content')

    @if (session('success'))
        <div role="status" class="mb-6 flex items-start gap-3 rounded-2xl
                                                                               border border-emerald-200 bg-emerald-50
                                                                               px-5 py-4 text-sm text-emerald-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
            </svg>

            <span class="font-semibold">
                {{ session('success') }}
            </span>
        </div>
    @endif
    @php
        $platformAdmin = request()->attributes->get('platform_admin');

        $canManageInstitutions = in_array(
            $platformAdmin?->role,
            ['owner', 'admin'],
            true
        );
    @endphp

    <div class="space-y-8">

        <!-- Encabezado -->
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-sky-700">
                    Administración central
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d] sm:text-4xl">
                    Instituciones
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                    Consulta y administra las instituciones
                    educativas registradas en Nantli Education.
                </p>
            </div>

            @if ($canManageInstitutions)
                <a href="{{ route('nantli.institutions.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2
                                                                                                   self-start rounded-xl bg-[#15213d] px-5 py-3
                                                                                                   text-sm font-semibold text-white transition
                                                                                                   hover:bg-[#24365c]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>

                    Nueva institución
                </a>
            @endif
        </div>

        <!-- Indicadores -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

            @foreach ([
                    [
                        'title' => 'Instituciones registradas',
                        'value' => $totalInstitutions,
                        'label' => 'Total de escuelas',
                        'color' => 'bg-slate-100 text-[#15213d]',
                    ],
                    [
                        'title' => 'Instituciones activas',
                        'value' => $activeInstitutions,
                        'label' => 'Con acceso habilitado',
                        'color' => 'bg-emerald-50 text-emerald-700',
                    ],
                    [
                        'title' => 'Instituciones suspendidas',
                        'value' => $suspendedInstitutions,
                        'label' => 'Acceso temporalmente bloqueado',
                        'color' => 'bg-amber-50 text-amber-700',
                    ],
                ] as $stat)

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">

                        <div class="flex size-11 items-center justify-center rounded-xl {{ $stat['color'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <rect x="4" y="5" width="16" height="14" rx="3" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5" />
                            </svg>
                        </div>

                        <span class="rounded-lg bg-slate-50 px-3 py-1 text-xs text-slate-500">
                            {{ $stat['label'] }}
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-slate-500">
                        {{ $stat['title'] }}
                    </p>

                    <p class="mt-2 text-4xl font-bold tracking-tight text-[#15213d]">
                        {{ number_format($stat['value']) }}
                    </p>
                </article>

            @endforeach
        </div>

        <!-- Directorio -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-[#15213d]">
                    Directorio institucional
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Busca escuelas por nombre, CCT o estado.
                </p>
            </div>

            <!-- Filtros -->
            <form action="{{ route('nantli.institutions.index') }}" method="GET"
                class="grid gap-3 border-b border-slate-100 p-5 sm:grid-cols-[minmax(0,1fr)_200px_auto] sm:p-6">
                <div>
                    <label for="institution-search" class="sr-only">
                        Buscar institución
                    </label>

                    <input id="institution-search" name="search" type="search" maxlength="150" value="{{ $search }}"
                        placeholder="Buscar por nombre o CCT..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                </div>

                <div>
                    <label for="institution-status" class="sr-only">
                        Filtrar por estado
                    </label>

                    <select id="institution-status" name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                        <option value="all" @selected($status === 'all')>
                            Todos los estados
                        </option>

                        <option value="active" @selected($status === 'active')>
                            Activas
                        </option>

                        <option value="suspended" @selected($status === 'suspended')>
                            Suspendidas
                        </option>

                        <option value="archived" @selected($status === 'archived')>
                            Archivadas
                        </option>
                    </select>
                </div>

                <button type="submit"
                    class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                    Buscar
                </button>
            </form>

            <!-- Tabla para escritorio -->
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold">Institución</th>
                            <th scope="col" class="px-6 py-4 font-semibold">CCT</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Nivel</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Estado</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Registro</th>
                            <th scope="col" class="px-6 py-4 text-right font-semibold">Acción</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($institutions as $institution)
                                            <tr class="transition hover:bg-slate-50">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#edf1f7] font-bold text-[#15213d]">
                                                            @if ($institution->logo_path)
                                                                <img src="{{ asset('storage/' . $institution->logo_path) }}" alt=""
                                                                    class="h-full w-full object-contain">
                                                            @else
                                                                {{ mb_strtoupper(mb_substr($institution->name, 0, 1)) }}
                                                            @endif
                                                        </div>

                                                        <a href="{{ route('nantli.institutions.show', $institution) }}"
                                                            class="font-semibold text-[#15213d] transition hover:text-sky-700 hover:underline focus-visible:rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-500">
                                                            {{ $institution->name }}
                                                        </a>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-4 font-medium text-slate-600">
                                                    {{ $institution->cct }}
                                                </td>

                                                <td class="px-6 py-4 text-slate-600">
                                                    {{ match ($institution->education_level) {
                                'preschool' => 'Preescolar',
                                'primary' => 'Primaria',
                                'secondary' => 'Secundaria',
                                'high_school' => 'Preparatoria',
                                'university' => 'Universidad',
                                default => 'No definido',
                            } }}
                                                </td>

                                                <td class="px-6 py-4">
                                                    <span class="rounded-full px-3 py-1.5 text-xs font-semibold
                                                                                                    {{ match ($institution->status) {
                                'active' => 'bg-emerald-50 text-emerald-700',
                                'suspended' => 'bg-amber-50 text-amber-700',
                                default => 'bg-slate-100 text-slate-600',
                            } }}">
                                                        {{ match ($institution->status) {
                                'active' => 'Activa',
                                'suspended' => 'Suspendida',
                                'archived' => 'Archivada',
                                default => 'Desconocido',
                            } }}
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-slate-500">
                                                    {{ $institution->created_at?->format('d/m/Y') }}
                                                </td>

                                                <td class="px-6 py-4 text-right">
                                                    <a href="{{ route('nantli.institutions.show', $institution) }}" class="inline-flex items-center rounded-lg
                                       border border-slate-200 px-3 py-2
                                       text-xs font-bold text-[#15213d]
                                       transition hover:bg-slate-50">
                                                        Ver detalle
                                                    </a>
                                                </td>
                                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Tarjetas para móviles -->
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($institutions as $institution)
                            <article class="space-y-3 p-5">
                                <div class="flex items-start gap-3">
                                    <div
                                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#edf1f7] font-bold text-[#15213d]">
                                        {{ mb_strtoupper(mb_substr($institution->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-bold text-[#15213d]">
                                            <a href="{{ route('nantli.institutions.show', $institution) }}"
                                                class="hover:text-sky-700 hover:underline">
                                                {{ $institution->name }}
                                            </a>
                                        </h3>

                                        <p class="mt-1 text-xs text-slate-500">
                                            CCT: {{ $institution->cct }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-700">
                                        {{ match ($institution->education_level) {
                        'preschool' => 'Preescolar',
                        'primary' => 'Primaria',
                        'secondary' => 'Secundaria',
                        'high_school' => 'Preparatoria',
                        'university' => 'Universidad',
                        default => 'No definido',
                    } }}
                                    </span>

                                    <span class="rounded-lg px-3 py-1.5 font-semibold
                                                                                                                                                                                                                {{ $institution->status === 'active'
                        ? 'bg-emerald-50 text-emerald-700'
                        : 'bg-amber-50 text-amber-700' }}">
                                        {{ match ($institution->status) {
                        'active' => 'Activa',
                        'suspended' => 'Suspendida',
                        'archived' => 'Archivada',
                        default => 'Desconocido',
                    } }}
                                    </span>
                                </div>
                            </article>
                @endforeach
            </div>

            @if ($institutions->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-[#edf1f7] text-[#15213d]">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5l7-3 7 3v16M10 21v-4h4v4" />
                        </svg>
                    </div>

                    <h3 class="mt-5 font-bold text-[#15213d]">
                        {{ $search !== '' || $status !== 'all'
                ? 'Sin resultados para esta búsqueda'
                : 'Aún no hay instituciones registradas' }}
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                        {{ $search !== '' || $status !== 'all'
                ? 'Prueba con otro nombre, CCT o filtro.'
                : 'Las instituciones que registre Nantli Soluciones aparecerán aquí.' }}
                    </p>
                </div>
            @endif

            @if ($institutions->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $institutions->links() }}
                </div>
            @endif

        </section>
    </div>

@endsection