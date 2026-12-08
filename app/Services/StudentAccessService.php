<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentAccessService
{
    public function currentStudent(): Student
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $institutionId = (int) session('institution_id');
        $membershipId = (int) session('institution_membership_id');

        abort_unless($institutionId > 0 && $membershipId > 0, 403);

        $hasMembership = DB::table('institution_memberships')
            ->where('id', $membershipId)
            ->where('user_id', $user->id)
            ->where('institution_id', $institutionId)
            ->where('status', 'active')
            ->exists();

        abort_unless($hasMembership, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless($user->hasRole('alumno'), 403);

        return Student::query()
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->firstOrFail();
    }
}