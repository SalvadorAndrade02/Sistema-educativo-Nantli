<?php

namespace App\Services;

use App\Models\SchoolGroup;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherAssignmentService
{
    public function assign(
        int $institutionId,
        int $groupId,
        int $subjectId,
        int $teacherId
    ): TeacherAssignment {
        return DB::transaction(function () use ($institutionId, $groupId, $subjectId, $teacherId) {
            // Validar primero que el grupo pertenece
            // a la institución y a un ciclo activo.
            $group = SchoolGroup::query()
                ->whereKey($groupId)
                ->where('status', 'active')
                ->whereHas('academicCycle', function ($query) use ($institutionId) {
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->where('status', 'active');
                })
                ->whereHas('studyProgram', function ($query) use ($institutionId) {
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university');
                })
                ->first();

            if (!$group) {
                throw ValidationException::withMessages([
                    'groupId' => 'Selecciona un grupo activo de esta institución.',
                ]);
            }

            // Bloquear el ciclo para coordinar operaciones
            // académicas que utilicen el mismo bloqueo.
            $cycle = $group->academicCycle()
                ->lockForUpdate()
                ->firstOrFail();

            if ($cycle->status !== 'active') {
                throw ValidationException::withMessages([
                    'groupId' => 'El ciclo escolar debe estar activo.',
                ]);
            }

            $group = SchoolGroup::query()
                ->whereKey($group->id)
                ->where('academic_cycle_id', $cycle->id)
                ->lockForUpdate()
                ->firstOrFail();

            $plan = $group->studyPlan;

            if (
                !$plan ||
                $plan->status !== 'published' ||
                (int) $plan->study_program_id !== (int) $group->study_program_id
            ) {
                throw ValidationException::withMessages([
                    'groupId' => 'El grupo necesita un plan de estudios publicado y compatible.',
                ]);
            }

            // Comprobar que la materia realmente pertenece
            // al semestre del grupo.
            $subjectIsValid = $plan->planSubjects()
                ->where('subject_id', $subjectId)
                ->where('semester', $group->semester)
                ->whereHas('subject', function ($query) use ($institutionId) {
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('education_level', 'university')
                        ->where('status', 'active');
                })
                ->exists();

            if (!$subjectIsValid) {
                throw ValidationException::withMessages([
                    'subjectId' => 'La materia no pertenece al semestre del grupo.',
                ]);
            }

            // Verificar docente y membresía institucional.
            $teacher = Teacher::query()
                ->whereKey($teacherId)
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->whereHas('user.memberships', function ($query) use ($institutionId) {
                    $query
                        ->where('institution_id', $institutionId)
                        ->where('status', 'active');
                })
                ->first();

            if (!$teacher) {
                throw ValidationException::withMessages([
                    'teacherId' => 'El docente no está activo en esta institución.',
                ]);
            }

            // No reemplazar silenciosamente al docente
            // responsable de una materia.
            $existingAssignment = TeacherAssignment::query()
                ->where('school_group_id', $group->id)
                ->where('subject_id', $subjectId)
                ->first();

            if ($existingAssignment) {
                throw ValidationException::withMessages([
                    'subjectId' => 'Esta materia ya tiene un docente asignado.',
                ]);
            }

            return TeacherAssignment::create([
                'school_group_id' => $group->id,
                'subject_id' => $subjectId,
                'teacher_id' => $teacher->id,
            ]);
        }, 3);
    }
}
