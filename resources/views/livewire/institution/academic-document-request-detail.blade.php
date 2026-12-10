<div class="mx-auto max-w-6xl space-y-6 pb-10">

    <a href="{{ route('institution.documents.requests') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-[#145c55] hover:underline">
        <span aria-hidden="true">←</span>
        Volver a solicitudes académicas
    </a>

    {{-- Encabezado --}}
    <section class="overflow-hidden rounded-2xl bg-[#145c55] text-white shadow-sm">

        <div class="p-5 sm:p-7">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-emerald-100">
                        Control Escolar · Solicitud #{{ $request->id }}
                    </p>

                    <h1 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                        {{ $request->type_label }}
                    </h1>

                    <p class="mt-2 text-sm text-emerald-100">
                        {{ $request->institution->name }}
                        · CCT: {{ $request->institution->cct }}
                    </p>
                </div>

                <span class="rounded-full border border-white/20 bg-white/15 px-3 py-2 text-xs font-semibold">
                    {{ $request->status_label }}
                </span>

            </div>

        </div>

    </section>

    {{-- Datos del estudiante --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <h2 class="text-lg font-extrabold text-slate-900">
            Datos del estudiante
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">

            <div>
                <p class="text-xs text-slate-500">Nombre completo</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $request->student->full_name
                    ?: ($request->student->user?->name ?? 'Nombre no registrado') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Matrícula</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $request->student->student_number }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Solicitante</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $request->requester?->name ?? 'No disponible' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Fecha de solicitud</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $request->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

        </div>

        @if ($request->studentEnrollment?->schoolGroup)

            <div class="mt-6 border-t border-slate-100 pt-5">

                <h3 class="font-bold text-slate-900">
                    Inscripción académica
                </h3>

                <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">

                    <p class="text-slate-600">
                        <span class="font-semibold text-slate-900">Ciclo:</span>
                        {{ $request->academicCycle?->name }}
                    </p>

                    <p class="text-slate-600">
                        <span class="font-semibold text-slate-900">Programa:</span>
                        {{ $request->studentEnrollment->schoolGroup->studyProgram->name }}
                    </p>

                    <p class="text-slate-600">
                        <span class="font-semibold text-slate-900">Semestre:</span>
                        {{ $request->studentEnrollment->schoolGroup->semester }}
                    </p>

                    <p class="text-slate-600">
                        <span class="font-semibold text-slate-900">Grupo:</span>
                        {{ $request->studentEnrollment->schoolGroup->code }}
                    </p>

                </div>

            </div>

        @elseif ($request->type === 'report_card')

            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Esta solicitud no tiene una inscripción académica identificada.
                Debe regularizarse antes de emitir una boleta oficial.
            </div>

        @endif

    </section>

    {{-- Revisión académica --}}
    @if ($request->type === 'report_card' && $record)

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5 sm:p-6">

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Revisión de calificaciones
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Solo se muestran evaluaciones publicadas.
                    </p>
                </div>

                <span @class([
                    'rounded-full px-3 py-2 text-xs font-semibold',
                    'bg-emerald-50 text-emerald-700' => $record['complete'],
                    'bg-amber-50 text-amber-800' => !$record['complete'],
                ])>
                    {{ $record['complete']
            ? 'Evaluación completa'
            : 'Evaluación pendiente' }}
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100 text-sm">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold text-slate-600">
                                Asignatura
                            </th>

                            @foreach ($record['periods'] as $period)
                                <th class="px-4 py-4 text-center font-semibold text-slate-600">
                                    {{ $period->name }}
                                </th>
                            @endforeach

                            <th class="px-5 py-4 text-center font-semibold text-slate-600">
                                Final
                            </th>

                            <th class="px-5 py-4 text-center font-semibold text-slate-600">
                                Estado
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($record['gradeRows'] as $row)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">
                                        {{ $row['subject']->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $row['subject']->code }}
                                    </p>
                                </td>

                                @foreach ($record['periods'] as $period)

                                            @php
                                                $grade = $row['grades'][$period->id] ?? null;
                                            @endphp

                                            <td class="px-4 py-4 text-center text-slate-700">
                                                {{ $grade !== null
                                    ? number_format(
                                        (float) $grade,
                                        (int) ($record['policy']?->decimal_places ?? 2),
                                        '.',
                                        ''
                                    )
                                    : '—' }}
                                            </td>

                                @endforeach

                                <td class="px-5 py-4 text-center font-extrabold text-[#145c55]">
                                    {{ $row['average'] ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-center text-xs font-semibold">
                                    @if ($row['status'] === 'passed')
                                        <span class="text-emerald-700">Aprobada</span>
                                    @elseif ($row['status'] === 'failed')
                                        <span class="text-rose-700">No aprobada</span>
                                    @else
                                        <span class="text-slate-500">En proceso</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </section>

    @elseif ($request->type === 'transcript')

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

            <h2 class="text-lg font-extrabold text-slate-900">
                Kardex académico
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                La solicitud corresponde al historial académico del estudiante.
                La verificación completa de cada inscripción se realizará
                nuevamente durante la emisión oficial.
            </p>

        </section>

    @endif

    {{-- Decisión administrativa --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <h2 class="text-xl font-extrabold text-slate-900">
            Decisión de Control Escolar
        </h2>

        @if ($request->status === 'pending')

            <p class="mt-2 text-sm text-slate-500">
                Revisa la información del estudiante antes de tomar una decisión.
            </p>

            @if (!$showRejectForm)
                <div class="mt-5 flex flex-wrap gap-3">
                    @can('documents.issue')
                        <button type="button" x-data="{ confirming: false }" x-bind:disabled="confirming" x-on:click="
                                                                if (!confirming) {
                                                                    confirming = true;

                                                                    window.NantliAlerts.confirm({
                                                                        title: 'Autorizar documento oficial',
                                                                        message: '¿Confirmas que revisaste la información académica y deseas autorizar la emisión del documento oficial?',
                                                                        confirmText: 'Sí, autorizar y emitir',
                                                                        danger: false
                                                                    }).then(async (result) => {
                                                                        if (result.isConfirmed) {
                                                                            await $wire.issue();
                                                                        }
                                                                    }).finally(() => {
                                                                        confirming = false;
                                                                    });
                                                                }
                                                            " wire:loading.attr="disabled" wire:target="issue"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45] disabled:cursor-wait disabled:opacity-50">

                            <span wire:loading.remove wire:target="issue">
                                Autorizar y emitir PDF
                            </span>

                            <span wire:loading wire:target="issue">
                                Generando documento...
                            </span>
                        </button>
                    @endcan
                    <button type="button" wire:click="openRejectForm"
                        class="rounded-xl border border-rose-300 bg-white px-5 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">
                        Rechazar solicitud
                    </button>

                </div>

            @else

                <form x-data="{ confirming: false }" x-on:submit.prevent="
                                    if (!confirming) {
                                        confirming = true;

                                        window.NantliAlerts.confirm({
                                            title: 'Rechazar solicitud académica',
                                            message: '¿Confirmas que deseas rechazar esta solicitud? El motivo registrado será visible para el solicitante.',
                                            confirmText: 'Sí, rechazar solicitud',
                                            danger: true
                                        }).then(async (result) => {
                                            if (result.isConfirmed) {
                                                await $wire.reject();
                                            }
                                        }).finally(() => {
                                            confirming = false;
                                        });
                                    }
                                " class="mt-5 space-y-4">

                    <div>
                        <label for="rejection-reason" class="mb-2 block text-sm font-semibold text-slate-700">
                            Motivo del rechazo
                        </label>

                        <textarea id="rejection-reason" wire:model="rejectionReason" rows="4" maxlength="1000"
                            placeholder="Explica al alumno por qué no puede emitirse el documento..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#145c55] focus:ring-[#145c55]"></textarea>

                        @error('rejectionReason')
                            <p role="alert" class="mt-2 text-sm text-rose-700">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-500">
                            Entre 10 y 1000 caracteres.
                            El motivo será visible para el solicitante.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit" x-bind:disabled="confirming" wire:loading.attr="disabled" wire:target="reject"
                            class="rounded-xl bg-rose-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-800 disabled:opacity-50">

                            <span wire:loading.remove wire:target="reject">
                                Confirmar rechazo
                            </span>

                            <span wire:loading wire:target="reject">
                                Procesando rechazo...
                            </span>
                        </button>

                        <button type="button" wire:click="cancelReject"
                            class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>

                    </div>

                </form>

            @endif

        @else

            <div class="mt-4 rounded-xl bg-slate-50 p-5">

                <p class="font-semibold text-slate-800">
                    {{ $request->status_label }}
                </p>

                @if ($request->reviewer)
                    <p class="mt-2 text-sm text-slate-600">
                        Revisada por: {{ $request->reviewer->name }}
                    </p>
                @endif

                @if ($request->reviewed_at)
                    <p class="mt-1 text-sm text-slate-600">
                        Fecha: {{ $request->reviewed_at->format('d/m/Y H:i') }}
                    </p>
                @endif

                @if ($request->status === 'rejected')
                    <p class="mt-3 whitespace-pre-line text-sm text-rose-700">
                        {{ $request->rejection_reason }}
                    </p>
                @endif

                @if ($request->status === 'issued' && $request->document)
                    <p class="mt-3 text-sm font-semibold text-[#145c55]">
                        Folio: {{ $request->document->folio }}
                    </p>
                @endif
                @if ($request->document && !$request->document->isRevoked())
                        <a href="{{ route('institution.documents.download', [
                        'document' => $request->document->id,
                    ]) }}"
                            class="mt-4 inline-flex items-center justify-center rounded-xl bg-[#145c55] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#104b45]">
                            Descargar documento emitido
                        </a>
                @endif

            </div>

        @endif

    </section>

</div>