<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15213d">

    <title>Configurar contraseña | Nantli Soluciones</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-900 antialiased">

    <main class="flex min-h-screen items-center justify-center px-5 py-10">

        <div class="w-full max-w-lg">

            <div class="mb-8 text-center">
                <div
                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#15213d] text-2xl font-black text-white">
                    N
                </div>

                <h1 class="mt-5 text-xl font-bold text-[#15213d]">
                    Nantli Soluciones
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Seguridad de la cuenta administrativa
                </p>
            </div>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">

                <div
                    class="inline-flex items-center gap-2 rounded-full bg-sky-50 px-4 py-2 text-xs font-bold text-sky-700">
                    Primer acceso
                </div>

                <h2 class="mt-5 text-2xl font-bold tracking-tight text-[#15213d]">
                    Configura tu contraseña
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Por seguridad, debes reemplazar la contraseña
                    asignada por el administrador principal
                    antes de acceder a la consola.
                </p>

                @if ($errors->any())
                    <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('nantli.password.update') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Contraseña inicial
                        </label>

                        <input id="current_password" name="current_password" type="password"
                            autocomplete="current-password" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nueva contraseña
                        </label>

                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="12"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirmar nueva contraseña
                        </label>

                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" minlength="12" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4 text-xs leading-6 text-slate-600">
                        Utiliza al menos 12 caracteres, incluyendo
                        letras mayúsculas y minúsculas, números y símbolos.
                        No reutilices tu contraseña inicial.
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-[#15213d] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#24365c]">
                        Guardar nueva contraseña
                    </button>
                </form>

                <form method="POST" action="{{ route('nantli.logout') }}" class="mt-5 text-center">
                    @csrf

                    <button type="submit" class="text-sm font-semibold text-slate-500 transition hover:text-[#15213d]">
                        Cerrar sesión
                    </button>
                </form>
            </section>

            <p class="mt-6 text-center text-xs text-slate-400">
                Nantli Education · Consola administrativa
            </p>
        </div>
    </main>
</body>

</html>