
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Configurar contraseña | Nantli Education</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f4f7f7] font-sans text-slate-900 antialiased">

<main class="flex min-h-screen items-center justify-center px-5 py-10">

    <section class="w-full max-w-lg">

        <div class="mb-8 text-center">

            @if ($institution->logo_path)
                <div class="mx-auto flex size-20 items-center justify-center overflow-hidden rounded-2xl bg-white p-3 shadow-sm">
                    <img
                        src="{{ asset('storage/' . $institution->logo_path) }}"
                        alt="Logotipo de {{ $institution->name }}"
                        class="h-full w-full object-contain"
                    >
                </div>
            @else
                <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-[#145c55] text-2xl font-black text-white">
                    N
                </div>
            @endif

            <h1 class="mt-5 text-xl font-bold text-[#173b37]">
                {{ $institution->name }}
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Configuración inicial de la cuenta
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">

            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-[#145c55]">
                Primer acceso
            </span>

            <h2 class="mt-5 text-2xl font-bold text-[#173b37]">
                Crea tu contraseña personal
            </h2>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Por seguridad, debes cambiar la contraseña inicial
                antes de acceder a tu institución.
            </p>

            @if ($errors->any())
                <div role="alert"
                     class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('institution.password.update') }}"
                class="mt-7 space-y-5"
            >
                @csrf

                <div>
                    <label for="current_password"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Contraseña inicial
                    </label>

                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3.5 text-sm outline-none focus:border-[#145c55]"
                    >
                </div>

                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Nueva contraseña
                    </label>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        minlength="12"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3.5 text-sm outline-none focus:border-[#145c55]"
                    >
                </div>

                <div>
                    <label for="password_confirmation"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Confirmar nueva contraseña
                    </label>

                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        minlength="12"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3.5 text-sm outline-none focus:border-[#145c55]"
                    >
                </div>

                <div class="rounded-xl bg-slate-50 p-4 text-xs leading-6 text-slate-600">
                    Utiliza al menos 12 caracteres, incluyendo
                    mayúsculas, minúsculas, números y símbolos.
                    No reutilices tu contraseña inicial.
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#145c55] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#0f4a43]"
                >
                    Guardar contraseña y continuar
                </button>
            </form>

            <form
                method="POST"
                action="{{ route('institution.logout') }}"
                class="mt-5 text-center"
            >
                @csrf

                <button type="submit"
                        class="text-sm font-semibold text-slate-500 hover:text-[#145c55]">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </section>
</main>

</body>
</html>
