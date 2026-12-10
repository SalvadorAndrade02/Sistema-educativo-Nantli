<div class="mx-auto max-w-6xl space-y-7">

    <header>
        <p class="text-sm font-semibold text-[#145c55]">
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
    @include('institution.partials.community-navigation')
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold">
                Registrar estudiante
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Registra el expediente académico del estudiante
                y decide si necesita una cuenta para ingresar al sistema.
                La inscripción a un grupo se realizará posteriormente.
            </p>
        </div>
        <form wire:submit="createStudent" class="space-y-6">

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">

                    <p class="font-bold">
                        No se pudo registrar al estudiante
                    </p>

                    <p class="mt-1">
                        Revisa los siguientes datos:
                    </p>

                    <ul class="mt-3 list-disc space-y-1 pl-5">

                        @foreach ($errors->getMessages() as $field => $messages)
                            @foreach ($messages as $message)
                                <li>
                                    <strong>{{ $field }}:</strong>
                                    {{ $message }}
                                </li>
                            @endforeach
                        @endforeach

                    </ul>
                    <p class="mt-3 border-t border-red-200 pt-3 text-xs">
                        Modo de cuenta: {{ $accountMode }}
                        | Modo familiar: {{ $guardianMode }}
                    </p>
                </div>
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="student-first-name" class="mb-2 block text-sm font-semibold text-slate-900">
                        Nombre(s) *
                    </label>
                    <input id="student-first-name" type="text" wire:model="firstName" maxlength="100"
                        autocomplete="given-name" placeholder="Juan Carlos" class="w-full rounded-xl border border-slate-300 px-4 py-3
               outline-none transition focus:border-[#145c55]
               focus:ring-2 focus:ring-emerald-100">

                    @error('firstName')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="student-paternal-surname" class="mb-2 block text-sm font-semibold text-slate-900">
                        Apellido paterno *
                    </label>

                    <input id="student-paternal-surname" type="text" wire:model="paternalSurname" maxlength="100"
                        placeholder="Pérez" class="w-full rounded-xl border border-slate-300 px-4 py-3
               outline-none transition focus:border-[#145c55]
               focus:ring-2 focus:ring-emerald-100">

                    @error('paternalSurname')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="student-maternal-surname" class="mb-2 block text-sm font-semibold text-slate-900">
                        Apellido materno
                    </label>

                    <input id="student-maternal-surname" type="text" wire:model="maternalSurname" maxlength="100"
                        placeholder="López (opcional)" class="w-full rounded-xl border border-slate-300 px-4 py-3
               outline-none transition focus:border-[#145c55]
               focus:ring-2 focus:ring-emerald-100">

                    @error('maternalSurname')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="student-curp" class="mb-2 block text-sm font-semibold text-slate-900">
                        CURP
                    </label>

                    <input id="student-curp" type="text" wire:model="curp" maxlength="18" autocomplete="off"
                        placeholder="18 caracteres (opcional)"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 uppercase outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">

                    @error('curp')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 md:col-span-2">
                    <p class="text-sm font-semibold text-[#145c55]">
                        Matrícula automática
                    </p>

                    <p class="mt-1 text-sm text-slate-600">
                        La matrícula se generará al registrar al estudiante,
                        combinando el CCT, sus iniciales y un consecutivo
                        institucional único.
                    </p>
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


            <section class="border-t border-slate-100 pt-6">

                <fieldset>
                    <legend class="text-lg font-bold text-slate-900">
                        Acceso del estudiante
                    </legend>

                    <p class="mt-2 text-sm text-slate-500">
                        El expediente y la matrícula se crearán en ambas modalidades.
                        La cuenta de acceso es opcional.
                    </p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">

                        <label class="flex cursor-pointer gap-3 rounded-2xl border p-4 transition
                {{ $accountMode === 'without'
    ? 'border-[#145c55] bg-emerald-50 ring-1 ring-[#145c55]'
    : 'border-slate-200 bg-white hover:border-emerald-200' }}">

                            <input type="radio" name="student-account-mode" wire:model.live="accountMode"
                                value="without" class="mt-1 accent-[#145c55]">

                            <span class="space-y-1">
                                <span class="block text-sm font-semibold text-slate-900">
                                    Sin cuenta de acceso
                                </span>

                                <span class="block text-xs leading-relaxed text-slate-600">
                                    El alumno tendrá expediente, matrícula,
                                    inscripciones y calificaciones sin necesitar
                                    usuario ni contraseña.
                                </span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer gap-3 rounded-2xl border p-4 transition
                {{ $accountMode === 'with'
    ? 'border-[#145c55] bg-emerald-50 ring-1 ring-[#145c55]'
    : 'border-slate-200 bg-white hover:border-emerald-200' }}">

                            <input type="radio" name="student-account-mode" wire:model.live="accountMode" value="with"
                                class="mt-1 accent-[#145c55]">

                            <span class="space-y-1">
                                <span class="block text-sm font-semibold text-slate-900">
                                    Con cuenta de acceso
                                </span>

                                <span class="block text-xs leading-relaxed text-slate-600">
                                    Además del expediente académico, el estudiante
                                    tendrá credenciales para ingresar a su portal.
                                </span>
                            </span>
                        </label>

                    </div>

                    @error('accountMode')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                @if ($accountMode === 'with')

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50/60 p-5">

                        <h4 class="text-base font-bold text-slate-900">
                            Credenciales de acceso
                        </h4>

                        <p class="mt-1 text-sm text-slate-500">
                            El estudiante deberá cambiar su contraseña
                            durante el primer inicio de sesión.
                        </p>

                        <div class="mt-5 grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="student-username" class="mb-2 block text-sm font-semibold text-slate-900">
                                    Usuario institucional *
                                </label>
                                <input id="student-username" type="text" wire:model="username" maxlength="60"
                                    autocomplete="off" placeholder="alumno2026001"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">

                                <p class="mt-2 text-xs text-slate-500">
                                    Utilizará el CCT, este usuario y su contraseña.
                                </p>

                                @error('username')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="student-email" class="mb-2 block text-sm font-semibold text-slate-900">
                                    Correo de acceso *
                                </label>
                                <input id="student-email" type="email" wire:model="email" autocomplete="off"
                                    placeholder="alumno@institucion.edu.mx"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="student-password" class="mb-2 block text-sm font-semibold text-slate-900">
                                    Contraseña inicial *
                                </label>
                                <input id="student-password" type="password" wire:model="password"
                                    autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="student-password-confirm"
                                    class="mb-2 block text-sm font-semibold text-slate-900">
                                    Confirmar contraseña *
                                </label>
                                <input id="student-password-confirm" type="password" wire:model="password_confirmation"
                                    autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            </div>
                        </div>
                        <p class="mt-4 text-xs text-slate-500">
                            Utiliza al menos 12 caracteres con mayúsculas,
                            minúsculas, números y símbolos.
                        </p>
                    </div>
                @else
                    <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="text-sm font-semibold text-[#145c55]">
                            Registro sin credenciales
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            No se creará una cuenta de inicio de sesión.
                            El estudiante podrá tener matrícula, grupo,
                            calificaciones y familiares vinculados.
                            La habilitación posterior de su cuenta
                            se incorporará en una próxima etapa.
                        </p>
                    </div>
                @endif
            </section>

            <section class="border-t border-slate-100 pt-6">
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-900">
                        Domicilio del estudiante
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Información de residencia para el expediente escolar.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                            ['street', 'Calle', 'street', 'Calle principal'],
                            ['exteriorNumber', 'Número exterior', 'text', '123'],
                            ['interiorNumber', 'Número interior', 'text', 'A'],
                            ['neighborhood', 'Colonia', 'text', 'Centro'],
                            ['postalCode', 'Código postal', 'text', '73800'],
                            ['city', 'Localidad o ciudad', 'text', 'Teziutlán'],
                            ['municipality', 'Municipio', 'text', 'Teziutlán'],
                            ['state', 'Estado', 'text', 'Puebla'],
                            ['country', 'País', 'text', 'México'],
                        ] as [$field, $label, $type, $placeholder])
                        <div wire:key="address-{{ $field }}">
                            <label for="student-{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-800">
                                {{ $label }}
                            </label>

                            <input id="student-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                                placeholder="{{ $placeholder }}"
                                class="w-full rounded-xl border border-slate-300
                                                                                                   px-4 py-3 text-sm outline-none transition
                                                                                                   focus:border-[#145c55]
                                                                                                   focus:ring-2 focus:ring-emerald-100">

                            @error($field)
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="border-t border-slate-100 pt-6">
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-900">
                        Contacto de emergencia
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Persona a contactar en caso de una situación urgente.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div>
                        <label for="emergency-name" class="mb-2 block text-sm font-semibold text-slate-800">
                            Nombre completo
                        </label>

                        <input id="emergency-name" type="text" wire:model="emergencyContactName"
                            placeholder="Nombre del contacto" class="w-full rounded-xl border border-slate-300 px-4 py-3
                       text-sm focus:border-[#145c55]">

                        @error('emergencyContactName')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency-phone" class="mb-2 block text-sm font-semibold text-slate-800">
                            Teléfono
                        </label>

                        <input id="emergency-phone" type="tel" wire:model="emergencyContactPhone"
                            placeholder="Número de emergencia" class="w-full rounded-xl border border-slate-300 px-4 py-3
                       text-sm focus:border-[#145c55]">

                        @error('emergencyContactPhone')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency-relationship" class="mb-2 block text-sm font-semibold text-slate-800">
                            Parentesco o relación
                        </label>

                        <input id="emergency-relationship" type="text" wire:model="emergencyContactRelationship"
                            placeholder="Madre, padre, tutor..." class="w-full rounded-xl border border-slate-300 px-4 py-3
                       text-sm focus:border-[#145c55]">

                        @error('emergencyContactRelationship')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>


            <section class="border-t border-slate-100 pt-6">

                <div class="mb-6">
                    <p class="text-sm font-semibold text-[#145c55]">
                        Información familiar
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-slate-900">
                        Padre, madre o tutor
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Vincula al estudiante con su responsable familiar.
                        Puedes crear una cuenta, utilizar una existente
                        o completar esta información posteriormente.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4">
                        <input type="radio" name="guardianMode" wire:model.live="guardianMode" value="new"
                            class="accent-[#145c55]">
                        <span class="text-sm font-medium">Nuevo tutor</span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4">
                        <input type="radio" name="guardianMode" wire:model.live="guardianMode" value="existing"
                            class="accent-[#145c55]">
                        <span class="text-sm font-medium">Tutor existente</span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4">
                        <input type="radio" name="guardianMode" wire:model.live="guardianMode" value="none"
                            class="accent-[#145c55]">
                        <span class="text-sm font-medium">Sin tutor por ahora</span>
                    </label>
                </div>

                @error('guardianMode')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if ($guardianMode !== 'none')
                    <div class="mt-6">
                        <label for="guardian-relationship" class="mb-2 block text-sm font-semibold text-slate-800">
                            Parentesco
                        </label>

                        <select id="guardian-relationship" wire:model="guardianRelationship"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm sm:max-w-sm">
                            <option value="mother">Madre</option>
                            <option value="father">Padre</option>
                            <option value="guardian">Tutor legal</option>
                            <option value="other">Otro familiar</option>
                        </select>

                        @error('guardianRelationship')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                @endif

                @if ($guardianMode === 'new')

                    <div wire:key="new-guardian" class="mt-6 space-y-5">

                        <h4 class="font-bold text-slate-900">
                            Datos y acceso del nuevo tutor
                        </h4>

                        <div class="grid gap-5 md:grid-cols-2">

                            @foreach ([
                                    ['guardianName', 'Nombre completo', 'text', 'María López García'],
                                    ['guardianUsername', 'Usuario institucional', 'text', 'maria.lopez'],
                                    ['guardianEmail', 'Correo electrónico', 'email', 'familiar@escuela.test'],
                                ] as [$field, $label, $type, $placeholder])
                                <div wire:key="guardian-field-{{ $field }}">
                                    <label for="{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-800">
                                        {{ $label }}
                                    </label>

                                    <input id="{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                                        placeholder="{{ $placeholder }}" autocomplete="off"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55]">

                                    @error($field)
                                        <p class="mt-2 text-xs text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            @endforeach

                            <div>
                                <label for="guardianPassword" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Contraseña temporal
                                </label>

                                <input id="guardianPassword" type="password" wire:model="guardianPassword"
                                    autocomplete="new-password"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">

                                @error('guardianPassword')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="guardianPasswordConfirmation"
                                    class="mb-2 block text-sm font-semibold text-slate-800">
                                    Confirmar contraseña
                                </label>

                                <input id="guardianPasswordConfirmation" type="password"
                                    wire:model="guardianPassword_confirmation" autocomplete="new-password"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
                            </div>

                        </div>

                        <p class="rounded-xl bg-emerald-50 p-4 text-xs leading-5 text-emerald-800">
                            Se creará una cuenta institucional independiente
                            para el familiar. Tendrá que cambiar su contraseña
                            inicial. El vínculo con el estudiante quedará
                            pendiente de verificación.
                        </p>
                    </div>

                @elseif ($guardianMode === 'existing')
                    @include('livewire.academic.students.partials.guardian-picker')
                @else
                    <p class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        Puedes registrar al estudiante sin tutor y vincular
                        un familiar desde su expediente posteriormente.
                    </p>
                @endif
            </section>

            <div class="flex justify-end border-t border-slate-100 pt-5">

                <button type="submit" wire:loading.attr="disabled" wire:target="createStudent"
                    class="rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-50">
                    <span wire:loading.remove wire:target="createStudent">
                        {{ $accountMode === 'with' ? 'Registrar estudiante y crear acceso' : 'Registrar estudiante' }}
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
            <div class="mb-5">
                <a href="{{ route('institution.academic.guardians.index') }}" class="inline-flex min-h-10 items-center justify-center
               rounded-xl border border-emerald-200
               bg-white px-4 py-2 text-sm font-semibold
               text-[#145c55] transition hover:bg-emerald-50">
                    Consultar padres y tutores
                </a>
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
                            {{ $student->full_name }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Matrícula: {{ $student->student_number }}
                        </p>

                        <p class="mt-1 break-all text-xs text-slate-500">
                            @if ($student->user?->email)
                                {{ $student->user->email }}
                            @else
                                <span class="text-amber-700">
                                    Sin cuenta de acceso
                                </span>
                            @endif
                        </p>
                    </div>

                    <span
                        class="rounded-full px-3 py-1 text-xs font-semibold{{ match ($student->status) { 'active' => 'bg-emerald-50 text-emerald-700', 'graduated' => 'bg-sky-50 text-[#145c55]', default => 'bg-slate-100 text-slate-600', } }}">
                        {{ match ($student->status) { 'active' => 'Activo', 'graduated' => 'Egresado', default => 'Inactivo', } }}
                    </span>

                    <a href="{{ route('institution.academic.students.show', ['student' => $student->id,]) }}" class="inline-flex min-h-10 items-center justify-center
                                                                           rounded-xl border border-emerald-200
                                                                           px-4 py-2 text-sm font-semibold text-[#145c55]
                                                                           transition hover:bg-emerald-50">
                        Ver expediente
                    </a>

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