@extends('nantli.layouts.app')

@section('title', 'Mi perfil | Nantli Soluciones')
@section('header', 'Mi perfil')

@section('content')

    @php
        $roleLabel = [
            'owner' => 'Administrador principal',
            'admin' => 'Administrador Nantli',
            'operator' => 'Operador Nantli',
        ][$platformAdmin?->role] ?? 'Colaborador Nantli';
    @endphp

    <div class="mx-auto w-full max-w-5xl space-y-7">

        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-sky-700">
                Cuenta personal
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Mi perfil
            </h1>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Consulta y actualiza la información de tu cuenta
                administrativa de Nantli Soluciones.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                <p class="font-bold">Revisa los datos ingresados.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-1">

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div
                        class="flex size-20 items-center justify-center rounded-2xl bg-[#edf1f7] text-3xl font-bold text-[#15213d]">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>

                    <h2 class="mt-5 break-words text-lg font-bold text-[#15213d]">
                        {{ $user->name }}
                    </h2>

                    <p class="mt-1 break-all text-sm text-slate-500">
                        {{ $user->email }}
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Rol administrativo
                        </p>

                        <p class="mt-2 text-sm font-bold text-[#15213d]">
                            {{ $roleLabel }}
                        </p>

                        <span class="mt-3 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold
                            {{ $platformAdmin?->status === 'active'
        ? 'bg-emerald-50 text-emerald-700'
        : 'bg-amber-50 text-amber-700' }}">
                            {{ $platformAdmin?->status === 'active'
        ? 'Cuenta activa'
        : 'Cuenta no activa' }}
                        </span>
                    </div>
                </section>

                <a href="{{ route('nantli.profile.password.edit') }}"
                    class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                    <div>
                        <p class="text-sm font-bold text-[#15213d]">
                            Seguridad de la cuenta
                        </p>

                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Cambiar mi contraseña
                        </p>
                    </div>

                    <svg width="19" height="19" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        class="shrink-0 text-slate-400" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>

            <div class="lg:col-span-2">

                <form method="POST" action="{{ route('nantli.profile.update') }}"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @csrf
                    @method('PATCH')

                    <div class="border-b border-slate-100 px-6 py-5">
                        <h2 class="text-lg font-bold text-[#15213d]">
                            Información personal
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Estos datos identifican tu cuenta Nantli.
                        </p>
                    </div>

                    <div class="space-y-6 p-5 sm:p-6">

                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nombre completo
                            </label>

                            <input id="name" name="name" type="text" required minlength="3" maxlength="255"
                                autocomplete="name" value="{{ old('name', $user->name) }}"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                            @error('name')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Correo electrónico
                            </label>

                            <input id="email" name="email" type="email" required maxlength="255" autocomplete="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                            @error('email')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4">

                            <p class="text-sm font-bold text-sky-900">
                                Protección del correo electrónico
                            </p>

                            <p class="mt-2 text-xs leading-6 text-sky-800">
                                Si modificas tu correo, introduce tu contraseña
                                actual para confirmar tu identidad.
                            </p>

                            <div class="mt-4">
                                <label for="current_password" class="mb-2 block text-sm font-semibold text-sky-900">
                                    Contraseña actual
                                </label>

                                <input id="current_password" name="current_password" type="password"
                                    autocomplete="current-password" placeholder="Solo necesaria si cambias tu correo"
                                    class="w-full rounded-xl border border-sky-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                            </div>

                            @error('current_password')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex justify-end border-t border-slate-100 px-5 py-5 sm:px-6">
                        <button type="submit"
                            class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection