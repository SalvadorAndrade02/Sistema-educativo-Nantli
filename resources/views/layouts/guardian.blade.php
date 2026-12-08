@props([
    'title' => null,
])

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#145c55">

    <title>
        {{ $title ?? 'Portal Familiar' }} · Nantli Education
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @livewireStyles
</head>

<body class="min-h-screen bg-[#f7faf9] text-slate-900 antialiased">
@include('components.nantli-flash')
    <div class="min-h-screen lg:pl-72">

        <x-portals.navigation profile="guardian" />

        <main id="contenido-academico" class="scroll-mt-24 mx-auto w-full max-w-7xl flex-1 px-4 pb-12 pt-7 sm:px-6 sm:pt-10 lg:px-8">

            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#145c55]">
                        Nantli Education
                    </p>

                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#145c55] sm:text-3xl">
                        Mi espacio familiar
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                        Acompaña el progreso escolar de tus hijos
                        y consulta su información académica.
                    </p>
                </div>

                <span
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow-sm">

                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    Portal Familiar
                </span>

            </div>

            <div class="space-y-6">

                {{ $slot ?? '' }}

                @yield('content')

            </div>

        </main>

        <footer class="border-t border-slate-200/80 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">

                <p>
                    © {{ date('Y') }} Nantli Education
                </p>

                <p>
                    Información académica de acceso autorizado
                </p>

            </div>
        </footer>

    </div>

    @livewireScripts

</body>

</html>