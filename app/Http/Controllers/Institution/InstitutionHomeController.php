<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InstitutionHomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        $institutionId = (int) $request->session()
            ->get('institution_id');

        abort_unless($user && $institutionId > 0, 403);

        setPermissionsTeamId($institutionId);

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        if ($user->must_change_password) {
            return redirect()->route('institution.password.edit');
        }

        // Administración institucional
        if ($user->hasRole('administrador_institucional')) {
            return redirect()->route('institution.dashboard');
        }

        // Personal docente
        if ($user->hasRole('docente')) {
            return redirect()->route('institution.teacher.dashboard');
        }
        
        if ($user->hasRole('alumno')) {
            return redirect()->route('institution.student.dashboard');
        }

        if ($user->hasRole('familiar')) {
            return redirect()->route('institution.guardian.dashboard');
        }

        // Estudiantes: entrada temporal segura.
        if ($user->hasRole('alumno')) {
            return redirect()->route('institution.profile.edit');
        }

        // Padres y tutores: entrada temporal segura.
        if ($user->hasRole('familiar')) {
            return redirect()->route('institution.profile.edit');
        }

        // Otros empleados institucionales sin portal específico.
        return redirect()->route('institution.profile.edit');
    }
}