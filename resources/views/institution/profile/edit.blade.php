@php
    $user = auth()->user();

    // El middleware institucional ya establece el contexto
    // de permisos correspondiente a la institución activa.

    $profileLayout = match (true) {
        $user?->hasRole('administrador_institucional')
        => 'institution.layouts.app',

        $user?->hasRole('docente')
        => 'layouts.teacher',

        $user?->hasRole('alumno')
        => 'layouts.student',

        $user?->hasRole('familiar')
        => 'layouts.guardian',

        default => 'institution.layouts.app',
    };
@endphp

@extends($profileLayout)

@section('title', 'Mi perfil | Nantli Education')
@section('header', 'Mi perfil')

@section('content')

    <div class="mx-auto w-full max-w-5xl space-y-7">

        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#145c55]">
                Cuenta personal
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#173b37]">
                Mi perfil
            </h2>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Administra tus datos personales de acceso
                a Nantli Education.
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

            <!-- Resumen de cuenta -->
            <div class="space-y-5 lg:col-span-1">

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <div
                        class="flex size-20 items-center justify-center rounded-2xl bg-emerald-50 text-3xl font-bold text-[#145c55]">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>

                    <h3 class="mt-5 break-words text-lg font-bold text-[#173b37]">
                        {{ $user->name }}
                    </h3>

                    <p class="mt-1 break-all text-sm text-slate-500">
                        {{ $user->email }}
                    </p>

                    <div class="mt-5 space-y-4 border-t border-slate-100 pt-5">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Institución
                            </p>

                            <p class="mt-1 text-sm font-semibold text-[#173b37]">
                                {{ $institution->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                CCT
                            </p>

                            <p class="mt-1 font-mono text-sm font-semibold text-[#173b37]">
                                {{ $institution->cct }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Usuario institucional
                            </p>

                            <p class="mt-1 text-sm font-semibold text-[#173b37]">
                                {{ $membership->username }}
                            </p>
                        </div>

                    </div>
                </section>

                <a href="{{ route('institution.profile.password.edit') }}"
                    class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40">
                    <div>
                        <p class="text-sm font-bold text-[#173b37]">
                            Seguridad de la cuenta
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Cambiar mi contraseña
                        </p>
                    </div>

                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        class="shrink-0 text-[#145c55]" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                </a>

            </div>

            <!-- Edición de datos -->
            <div class="lg:col-span-2">

                <form method="POST" action="{{ route('institution.profile.update') }}"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @csrf
                    @method('PATCH')

                    <div class="border-b border-slate-100 px-6 py-5">
                        <h3 class="text-lg font-bold text-[#173b37]">
                            Información personal
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Actualiza tu nombre y correo electrónico.
                        </p>
                    </div>

                    <div class="space-y-6 p-5 sm:p-6">

                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nombre completo
                            </label>

                            <input id="name" name="name" type="text" required minlength="3" maxlength="255"
                                autocomplete="name" value="{{ old('name', $user->name) }}"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Correo electrónico
                            </label>

                            <input id="email" name="email" type="email" required maxlength="255" autocomplete="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                        </div>

                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">

                            <p class="text-sm font-bold text-[#145c55]">
                                Protección de tu correo
                            </p>

                            <p class="mt-2 text-xs leading-6 text-slate-600">
                                Si modificas tu correo electrónico,
                                introduce tu contraseña actual para
                                confirmar tu identidad.
                            </p>

                            <div class="mt-4">
                                <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Contraseña actual
                                </label>

                                <input id="current_password" name="current_password" type="password"
                                    autocomplete="current-password" placeholder="Solo si cambias tu correo"
                                    class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                            </div>
                        </div>

                        <p class="text-xs leading-6 text-slate-500">
                            Tu usuario institucional, CCT y permisos
                            son administrados por la institución.
                            No pueden modificarse desde esta pantalla.
                        </p>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 px-5 py-5 sm:px-6">
                        <button type="submit"
                            class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection