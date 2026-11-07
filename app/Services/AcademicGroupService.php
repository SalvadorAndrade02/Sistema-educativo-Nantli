<?php

namespace App\Services;

use App\Models\AcademicCycle;
use App\Models\SchoolGroup;
use App\Models\StudyPlan;
use App\Models\StudyProgram;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AcademicGroupService
{
    public function create(
        int $institutionId,
        int $cycleId,
        array $input
    ): SchoolGroup {
        $data = Validator::make($input, [
            'studyProgramId' => [
                'required',
                'integer',
                'min:1',
            ],
            'studyPlanId' => [
                'required',
                'integer',
                'min:1',
            ],
            'groupSemester' => [
                'required',
                'integer',
                'between:1,12',
            ],
            'groupCode' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9_-]+$/',
            ],
            'groupShift' => [
                'required',
                Rule::in([
                    'morning',
                    'afternoon',
                    'mixed',
                ]),
            ],
        ])->validate();

        try {
            return DB::transaction(
                function () use ($institutionId, $cycleId, $data) {
                    $cycle = AcademicCycle::query()
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->whereKey($cycleId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($cycle->status !== 'draft') {
                        throw ValidationException::withMessages([
                            'groupCode' =>
                                'Solo puedes crear grupos en ciclos en preparación.',
                        ]);
                    }

                    // Se exige el calendario completo.
                    $maximum = (int) data_get(
                        $cycle->configuration,
                        'periods_count',
                        0
                    );

                    $positions = $cycle->gradingPeriods()
                        ->orderBy('position')
                        ->pluck('position')
                        ->map(fn($position) => (int) $position)
                        ->all();

                    if (
                        $maximum < 1 ||
                        $maximum > 6 ||
                        $positions !== range(1, $maximum)
                    ) {
                        throw ValidationException::withMessages([
                            'groupCode' =>
                                'Primero configura todos los parciales del ciclo.',
                        ]);
                    }

                    $program = StudyProgram::query()
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->where('status', 'active')
                        ->findOrFail($data['studyProgramId']);

                    $semester = (int) $data['groupSemester'];

                    if (
                        $semester > (int) $program->total_semesters
                    ) {
                        throw ValidationException::withMessages([
                            'groupSemester' =>
                                'El semestre supera la duración de la carrera.',
                        ]);
                    }

                    $plan = StudyPlan::query()
                        ->where('study_program_id', $program->id)
                        ->where('status', 'published')
                        ->findOrFail($data['studyPlanId']);

                    $hasSubjects = $plan->planSubjects()
                        ->where('semester', $semester)
                        ->whereHas(
                            'subject',
                            fn($query) =>
                                $query
                                    ->where('institution_id', $institutionId)
                                    ->where('education_level', 'university')
                                    ->where('status', 'active')
                        )
                        ->exists();

                    if (!$hasSubjects) {
                        throw ValidationException::withMessages([
                            'groupSemester' =>
                                'El plan no tiene materias activas para ese semestre.',
                        ]);
                    }

                    $duplicate = SchoolGroup::query()
                        ->where('academic_cycle_id', $cycle->id)
                        ->where('study_program_id', $program->id)
                        ->where('semester', $semester)
                        ->where('code', $data['groupCode'])
                        ->exists();

                    if ($duplicate) {
                        throw ValidationException::withMessages([
                            'groupCode' =>
                                'Ese grupo ya existe en el ciclo y carrera seleccionados.',
                        ]);
                    }

                    return SchoolGroup::create([
                        'academic_cycle_id' => $cycle->id,
                        'study_program_id' => $program->id,
                        'study_plan_id' => $plan->id,
                        'semester' => $semester,
                        'code' => $data['groupCode'],
                        'shift' => $data['groupShift'],
                        'status' => 'active',
                    ]);
                },
                3
            );
        } catch (QueryException $exception) {
            if (
                ($exception->errorInfo[0] ?? null) === '23000' &&
                (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                throw ValidationException::withMessages([
                    'groupCode' =>
                        'El grupo ya está registrado.',
                ]);
            }

            throw $exception;
        }
    }
}
