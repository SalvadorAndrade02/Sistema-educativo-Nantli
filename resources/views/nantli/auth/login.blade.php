<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15213d">

    <title>Iniciar sesión | Nantli Soluciones</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-900 antialiased">

    <main class="min-h-screen lg:grid lg:grid-cols-[46%_54%]">

        <!-- Panel corporativo -->
        <section
            class="relative isolate hidden min-h-screen overflow-hidden bg-[#15213d] text-white lg:flex lg:flex-col">

            <!-- Elementos decorativos -->
            <div aria-hidden="true"
                class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full border border-white/10">
            </div>

            <div aria-hidden="true"
                class="pointer-events-none absolute -right-24 top-24 h-[360px] w-[360px] rounded-full border border-white/10">
            </div>

            <div aria-hidden="true"
                class="pointer-events-none absolute bottom-0 left-0 h-72 w-72 rounded-full bg-sky-500/10 blur-3xl">
            </div>

            <div class="relative z-10 flex h-full min-h-screen flex-col px-10 py-10 xl:px-16 xl:py-12">

                <!-- Marca -->
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10">
                        <span class="text-2xl font-black tracking-tight text-white">N</span>
                    </div>

                    <div>
                        <p class="text-lg font-bold tracking-tight">
                            Nantli Soluciones
                        </p>
                        <p class="mt-0.5 text-xs tracking-wide text-slate-300">
                            Plataforma administrativa
                        </p>
                    </div>
                </div>

                <!-- Mensaje -->
                <div class="my-auto max-w-xl py-16">
                    <div
                        class="mb-7 inline-flex items-center gap-2 rounded-full border border-sky-300/20 bg-sky-400/10 px-4 py-2">
                        <span class="h-2 w-2 rounded-full bg-sky-300"></span>
                        <span class="text-xs font-semibold tracking-widest text-sky-200">
                            NANTLI EDUCATION
                        </span>
                    </div>

                    <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl 2xl:text-6xl">
                        La educación
                        <span class="block text-sky-300">
                            mejor organizada.
                        </span>
                    </h1>

                    <p class="mt-7 max-w-md text-base leading-8 text-slate-300">
                        Administra instituciones, controla sus accesos y
                        supervisa la plataforma desde un solo lugar.
                    </p>

                    <div class="mt-12 grid max-w-md grid-cols-2 gap-4">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-white/10">
                                <svg class="h-5 w-5 text-sky-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold">Instituciones</p>
                            <p class="mt-1 text-xs leading-5 text-slate-300">
                                Gestión centralizada de escuelas.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-white/10">
                                <svg class="h-5 w-5 text-sky-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold">Acceso seguro</p>
                            <p class="mt-1 text-xs leading-5 text-slate-300">
                                Control de usuarios y permisos.
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-slate-400">
                    <span>Uso exclusivo del personal autorizado.</span>
                    <span>Nantli Education</span>
                </div>
            </div>
        </section>

        <!-- Formulario -->
        <section class="flex min-h-screen flex-col bg-[#f5f7fb]">

            <!-- Encabezado móvil -->
            <div class="flex items-center gap-3 px-6 py-6 lg:hidden">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#15213d] text-xl font-bold text-white">
                    N
                </div>
                <div>
                    <p class="font-bold text-[#15213d]">Nantli Soluciones</p>
                    <p class="text-xs text-slate-500">Administración central</p>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center px-5 py-10 sm:px-10 lg:px-12">
                <div class="w-full max-w-[430px]">

                    <div class="mb-9">
                        <div
                            class="mb-5 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-semibold text-slate-600">
                                Portal administrativo
                            </span>
                        </div>

                        <h2 class="text-3xl font-bold tracking-tight text-[#15213d] sm:text-4xl">
                            Bienvenido de nuevo
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-slate-500">
                            Ingresa tus credenciales para acceder a la
                            consola de Nantli Soluciones.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        @if ($errors->any())
                            <div role="alert"
                                class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                Revisa tus credenciales e intenta nuevamente.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('nantli.login.store') }}" class="space-y-5">
                            @csrf

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Correo electrónico
                                </label>

                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    autocomplete="username" placeholder="nombre@nantlisoluciones.mx" required autofocus
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                                @error('email')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Contraseña
                                </label>

                                <input id="password" name="password" type="password" autocomplete="current-password"
                                    placeholder="Ingresa tu contraseña" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                                @error('password')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#15213d] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#24365c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#15213d]">
                                Iniciar sesión

                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </button>
                        </form>

                        <div class="mt-6 flex items-start gap-2 border-t border-slate-100 pt-5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
                            </svg>

                            <p class="text-xs leading-5 text-slate-500">
                                Acceso restringido al equipo administrativo autorizado.
                            </p>
                        </div>
                    </div>

                    <p class="mt-7 text-center text-sm text-slate-500">
                        ¿Administras una institución educativa?
                        <a href="{{ route('login') }}" class="font-bold text-[#15213d] hover:underline">
                            Acceso institucional
                        </a>
                    </p>
                </div>
            </div>

            <footer class="px-6 py-6 text-center text-xs text-slate-400">
                Nantli Soluciones · Administración central
            </footer>
        </section>
    </main>

</body>

</html>