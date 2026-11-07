<?php

namespace App\Services;

use App\Models\StudentGuardian;
use Illuminate\Support\Facades\DB;

class GuardianAccessService
{
    public function institutionId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $institutionId = (int) session('institution_id');

        abort_unless($institutionId > 0, 403);

        $hasMembership = DB::table('institution_memberships')
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        abort_unless($hasMembership, 403);

        setPermissionsTeamId($institutionId);

        abort_unless($user->hasRole('tutor'), 403);

        return $institutionId;
    }

    public function authorizedLink(
        int $studentId
    ): StudentGuardian {
        $institutionId = $this->institutionId();

        return StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', auth()->id())
            ->where('student_id', $studentId)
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
            ->firstOrFail();
    }
}
