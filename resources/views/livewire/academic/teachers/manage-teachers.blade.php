<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-emerald-700">
            Gestión de personal
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Docentes
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Registra profesores, administra sus cuentas y
            consulta el personal de tu institución.
        </p>
    </header>

    @if (!$showCreateForm)
        <div class="flex justify-end">
            <button type="button" wire:click="openCreateForm" wire:loading.attr="disabled" wire:target="openCreateForm"
                class="inline-flex min-h-11 items-center justify-center
                                   gap-2 rounded-xl bg-[#145c55] px-5 py-3
                                   text-sm font-semibold text-white transition
                                   hover:bg-[#0f4a43] disabled:opacity-50">
                <span aria-hidden="true">+</span>
                Nuevo docente
            </button>
        </div>
    @endif

    @include('institution.partials.community-navigation')
    @if ($institutionLevel === 'university')
        <a href="{{ route('institution.academic.teachers.assignments') }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43]">
            Administrar asignaciones docentes
        </a>

    @endif
    

    @if ($showCreateForm)
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Registrar nuevo docente
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Al guardar se creará también su cuenta de acceso.
                </p>
            </div>

            <form wire:submit="createTeacher" class="space-y-5">

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="teacher-name" class="mb-2 block text-sm font-semibold">
                            Nombre completo
                        </label>

                        <input id="teacher-name" type="text" wire:model="name" autocomplete="name"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="Nombre del docente">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="teacher-code" class="mb-2 block text-sm font-semibold">
                            Clave de empleado
                        </label>

                        <input id="teacher-code" type="text" wire:model="employeeCode"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="DOC-001">

                        @error('employeeCode')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="teacher-username" class="mb-2 block text-sm font-semibold text-slate-900">
                            Usuario institucional
                        </label>

                        <input id="teacher-username" type="text" wire:model="username" maxlength="60" autocomplete="off"
                            placeholder="docente01" class="w-full rounded-xl border border-slate-300
                       px-4 py-3 outline-none transition
                       focus:border-[#145c55]
                       focus:ring-2 focus:ring-emerald-100">

                        <p class="mt-2 text-xs text-slate-500">
                            El docente utilizará este usuario junto con
                            el CCT de la institución para iniciar sesión.
                        </p>

                        @error('username')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="teacher-email" class="mb-2 block text-sm font-semibold">
                            Correo de acceso
                        </label>

                        <input id="teacher-email" type="email" wire:model="email" autocomplete="off"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="docente@institucion.edu.mx">

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="teacher-specialty" class="mb-2 block text-sm font-semibold">
                            Especialidad (opcional)
                        </label>

                        <input id="teacher-specialty" type="text" wire:model="specialty"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Desarrollo de software">
                    </div>

                    <div>
                        <label for="teacher-degree" class="mb-2 block text-sm font-semibold">
                            Grado académico (opcional)
                        </label>

                        <input id="teacher-degree" type="text" wire:model="academicDegree"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="Maestría">
                    </div>

                </div>

                <div class="border-t border-slate-100 pt-5">

                    <h3 class="mb-4 font-semibold text-slate-900">
                        Credenciales de acceso
                    </h3>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="teacher-password" class="mb-2 block text-sm font-semibold">
                                Contraseña inicial
                            </label>

                            <input id="teacher-password" type="password" wire:model="password" autocomplete="new-password"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="teacher-password-confirm" class="mb-2 block text-sm font-semibold">
                                Confirmar contraseña
                            </label>

                            <input id="teacher-password-confirm" type="password" wire:model="password_confirmation"
                                autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Usa al menos 12 caracteres, combinando
                        mayúsculas, minúsculas, números y símbolos.
                        Comparte las credenciales por un medio seguro.
                    </p>
                    <p class="mt-2 text-xs font-medium text-[#145c55]">
                        Por seguridad, el docente deberá cambiar
                        su contraseña durante el primer inicio de sesión.
                    </p>
                </div>


                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                    <button type="button" wire:click="cancelCreateForm" wire:loading.attr="disabled"
                        wire:target="createTeacher" class="inline-flex min-h-11 items-center justify-center
                   rounded-xl border border-slate-300 bg-white
                   px-5 py-3 text-sm font-semibold text-slate-700
                   transition hover:bg-slate-50 disabled:opacity-50">
                        Cancelar
                    </button>

                    <button type="submit" wire:loading.attr="disabled" wire:target="createTeacher" class="inline-flex min-h-11 items-center justify-center
                   rounded-xl bg-[#145c55] px-6 py-3
                   text-sm font-semibold text-white transition
                   hover:bg-[#0f4a43] disabled:opacity-50">
                        <span wire:loading.remove wire:target="createTeacher">
                            Registrar docente y crear acceso
                        </span>

                        <span wire:loading wire:target="createTeacher">
                            Guardando...
                        </span>
                    </button>

                </div>


            </form>
        </section>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 class="text-lg font-bold">
                    Directorio de docentes
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Busca por nombre, clave o correo.
                </p>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $teachers->total() }} registros
            </span>

        </div>

        <label for="teacher-search" class="mb-2 block text-sm font-semibold">
            Buscar docente
        </label>

        <input id="teacher-search" type="search" wire:model.live.debounce.350ms="search"
            placeholder="Escribe nombre, clave o correo..."
            class="mb-5 w-full rounded-xl border border-slate-300 px-4 py-3">

        <div class="space-y-3">

            @forelse ($teachers as $teacher)

                    <article wire:key="teacher-{{ $teacher->id }}"
                        class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">

                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-900">
                                {{ $teacher->user->name }}
                            </h3>

                            <p class="mt-1 break-all text-sm text-slate-500">
                                {{ $teacher->user->email }}
                            </p>

                            <p class="mt-2 text-xs text-slate-500">
                                {{ $teacher->employee_code }}
                                @if ($teacher->specialty)
                                    · {{ $teacher->specialty }}
                                @endif
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                                                                                                                {{ $teacher->status === 'active'
                ? 'bg-emerald-50 text-emerald-700'
                : 'bg-slate-100 text-slate-600' }}">

                            {{ $teacher->status === 'active'
                ? 'Activo'
                : 'Inactivo' }}
                        </span>

                    </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                    <p class="font-semibold">
                        No se encontraron docentes
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Cambia el término de búsqueda o registra uno nuevo.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="mt-6">
            {{ $teachers->links() }}
        </div>

    </section>

</div>