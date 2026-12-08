<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#145c55">

    <title>Acceso institucional | Nantli Education</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f4f7f7] font-sans text-slate-900 antialiased">

    <main class="grid min-h-screen lg:grid-cols-2">

        <!-- Panel de identidad -->
        <section
            class="relative hidden flex-col justify-between overflow-hidden bg-[#145c55] p-10 text-white lg:flex xl:p-16">

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex size-12 items-center justify-center rounded-xl bg-white/15 text-xl font-black">
                    N
                </div>

                <div>
                    <p class="text-lg font-bold">Nantli Education</p>
                    <p class="text-xs text-emerald-100">
                        Portal de instituciones educativas
                    </p>
                </div>
            </div>

            <div class="relative z-10 max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-200">
                    Gestión escolar
                </p>

                <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight xl:text-5xl">
                    Tu institución, organizada en un solo lugar.
                </h1>

                <p class="mt-6 max-w-md text-base leading-8 text-emerald-50/85">
                    Administra la operación académica,
                    tu comunidad escolar y los procesos
                    de tu institución desde un entorno seguro.
                </p>
            </div>

            <div class="relative z-10 border-t border-white/20 pt-6">
                <p class="text-xs text-emerald-100">
                    Nantli Education · Plataforma de gestión escolar
                </p>
            </div>

            <div aria-hidden="true"
                class="pointer-events-none absolute -bottom-32 -right-32 size-96 rounded-full border-[70px] border-white/5">
            </div>
        </section>

        <!-- Acceso -->
        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">

            <div class="w-full max-w-md">

                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-[#145c55] font-black text-white">
                        N
                    </div>

                    <div>
                        <p class="font-bold text-[#145c55]">
                            Nantli Education
                        </p>
                        <p class="text-xs text-slate-500">
                            Portal Institucional
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#145c55]">
                        Bienvenido
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#173b37]">
                        Iniciar sesión
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Introduce los datos de acceso proporcionados
                        por tu institución educativa.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-7 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('institution.login.store') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="cct" class="mb-2 block text-sm font-semibold text-slate-700">
                            Clave de Centro de Trabajo (CCT)
                        </label>

                        <input id="cct" name="cct" type="text" required maxlength="10" minlength="10" autocomplete="off"
                            autocapitalize="characters" value="{{ old('cct') }}" placeholder="Ej. 21ABC1234D"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm uppercase tracking-wider outline-none transition focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                    </div>

                    <div>
                        <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">
                            Usuario institucional
                        </label>

                        <input id="username" name="username" type="text" required maxlength="100"
                            autocomplete="username" value="{{ old('username') }}" placeholder="Tu nombre de usuario"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Contraseña
                        </label>

                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            placeholder="Introduce tu contraseña"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#145c55] focus:ring-4 focus:ring-emerald-50">
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-[#145c55] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#0f4a43] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#145c55]">
                        Iniciar sesión
                    </button>
                </form>

                <p class="mt-8 text-center text-xs leading-6 text-slate-500">
                    ¿No puedes acceder? Contacta con
                    la administración de tu institución.
                </p>

                <div class="mt-10 border-t border-slate-200 pt-6 text-center">
                    <p class="text-xs text-slate-400">
                        Nantli Education · Acceso seguro
                    </p>
                </div>
            </div>
        </section>
    </main>

</body>

</html>