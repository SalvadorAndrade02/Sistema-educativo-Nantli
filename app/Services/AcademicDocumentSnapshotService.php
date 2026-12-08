<?php

namespace App\Services;

use App\Models\AcademicDocumentRequest;
use App\Models\StudentEnrollment;
use Illuminate\Validation\ValidationException;

class AcademicDocumentSnapshotService
{
    public function __construct(private AcademicRecordService $records) {}

    public function build(AcademicDocumentRequest $request): array
    {
        $request->loadMissing(['institution', 'student.user']);

        abort_unless(
            (int) $request->student->institution_id === (int) $request->institution_id,
            403
        );

        $snapshot = [
            'schema_version' => 1,
            'type' => $request->type,
            'institution' => [
                'name' => $request->institution->name,
                'cct' => $request->institution->cct,
            ],
            'student' => [
                'name' => $request->student->user->name,
                'student_number' => $request->student->student_number,
            ],
        ];

        if ($request->type === 'report_card') {
            if (!$request->student_enrollment_id || !$request->academic_cycle_id) {
                throw ValidationException::withMessages([
                    'issuance' => 'La boleta no tiene una inscripción identificada.',
                ]);
            }
            $enrollment = StudentEnrollment::query()
                ->whereKey($request->student_enrollment_id)
                ->where('student_id', $request->student_id)
                ->where('academic_cycle_id', $request->academic_cycle_id)
                ->whereHas('academicCycle', fn ($q) => $q->where('institution_id', $request->institution_id))
                ->whereHas('schoolGroup.studyProgram', fn ($q) => $q->where('institution_id', $request->institution_id))
                ->firstOrFail();

            $record = $this->records->forEnrollment(
                (int) $request->institution_id,
                (int) $enrollment->id
            );
            $this->ensureComplete($record);
            $snapshot['entries'] = [$this->entry($record)];
        } elseif ($request->type === 'transcript') {
            abort_if($request->student_enrollment_id || $request->academic_cycle_id, 422);

            $enrollments = StudentEnrollment::query()
                ->where('student_id', $request->student_id)
                ->whereHas('academicCycle', fn ($q) => $q->where('institution_id', $request->institution_id))
                ->whereHas('schoolGroup.studyProgram', fn ($q) => $q->where('institution_id', $request->institution_id))
                ->with('academicCycle')
                ->get()
                ->sortBy(fn ($e) => sprintf('%s-%012d', (string) ($e->academicCycle->starts_at ?? ''), $e->id));

            if ($enrollments->isEmpty()) {
                throw ValidationException::withMessages([
                    'issuance' => 'El alumno no tiene inscripciones académicas.',
                ]);
            }
            $entries = [];
            foreach ($enrollments as $enrollment) {
                $record = $this->records->forEnrollment((int) $request->institution_id, (int) $enrollment->id);
                $this->ensureComplete($record);
                $entries[] = $this->entry($record);
            }
            $snapshot['entries'] = $entries;
        } else {
            throw ValidationException::withMessages([
                'issuance' => 'Tipo de documento no permitido.',
            ]);
        }

        return $snapshot;
    }

    private function ensureComplete(array $record): void
    {
        if (!$record['complete']) {
            throw ValidationException::withMessages([
                'issuance' => 'Existen evaluaciones incompletas o no publicadas. No se puede emitir.',
            ]);
        }
    }

    private function entry(array $record): array
    {
        $periods = $record['periods']->map(fn ($p) => [
            'id' => (int) $p->id,
            'name' => $p->name,
        ])->values()->all();

        $subjects = $record['gradeRows']->map(function ($row) use ($periods) {
            $grades = [];
            foreach ($periods as $period) {
                $value = $row['grades'][$period['id']] ?? null;
                $grades[] = [
                    'period' => $period['name'],
                    'grade' => $value === null ? null : (string) $value,
                ];
            }
            return [
                'code' => $row['subject']->code,
                'name' => $row['subject']->name,
                'grades' => $grades,
                'final' => (string) $row['average'],
                'status' => $row['status'],
            ];
        })->values()->all();

        return [
            'enrollment_id' => (int) $record['enrollment']->id,
            'cycle' => $record['cycle']->name,
            'cycle_code' => $record['cycle']->code,
            'program' => $record['group']->studyProgram->name,
            'plan' => $record['group']->studyPlan->code,
            'semester' => $record['group']->semester,
            'group' => $record['group']->code,
            'periods' => $periods,
            'subjects' => $subjects,
        ];
    }
}
