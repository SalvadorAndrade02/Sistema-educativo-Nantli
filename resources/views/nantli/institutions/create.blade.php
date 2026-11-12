@extends('nantli.layouts.app')

@section('title', 'Nueva institución | Nantli Soluciones')
@section('header', 'Nueva institución')

@section('content')

    <div class="mx-auto w-full max-w-5xl space-y-8">

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200
                       bg-red-50 px-5 py-4 text-sm text-red-800">
                <p class="font-bold">
                    No fue posible registrar la institución.
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Navegación -->
        <div>
            <a href="{{ route('nantli.institutions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold
                                       text-slate-500 transition hover:text-[#15213d]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Volver a instituciones
            </a>

            <p class="mt-7 text-xs font-bold uppercase tracking-widest text-sky-700">
                Gestión institucional
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Registrar institución
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">
                Registra una escuela y configura la cuenta de su primer
                administrador. Posteriormente podrá administrar su
                estructura académica desde Nantli Education.
            </p>
        </div>

        <form action="{{ route('nantli.institutions.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf

            <!-- Datos de escuela -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                    <div class="flex size-11 shrink-0 items-center justify-center
                                                rounded-xl bg-[#edf1f7] text-[#15213d]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V5l7-3 7 3v16M10 21v-4h4v4" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#15213d]">
                            Información institucional
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Datos generales e identificación de la escuela
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">

                    <div class="lg:col-span-2">
                        <label for="institution-name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre de la institución
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="institution-name" name="institution_name" type="text" maxlength="200" required
                            value="{{ old('institution_name') }}"
                            placeholder="Ej. Instituto Tecnológico Superior de Teziutlán" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        @error('institution_name')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="institution-cct" class="mb-2 block text-sm font-semibold text-slate-700">
                            Clave de Centro de Trabajo (CCT)
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="institution-cct" name="cct" type="text" maxlength="10" minlength="10" required
                            pattern="[A-Za-z0-9]{10}" autocapitalize="characters"
                            oninput="this.value = this.value.toUpperCase()" value="{{ old('cct') }}"
                            placeholder="10 caracteres alfanuméricos" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm uppercase tracking-wider
                                                   outline-none transition focus:border-[#15213d]
                                                   focus:ring-4 focus:ring-slate-100">

                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Debe contener exactamente 10 caracteres.
                            Se convertirá automáticamente a mayúsculas.
                        </p>

                        @error('cct')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education-level" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nivel educativo
                            <span class="text-red-600">*</span>
                        </label>

                        <select id="education-level" name="education_level" required class="w-full rounded-xl border border-slate-300
                                                   bg-white px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                            <option value="">Selecciona un nivel</option>

                            @foreach ([
                                    'preschool' => 'Kínder / Preescolar',
                                    'primary' => 'Primaria',
                                    'secondary' => 'Secundaria',
                                    'high_school' => 'Preparatoria',
                                    'university' => 'Universidad',
                                ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('education_level') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('education_level')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label for="institution-logo" class="mb-2 block text-sm font-semibold text-slate-700">
                            Logotipo institucional
                        </label>

                        <div class="rounded-xl border border-dashed border-slate-300
                                                    bg-slate-50 px-5 py-6">
                            <input id="institution-logo" name="logo" type="file" accept=".png,.jpg,.jpeg,.webp" class="block w-full text-sm text-slate-600
                                                       file:mr-4 file:rounded-lg file:border-0
                                                       file:bg-[#15213d] file:px-4 file:py-2.5
                                                       file:text-xs file:font-semibold file:text-white
                                                       hover:file:bg-[#24365c]">

                            <p class="mt-3 text-xs text-slate-500">
                                Opcional. Formatos PNG, JPG y WebP.
                                El backend limitará tamaño y validará el archivo.
                            </p>
                        </div>

                        @error('logo')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Representante -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                    <div class="flex size-11 shrink-0 items-center justify-center
                                                rounded-xl bg-[#edf1f7] text-[#15213d]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#15213d]">
                            Administrador institucional
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Persona responsable de configurar y administrar la escuela
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">

                    <div class="lg:col-span-2">
                        <label for="representative-name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre completo
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="representative-name" name="representative_name" type="text" required maxlength="255"
                            value="{{ old('representative_name') }}" placeholder="Nombre y apellidos del representante"
                            class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        @error('representative_name')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="representative-username" class="mb-2 block text-sm font-semibold text-slate-700">
                            Usuario de acceso
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="representative-username" name="username" type="text" required maxlength="60"
                            autocomplete="off" value="{{ old('username') }}" placeholder="Ej. direccion" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        <p class="mt-2 text-xs text-slate-500">
                            El usuario se identificará junto con el CCT de su escuela.
                        </p>

                        @error('username')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="representative-email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Correo electrónico
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="representative-email" name="email" type="email" required maxlength="255"
                            autocomplete="off" value="{{ old('email') }}" placeholder="direccion@escuela.mx" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        @error('email')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="representative-password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Contraseña inicial
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="representative-password" name="password" type="password" required
                            autocomplete="new-password" placeholder="Contraseña temporal" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        @error('password')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="representative-password-confirmation"
                            class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirmar contraseña
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="representative-password-confirmation" name="password_confirmation" type="password"
                            required autocomplete="new-password" placeholder="Repite la contraseña" class="w-full rounded-xl border border-slate-300
                                                   px-4 py-3 text-sm outline-none transition
                                                   focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                    </div>

                    <div class="lg:col-span-2">
                        <div class="flex items-start gap-3 rounded-xl border
                                                    border-sky-100 bg-sky-50 p-4">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-700" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3" />
                            </svg>

                            <div>
                                <p class="text-sm font-bold text-sky-900">
                                    Cambio obligatorio de contraseña
                                </p>

                                <p class="mt-1 text-xs leading-6 text-sky-800">
                                    El administrador utilizará esta contraseña
                                    únicamente para su primer acceso.
                                    El sistema le solicitará establecer una nueva
                                    antes de habilitar las funciones académicas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Acciones -->
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('nantli.institutions.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit" title="El guardado se habilitará cuando terminemos la integración segura"
                    class="inline-flex items-center justify-center rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white">
                    Registrar institución
                </button>
            </div>
        </form>
    </div>
@endsection