@extends('nantli.layouts.app')

@section('title', $institution->name . ' | Nantli Soluciones')
@section('header', 'Detalle de institución')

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

    @php
        $educationLevel = [
            'preschool' => 'Preescolar',
            'primary' => 'Primaria',
            'secondary' => 'Secundaria',
            'high_school' => 'Preparatoria',
            'university' => 'Universidad',
        ][$institution->education_level] ?? 'No definido';

        $statusLabel = [
            'active' => 'Activa',
            'suspended' => 'Suspendida',
            'archived' => 'Archivada',
        ][$institution->status] ?? 'Desconocido';

        $statusClasses = [
            'active' => 'bg-emerald-50 text-emerald-700',
            'suspended' => 'bg-amber-50 text-amber-700',
            'archived' => 'bg-slate-100 text-slate-600',
        ][$institution->status] ?? 'bg-slate-100 text-slate-600';

        $administrator = $initialAdministrator?->user;
    @endphp

    <div class="space-y-7">
        <!-- Regresar -->
        <a href="{{ route('nantli.institutions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#15213d]">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
            </svg>
            Volver a instituciones
        </a>

        <!-- Encabezado institucional -->
        <section class="rounded-2xl border border-slate-200
                                                                       bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start">

                <div class="flex h-20 w-20 shrink-0 items-center
                                                                               justify-center overflow-hidden
                                                                               rounded-2xl bg-[#edf1f7]
                                                                               text-3xl font-bold text-[#15213d]">
                    @if ($institution->logo_path)
                        <img src="{{ asset('storage/' . $institution->logo_path) }}" alt="Logotipo de {{ $institution->name }}"
                            class="h-full w-full object-contain p-2">
                    @else
                        {{ mb_strtoupper(mb_substr($institution->name, 0, 1)) }}
                    @endif
                </div>

                <div class="min-w-0 flex-1">

                    <p class="text-xs font-bold uppercase
                                                                                  tracking-widest text-sky-700">
                        Expediente institucional
                    </p>

                    <h1 class="mt-2 break-words text-2xl font-bold
                                                                                   tracking-tight text-[#15213d]
                                                                                   sm:text-3xl">
                        {{ $institution->name }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-3">

                        <span class="rounded-lg bg-slate-100
                                                                                       px-3 py-1.5 text-xs
                                                                                       font-semibold text-slate-600">
                            CCT: {{ $institution->cct }}
                        </span>

                        <span class="rounded-lg bg-slate-100
                                                                                       px-3 py-1.5 text-xs
                                                                                       font-semibold text-slate-600">
                            {{ $educationLevel }}
                        </span>

                        <span
                            class="rounded-full px-3 py-1.5
                                                                                       text-xs font-semibold {{ $statusClasses }}">
                            {{ $statusLabel }}
                        </span>

                    </div>
                </div>
            </div>
        </section>

        <!-- Información -->
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">

            <section class="min-w-0 overflow-hidden rounded-2xl
                                                                           border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-[#15213d]">
                        Información general
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Datos de identificación de la institución.
                    </p>
                </div>

                <dl class="grid gap-6 p-6 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-slate-500">
                            Nombre de la institución
                        </dt>

                        <dd class="mt-2 break-words text-sm font-semibold text-[#15213d]">
                            {{ $institution->name }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Clave de Centro de Trabajo
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $institution->cct }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Nivel educativo
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $educationLevel }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Estado de la institución
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $statusLabel }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Zona horaria
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $institution->timezone }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Fecha de registro
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $institution->created_at?->copy()->timezone('America/Mexico_City')->format('d/m/Y H:i') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500">
                            Última actualización
                        </dt>

                        <dd class="mt-2 text-sm font-semibold text-[#15213d]">
                            {{ $institution->updated_at?->copy()->timezone('America/Mexico_City')->format('d/m/Y H:i') }}
                        </dd>
                    </div>

                </dl>
            </section>

            <!-- Administrador inicial -->
            <section class="min-w-0 self-start overflow-hidden rounded-2xl
                                                                           border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-[#15213d]">
                        Administrador inicial
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Cuenta registrada al dar de alta la escuela.
                    </p>
                </div>

                <div class="p-6">

                    @if ($administrator)

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex size-12 shrink-0 items-center
                                                                                                                                                                                                                                                                   justify-center rounded-full bg-[#edf1f7]
                                                                                                                                                                                                                                                                   text-lg font-bold text-[#15213d]">
                                        {{ mb_strtoupper(mb_substr($administrator->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="break-words font-bold text-[#15213d]">
                                            {{ $administrator->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Administrador registrado
                                        </p>
                                    </div>

                                </div>

                                <dl class="mt-6 space-y-5 border-t border-slate-100 pt-6">

                                    <div>
                                        <dt class="text-xs font-semibold text-slate-500">
                                            Usuario institucional
                                        </dt>

                                        <dd class="mt-2 break-words text-sm font-semibold text-[#15213d]">
                                            {{ $initialAdministrator->username ?? 'No asignado' }}
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-xs font-semibold text-slate-500">
                                            Correo electrónico
                                        </dt>

                                        <dd class="mt-2 break-all text-sm text-[#15213d]">
                                            {{ $administrator->email }}
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-xs font-semibold text-slate-500">
                                            Estado de membresía
                                        </dt>

                                        <dd class="mt-2">
                                            <span class="rounded-full px-3 py-1.5 text-xs font-semibold
                                                                                                                                                                                                                                                                    {{ $initialAdministrator->status === 'active'
                        ? 'bg-emerald-50 text-emerald-700'
                        : 'bg-amber-50 text-amber-700' }}">
                                                {{ $initialAdministrator->status === 'active'
                        ? 'Activa'
                        : 'Inactiva' 
                                                                                                                                                                                                                                                                    }}
                                            </span>
                                        </dd>
                                    </div>
                                </dl>

                    @else

                        <p class="text-sm leading-6 text-slate-500">
                            No se encontró una cuenta administrativa inicial.
                        </p>

                    @endif

                </div>
            </section>
        </div>

        <!-- Acciones futuras -->
        <section class="rounded-2xl border border-slate-200
                                                                       bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#15213d]">
                Administración de la institución
            </h2>

            <p class="mt-2 text-sm leading-7 text-slate-500">
                Aquí podrás modificar la información de la escuela,
                administrar su estado y consultar sus responsables.
                Estas acciones se habilitarán en las siguientes etapas.
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                @if (
                        in_array(
                            request()->attributes->get('platform_admin')?->role,
                            ['owner', 'admin'],
                            true
                        )
                    )
                    <a href="{{ route('nantli.institutions.edit', $institution) }}"
                        class="inline-flex items-center justify-center self-start y shrink-0 gap-2 rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-6M16 4l4 4-9 9H7v-4l9-9z" />
                        </svg>
                        Editar información
                    </a>
                @endif

                @if ($institution->status === 'active')
                    <form method="POST" action="{{ route('nantli.institutions.suspend', $institution) }}"
                        data-nantli-title="Suspender institución"
                        data-nantli-confirm="¿Deseas suspender esta institución? Sus usuarios perderán temporalmente el acceso."
                        data-nantli-confirm-text="Sí, suspender" data-nantli-danger="true">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="rounded-xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-800 transition hover:bg-amber-100">
                            Suspender institución
                        </button>
                    </form>
                @elseif ($institution->status === 'suspended')
                    <form method="POST" action="{{ route('nantli.institutions.reactivate', $institution) }}"
                        data-nantli-title="Reactivar institución"
                        data-nantli-confirm="¿Deseas restablecer el acceso a esta institución?"
                        data-nantli-confirm-text="Sí, reactivar">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                            Reactivar institución
                        </button>
                    </form>
                @endif
            </div>

            @php
                $currentPlatformRole = request()
                    ->attributes
                    ->get('platform_admin')?->role;

                $canChangeStatus = in_array(
                    $currentPlatformRole,
                    ['owner', 'admin'],
                    true
                );

                $canArchive = $currentPlatformRole === 'owner';
            @endphp

            @if ($canChangeStatus && $institution->status !== 'archived')
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <div class="mt-4 flex flex-wrap gap-3">
                    </div>
                </div>
            @endif

            @if ($canArchive && $institution->status !== 'archived')
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-5">

                    <h3 class="text-sm font-bold text-red-900">
                        Archivar institución
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-red-800">
                        Esta acción retira la institución de la
                        operación habitual. Sus registros se conservarán,
                        pero no podrá reactivarse desde esta pantalla.
                    </p>

                    <form method="POST" action="{{ route('nantli.institutions.archive', $institution) }}" class="mt-5 space-y-4"
                        data-nantli-title="Archivar institución"
                        data-nantli-confirm="Esta institución dejará de operar y no podrá reactivarse desde esta pantalla. ¿Deseas continuar?"
                        data-nantli-confirm-text="Sí, archivar" data-nantli-danger="true">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="confirmation" class="mb-2 block text-sm font-semibold text-red-900">
                                Escribe el CCT para confirmar
                                ({{ $institution->cct }})
                            </label>

                            <input id="confirmation" name="confirmation" type="text" required maxlength="10" autocomplete="off"
                                placeholder="CCT de la institución" class="w-full max-w-sm rounded-xl border
                                                                                                   border-red-200 bg-white px-4 py-3
                                                                                                   text-sm uppercase outline-none
                                                                                                   focus:border-red-500">
                        </div>

                        <button type="submit" class="rounded-xl bg-red-700 px-5 py-3
                                                                                               text-sm font-semibold text-white
                                                                                               transition hover:bg-red-800">
                            Archivar institución
                        </button>
                    </form>
                </div>
            @endif

            @if ($institution->status === 'archived')
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-semibold text-slate-700">
                        Esta institución está archivada.
                    </p>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Su información permanece disponible para consulta.
                        Las acciones de activación se encuentran deshabilitadas.
                    </p>
                </div>
            @endif
        </section>

    </div>

@endsection