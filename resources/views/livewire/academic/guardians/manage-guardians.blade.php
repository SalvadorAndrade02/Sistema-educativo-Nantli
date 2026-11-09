<div class="mx-auto max-w-7xl space-y-7">

    <header>
        <a href="{{ route('academic.center') }}" class="text-sm font-semibold text-sky-700 hover:underline">
            ← Volver al Centro académico
        </a>

        <p class="mt-5 text-sm font-semibold text-sky-700">
            Gestión de estudiantes
        </p>

        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Padres y tutores
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Administra los responsables familiares
            y autoriza el acceso a sus estudiantes.
        </p>
    </header>


    <div class="mt-6 flex flex-wrap gap-3">

        <button type="button" wire:click="openGuardianRegistration"
            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#15213d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e]">

            <span aria-hidden="true">+</span>
            Registrar padre o tutor
        </button>

    </div>


    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif


    @if (session()->has('warning'))
        <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    @endif

    @if ($showGuardianRegistration)

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Registrar padre o tutor
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Crea una cuenta para que el responsable
                    pueda acceder al Portal Familiar.
                </p>
            </div>

            <form wire:submit="registerGuardian" class="space-y-6">

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="guardian-name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nombre completo
                        </label>

                        <input id="guardian-name" type="text" wire:model="guardianName" autocomplete="name" maxlength="255"
                            placeholder="Nombre del responsable"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('guardianName')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="guardian-email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Correo electrónico
                        </label>

                        <input id="guardian-email" type="email" wire:model="guardianEmail" autocomplete="off"
                            maxlength="255" placeholder="responsable@correo.com"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                        @error('guardianEmail')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    <div class="grid gap-5 md:grid-cols-2">

                        <div>
                            <label for="guardian-password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Contraseña
                            </label>

                            <input id="guardian-password" type="password" wire:model="guardianPassword"
                                autocomplete="new-password" minlength="12" placeholder="Mínimo 12 caracteres"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            @error('guardianPassword')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="guardian-password-confirmation"
                                class="mb-2 block text-sm font-semibold text-slate-700">
                                Confirmar contraseña
                            </label>

                            <input id="guardian-password-confirmation" type="password"
                                wire:model="guardianPasswordConfirmation" autocomplete="new-password" minlength="12"
                                placeholder="Repite la contraseña"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3">
                        </div>

                    </div>

                    <p class="text-xs text-slate-500">
                        Utiliza al menos 12 caracteres, incluyendo letras y números.
                        La contraseña no será visible después del registro.
                    </p>


                </div>

                <div class="rounded-xl border border-sky-100 bg-sky-50 p-4">

                    <p class="text-sm font-semibold text-sky-900">
                        Acceso al Portal Familiar
                    </p>

                    <p class="mt-2 text-sm leading-6 text-sky-800">
                        El sistema intentará enviar un enlace
                        para que el responsable configure su
                        contraseña de forma segura.
                    </p>

                    <p class="mt-2 text-sm leading-6 text-sky-800">
                        Después del registro, deberás vincular
                        al tutor con sus hijos y verificar
                        cada autorización.
                    </p>

                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">

                    <button type="button" wire:click="cancelGuardianRegistration"
                        class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">
                        Cancelar
                    </button>

                    <button type="submit" wire:loading.attr="disabled" wire:target="registerGuardian"
                        class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-50">

                        Registrar tutor
                    </button>

                </div>

            </form>

        </section>

    @endif


    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">
                Tutores registrados
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Cuentas familiares registradas en esta institución.
            </p>
        </div>

        <div class="divide-y divide-slate-100">

            @forelse ($guardianAccounts as $guardian)

                    <article wire:key="guardian-account-{{ $guardian->id }}"
                        class="flex flex-wrap items-center justify-between gap-4 py-4">

                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-900">
                                {{ $guardian->name }}
                            </h3>

                            <p class="mt-1 break-all text-sm text-slate-500">
                                {{ $guardian->email }}
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-sm font-semibold text-slate-900">
                                {{ $guardian->linked_students_count }}
                                {{ $guardian->linked_students_count == 1
                ? 'hijo autorizado'
                : 'hijos autorizados' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Cuenta institucional
                            </p>
                        </div>

                    </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">

                    <p class="font-semibold text-slate-800">
                        No hay tutores registrados
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Registra el primer responsable familiar
                        para comenzar.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-5">
            {{ $guardianAccounts->links() }}
        </div>

    </section>



    {{-- Vinculación --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">
                Vincular tutor con estudiante
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Selecciona una cuenta institucional con rol de tutor
                y el estudiante al que deseas vincularla.
            </p>
        </div>

        <form wire:submit="registerLink" class="space-y-6">

            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Buscar tutor --}}
                <div class="space-y-3">

                    <label for="guardian-search" class="block text-sm font-semibold text-slate-700">
                        Padre o tutor
                    </label>

                    <input id="guardian-search" type="search" wire:model.live.debounce.350ms="guardianSearch"
                        autocomplete="off" placeholder="Buscar por nombre o correo..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @if ($guardianUserId !== '')
                        <p class="text-sm font-semibold text-emerald-700">
                            Seleccionado: {{ $selectedGuardianName }}
                        </p>
                    @elseif (mb_strlen(trim($guardianSearch)) >= 3)
                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            @forelse ($guardianResults as $guardian)
                                <button type="button" wire:key="guardian-result-{{ $guardian->id }}"
                                    wire:click="selectGuardian({{ $guardian->id }})"
                                    class="block w-full border-b border-slate-100 px-4 py-3 text-left transition last:border-0 hover:bg-sky-50">

                                    <span class="block text-sm font-semibold text-slate-900">
                                        {{ $guardian->name }}
                                    </span>

                                    <span class="mt-1 block text-xs text-slate-500">
                                        {{ $guardian->email }}
                                    </span>
                                </button>
                            @empty
                                <p class="p-4 text-sm text-slate-500">
                                    No se encontraron tutores institucionales.
                                </p>
                            @endforelse
                        </div>
                    @endif

                    @error('guardianUserId')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buscar estudiante --}}
                <div class="space-y-3">

                    <label for="guardian-student-search" class="block text-sm font-semibold text-slate-700">
                        Estudiante
                    </label>

                    <input id="guardian-student-search" type="search" wire:model.live.debounce.350ms="studentSearch"
                        autocomplete="off" placeholder="Nombre o matrícula..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    @if ($studentId !== '')
                        <p class="text-sm font-semibold text-emerald-700">
                            Seleccionado: {{ $selectedStudentName }}
                        </p>
                    @elseif (mb_strlen(trim($studentSearch)) >= 2)
                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            @forelse ($studentResults as $student)
                                <button type="button" wire:key="student-result-{{ $student->id }}"
                                    wire:click="selectStudent({{ $student->id }})"
                                    class="block w-full border-b border-slate-100 px-4 py-3 text-left transition last:border-0 hover:bg-sky-50">

                                    <span class="block text-sm font-semibold text-slate-900">
                                        {{ $student->user->name }}
                                    </span>

                                    <span class="mt-1 block text-xs text-slate-500">
                                        {{ $student->student_number }}
                                    </span>
                                </button>
                            @empty
                                <p class="p-4 text-sm text-slate-500">
                                    No se encontraron estudiantes.
                                </p>
                            @endforelse
                        </div>
                    @endif

                    @error('studentId')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="sm:max-w-sm">
                <label for="guardian-relationship" class="mb-2 block text-sm font-semibold text-slate-700">
                    Parentesco o relación
                </label>

                <select id="guardian-relationship" wire:model="relationship"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3">

                    <option value="mother">Madre</option>
                    <option value="father">Padre</option>
                    <option value="guardian">Tutor autorizado</option>
                    <option value="other">Otro responsable</option>
                </select>

                @error('relationship')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-xl border border-sky-100 bg-sky-50 p-4">
                <p class="text-sm font-semibold text-sky-900">
                    Verificación obligatoria
                </p>

                <p class="mt-2 text-sm leading-6 text-sky-800">
                    El vínculo se guardará como pendiente.
                    Antes de autorizarlo, Control Escolar deberá
                    comprobar la identidad y la autorización
                    correspondiente.
                </p>
            </div>

            <div class="flex justify-end">
                <button type="submit" wire:loading.attr="disabled" wire:target="registerLink"
                    class="rounded-xl bg-[#15213d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#24365e] disabled:opacity-50">

                    Registrar vínculo pendiente
                </button>
            </div>

        </form>

    </section>

    {{-- Relaciones registradas --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    Vínculos familiares
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Revisa y administra las autorizaciones existentes.
                </p>
            </div>

            <select wire:model.change.live="statusFilter" aria-label="Filtrar vínculos por estado"
                class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">

                <option value="all">Todos</option>
                <option value="pending">Pendientes</option>
                <option value="active">Autorizados</option>
                <option value="revoked">Revocados</option>
            </select>
        </div>

        @error('guardianLink')
            <p role="alert" class="mt-4 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror

        <div class="mt-6 space-y-3">

            @forelse ($links as $link)

                        <article wire:key="family-link-{{ $link->id }}" class="rounded-xl border border-slate-200 p-4 sm:p-5">

                            <div class="flex flex-wrap items-start justify-between gap-4">

                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900">
                                        {{ $link->guardian->name }}
                                    </p>

                                    <p class="mt-1 break-all text-xs text-slate-500">
                                        {{ $link->guardian->email }}
                                    </p>

                                    <p class="mt-4 text-sm text-slate-700">
                                        <span class="font-semibold">
                                            Estudiante:
                                        </span>
                                        {{ $link->student->user->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $link->student->student_number }}
                                        ·
                                        {{ match ($link->relationship) {
                    'mother' => 'Madre',
                    'father' => 'Padre',
                    'guardian' => 'Tutor autorizado',
                    default => 'Otro responsable',
                } }}
                                    </p>
                                </div>

                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-amber-50 text-amber-800' =>
                                        $link->status === 'pending',
                                    'bg-emerald-50 text-emerald-700' =>
                                        $link->status === 'active',
                                    'bg-slate-100 text-slate-600' =>
                                        $link->status === 'revoked',
                                ])>
                                    {{ match ($link->status) {
                    'pending' => 'Pendiente',
                    'active' => 'Autorizado',
                    'revoked' => 'Revocado',
                } }}
                                </span>
                            </div>

                            @if ($link->status === 'active' && $link->verified_at)
                                <p class="mt-3 text-xs text-slate-500">
                                    Verificado:
                                    {{ $link->verified_at->format('d/m/Y H:i') }}
                                </p>
                            @endif

                            @if ($link->status === 'pending')

                                <div class="mt-5 space-y-3 border-t border-slate-100 pt-4">

                                    @if ($verificationLinkId === (string) $link->id)

                                        <div class="space-y-4 rounded-xl bg-sky-50 p-4">

                                            <p class="text-sm font-semibold text-sky-900">
                                                Verificar vínculo familiar
                                            </p>

                                            <p class="text-sm text-sky-800">
                                                Confirma que la identidad del responsable
                                                y su autorización para consultar la
                                                información del estudiante fueron verificadas.
                                            </p>

                                            <label class="flex items-start gap-3 text-sm text-sky-900">
                                                <input type="checkbox" wire:model="confirmVerification"
                                                    class="mt-1 rounded border-slate-300">

                                                <span>
                                                    Confirmo la verificación de este vínculo.
                                                </span>
                                            </label>

                                            <button type="button" wire:click="approveLink({{ $link->id }})"
                                                class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">

                                                Confirmar autorización
                                            </button>

                                        </div>

                                    @else

                                        <button type="button" wire:click="requestVerification({{ $link->id }})"
                                            class="rounded-xl border border-emerald-700 px-4 py-2.5 text-sm font-semibold text-emerald-700">

                                            Verificar y autorizar
                                        </button>

                                    @endif

                                </div>

                            @endif

                            @if ($link->status !== 'revoked')
                                <div class="mt-4 border-t border-slate-100 pt-4">

                                    @if ($confirmRevokeId === (string) $link->id)

                                        <div class="space-y-3 rounded-xl bg-red-50 p-4">

                                            <p class="text-sm font-semibold text-red-800">
                                                ¿Revocar el acceso de este tutor?
                                            </p>

                                            <p class="text-sm text-red-700">
                                                Dejará de consultar a este estudiante
                                                desde el Portal Familiar.
                                            </p>

                                            <div class="flex flex-wrap gap-2">

                                                <button type="button" wire:click="revokeLink({{ $link->id }})"
                                                    class="rounded-xl bg-red-700 px-4 py-2 text-sm font-semibold text-white">
                                                    Confirmar revocación
                                                </button>

                                                <button type="button" wire:click="cancelRevoke"
                                                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>

                                    @else

                                        <button type="button" wire:click="requestRevoke({{ $link->id }})"
                                            class="text-sm font-semibold text-red-700 hover:underline">
                                            Revocar vínculo
                                        </button>

                                    @endif

                                </div>
                            @endif

                        </article>

            @empty

                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">

                    <p class="font-semibold text-slate-800">
                        No se encontraron vínculos
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Registra un tutor y su estudiante
                        o cambia el filtro seleccionado.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-6">
            {{ $links->links() }}
        </div>

    </section>

</div>