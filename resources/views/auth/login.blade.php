<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Iniciar sesión | Nantli Education</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <main class="grid min-h-screen lg:grid-cols-2">

        <!-- Panel de identidad -->
        <section class="hidden bg-[#15213d] p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="flex items-center gap-3">
                <div class="flex size-12 items-center justify-center rounded-2xl bg-white/10 text-2xl font-bold">
                    N
                </div>

                <div>
                    <p class="text-xl font-bold">Nantli Education</p>
                    <p class="text-sm text-slate-300">
                        Una solución de Nantli Soluciones
                    </p>
                </div>
            </div>

            <div class="max-w-lg">
                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-sky-300">
                    Gestión académica
                </p>

                <h1 class="text-5xl font-semibold leading-tight tracking-tight">
                    La educación organizada en un solo lugar.
                </h1>

                <p class="mt-6 text-lg leading-relaxed text-slate-300">
                    Administra procesos académicos, da seguimiento
                    al aprendizaje y conecta a tu institución
                    con estudiantes y familias.
                </p>
            </div>

            <p class="text-sm text-slate-400">
                Nantli Education · Plataforma de gestión educativa
            </p>
        </section>

        <!-- Formulario -->
        <section class="flex min-h-screen items-center justify-center px-5 py-12 sm:px-10">

            <div class="w-full max-w-md">

                <div class="mb-10 lg:hidden">
                    <p class="text-2xl font-bold text-slate-900">
                        Nantli Education
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Una solución de Nantli Soluciones
                    </p>
                </div>

                <div class="mb-8">
                    <h2 class="text-3xl font-bold tracking-tight">
                        Bienvenido
                    </h2>

                    <p class="mt-3 text-slate-500">
                        Ingresa tus credenciales para acceder
                        a tu institución.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-6">

                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">
                            Correo electrónico
                        </label>

                        <input id="email" name="email" type="email" required autofocus autocomplete="username"
                            value="{{ old('email') }}" placeholder="correo@institucion.edu.mx"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold">
                            Contraseña
                        </label>

                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            placeholder="Ingresa tu contraseña"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                    </div>

                    <button type="submit"
                        class="w-full cursor-pointer rounded-xl bg-[#15213d] px-5 py-3.5 font-semibold text-white transition hover:bg-[#24365e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        Iniciar sesión
                    </button>
                </form>

                <p class="mt-10 text-center text-xs text-slate-400">
                    Acceso exclusivo para usuarios autorizados.
                </p>

            </div>
        </section>

    </main>

</body>

</html>