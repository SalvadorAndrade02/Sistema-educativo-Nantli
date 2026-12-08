<?php

namespace App\Services;

use App\Models\AcademicDocumentRequest;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\StudentGuardian;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicDocumentRequestService
{
    public function __construct(
        private AcademicRecordService $records
    ) {
    }

    /**
     * Solicitud realizada por el propio alumno.
     */
    public function requestAsStudent(
        string $type,
        ?int $enrollmentId = null
    ): AcademicDocumentRequest {
        $student = app(StudentAccessService::class)
            ->currentStudent();

        $this->assertCanRequest();

        return $this->createRequest(
            (int) $student->institution_id,
            (int) $student->id,
            $type,
            $enrollmentId
        );
    }

    /**
     * Solicitud realizada por un familiar autorizado.
     */
    public function requestAsGuardian(
        int $studentId,
        string $type,
        ?int $enrollmentId = null
    ): AcademicDocumentRequest {
        $access = app(GuardianAccessService::class);

        $institutionId = $access->institutionId();

        $this->assertCanRequest();

        $access->authorizedLink($studentId);

        $verified = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->exists();

        abort_unless($verified, 403);

        return $this->createRequest(
            $institutionId,
            $studentId,
            $type,
            $enrollmentId
        );
    }

    private function assertCanRequest(): void
    {
        abort_unless(
            auth()->check()
            && !auth()->user()->must_change_password
            && auth()->user()->can('documents.request'),
            403
        );
    }

    /**
     * Crea la solicitud, evitando duplicados pendientes.
     */
    private function createRequest(
        int $institutionId,
        int $studentId,
        string $type,
        ?int $enrollmentId
    ): AcademicDocumentRequest {
        if (!in_array($type, ['report_card', 'transcript'], true)) {
            throw ValidationException::withMessages([
                'documentRequest' => 'Tipo de documento no válido.',
            ]);
        }

        if ($type === 'report_card' && (!$enrollmentId || $enrollmentId <= 0)) {
            throw ValidationException::withMessages([
                'documentRequest' => 'Selecciona una inscripción para la boleta.',
            ]);
        }

        if ($type === 'transcript' && $enrollmentId !== null) {
            throw ValidationException::withMessages([
                'documentRequest' => 'El kardex corresponde al historial completo.',
            ]);
        }

        return DB::transaction(function () use ($institutionId, $studentId, $type, $enrollmentId) {
            // Serializa solicitudes simultáneas del mismo estudiante.
            $student = Student::query()
                ->whereKey($studentId)
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            $enrollment = null;

            if ($type === 'report_card') {
                $enrollment = StudentEnrollment::query()
                    ->whereKey($enrollmentId)
                    ->where('student_id', $student->id)
                    ->whereHas(
                        'academicCycle',
                        fn($query) => $query
                            ->where('institution_id', $institutionId)
                    )
                    ->whereHas(
                        'schoolGroup.studyProgram',
                        fn($query) => $query
                            ->where('institution_id', $institutionId)
                    )
                    ->firstOrFail();
            }

            $pendingQuery = AcademicDocumentRequest::query()
                ->where('institution_id', $institutionId)
                ->where('student_id', $student->id)
                ->where('type', $type)
                ->where('status', 'pending');

            if ($type === 'report_card') {
                $pendingQuery->where(function ($query) use ($enrollment) {
                    $query
                        ->where('student_enrollment_id', $enrollment->id)
                        ->orWhere(function ($legacy) use ($enrollment) {
                            // Compatibilidad temporal con solicitudes anteriores.
                            $legacy
                                ->whereNull('student_enrollment_id')
                                ->where(
                                    'academic_cycle_id',
                                    $enrollment->academic_cycle_id
                                );
                        });
                });
            } else {
                $pendingQuery->whereNull('student_enrollment_id')
                    ->whereNull('academic_cycle_id');
            }

            if ($pendingQuery->exists()) {
                throw ValidationException::withMessages([
                    'documentRequest' =>
                        'Ya existe una solicitud pendiente de este documento.',
                ]);
            }

            if ($enrollment) {
                $this->validateReportCard(
                    $institutionId,
                    $enrollment
                );
            } else {
                $this->validateTranscript(
                    $institutionId,
                    $student->id
                );
            }

            return AcademicDocumentRequest::create([
                'institution_id' => $institutionId,
                'student_id' => $student->id,
                'requested_by' => auth()->id(),
                'academic_cycle_id' => $enrollment?->academic_cycle_id,
                'student_enrollment_id' => $enrollment?->id,
                'type' => $type,
                'status' => 'pending',
            ]);
        }, 3);
    }

    /**
     * Comprueba que el ciclo solicitado pertenece
     * al estudiante y está completamente evaluado.
     */
    private function validateReportCard(
        int $institutionId,
        StudentEnrollment $enrollment
    ): void {
        $record = $this->records->forEnrollment(
            $institutionId,
            (int) $enrollment->id
        );

        if (!$record['complete']) {
            throw ValidationException::withMessages([
                'documentRequest' =>
                    'La boleta oficial todavía no está disponible. '
                    . 'Deben completarse y publicarse todas '
                    . 'las evaluaciones de esta inscripción.',
            ]);
        }
    }

    /**
     * Comprueba que el alumno tenga trayectoria
     * académica con resultados definitivos.
     */
    private function validateTranscript(
        int $institutionId,
        int $studentId
    ): void {
        $enrollments = StudentEnrollment::query()
            ->where('student_id', $studentId)
            ->whereHas(
                'academicCycle',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
            ->whereHas(
                'schoolGroup.studyProgram',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
            ->get();

        if ($enrollments->isEmpty()) {
            throw ValidationException::withMessages([
                'documentRequest' =>
                    'El estudiante todavía no tiene '
                    . 'inscripciones académicas.',
            ]);
        }

        foreach ($enrollments as $enrollment) {
            $record = $this->records->forEnrollment(
                $institutionId,
                (int) $enrollment->id
            );

            if (!$record['complete']) {
                throw ValidationException::withMessages([
                    'documentRequest' =>
                        'No es posible solicitar el kardex oficial '
                        . 'mientras existan ciclos con '
                        . 'evaluaciones incompletas.',
                ]);
            }
        }
    }
}