@extends('nantli.layouts.app')

@section('title', 'Editar colaborador | Nantli Soluciones')
@section('header', 'Editar colaborador')

@section('content')

    <div class="mx-auto w-full max-w-4xl space-y-7">

        <div>
            <a href="{{ route('nantli.users.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#15213d]">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>

                Volver a Equipo Nantli
            </a>

            <p class="mt-7 text-xs font-bold uppercase tracking-widest text-sky-700">
                Administración del equipo
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Editar colaborador
            </h1>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Actualiza los datos y el nivel de acceso de
                {{ $member->user->name }}.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
                <p class="font-bold">Revisa la información ingresada.</p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('nantli.users.update', $member) }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">

                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#edf1f7] text-[#15213d]">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#15213d]">
                            Información del colaborador
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Datos personales y permisos administrativos
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">

                    <div class="lg:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre completo *
                        </label>

                        <input id="name" name="name" type="text" required minlength="3" maxlength="255" autocomplete="name"
                            value="{{ old('name', $member->user->name) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Correo electrónico *
                        </label>

                        <input id="email" name="email" type="email" required maxlength="255" autocomplete="off"
                            value="{{ old('email', $member->user->email) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                            Rol administrativo *
                        </label>

                        <select id="role" name="role" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                            <option value="admin" @selected(old('role', $member->role) === 'admin')>
                                Administrador Nantli
                            </option>

                            <option value="operator" @selected(old('role', $member->role) === 'operator')>
                                Operador Nantli
                            </option>
                        </select>

                        <p class="mt-2 text-xs leading-6 text-slate-500">
                            El administrador puede crear y modificar instituciones.
                            El operador solamente puede consultarlas.
                            La administración de Equipo Nantli está reservada
                            para el administrador principal.
                        </p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-sky-100 bg-sky-50 p-5">

                <h2 class="text-sm font-bold text-sky-900">
                    Seguridad de la cuenta
                </h2>

                <p class="mt-2 text-xs leading-6 text-sky-800">
                    Esta edición no cambia la contraseña ni el estado
                    del colaborador. Para suspender o reactivar su acceso,
                    utiliza las acciones del directorio Equipo Nantli.
                </p>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <a href="{{ route('nantli.users.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

@endsection