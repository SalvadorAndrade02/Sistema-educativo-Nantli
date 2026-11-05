<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-sky-700">
            Gestión escolar
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
            Estudiantes
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Registra alumnos, crea sus cuentas y consulta
            el directorio de tu institución.
        </p>
    </header>

    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-bold">
                Registrar estudiante
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                El alumno tendrá una cuenta de acceso.
                La inscripción a un grupo se realizará posteriormente.
            </p>
        </div>

        <form wire:submit="createStudent" class="space-y-6">

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label for="student-name" class="mb-2 block text-sm font-semibold">
                        Nombre completo
                    </label>

                    <input id="student-name" type="text" wire:model="name" autocomplete="name"
                        placeholder="Nombre del estudiante" class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="student-number" class="mb-2 block text-sm font-semibold">
                        Matrícula
                    </label>

                    <input id="student-number" type="text" wire:model="studentNumber" maxlength="40"
                        placeholder="ALU-2027-001" class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('studentNumber')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="student-email" class="mb-2 block text-sm font-semibold">
                        Correo de acceso
                    </label>

                    <input id="student-email" type="email" wire:model="email" autocomplete="off"
                        placeholder="alumno@institucion.edu.mx"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="student-phone" class="mb-2 block text-sm font-semibold">
                        Teléfono (opcional)
                    </label>

                    <input id="student-phone" type="tel" wire:model="phone" autocomplete="off"
                        placeholder="Número de contacto" class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="student-birth" class="mb-2 block text-sm font-semibold">
                        Fecha de nacimiento (opcional)
                    </label>

                    <input id="student-birth" type="date" wire:model="birthDate"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @error('birthDate')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="border-t border-slate-100 pt-6">

                <h3 class="text-lg font-bold">
                    Cuenta del estudiante
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    La contraseña se almacenará mediante hash.
                    No aparecerá posteriormente en el expediente.
                </p>

                <div class="mt-5 grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="student-password" class="mb-2 block text-sm font-semibold">
                            Contraseña inicial
                        </label>

                        <input id="student-password" type="password" wire:model="password" autocomplete="new-password"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="student-password-confirm" class="mb-2 block text-sm font-semibold">
                            Confirmar contraseña
                        </label>

                        <input id="student-password-confirm" type="password" wire:model="password_confirmation"
                            autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                    </div>

                </div>

                <p class="mt-3 text-xs text-slate-500">
                    Utiliza al menos 12 caracteres con mayúsculas,
                    minúsculas, números y símbolos.
                </p>
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-5">

                <button type="submit" wire:loading.attr="disabled" wire:target="createStudent"
                    class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-50">

                    <span wire:loading.remove wire:target="createStudent">
                        Registrar estudiante y crear acceso
                    </span>

                    <span wire:loading wire:target="createStudent">
                        Guardando...
                    </span>
                </button>

            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">

            <div>
                <h2 class="text-xl font-bold">
                    Directorio de estudiantes
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Busca alumnos por nombre, matrícula o correo.
                </p>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $students->total() }} resultados
            </span>
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-[minmax(0,1fr)_200px]">

            <div>
                <label for="student-search" class="mb-2 block text-sm font-semibold">
                    Buscar estudiante
                </label>

                <input id="student-search" type="search" wire:model.live.debounce.350ms="search"
                    placeholder="Escribe nombre, matrícula o correo..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label for="student-status" class="mb-2 block text-sm font-semibold">
                    Estado
                </label>

                <select id="student-status" wire:model.change.live="statusFilter"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="all">Todos</option>
                    <option value="active">Activos</option>
                    <option value="inactive">Inactivos</option>
                    <option value="graduated">Egresados</option>
                </select>
            </div>

        </div>

        <div class="space-y-3">

            @forelse ($students as $student)

                        <article wire:key="student-{{ $student->id }}"
                            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 p-4">

                            <div class="min-w-0">

                                <h3 class="font-semibold text-slate-900">
                                    {{ $student->user->name }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Matrícula: {{ $student->student_number }}
                                </p>

                                <p class="mt-1 break-all text-xs text-slate-500">
                                    {{ $student->user->email }}
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ match ($student->status) {
                    'active' => 'bg-emerald-50 text-emerald-700',
                    'graduated' => 'bg-sky-50 text-sky-700',
                    default => 'bg-slate-100 text-slate-600',
                } }}">

                                {{ match ($student->status) {
                    'active' => 'Activo',
                    'graduated' => 'Egresado',
                    default => 'Inactivo',
                } }}
                            </span>

                        </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">

                    <p class="font-semibold">
                        No se encontraron estudiantes
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Modifica los filtros o registra un nuevo alumno.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="mt-6">
            {{ $students->links() }}
        </div>
    </section>

</div>