@extends('institution.layouts.app')

@section('title', 'Seguridad personal | Nantli Education')
@section('header', 'Seguridad de mi cuenta')

@section('content')

    <div class="mx-auto w-full max-w-3xl space-y-7">

        <div>
            <a href="{{ route('institution.profile.edit') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#145c55]">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>

                Volver a mi perfil
            </a>

            <p class="mt-7 text-xs font-bold uppercase tracking-widest text-[#145c55]">
                Seguridad personal
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#173b37]">
                Cambiar contraseña
            </h2>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Actualiza tu contraseña para proteger
                tu acceso a Nantli Education.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                <p class="font-bold">
                    No se pudo actualizar la contraseña.
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('institution.profile.password.update') }}"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">

                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#145c55]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-[#173b37]">
                        Credenciales de acceso
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Contraseña de tu cuenta personal
                    </p>
                </div>
            </div>

            <div class="space-y-6 p-5 sm:p-6">

                <div>
                    <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                        Contraseña actual
                    </label>

                    <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nueva contraseña
                    </label>

                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                        Confirmar nueva contraseña
                    </label>

                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" minlength="12" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                </div>

                <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <p class="text-sm font-bold text-[#145c55]">
                        Requisitos de seguridad
                    </p>

                    <p class="mt-2 text-xs leading-6 text-slate-600">
                        Utiliza al menos 12 caracteres,
                        combinando mayúsculas, minúsculas,
                        números y símbolos.
                        La contraseña nueva debe ser diferente de la actual.
                    </p>
                </div>

            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 px-5 py-5 sm:flex-row sm:justify-end sm:px-6">

                <a href="{{ route('institution.profile.edit') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
                    Actualizar contraseña
                </button>
            </div>
        </form>
    </div>

@endsection