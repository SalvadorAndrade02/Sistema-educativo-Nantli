<?php

namespace App\Services;

use App\Models\GradePublication;
use App\Models\StudentEnrollment;
use App\Models\StudentGrade;
use App\Models\TeacherAssignment;

class AcademicRecordService
{
    public function __construct(
        private AcademicGradeCalculator $calculator
    ) {
    }

    public function forEnrollment(
        int $institutionId,
        int $enrollmentId
    ): array {
        $enrollment = StudentEnrollment::query()
            ->whereKey($enrollmentId)
            ->whereHas(
                'student',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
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
            ->with([
                'student.user',
                'academicCycle.gradingPolicy',
                'schoolGroup.studyProgram',
                'schoolGroup.studyPlan',
            ])
            ->firstOrFail();

        $student = $enrollment->student;
        $cycle = $enrollment->academicCycle;
        $group = $enrollment->schoolGroup;
        $policy = $cycle->gradingPolicy;

        abort_unless($group->studyPlan, 404);

        $allPeriods = $cycle->gradingPeriods()
            ->orderBy('position')
            ->get();

        $publishedPeriodIds = GradePublication::query()
            ->where('institution_id', $institutionId)
            ->whereIn(
                'grading_period_id',
                $allPeriods->pluck('id')
            )
            ->pluck('grading_period_id')
            ->map(fn($id) => (int) $id)
            ->all();

        $publishedPeriods = $allPeriods
            ->filter(
                fn($period) => in_array(
                    (int) $period->id,
                    $publishedPeriodIds,
                    true
                )
            )
            ->values();

        $planSubjects = $group->studyPlan
            ->planSubjects()
            ->where('semester', $group->semester)
            ->whereHas(
                'subject',
                fn($query) => $query
                    ->where('institution_id', $institutionId)
            )
            ->with('subject')
            ->orderBy('position')
            ->get();

        $assignments = TeacherAssignment::query()
            ->where('school_group_id', $group->id)
            ->whereIn(
                'subject_id',
                $planSubjects->pluck('subject_id')
            )
            ->get()
            ->groupBy('subject_id');

        $assignmentIds = $assignments
            ->flatten()
            ->pluck('id');

        $grades = StudentGrade::query()
            ->where(
                'student_enrollment_id',
                $enrollment->id
            )
            ->whereIn(
                'teacher_assignment_id',
                $assignmentIds
            )
            ->whereIn(
                'grading_period_id',
                $publishedPeriodIds
            )
            ->get()
            ->groupBy('teacher_assignment_id');

        $rows = $planSubjects->map(function ($item) use ($assignments, $grades, $publishedPeriods, $allPeriods, $publishedPeriodIds, $policy) {
            $subjectAssignments = $assignments
                ->get($item->subject_id, collect());

            // Una materia debe tener una asignación
            // inequívoca para emitir su resultado.
            $assignment = $subjectAssignments->count() === 1
                ? $subjectAssignments->first()
                : null;

            $subjectGrades = $assignment
                ? $grades->get($assignment->id, collect())
                    ->keyBy('grading_period_id')
                : collect();

            $gradesPerPeriod = [];

            foreach ($publishedPeriods as $period) {
                $gradesPerPeriod[$period->id] =
                    $subjectGrades->get($period->id)?->grade;
            }

            $average = $assignment
                ? $this->calculator->finalGrade(
                    $allPeriods,
                    $publishedPeriodIds,
                    $gradesPerPeriod,
                    $policy
                )
                : null;

            return [
                'subject' => $item->subject,
                'grades' => $gradesPerPeriod,
                'average' => $average,
                'status' => $this->calculator
                    ->passingStatus($average, $policy),
            ];
        });

        $allPublished = $allPeriods->isNotEmpty()
            && $publishedPeriods->count() === $allPeriods->count();

        $complete = $allPublished
            && $rows->isNotEmpty()
            && $rows->every(
                fn($row) => $row['average'] !== null
            );

        return [
            'student' => $student,
            'enrollment' => $enrollment,
            'cycle' => $cycle,
            'group' => $group,
            'policy' => $policy,
            'allPeriods' => $allPeriods,
            'periods' => $publishedPeriods,
            'gradeRows' => $rows,
            'complete' => $complete,
        ];
    }
}