@extends('nantli.layouts.app')

@section('title', 'Nuevo colaborador | Nantli Soluciones')
@section('header', 'Nuevo colaborador')

@section('content')

    <div class="mx-auto w-full max-w-4xl space-y-7">

        <div>
            <a href="{{ route('nantli.users.index') }}" class="text-sm font-semibold text-slate-500 hover:text-[#15213d]">
                ← Volver a Equipo Nantli
            </a>

            <p class="mt-7 text-xs font-bold uppercase tracking-widest text-sky-700">
                Administración del equipo
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Registrar colaborador
            </h1>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Crea una cuenta para un integrante de Nantli Soluciones
                y define qué acciones podrá realizar.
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

        <form method="POST" action="{{ route('nantli.users.store') }}" class="space-y-6">
            @csrf

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-[#15213d]">
                        Datos del colaborador
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Información personal y credenciales administrativas.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">

                    <div class="lg:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre completo *
                        </label>
                        <input id="name" name="name" type="text" required maxlength="255" autocomplete="name"
                            value="{{ old('name') }}" placeholder="Nombre y apellidos"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Correo electrónico *
                        </label>
                        <input id="email" name="email" type="email" required maxlength="255" autocomplete="off"
                            value="{{ old('email') }}" placeholder="colaborador@empresa.mx"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                            Rol administrativo *
                        </label>
                        <select id="role" name="role" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                            <option value="">Selecciona un rol</option>
                            <option value="admin" @selected(old('role') === 'admin')>
                                Administrador Nantli
                            </option>
                            <option value="operator" @selected(old('role') === 'operator')>
                                Operador Nantli
                            </option>
                        </select>

                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            El administrador gestiona instituciones.
                            El operador tiene acceso de consulta.
                            Ninguno puede administrar las cuentas de Equipo Nantli.
                        </p>
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Contraseña de acceso *
                        </label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            minlength="12"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirmar contraseña *
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" required minlength="12"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4">
                            <p class="text-sm font-bold text-sky-900">
                                Seguridad de la cuenta
                            </p>

                            <p class="mt-2 text-xs leading-6 text-sky-800">
                                Utiliza una contraseña de al menos 12 caracteres
                                que incluya mayúsculas, minúsculas, números y
                                símbolos. No reutilices contraseñas personales.
                                La obligatoriedad de cambiarla en el primer
                                acceso se integrará en una etapa posterior.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('nantli.users.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white hover:bg-[#24365c]">
                    Registrar colaborador
                </button>
            </div>
        </form>
    </div>

@endsection