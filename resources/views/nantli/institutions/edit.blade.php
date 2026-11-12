@extends('nantli.layouts.app')

@section('title', 'Editar institución | Nantli Soluciones')
@section('header', 'Editar institución')

@section('content')

    <div class="mx-auto w-full max-w-5xl space-y-7">

        <div>
            <a href="{{ route('nantli.institutions.show', $institution) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#15213d]">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Volver al expediente
            </a>

            <p class="mt-7 text-xs font-bold uppercase tracking-widest text-sky-700">
                Gestión institucional
            </p>

            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#15213d]">
                Editar institución
            </h1>

            <p class="mt-3 text-sm leading-7 text-slate-500">
                Actualiza la información de la escuela sin modificar
                su identificador institucional ni sus cuentas de acceso.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                <p class="font-bold">Revisa los datos del formulario.</p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('nantli.institutions.update', $institution) }}" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PATCH')

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-6 py-5">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#edf1f7] text-[#15213d]">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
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
                            Identificación y datos generales
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">

                    <div class="lg:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre de la institución
                            <span class="text-red-600">*</span>
                        </label>

                        <input id="name" name="name" type="text" required maxlength="200"
                            value="{{ old('name', $institution->name) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">

                        @error('name')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cct" class="mb-2 block text-sm font-semibold text-slate-700">
                            Clave de Centro de Trabajo
                        </label>

                        <input id="cct" type="text" value="{{ $institution->cct }}" readonly aria-describedby="cct-help"
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-semibold tracking-wider text-slate-600 outline-none">

                        <p id="cct-help" class="mt-2 text-xs leading-5 text-slate-500">
                            El CCT permanece fijo para conservar
                            la identificación de esta escuela.
                        </p>
                    </div>

                    <div>
                        <label for="education_level" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nivel educativo
                            <span class="text-red-600">*</span>
                        </label>

                        <select id="education_level" name="education_level" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#15213d] focus:ring-4 focus:ring-slate-100">
                            <option value="preschool" @selected(old('education_level', $institution->education_level) === 'preschool')>
                                Preescolar
                            </option>

                            <option value="primary" @selected(old('education_level', $institution->education_level) === 'primary')>
                                Primaria
                            </option>

                            <option value="secondary" @selected(old('education_level', $institution->education_level) === 'secondary')>
                                Secundaria
                            </option>

                            <option value="high_school" @selected(old('education_level', $institution->education_level) === 'high_school')>
                                Preparatoria
                            </option>

                            <option value="university" @selected(old('education_level', $institution->education_level) === 'university')>
                                Universidad
                            </option>
                        </select>

                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Si la escuela ya tiene ciclos académicos,
                            no se permitirá cambiar su nivel.
                        </p>

                        @error('education_level')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label for="logo" class="mb-2 block text-sm font-semibold text-slate-700">
                            Logotipo institucional
                        </label>

                        @if ($institution->logo_path)
                            <div class="mb-4 flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div
                                    class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white">
                                    <img src="{{ asset('storage/' . $institution->logo_path) }}"
                                        alt="Logotipo actual de {{ $institution->name }}"
                                        class="h-full w-full object-contain p-2">
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-[#15213d]">
                                        Logotipo actual
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Se conservará si no seleccionas otro archivo.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5">
                            <input id="logo" name="logo" type="file" accept=".png,.jpg,.jpeg,.webp"
                                class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#15213d] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#24365c]">

                            <p class="mt-3 text-xs text-slate-500">
                                PNG, JPG o WebP. Tamaño máximo: 2 MB.
                            </p>
                        </div>

                        @error('logo')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-sky-100 bg-sky-50 p-5">
                <div class="flex items-start gap-3">
                    <svg width="20" height="20" class="mt-0.5 shrink-0 text-sky-700" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                    </svg>

                    <div>
                        <h2 class="text-sm font-bold text-sky-900">
                            Datos protegidos
                        </h2>

                        <p class="mt-2 text-xs leading-6 text-sky-800">
                            Esta actualización no modificará el CCT,
                            las cuentas institucionales, las contraseñas,
                            los roles ni los registros académicos.
                        </p>
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('nantli.institutions.show', $institution) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Cancelar
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365c]">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

@endsection