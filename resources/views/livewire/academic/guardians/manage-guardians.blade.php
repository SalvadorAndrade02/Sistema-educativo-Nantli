<div class="mx-auto max-w-6xl space-y-7">

    {{-- Encabezado --}}
    <header class="space-y-3">
        <p class="text-sm font-semibold text-[#145c55]">
            Gestión escolar
        </p>

        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
            Padres y tutores
        </h1>

        <p class="max-w-2xl text-sm leading-6 text-slate-500">
            Consulta las cuentas familiares de tu institución
            y los estudiantes con los que están vinculadas.
        </p>
    </header>
@include('institution.partials.community-navigation')
    {{-- Búsqueda --}}
    <section class="rounded-2xl border border-slate-200
               bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div class="w-full sm:max-w-lg">
                <label for="guardian-directory-main-search" class="mb-2 block text-sm font-semibold text-slate-800">
                    Buscar familiar
                </label>

                <input id="guardian-directory-main-search" type="search" wire:model.live.debounce.350ms="search"
                    placeholder="Nombre, usuario o correo..." autocomplete="off" class="w-full rounded-xl border border-slate-300
                           bg-white px-4 py-3 text-sm outline-none
                           transition focus:border-[#145c55]
                           focus:ring-2 focus:ring-emerald-100">
            </div>

            <div class="self-start rounded-full bg-emerald-50
                       px-4 py-2 text-xs font-semibold text-[#145c55]">
                {{ $guardians->total() }}
                {{ $guardians->total() === 1
    ? 'familiar encontrado'
    : 'familiares encontrados' }}
            </div>
        </div>
    </section>

    {{-- Directorio --}}
    <section class="space-y-4">

        @forelse ($guardians as $guardian)

            @php
                $relationships = $linksByGuardian->get(
                    $guardian->user_id,
                    collect()
                );
            @endphp

            <article wire:key="guardian-directory-{{ $guardian->user_id }}" class="overflow-hidden rounded-2xl border
                           border-slate-200 bg-white shadow-sm">
                <div class="p-5 sm:p-6">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                        <div class="min-w-0 flex-1">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 shrink-0 items-center
                                               justify-center rounded-xl
                                               bg-emerald-50 text-[#145c55]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="break-words text-base font-bold text-slate-900">
                                        {{ $guardian->display_name }}
                                    </h2>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Usuario: {{ $guardian->username }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-4 break-all text-sm text-slate-600">
                                {{ $guardian->email }}
                            </p>
                        </div>

                        <div class="self-start rounded-xl bg-emerald-50
                                       px-4 py-3 text-center">
                            <p class="text-xl font-bold text-[#145c55]">
                                {{ $relationships->count() }}
                            </p>

                            <p class="text-xs font-medium text-slate-600">
                                {{ $relationships->count() === 1
            ? 'Estudiante'
            : 'Estudiantes' }}
                            </p>
                        </div>
                    </div>

                    {{-- Alumnos vinculados --}}
                    <div class="mt-6 border-t border-slate-100 pt-5">

                        <h3 class="mb-3 text-sm font-semibold text-slate-800">
                            Estudiantes vinculados
                        </h3>

                        @forelse ($relationships as $relationship)

                            @if ($relationship->student)
                                        <div wire:key="directory-relationship-{{ $relationship->id }}" class="mb-2 flex flex-col gap-3
                                                               rounded-xl border border-slate-100
                                                               bg-slate-50 p-4
                                                               sm:flex-row sm:items-center sm:justify-between">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">
                                                    {{ $relationship->student->user?->name
                                    ?? 'Estudiante' }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    Matrícula:
                                                    {{ $relationship->student->student_number }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ match ($relationship->relationship) {
                                    'mother' => 'Madre',
                                    'father' => 'Padre',
                                    'guardian' => 'Tutor legal',
                                    default => 'Otro familiar',
                                } }}
                                                    ·
                                                    {{ $relationship->status === 'active'
                                    ? 'Vínculo verificado'
                                    : 'Pendiente de verificación' }}
                                                </p>
                                            </div>

                                            <a href="{{ route(
                                    'institution.academic.students.show',
                                    ['student' => $relationship->student->id]
                                ) }}" class="inline-flex min-h-10 shrink-0
                                                                   items-center justify-center
                                                                   rounded-xl border border-emerald-200
                                                                   bg-white px-4 py-2 text-xs
                                                                   font-semibold text-[#145c55]
                                                                   transition hover:bg-emerald-50">
                                                Ver expediente
                                            </a>
                                        </div>
                            @endif

                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                                Este familiar no tiene vínculos vigentes
                                con estudiantes de la institución.
                            </p>
                        @endforelse
                    </div>
                </div>
            </article>

        @empty

            <div class="rounded-2xl border border-dashed
                           border-slate-300 bg-white p-10 text-center">
                <p class="font-semibold text-slate-800">
                    No se encontraron familiares
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Modifica la búsqueda para encontrar otros registros.
                </p>
            </div>

        @endforelse

    </section>

    {{-- Paginación --}}
    <div class="pb-6">
        {{ $guardians->links() }}
    </div>

</div>