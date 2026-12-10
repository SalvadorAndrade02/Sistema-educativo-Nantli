<div class="mx-auto max-w-7xl space-y-6 pb-10">

    {{-- Encabezado --}}

    <header>
        <p class="text-xs font-bold uppercase tracking-widest text-[#145c55]">
            Control Escolar
        </p>

        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
            Solicitudes académicas
        </h1>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Consulta y administra las solicitudes de boletas
            y kardex de los estudiantes de tu institución.
        </p>
    </header>

    {{-- Indicadores --}}

    <section class="grid gap-4 sm:grid-cols-3">

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Pendientes de revisión
            </p>

            <p class="mt-3 text-3xl font-extrabold text-amber-700">
                {{ $counts['pending'] ?? 0 }}
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Documentos emitidos
            </p>

            <p class="mt-3 text-3xl font-extrabold text-[#145c55]">
                {{ $counts['issued'] ?? 0 }}
            </p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Solicitudes rechazadas
            </p>

            <p class="mt-3 text-3xl font-extrabold text-rose-700">
                {{ $counts['rejected'] ?? 0 }}
            </p>
        </article>

    </section>

    {{-- Filtros --}}

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="grid gap-4 lg:grid-cols-3">

            <div>
                <label for="academic-request-search" class="mb-2 block text-sm font-semibold text-slate-700">
                    Buscar estudiante
                </label>

                <input id="academic-request-search" type="search" wire:model.live.debounce.400ms="search"
                    placeholder="Nombre o matrícula"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]">
            </div>

            <div>
                <label for="academic-request-status" class="mb-2 block text-sm font-semibold text-slate-700">
                    Estado
                </label>

                <select id="academic-request-status" wire:model.change="statusFilter"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]">
                    <option value="">Todos</option>
                    <option value="pending">Pendientes</option>
                    <option value="issued">Emitidas</option>
                    <option value="rejected">Rechazadas</option>
                </select>
            </div>

            <div>
                <label for="academic-request-type" class="mb-2 block text-sm font-semibold text-slate-700">
                    Tipo de documento
                </label>

                <select id="academic-request-type" wire:model.change="typeFilter"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]">
                    <option value="">Todos</option>
                    <option value="report_card">Boleta</option>
                    <option value="transcript">Kardex</option>
                </select>
            </div>

        </div>

    </section>

    {{-- Listado --}}

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5 sm:p-6">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-lg font-extrabold text-slate-900">
                    Registro de solicitudes
                </h2>

                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    {{ $requests->total() }} resultados
                </span>

            </div>

        </div>

        @forelse ($requests as $request)

                <article wire:key="institution-request-{{ $request->id }}"
                    class="border-b border-slate-100 p-5 last:border-b-0 sm:p-6">

                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="text-xs font-bold text-[#145c55]">
                                    Solicitud #{{ $request->id }}
                                </span>

                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-amber-50 text-amber-800' => $request->status === 'pending',
                                    'bg-emerald-50 text-emerald-700' => $request->status === 'issued',
                                    'bg-rose-50 text-rose-700' => $request->status === 'rejected',
                                ])>
                                    {{ $request->status_label }}
                                </span>

                            </div>

                            <h3 class="mt-2 text-lg font-bold text-slate-900">
                                {{ $request->student->full_name
                                ?: ($request->student->user?->name ?? 'Nombre no registrado') }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Matrícula: {{ $request->student->student_number }}
                            </p>

                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $request->type_label }}
                            </p>

                            @if ($request->studentEnrollment?->schoolGroup)
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $request->academicCycle?->name }}
                                    · Semestre {{ $request->studentEnrollment->schoolGroup->semester }}
                                    · Grupo {{ $request->studentEnrollment->schoolGroup->code }}
                                </p>
                            @elseif ($request->type === 'report_card')
                                <p class="mt-1 text-sm font-medium text-amber-700">
                                    Inscripción por identificar
                                </p>
                            @else
                                <p class="mt-1 text-sm text-slate-500">
                                    Historial académico completo
                                </p>
                            @endif

                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500">

                                <span>
                                    Solicitó:
                                    {{ $request->requester?->name ?? 'Usuario no disponible' }}
                                </span>

                                <span>
                                    Fecha:
                                    {{ $request->created_at->format('d/m/Y H:i') }}
                                </span>

                            </div>

                        </div>

                        <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                            <a href="{{ route('institution.documents.requests.show', [
                'documentRequest' => $request->id,
            ]) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45]">
                                Revisar solicitud
                            </a>
                            @if ($request->status === 'pending')
                                <span
                                    class="inline-flex items-center justify-center rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">
                                    Pendiente de revisión
                                </span>
                            @elseif ($request->status === 'issued' && $request->document)
                                <div class="text-sm">
                                    <p class="font-semibold text-[#145c55]">
                                        Documento emitido
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $request->document->folio }}
                                    </p>
                                </div>
                            @else
                                <span class="text-sm font-medium text-slate-500">
                                    Solicitud cerrada
                                </span>
                            @endif

                        </div>

                    </div>

                </article>

        @empty

            <div class="px-5 py-14 text-center">

                <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-emerald-50 text-[#145c55]">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h4M7 3h7l4 4v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-slate-800">
                    No hay solicitudes para mostrar
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Cuando los alumnos o familiares soliciten documentos
                    académicos, sus registros aparecerán aquí.
                    También puedes ajustar los filtros.
                </p>

            </div>

        @endforelse

    </section>

    @if ($requests->hasPages())
        <div>
            {{ $requests->links() }}
        </div>
    @endif

</div>