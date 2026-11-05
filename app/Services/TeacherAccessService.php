<?php

namespace App\Services;

use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

class TeacherAccessService
{
    public function currentTeacher(): Teacher
    {
        $user = Auth::user();

        abort_unless($user, 401);

        // Solo expedientes activos vinculados al usuario.
        $profiles = Teacher::query()
            ->with('institution')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereHas(
                'institution',
                fn($query) =>
                    $query->where('status', 'active')
            )
            ->whereHas(
                'institution.memberships',
                fn($query) =>
                    $query->where('user_id', $user->id)
                        ->where('status', 'active')
            )
            ->get();

        $selectedId = session('institution_id');

        $teacher = $profiles->first(
            fn($profile) =>
                (int) $profile->institution_id === (int) $selectedId
        );

        // Un docente de una sola escuela no necesita
        // seleccionar manualmente su institución.
        if (!$teacher && $profiles->count() === 1) {
            $teacher = $profiles->first();

            session([
                'institution_id' => $teacher->institution_id,
            ]);
        }

        abort_unless($teacher, 403);

        setPermissionsTeamId($teacher->institution_id);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        abort_unless($user->hasRole('docente'), 403);

        return $teacher;
    }
}
