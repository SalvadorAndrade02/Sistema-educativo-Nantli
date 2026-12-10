<div class="mx-auto max-w-6xl space-y-7" x-data="{ activeTab: 'general' }">
    <header class="space-y-4">
        <a href="{{ route('institution.academic.students.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
            ← Volver a estudiantes
        </a>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <p class="text-sm font-semibold text-[#145c55]">
                Control Escolar · Expediente individual
            </p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">
                {{ $student->full_name }}
            </h1>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span class="rounded-lg bg-emerald-50 px-3 py-2 font-mono text-sm font-semibold text-[#145c55]">
                    {{ $student->student_number }}
                </span>
                <span
                    class="rounded-full px-3 py-1 text-xs font-semibold
                    {{ $student->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ match ($student->status) { 'active' => 'Activo', 'graduated' => 'Egresado', default => 'Inactivo', } }}
                </span>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                La matrícula es permanente y no cambia al actualizar el expediente.
            </p>
        </div>
    </header>

    {{-- Navegación interna del expediente --}}
    <nav aria-label="Secciones del expediente" class="border-b border-slate-200">
        <div class="flex gap-1 overflow-x-auto">
            @foreach ([
                    ['id' => 'general', 'label' => 'Datos generales'],
                    ['id' => 'academic', 'label' => 'Académico'],
                    ['id' => 'family', 'label' => 'Familiares'],
                    ['id' => 'documents', 'label' => 'Documentos'],
                    ['id' => 'access', 'label' => 'Acceso al portal'],
                ] as $tab)
                <button type="button" x-on:click="activeTab = '{{ $tab['id'] }}'"
                    :aria-current="activeTab === '{{ $tab['id'] }}' ? 'page' : null "
                    :class=" activeTab === '{{ $tab['id'] }}' ? 'border-[#145c55] text-[#145c55] font-bold' : 'border-transparent text-slate-500 hover:text-slate-900' "
                    class="min-h-12 shrink-0 whitespace-nowrap border-b-[3px] px-4 py-3 text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#145c55]">
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>
    </nav>
    <div x-show="activeTab === 'general'">
        <form wire:submit="save" class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-slate-900">
                        Datos personales
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Información de identidad del estudiante.
                    </p>
                </div>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ([
                            ['firstName', 'Nombre(s)', 'text', 'Juan Carlos'],
                            ['paternalSurname', 'Apellido paterno', 'text', 'Pérez'],
                            ['maternalSurname', 'Apellido materno', 'text', 'López'],
                            ['curp', 'CURP', 'text', '18 caracteres'],
                            ['birthDate', 'Fecha de nacimiento', 'date', ''],
                            ['phone', 'Teléfono', 'tel', 'Teléfono de contacto'],
                        ] as [$field, $label, $type, $placeholder])
                        <div wire:key="profile-personal-{{ $field }}">
                            <label for="profile-{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-800">
                                {{ $label }}
                            </label>
                            <input id="profile-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                                placeholder="{{ $placeholder }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                            @error($field)
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
                <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-600">
                    En expedientes antiguos, completa el nombre y los apellidos
                    para actualizar también el nombre que aparece en el directorio.
                </p>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-slate-900">
                        Domicilio
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Dirección registrada del estudiante.
                    </p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                            ['street', 'Calle'],
                            ['exteriorNumber', 'Número exterior'],
                            ['interiorNumber', 'Número interior'],
                            ['neighborhood', 'Colonia'],
                            ['postalCode', 'Código postal'],
                            ['city', 'Localidad o ciudad'],
                            ['municipality', 'Municipio'],
                            ['state', 'Estado'],
                            ['country', 'País'],
                        ] as [$field, $label])
                        <div wire:key="profile-address-{{ $field }}">
                            <label for="profile-{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-800">
                                {{ $label }}
                            </label>

                            <input id="profile-{{ $field }}" type="text" wire:model="{{ $field }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                            @error($field)
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-slate-900">
                        Contacto de emergencia
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Persona a contactar en caso de una situación urgente.
                    </p>
                </div>
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ([
                            ['emergencyContactName', 'Nombre completo'],
                            ['emergencyContactPhone', 'Teléfono'],
                            ['emergencyContactRelationship', 'Parentesco o relación'],
                        ] as [$field, $label])
                        <div wire:key="profile-emergency-{{ $field }}">
                            <label for="profile-{{ $field }}" class="mb-2 block text-sm font-semibold text-slate-800">
                                {{ $label }}
                            </label>
                            <input id="profile-{{ $field }}"
                                type="{{ $field === 'emergencyContactPhone' ? 'tel' : 'text' }}" wire:model="{{ $field }}"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                            @error($field)
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <div
                class="sticky bottom-3 z-10 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Guarda para actualizar el expediente sin cambiar la matrícula.
                    </p>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex min-h-11 items-center justify-center rounded-xl
                           bg-[#145c55] px-6 py-3 text-sm font-semibold text-white
                           transition hover:bg-[#0f4a43] disabled:opacity-50">
                        <span wire:loading.remove wire:target="save">
                            Guardar cambios
                        </span>
                        <span wire:loading wire:target="save">
                            Guardando...
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Acceso del estudiante al portal --}}
    <section x-show="activeTab === 'access'" x-cloak class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Acceso al portal estudiantil
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Administra las credenciales de acceso sin modificar
                    la matrícula ni el historial académico.
                </p>
            </div>
            @if ($student->user_id === null)
                @if ($student->status === 'active')
                    <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="font-semibold text-amber-900">
                            Sin cuenta de acceso
                        </p>
                        <p class="mt-1 text-sm text-amber-800">
                            Este estudiante tiene expediente académico,
                            pero todavía no puede iniciar sesión.
                        </p>
                    </div>
                    <form x-data="{ confirming: false }"
                        x-on:submit.prevent=" if (confirming) return; confirming = true; window.NantliAlerts.confirm({ title: 'Habilitar acceso', message: '¿Confirmas que deseas crear una cuenta para este estudiante?', confirmText: 'Sí, habilitar', danger: false}).then(async (result) => { if (result.isConfirmed) { await $wire.activateStudentAccess();}}).finally(() => { confirming = false;}); "
                        class="space-y-5">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="access-username" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Usuario institucional *
                                </label>
                                <input id="access-username" type="text" wire:model="accessUsername" autocomplete="off"
                                    maxlength="60" required placeholder="alumno2026001"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @error('accessUsername')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="access-email" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Correo electrónico *
                                </label>
                                <input id="access-email" type="email" wire:model="accessEmail" autocomplete="off"
                                    maxlength="255" required placeholder="alumno@escuela.edu.mx"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @error('accessEmail')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="access-password" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Contraseña inicial *
                                </label>
                                <input id="access-password" type="password" wire:model="accessPassword"
                                    autocomplete="new-password" minlength="12" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @error('accessPassword')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="access-confirm" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Confirmar contraseña *
                                </label>
                                <input id="access-confirm" type="password" wire:model="accessPassword_confirmation"
                                    autocomplete="new-password" minlength="12" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:outline-none focus:ring-2 focus:ring-emerald-100">
                            </div>
                        </div>
                        <p class="text-xs text-slate-500">
                            La contraseña debe tener al menos 12 caracteres,
                            incluyendo mayúsculas, minúsculas, números y símbolos.
                        </p>
                        <div class="flex justify-end border-t border-slate-100 pt-5">
                            <button type="submit" x-bind:disabled="confirming" wire:loading.attr="disabled"
                                wire:target="activateStudentAccess"
                                class="min-h-11 rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45] disabled:opacity-50">
                                <span wire:loading.remove wire:target="activateStudentAccess">
                                    Habilitar acceso
                                </span>
                                <span wire:loading wire:target="activateStudentAccess">
                                    Creando cuenta...
                                </span>
                            </button>
                        </div>
                    </form>
                @else
                    <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                        Solo se puede habilitar el acceso de estudiantes activos.
                    </p>
                @endif

            @else
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                    <p class="font-semibold text-[#145c55]">
                        Cuenta vinculada
                    </p>
                    <p class="mt-2 text-sm text-slate-700">
                        El estudiante ya tiene una cuenta asociada
                        a su expediente académico.
                    </p>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Correo electrónico</p>
                        <p class="mt-1 break-all font-semibold text-slate-900">
                            {{ $student->user?->email ?? 'No disponible' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Usuario institucional</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $studentAccessMembership?->username ?? 'No disponible' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Estado de membresía</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ match ($studentAccessMembership?->status) { 'active' => 'Activa', 'suspended' => 'Suspendida', default => 'No disponible', } }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div x-show="activeTab === 'family'" style="display: none;">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6">
                <p class="text-sm font-semibold text-[#145c55]">
                    Relaciones familiares
                </p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">
                    Padres y tutores
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Administra las cuentas familiares vinculadas
                    a este estudiante.
                </p>
            </div>
            <div class="mb-7 space-y-3">
                @forelse ($activeGuardians as $guardianLink)
                    <article wire:key="guardian-link-{{ $guardianLink->id }}"
                        class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900">
                                {{ $guardianProfiles->get($guardianLink->guardian_user_id)?->full_name ?? $guardianLink->guardian?->name ?? 'Cuenta no disponible' }}
                            </p>
                            <p class="mt-1 break-all text-xs text-slate-500">
                                {{ $guardianLink->guardian?->email }}
                            </p>
                            <p class="mt-2 text-sm text-slate-600">
                                {{ match ($guardianLink->relationship) { 'mother' => 'Madre', 'father' => 'Padre', 'guardian' => 'Tutor legal', default => 'Otro familiar', } }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span @class([
                                'inline-flex rounded-full px-3 py-1 text-xs font-semibold'
                                ,
                                'bg-emerald-50 text-emerald-700' => $guardianLink->status === 'active',
                                'bg-amber-50 text-amber-800' => $guardianLink->status === 'pending',
                                'bg-slate-100 text-slate-600' => $guardianLink->status === 'revoked',
                            ])>
                                {{ match ($guardianLink->status) { 'active' => 'Verificado', 'pending' => 'Pendiente', 'revoked' => 'Revocado', default => $guardianLink->status, } }}
                            </span>
                            @if ($guardianLink->status === 'pending')
                                <button type="button"
                                    x-on:click="window.NantliAlerts.confirm({title: 'Verificar vínculo familiar', message: '¿Confirmas que verificaste la identidad y el vínculo familiar antes de activarlo?', confirmText: 'Sí, verificar', danger: false}).then((result) => {if (result.isConfirmed) { $wire.verifyGuardian({{ $guardianLink->id }});}})"
                                    wire:loading.attr="disabled" wire:target="verifyGuardian({{ $guardianLink->id }})"
                                    class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#145c55] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-50">
                                    Verificar
                                </button>
                            @endif
                            @if ($guardianLink->status !== 'revoked')
                                <button type="button"
                                    x-on:click="window.NantliAlerts.confirm({ title: 'Revocar vínculo familiar', message: '¿Confirmas que deseas revocar este vínculo familiar? La cuenta del familiar no se eliminará.', confirmText: 'Sí, revocar', danger: true}).then((result) => {if (result.isConfirmed) {$wire.revokeGuardian({{ $guardianLink->id }});}})"
                                    wire:loading.attr="disabled" wire:target="revokeGuardian({{ $guardianLink->id }})"
                                    class="inline-flex min-h-10 items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50 disabled:opacity-50">
                                    Revocar
                                </button>
                            @endif
                            @if ($guardianLink->status !== 'revoked')
                                <button type="button" wire:click="editGuardianProfile({{ $guardianLink->id }})"
                                    class="inline-flex min-h-10 items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-xs font-semibold text-[#145c55] transition hover:bg-emerald-50">
                                    Editar información
                                </button>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
                        <p class="font-semibold text-slate-800">
                            Sin familiares vinculados
                        </p>
                        <p class="mt-2 text-sm text-slate-500">
                            Puedes agregar una cuenta familiar sin
                            modificar el expediente del estudiante.
                        </p>
                    </div>
                @endforelse
                @if ($revokedGuardians->isNotEmpty())
                    <details class="mt-5 rounded-xl border border-slate-200 bg-slate-50">
                        <summary class="cursor-pointer px-4 py-4 text-sm font-semibold text-slate-700 hover:text-[#145c55]">
                            Historial de vínculos revocados
                            ({{ $revokedGuardians->count() }})
                        </summary>
                        <div class="space-y-3 border-t border-slate-200 p-4">
                            @foreach ($revokedGuardians as $guardianLink)
                                <div wire:key="revoked-guardian-{{ $guardianLink->id }}"
                                    class="rounded-xl border border-slate-200 bg-white p-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $guardianProfiles->get($guardianLink->guardian_user_id)?->full_name ?? $guardianLink->guardian?->name ?? 'Cuenta no disponible' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ match ($guardianLink->relationship) { 'mother' => 'Madre', 'father' => 'Padre', 'guardian' => 'Tutor legal', default => 'Otro familiar', } }}
                                    </p>
                                    <span
                                        class="mt-3 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        Vínculo revocado
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </details>
                @endif
            </div>
            @if ($editingGuardianLinkId !== null)
                <div wire:key="guardian-profile-editor"
                    class="mb-7 rounded-2xl border border-emerald-200 bg-emerald-50/40 p-5 sm:p-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-slate-900">
                            Editar información del familiar
                        </h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Los cambios se reflejarán en todos los
                            estudiantes vinculados a este familiar
                            dentro de la institución.
                        </p>
                    </div>
                    <form wire:submit="saveGuardianProfile" class="space-y-5">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="guardian-profile-name" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Nombre completo *
                                </label>
                                <input id="guardian-profile-name" type="text" wire:model="guardianProfileName"
                                    maxlength="150" autocomplete="name"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                                @error('guardianProfileName')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="guardian-profile-phone" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Teléfono principal
                                </label>
                                <input id="guardian-profile-phone" type="tel" wire:model="guardianProfilePhone"
                                    maxlength="25" autocomplete="tel" placeholder="Número de contacto"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                                @error('guardianProfilePhone')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="guardian-profile-alternate-phone"
                                    class="mb-2 block text-sm font-semibold text-slate-800">
                                    Teléfono alternativo
                                </label>

                                <input id="guardian-profile-alternate-phone" type="tel"
                                    wire:model="guardianProfileAlternatePhone" maxlength="25"
                                    placeholder="Otro número de contacto"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#145c55] focus:ring-2 focus:ring-emerald-100">
                                @error('guardianProfileAlternatePhone')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <button type="button" wire:click="cancelGuardianProfileEdit"
                                class="min-h-11 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Cancelar
                            </button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveGuardianProfile"
                                class="min-h-11 rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-50">
                                <span wire:loading.remove wire:target="saveGuardianProfile">
                                    Guardar información
                                </span>
                                <span wire:loading wire:target="saveGuardianProfile">
                                    Guardando...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
            <div class="border-t border-slate-100 pt-6">
                <h3 class="text-lg font-bold text-slate-900">
                    Agregar familiar
                </h3>
                <form wire:submit="addGuardian" class="mt-5 space-y-5">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-4">
                            <input type="radio" wire:model.change.live="guardianMode" value="new"
                                class="mt-1 accent-[#145c55]">
                            <span class="text-sm font-medium">
                                Nuevo tutor
                            </span>
                        </label>
                        <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-4">
                            <input type="radio" wire:model.change.live="guardianMode" value="existing"
                                class="mt-1 accent-[#145c55]">
                            <span class="text-sm font-medium">
                                Tutor existente
                            </span>
                        </label>
                    </div>
                    @error('guardianMode')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div>
                        <label for="profile-guardian-relationship" class="mb-2 block text-sm font-semibold">
                            Parentesco
                        </label>
                        <select id="profile-guardian-relationship" wire:model="guardianRelationship"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 sm:max-w-sm">
                            <option value="mother">Madre</option>
                            <option value="father">Padre</option>
                            <option value="guardian">Tutor legal</option>
                            <option value="other">Otro familiar</option>
                        </select>
                        @error('guardianRelationship')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @if ($guardianMode === 'new')
                        <div wire:key="profile-new-guardian" class="grid gap-5 md:grid-cols-2">
                            @foreach ([
                                    ['guardianName', 'Nombre completo', 'text'],
                                    ['guardianUsername', 'Usuario institucional', 'text'],
                                    ['guardianEmail', 'Correo electrónico', 'email'],
                                ] as [$field, $label, $type])
                                <div>
                                    <label for="profile-{{ $field }}" class="mb-2 block text-sm font-semibold">
                                        {{ $label }}
                                    </label>
                                    <input id="profile-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                                        autocomplete="off" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                    @error($field)
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            @endforeach
                            <div>
                                <label for="profile-guardian-password" class="mb-2 block text-sm font-semibold">
                                    Contraseña temporal
                                </label>
                                <input id="profile-guardian-password" type="password" wire:model="guardianPassword"
                                    autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                @error('guardianPassword')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="profile-guardian-password-confirm" class="mb-2 block text-sm font-semibold">
                                    Confirmar contraseña
                                </label>
                                <input id="profile-guardian-password-confirm" type="password"
                                    wire:model="guardianPassword_confirmation" autocomplete="new-password"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            </div>
                        </div>
                    @else
                        @include('livewire.academic.students.partials.guardian-picker')
                    @endif
                    <div class="rounded-xl bg-amber-50 p-4 text-xs leading-5 text-amber-900">
                        La relación quedará pendiente de verificación.
                        Vincular un familiar no autoriza automáticamente
                        el acceso al expediente académico.
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" wire:loading.attr="disabled" wire:target="addGuardian"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0f4a43] disabled:opacity-50">
                            <span wire:loading.remove wire:target="addGuardian">
                                Guardar familiar
                            </span>
                            <span wire:loading wire:target="addGuardian">
                                Guardando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- Información académica del estudiante --}}
    <section x-show="activeTab === 'academic'" x-cloak class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6">
                <p class="text-sm font-semibold text-[#145c55]">
                    Trayectoria escolar
                </p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">
                    Información académica
                </h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Consulta la inscripción y los resultados publicados
                    de este estudiante.
                </p>
            </div>
            @if (!$academicEnrollment)
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">
                    <h3 class="font-semibold text-slate-900">
                        El estudiante todavía no tiene inscripciones
                    </h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Para comenzar su trayectoria académica,
                        inscríbelo en un grupo del ciclo escolar correspondiente.
                    </p>
                        <a href="{{ route('institution.academic.enrollments.index') }}"
                            class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104b45]">
                            Ir a inscripciones
                        </a>
                        <p class="mt-4 text-sm text-slate-600">
                            La inscripción de estudiantes a grupos para este
                            nivel educativo se habilitará en la siguiente etapa.
                        </p>
                    @endif
                </div>
            @else
                {{-- Información de la inscripción --}}
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            Ciclo escolar
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $academicEnrollment->academicCycle?->name ?? 'No disponible' }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            Grupo
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $academicEnrollment->schoolGroup?->code ?? 'No disponible' }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            {{ $isBasicLevel ? 'Grado escolar' : 'Semestre' }}
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            @if ($isBasicLevel)
                                @if ($academicEnrollment->schoolGroup?->grade)
                                    {{ $academicEnrollment->schoolGroup->grade }}° grado
                                @else
                                    No asignado
                                @endif
                            @else
                                @if ($academicEnrollment->schoolGroup?->semester)
                                    {{ $academicEnrollment->schoolGroup->semester }}° semestre
                                @else
                                    No asignado
                                @endif
                            @endif
                        </p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            Estado de inscripción
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $academicEnrollment->status === 'active' ? 'Activa' : 'No activa' }}
                        </p>
                    </div>
                </div>
                @if ($isBasicLevel)
                    <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="font-semibold text-slate-900">
                            Evaluaciones de educación básica
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            La información de inscripción, grado y grupo
                            está disponible en este expediente.

                            La visualización de evaluaciones de educación básica
                            todavía requiere integrar su propio flujo de
                            calificaciones y criterios académicos.
                        </p>
                    </div>
                @elseif ($academicRecordUnavailable)
                    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
                        <h3 class="font-semibold text-amber-900">
                            Falta configurar el plan de estudios
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-amber-800">
                            El grupo todavía no tiene un plan de estudios
                            asociado. Configúralo para consultar sus materias
                            y resultados académicos.
                        </p>
                        <a href="{{ route('institution.academic.groups.study-plans') }}"
                            class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-amber-900 underline">
                            Gestionar planes de grupos
                        </a>
                    </div>
                @elseif ($academicRecord)
                    @php
                        $periods = $academicRecord['periods'];
                        $gradeRows = $academicRecord['gradeRows'];
                        $isComplete = $academicRecord['complete'];
                    @endphp

                    {{-- Resumen de evaluación --}}
                    <div
                        class="mt-6 flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900">
                                Resultados académicos
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $gradeRows->count() }}
                                {{ $gradeRows->count() === 1 ? 'materia' : 'materias' }}
                                en el plan de estudios.

                                {{ $periods->count() }}
                                {{ $periods->count() === 1 ? 'parcial publicado' : 'parciales publicados' }}.
                            </p>
                        </div>
                        <span @class([
                            'inline-flex self-start rounded-full px-3 py-2 text-xs font-semibold'
                            ,
                            'bg-emerald-50 text-emerald-800' => $isComplete,
                            'bg-amber-50 text-amber-800' => !$isComplete,
                        ])>
                            {{ $isComplete ? 'Evaluación completa' : 'Evaluación pendiente' }}
                        </span>
                    </div>
                    {{-- Tabla de resultados --}}
                    <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-slate-700">
                                        Materia
                                    </th>
                                    @foreach ($periods as $period)
                                        <th scope="col"
                                            class="whitespace-nowrap px-4 py-3 text-center font-semibold text-slate-700">
                                            {{ $period->name }}
                                        </th>
                                    @endforeach
                                    <th scope="col" class="px-4 py-3 text-center font-semibold text-slate-700">
                                        Final
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-slate-700">
                                        Resultado
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($gradeRows as $row)
                                    <tr>
                                        <td class="px-4 py-4 font-semibold text-slate-900">
                                            {{ $row['subject']?->name ?? 'Materia no disponible' }}
                                        </td>
                                        @foreach ($periods as $period)
                                            @php
                                                $grade = $row['grades'][$period->id] ?? null;
                                            @endphp
                                            <td class="px-4 py-4 text-center text-slate-700">
                                                @if ($grade !== null)
                                                    {{ $grade }}
                                                @else
                                                    <span class="font-medium text-amber-700" title="Calificación pendiente">
                                                        Pendiente
                                                    </span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="px-4 py-4 text-center font-bold text-slate-900">
                                            {{ $row['average'] ?? '—' }}
                                        </td>
                                        <td class="px-4 py-4 text-slate-600">
                                            @if ($row['average'] === null)
                                                Pendiente
                                            @else {{ match ($row['status']) {
                                                    'passed' => 'Aprobada',
                                                    'failed' => 'No aprobada',
                                                    default => 'Evaluada',
                                                } }}
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $periods->count() + 3 }}" class="px-5 py-8 text-center text-slate-500">
                                            No hay materias configuradas para este
                                            grupo y semestre.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-slate-500">
                        Se muestran únicamente parciales publicados.
                        Los promedios se calculan con las reglas
                        académicas de la institución.
                    </p>
                    @unless ($isComplete)
                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="font-semibold text-amber-900">
                                Hay resultados académicos pendientes
                            </p>
                            <p class="mt-2 text-sm leading-6 text-amber-800">
                                Comprueba las asignaciones docentes,
                                los parciales publicados y las calificaciones
                                faltantes antes de cerrar la evaluación.
                            </p>
                            @can('grades.correct')
                                <a href="{{ route('institution.academic.grades.corrections') }}"
                                    class="mt-3 inline-flex min-h-10 items-center text-sm font-semibold text-amber-900 underline">
                                    Ir a corrección de calificaciones
                                </a>
                            @endcan
                        </div>
                    @endunless
                @endif
            @endif
        </div>
        @if (!$isBasicLevel)
            <div class="mt-3 rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-medium text-slate-500">
                    Programa académico
                </p>

                <p class="mt-2 font-bold text-slate-900">
                    {{ $academicEnrollment->schoolGroup?->studyProgram?->name
            ?? 'No asignado' }}
                </p>
            </div>
        @endif
    </section>

    {{-- Documentos escolares --}}
    <section x-show="activeTab === 'documents'" style="display: none;"
        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-900">
            Documentos escolares
        </h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Consulta las herramientas institucionales disponibles
            para gestionar solicitudes de boletas y kardex.
        </p>
        @if (auth()->user()?->can('documents.review'))

            <a href="{{ route('institution.documents.requests') }}"
                class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45]">
                Gestionar solicitudes de documentos →
            </a>
        @else
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                No tienes permisos para revisar solicitudes de documentos.
            </p>
        @endif
    </section>
</div>