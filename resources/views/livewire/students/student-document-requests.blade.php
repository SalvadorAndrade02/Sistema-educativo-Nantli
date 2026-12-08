<div class="mx-auto max-w-6xl space-y-7 pb-10">

    {{-- Encabezado --}}
    <header class="space-y-3">

        <a href="{{ route('institution.student.dashboard') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
            <span aria-hidden="true">←</span>
            Volver a mi espacio académico
        </a>

        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#145c55]">
                Portal del Alumno
            </p>

            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                Mis solicitudes académicas
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Solicita tus documentos académicos oficiales y
                consulta el estado de revisión por Control Escolar.
            </p>
        </div>

    </header>

    {{-- Identificación del estudiante --}}
    <section class="rounded-2xl bg-[#145c55] p-5 text-white sm:p-7">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">
                    Expediente académico
                </p>

                <h2 class="mt-2 text-xl font-extrabold">
                    {{ $student->user->name }}
                </h2>

                <p class="mt-1 text-sm text-emerald-100">
                    Matrícula: {{ $student->student_number }}
                </p>
            </div>

            <div class="rounded-xl border border-white/20 bg-white/10 px-4 py-3">

                <p class="text-xs text-emerald-100">
                    Solicitudes registradas
                </p>

                <p class="mt-1 text-2xl font-extrabold">
                    {{ $requests->total() }}
                </p>

            </div>

        </div>

    </section>

    {{-- Formulario --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <div class="mb-6">

            <h2 class="text-xl font-extrabold text-slate-900">
                Nueva solicitud
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Para emitir un documento oficial, sus evaluaciones
                deben estar completas y publicadas.
            </p>

        </div>

        <form wire:submit="submitRequest" class="space-y-5">

            <div>
                <label for="student-document-type" class="mb-2 block text-sm font-semibold text-slate-700">
                    Tipo de documento
                </label>

                <select id="student-document-type" wire:model.change="documentType"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]">
                    <option value="report_card">
                        Boleta de calificaciones
                    </option>

                    <option value="transcript">
                        Kardex académico
                    </option>
                </select>

                @error('documentType')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            @if ($documentType === 'report_card')

                <div>
                    <label for="student-document-enrollment" class="mb-2 block text-sm font-semibold text-slate-700">
                        Inscripción académica
                    </label>

                    <select id="student-document-enrollment" wire:model.change="selectedEnrollmentId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]">
                        <option value="">
                            Selecciona la inscripción de la boleta
                        </option>

                        @foreach ($enrollments as $enrollment)
                            <option value="{{ $enrollment->id }}">
                                {{ $enrollment->academicCycle->name }}
                                · {{ $enrollment->schoolGroup->studyProgram->name }}
                                · Semestre {{ $enrollment->schoolGroup->semester }}
                                · Grupo {{ $enrollment->schoolGroup->code }}
                            </option>
                        @endforeach
                    </select>

                    @error('selectedEnrollmentId')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            @else

                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">

                    <p class="text-sm font-semibold text-[#145c55]">
                        Kardex académico
                    </p>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Este documento reúne la trayectoria académica
                        del estudiante. Actualmente se requiere que
                        todas las evaluaciones de sus inscripciones
                        estén completas.
                    </p>

                </div>

            @endif

            @error('documentRequest')
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ $message }}
                </div>
            @enderror

            <div class="flex flex-col justify-between gap-4 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">

                <p class="max-w-lg text-xs leading-5 text-slate-500">
                    Enviar la solicitud no genera todavía un PDF oficial.
                    Control Escolar debe revisar y autorizar la emisión.
                </p>

                <button type="submit" wire:loading.attr="disabled" wire:target="submitRequest"
                    class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#145c55] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45] disabled:cursor-wait disabled:opacity-50">
                    <span wire:loading.remove wire:target="submitRequest">
                        Enviar solicitud
                    </span>

                    <span wire:loading wire:target="submitRequest">
                        Registrando...
                    </span>
                </button>

            </div>

        </form>

    </section>

    {{-- Historial --}}
    <section class="space-y-4">

        <div>
            <h2 class="text-xl font-extrabold text-slate-900">
                Historial de solicitudes
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Revisa tus solicitudes y las decisiones de Control Escolar.
            </p>
        </div>

        @forelse ($requests as $request)

            <article wire:key="student-document-request-{{ $request->id }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-4">

                    <div class="min-w-0 flex-1">

                        <p class="text-xs font-semibold uppercase tracking-wider text-[#145c55]">
                            Solicitud #{{ $request->id }}
                        </p>

                        <h3 class="mt-2 text-lg font-extrabold text-slate-900">
                            {{ $request->type_label }}
                        </h3>
                        @if ($request->studentEnrollment?->schoolGroup)
                            <p class="mt-1 text-sm text-slate-500">
                                Semestre {{ $request->studentEnrollment->schoolGroup->semester }}
                                · Grupo {{ $request->studentEnrollment->schoolGroup->code }}
                            </p>
                        @endif

                        @if ($request->academicCycle)
                            <p class="mt-1 text-sm text-slate-500">
                                Ciclo: {{ $request->academicCycle->name }}
                            </p>
                        @else
                            <p class="mt-1 text-sm text-slate-500">
                                Trayectoria académica completa
                            </p>
                        @endif

                        <p class="mt-3 text-xs text-slate-400">
                            Solicitado el
                            {{ $request->created_at->format('d/m/Y H:i') }}
                        </p>

                    </div>

                    <span @class([
                        'inline-flex rounded-full px-3 py-1.5 text-xs font-semibold',
                        'bg-amber-50 text-amber-800' => $request->status === 'pending',
                        'bg-emerald-50 text-emerald-700' => $request->status === 'issued',
                        'bg-red-50 text-red-700' => $request->status === 'rejected',
                    ])>
                        {{ $request->status_label }}
                    </span>

                </div>

                @if ($request->status === 'pending')

                    <div class="mt-4 rounded-xl bg-amber-50 p-4">

                        <p class="text-sm text-amber-900">
                            Tu solicitud está pendiente de revisión
                            por Control Escolar.
                        </p>

                    </div>

                @elseif ($request->status === 'rejected')

                    <div class="mt-4 rounded-xl border border-red-100 bg-red-50 p-4">

                        <p class="text-sm font-semibold text-red-800">
                            Solicitud no autorizada
                        </p>

                        <p class="mt-2 text-sm text-red-700">
                            {{ $request->rejection_reason ?: 'Consulta con Control Escolar para obtener más información.' }}
                        </p>

                    </div>

                @elseif ($request->status === 'issued')
                    <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                        <p class="text-sm font-semibold text-[#145c55]">
                            Documento emitido
                        </p>
                        @if ($request->document)
                            <p class="mt-1 text-xs text-emerald-800">
                                Folio: {{ $request->document->folio }}
                            </p>
                        @endif
                        <p class="mt-2 text-xs leading-5 text-slate-600">
                            La descarga privada estará disponible al
                            completar el módulo de emisión oficial.
                        </p>
                        @if ($request->document && !$request->document->isRevoked())
                            <a href="{{ route('institution.documents.download', ['document' => $request->document->id,]) }}"
                                class="mt-4 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45]">
                                Descargar documento PDF
                            </a>
                        @elseif ($request->document?->isRevoked())
                            <p class="mt-3 text-sm font-semibold text-rose-700">
                                Este documento fue revocado.
                            </p>
                        @endif
                    </div>
                @endif
            </article>
        @empty

            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">

                <h3 class="font-bold text-slate-800">
                    Todavía no tienes solicitudes
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Cuando solicites una boleta o kardex oficial,
                    podrás consultar su estado aquí.
                </p>

            </div>

        @endforelse

        @if ($requests->hasPages())
            <div class="pt-3">
                {{ $requests->links() }}
            </div>
        @endif

    </section>

</div>