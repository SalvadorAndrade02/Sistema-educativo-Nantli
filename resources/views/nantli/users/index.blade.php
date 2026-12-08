@extends('nantli.layouts.app')

@section('title', 'Equipo Nantli | Nantli Soluciones')
@section('header', 'Equipo Nantli')

@section('content')

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="space-y-7">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-sky-700">
                    Administración central
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                    Equipo Nantli
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                    Administra las cuentas de los colaboradores
                    autorizados para operar Nantli Soluciones.
                </p>
            </div>

            <a href="{{ route('nantli.users.create') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                Nuevo colaborador
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">

            @foreach ([
                    ['label' => 'Colaboradores registrados', 'value' => $totalUsers],
                    ['label' => 'Cuentas activas', 'value' => $activeUsers],
                    ['label' => 'Cuentas suspendidas', 'value' => $suspendedUsers],
                ] as $stat)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">
                        {{ $stat['label'] }}
                    </p>

                    <p class="mt-4 text-4xl font-bold text-[#15213d]">
                        {{ number_format($stat['value']) }}
                    </p>
                </article>
            @endforeach
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-[#15213d]">
                    Directorio de colaboradores
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Consulta los usuarios internos y sus niveles de acceso.
                </p>
            </div>

            <form method="GET" action="{{ route('nantli.users.index') }}"
                class="grid gap-3 border-b border-slate-100 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_170px_170px_auto]">
                <input name="search" type="search" aria-label="Buscar colaborador" maxlength="150" value="{{ $search }}"
                    placeholder="Nombre o correo electrónico..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                <select name="role" aria-label="Filtrar por rol"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="all">Todos los roles</option>
                    <option value="owner" @selected($role === 'owner')>Principal</option>
                    <option value="admin" @selected($role === 'admin')>Administrador</option>
                    <option value="operator" @selected($role === 'operator')>Operador</option>
                </select>

                <select name="status" aria-label="Filtrar por estado"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
                    <option value="all">Todos los estados</option>
                    <option value="active" @selected($status === 'active')>Activos</option>
                    <option value="suspended" @selected($status === 'suspended')>Suspendidos</option>
                </select>

                <button type="submit"
                    class="rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white hover:bg-[#24365c]">
                    Buscar
                </button>
            </form>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Colaborador</th>
                            <th class="px-6 py-4">Rol</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4">Registro</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $member)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="flex size-11 shrink-0 items-center justify-center rounded-full bg-[#edf1f7] font-bold text-[#15213d]">
                                                            {{ mb_strtoupper(mb_substr($member->user?->name ?? '?', 0, 1)) }}
                                                        </div>
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-[#15213d]">
                                                                {{ $member->user?->name ?? 'Usuario no disponible' }}
                                                                @if ($member->user_id === auth()->id())
                                                                    <span class="ml-1 text-xs font-normal text-sky-700">(Tú)</span>
                                                                @endif
                                                            </p>
                                                            <p class="mt-1 text-xs text-slate-500">
                                                                {{ $member->user?->email }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-4 text-slate-700">
                                                    {{ [
                                'owner' => 'Administrador principal',
                                'admin' => 'Administrador Nantli',
                                'operator' =>
                                    'Operador Nantli',
                            ][$member->role] ?? 'No definido' }}
                                                </td>

                                                <td class="px-6 py-4">
                                                    <span
                                                        class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $member->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                        {{ $member->status === 'active' ? 'Activo' : 'Suspendido' }}
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-slate-500">
                                                    {{ $member->created_at?->copy()->timezone('America/Mexico_City')->format('d/m/Y') }}
                                                </td>


                                                <td class="px-6 py-4">
                                                    @if ($member->role !== 'owner' && $member->user_id !== auth()->id())

                                                        <div class="flex flex-wrap items-center justify-end gap-2">

                                                            <a href="{{ route('nantli.users.edit', $member) }}"
                                                                class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-[#15213d] transition hover:bg-slate-50">
                                                                Editar
                                                            </a>

                                                            @if ($member->status === 'active')
                                                                <form method="POST" action="{{ route('nantli.users.suspend', $member) }}"
                                                                    data-nantli-title="Suspender colaborador"
                                                                    data-nantli-confirm="¿Deseas suspender el acceso de este colaborador?"
                                                                    data-nantli-confirm-text="Sí, suspender" data-nantli-danger="true">
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button type="submit"
                                                                        class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">
                                                                        Suspender
                                                                    </button>
                                                                </form>
                                                            @elseif ($member->status === 'suspended')
                                                                <form method="POST" action="{{ route('nantli.users.reactivate', $member) }}"
                                                                    data-nantli-title="Reactivar colaborador"
                                                                    data-nantli-confirm="¿Deseas restablecer el acceso de este colaborador?"
                                                                    data-nantli-confirm-text="Sí, reactivar">
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button type="submit"
                                                                        class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-800">
                                                                        Reactivar
                                                                    </button>
                                                                </form>
                                                            @endif

                                                        </div>

                                                    @else
                                                        <p class="text-right text-xs text-slate-400">
                                                            Cuenta protegida
                                                        </p>
                                                    @endif
                                                </td>

                                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($users as $member)
                            <article class="space-y-3 p-5">
                                <p class="font-bold text-[#15213d]">
                                    {{ $member->user?->name ?? 'Usuario no disponible' }}
                                    @if ($member->user_id === auth()->id())
                                        <span class="text-xs text-sky-700">(Tú)</span>
                                    @endif
                                </p>

                                <p class="break-all text-xs text-slate-500">
                                    {{ $member->user?->email }}
                                </p>

                                <div class="flex flex-wrap gap-2 text-xs">
                                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-slate-700">
                                        {{ [
                        'owner' => 'Principal',
                        'admin' => 'Administrador',
                        'operator' => 'Operador',
                    ][$member->role] ?? 'No definido' }}
                                    </span>
                                    <span
                                        class="rounded-lg px-3 py-2 {{ $member->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $member->status === 'active' ? 'Activo' : 'Suspendido' }}
                                    </span>
                                </div>

                                @if ($member->role !== 'owner' && $member->user_id !== auth()->id())

                                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                                        <a href="{{ route('nantli.users.edit', $member) }}"
                                            class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-[#15213d]">
                                            Editar
                                        </a>

                                        @if ($member->status === 'active')
                                            <form method="POST" action="{{ route('nantli.users.suspend', $member) }}"
                                                data-nantli-title="Suspender colaborador"
                                                data-nantli-confirm="¿Deseas suspender el acceso de este colaborador?"
                                                data-nantli-confirm-text="Sí, suspender" data-nantli-danger="true">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-xs font-semibold text-amber-800">
                                                    Suspender
                                                </button>
                                            </form>
                                        @elseif ($member->status === 'suspended')
                                            <form method="POST" action="{{ route('nantli.users.reactivate', $member) }}"
                                                data-nantli-title="Reactivar colaborador"
                                                data-nantli-confirm="¿Deseas restablecer el acceso de este colaborador?"
                                                data-nantli-confirm-text="Sí, reactivar">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="rounded-lg bg-emerald-700 px-4 py-2 text-xs font-semibold text-white">
                                                    Reactivar
                                                </button>
                                            </form>
                                        @endif

                                    </div>

                                @else
                                    <p class="text-xs text-slate-400">
                                        Cuenta protegida
                                    </p>
                                @endif

                            </article>
                @endforeach
            </div>

            @if ($users->isEmpty())
                <div class="px-6 py-14 text-center">
                    <h3 class="font-bold text-[#15213d]">
                        No se encontraron colaboradores
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Prueba otros filtros o registra un nuevo colaborador.
                    </p>
                </div>
            @endif

            @if ($users->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>

@endsection