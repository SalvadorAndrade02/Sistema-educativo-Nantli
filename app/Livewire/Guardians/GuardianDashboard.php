<?php

namespace App\Livewire\Guardians;

use App\Models\StudentEnrollment;
use App\Models\StudentGuardian;
use App\Services\GuardianAccessService;
use Livewire\Component;

class GuardianDashboard extends Component
{
    public string $selectedStudentId = '';

    private function access(): GuardianAccessService
    {
        return app(GuardianAccessService::class);
    }

    public function mount(): void
    {
        $institutionId = $this->access()->institutionId();

        $firstLink = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $institutionId
                    )->where('status', 'active')
            )
            ->orderBy('id')
            ->first();

        $this->selectedStudentId = $firstLink
            ? (string) $firstLink->student_id
            : '';
    }

    public function render()
    {
        $institutionId = $this->access()->institutionId();

        $links = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('status', 'active')
            ->whereHas(
                'student',
                fn($query) =>
                    $query->where(
                        'institution_id',
                        $institutionId
                    )->where('status', 'active')
            )
            ->with('student.user')
            ->orderBy('id')
            ->get();

        $link = null;

        if (
            $this->selectedStudentId !== '' &&
            ctype_digit($this->selectedStudentId)
        ) {
            $link = $this->access()->authorizedLink(
                (int) $this->selectedStudentId
            );
        }

        $enrollment = null;
        $subjects = collect();

        if ($link) {
            $student = $link->student;

            $enrollment = StudentEnrollment::query()
                ->where('student_id', $student->id)
                ->where('status', 'active')
                ->whereHas(
                    'academicCycle',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                            ->where('status', 'active')
                )
                ->whereHas(
                    'schoolGroup.studyProgram',
                    fn($query) =>
                        $query->where('institution_id', $institutionId)
                )
                ->with([
                    'academicCycle',
                    'schoolGroup.studyProgram',
                    'schoolGroup.studyPlan',
                ])
                ->orderByDesc('id')
                ->first();

            if ($enrollment) {
                $group = $enrollment->schoolGroup;

                $subjects = $group->studyPlan
                    ->planSubjects()
                    ->where('semester', $group->semester)
                    ->whereHas(
                        'subject',
                        fn($query) =>
                            $query->where(
                                'institution_id',
                                $institutionId
                            )
                    )
                    ->with('subject')
                    ->orderBy('position')
                    ->get();
            }
        }

        return view(
            'livewire.guardians.guardian-dashboard',
            compact(
                'links',
                'link',
                'enrollment',
                'subjects'
            )
        )->layout('layouts.guardian', [
                    'title' => 'Portal familiar',
                ]);
    }
}
