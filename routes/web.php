<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Academic\Cycles\CreateCycle;
use App\Livewire\Academic\Cycles\ManagePeriods;
use App\Livewire\Academic\Cycles\EditPeriod;
use App\Livewire\Academic\Cycles\EditCycle;
use App\Livewire\Academic\Programs\ManagePrograms;
use App\Livewire\Academic\Groups\ManageGroups;
use App\Livewire\Academic\Subjects\ManageSubjects;
use App\Livewire\Academic\StudyPlans\ManageStudyPlans;
use App\Livewire\Academic\Groups\AssignStudyPlan;
use App\Livewire\Academic\Setup\AcademicSetup;
use App\Livewire\Academic\Teachers\ManageTeachers;
use App\Livewire\Academic\Teachers\TeacherDashboard;
use App\Livewire\Academic\Students\ManageStudents;
use App\Livewire\Academic\Enrollments\ManageEnrollments;
use App\Livewire\Academic\Teachers\TeacherClassroom;
use App\Livewire\Academic\Cycles\ActivateCycle;
use App\Livewire\Academic\Grading\ManageGradingPolicy;
use App\Livewire\Academic\Teachers\TeacherGradebook;
use App\Livewire\Academic\AcademicCenter;
use App\Livewire\Academic\Cycles\ManageAcademicCycles;
use App\Livewire\Academic\Cycles\PrepareAcademicCycle;
use App\Livewire\Students\StudentDashboard;
use App\Livewire\Guardians\GuardianDashboard;
use App\Livewire\Academic\Guardians\ManageGuardians;
use App\Livewire\Academic\Grades\PublishGrades;
use App\Http\Controllers\Nantli\Auth\PlatformLoginController;
use App\Http\Controllers\Nantli\PlatformDashboardController;
use App\Http\Middleware\EnsurePlatformAdmin;
use App\Http\Controllers\Nantli\InstitutionController;
use App\Http\Controllers\Nantli\InstitutionStatusController;
use App\Http\Controllers\Nantli\PlatformUserController;
use App\Http\Controllers\Nantli\Auth\PlatformPasswordController;
use App\Http\Controllers\Nantli\PlatformAuditController;
use App\Http\Controllers\Nantli\PlatformProfileController;
use App\Http\Controllers\Institution\Auth\InstitutionLoginController;
use App\Http\Controllers\Institution\Auth\InstitutionPasswordController;
use App\Http\Middleware\EnsureInstitutionAccess;
use App\Http\Controllers\Institution\InstitutionProfileController;
use App\Http\Controllers\Institution\InstitutionSettingsController;
use App\Livewire\Academic\Teachers\ManageTeacherAssignments;
use App\Livewire\Academic\Students\StudentProfile;
use App\Http\Controllers\Institution\InstitutionHomeController;
use App\Livewire\Academic\SchoolManagementCenter;
use App\Livewire\Academic\Groups\ManageBasicGroups;

// ==========================================
// NANTLI SOLUCIONES - CONSOLA CENTRAL
// ==========================================

Route::prefix('nantli')
    ->name('nantli.')
    ->group(function () {

        Route::get(
            '/login',
            [PlatformLoginController::class, 'show']
        )->name('login');

        Route::post(
            '/login',
            [PlatformLoginController::class, 'store']
        )->name('login.store');

        Route::middleware([
            'auth',
            EnsurePlatformAdmin::class,
        ])->group(function () {

            Route::get(
                '/dashboard',
                PlatformDashboardController::class
            )->name('dashboard');

            Route::post(
                '/logout',
                [PlatformLoginController::class, 'destroy']
            )->name('logout');

            Route::get(
                '/institutions',
                [InstitutionController::class, 'index']
            )->name('institutions.index');

            Route::get(
                '/institutions/create',
                [InstitutionController::class, 'create']
            )->name('institutions.create');

            Route::post(
                '/institutions',
                [InstitutionController::class, 'store']
            )->name('institutions.store');

            Route::get(
                '/institutions/{institution}',
                [InstitutionController::class, 'show']
            )->whereNumber('institution')->name('institutions.show');

            Route::get(
                '/institutions/{institution}/edit',
                [InstitutionController::class, 'edit']
            )->whereNumber('institution')->name('institutions.edit');

            Route::patch(
                '/institutions/{institution}',
                [InstitutionController::class, 'update']
            )->whereNumber('institution')->name('institutions.update');

            Route::patch(
                '/institutions/{institution}/suspend',
                [InstitutionStatusController::class, 'suspend']
            )->whereNumber('institution')
                ->name('institutions.suspend');

            Route::patch(
                '/institutions/{institution}/reactivate',
                [InstitutionStatusController::class, 'reactivate']
            )->whereNumber('institution')
                ->name('institutions.reactivate');

            Route::patch(
                '/institutions/{institution}/archive',
                [InstitutionStatusController::class, 'archive']
            )->whereNumber('institution')
                ->name('institutions.archive');

            // Equipo interno de Nantli Soluciones
            Route::get(
                '/users',
                [PlatformUserController::class, 'index']
            )->name('users.index');

            Route::get(
                '/users/create',
                [PlatformUserController::class, 'create']
            )->name('users.create');

            Route::post(
                '/users',
                [PlatformUserController::class, 'store']
            )->name('users.store');

            Route::get(
                '/users/{member}/edit',
                [PlatformUserController::class, 'edit']
            )->whereNumber('member')
                ->name('users.edit');

            Route::patch(
                '/users/{member}',
                [PlatformUserController::class, 'update']
            )->whereNumber('member')
                ->name('users.update');

            Route::patch(
                '/users/{member}/suspend',
                [PlatformUserController::class, 'suspend']
            )->whereNumber('member')
                ->name('users.suspend');

            Route::patch(
                '/users/{member}/reactivate',
                [PlatformUserController::class, 'reactivate']
            )->whereNumber('member')
                ->name('users.reactivate');

            Route::get(
                '/password/change',
                [PlatformPasswordController::class, 'edit']
            )->name('password.edit');

            Route::post(
                '/password/change',
                [PlatformPasswordController::class, 'update']
            )->name('password.update');

            Route::get(
                '/audit',
                [PlatformAuditController::class, 'index']
            )->name('audit.index');

            // Perfil personal del colaborador Nantli
            Route::get(
                '/profile',
                [PlatformProfileController::class, 'edit']
            )->name('profile.edit');

            Route::patch(
                '/profile',
                [PlatformProfileController::class, 'update']
            )->name('profile.update');

            Route::get(
                '/profile/password',
                [PlatformProfileController::class, 'editPassword']
            )->name('profile.password.edit');

            Route::put(
                '/profile/password',
                [PlatformProfileController::class, 'updatePassword']
            )->name('profile.password.update');

        });
    });


Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        LoginController::class,
        'show',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'store',
    ])->name('login.store');
});

//RUTAS ADMINISTRATIVAS
Route::middleware([
    'auth',
    'institution.active',
])->group(function () {

    Route::get('/dashboard', function () {
        $institution = request()->attributes->get('institution');

        abort_unless(
            request()->user()->can('dashboard.view'),
            403
        );

        return view('dashboard', [
            'institution' => $institution,
        ]);
    })->name('dashboard');

    Route::livewire(
        '/academic/cycles/create',
        CreateCycle::class
    )->name('academic.cycles.create');

    Route::livewire(
        '/academic/cycles/{cycle}/periods',
        ManagePeriods::class
    )->name('academic.cycles.periods');

    Route::livewire(
        '/academic/periods/{period}/edit',
        EditPeriod::class
    )->name('academic.periods.edit');

    Route::livewire(
        '/academic/cycles/{cycle}/edit',
        EditCycle::class
    )->name('academic.cycles.edit');

    Route::livewire(
        '/academic/programs',
        ManagePrograms::class
    )->name('academic.programs.index');

    Route::livewire(
        '/academic/groups',
        ManageGroups::class
    )->name('academic.groups.index');

    Route::livewire(
        '/academic/subjects',
        ManageSubjects::class
    )->name('academic.subjects.index');

    Route::livewire(
        '/academic/study-plans',
        ManageStudyPlans::class
    )->name('academic.study-plans.index');

    Route::livewire(
        '/academic/groups/study-plans',
        AssignStudyPlan::class
    )->name('academic.groups.study-plans');

    Route::livewire(
        '/academic/setup',
        AcademicSetup::class
    )->name('academic.setup');

    Route::livewire(
        '/academic/teachers',
        ManageTeachers::class
    )->name('academic.teachers.index');

    Route::livewire(
        '/academic/students',
        ManageStudents::class
    )->name('academic.students.index');

    Route::livewire(
        '/academic/enrollments',
        ManageEnrollments::class
    )->name('academic.enrollments.index');

    Route::livewire(
        '/academic/cycles/activation',
        ActivateCycle::class
    )->name('academic.cycles.activation');

    Route::livewire(
        '/academic/grading/policy',
        ManageGradingPolicy::class
    )->name('academic.grading.policy');

    Route::livewire(
        '/academic/center',
        AcademicCenter::class
    )->name('academic.center');

    Route::livewire(
        '/academic/cycles',
        ManageAcademicCycles::class
    )->name('academic.cycles.index');

    Route::livewire(
        '/academic/cycles/{cycle}/prepare',
        PrepareAcademicCycle::class
    )
        ->whereNumber('cycle')
        ->name('academic.cycles.prepare');

    Route::livewire(
        '/student',
        StudentDashboard::class
    )->name('student.dashboard');

    Route::livewire(
        '/academic/guardians',
        ManageGuardians::class
    )->name('academic.guardians.index');

    Route::livewire(
        '/academic/cycles/{cycle}/grades/publications',
        PublishGrades::class
    )
        ->whereNumber('cycle')
        ->name('academic.grades.publications');

    Route::get(
        '/academic/grades/corrections',
        \App\Livewire\Academic\Grades\AcademicGradeCorrections::class
    )->name('academic.grades.corrections');
});


/*
|--------------------------------------------------------------------------
| Portal Institucional
|--------------------------------------------------------------------------
*/

Route::prefix('institucional')
    ->name('institution.')
    ->group(function () {

        Route::get(
            '/login',
            [InstitutionLoginController::class, 'show']
        )->name('login');

        Route::post(
            '/login',
            [InstitutionLoginController::class, 'store']
        )->middleware('throttle:10,1')
            ->name('login.store');

        Route::middleware([
            'auth',
            EnsureInstitutionAccess::class,
        ])->group(function () {
            Route::get(
                '/documentos/emitidos/{document}/descargar',
                \App\Http\Controllers\Institution\DownloadAcademicDocumentController::class
            )->name('documents.download');

            Route::post(
                '/logout',
                [InstitutionLoginController::class, 'destroy']
            )->name('logout');

            Route::get(
                '/password/change',
                [InstitutionPasswordController::class, 'edit']
            )->name('password.edit');

            Route::post(
                '/password/change',
                [InstitutionPasswordController::class, 'update']
            )->middleware('throttle:6,1')
                ->name('password.update');
            // Entrada institucional según el rol autenticado.
            Route::get(
                '/inicio',
                InstitutionHomeController::class
            )->name('home');

            Route::get('/dashboard', function () {
                $institution = request()->attributes->get(
                    'current_institution'
                );

                abort_unless(
                    request()->user()->hasRole(
                        'administrador_institucional'
                    ),
                    403,
                    'No tienes permisos para administrar esta institución.'
                );

                return view('institution.dashboard', [
                    'institution' => $institution,
                ]);
            })->name('dashboard');

            // Perfil personal institucional
            Route::get(
                '/profile',
                [InstitutionProfileController::class, 'edit']
            )->name('profile.edit');

            Route::patch(
                '/profile',
                [InstitutionProfileController::class, 'update']
            )->name('profile.update');

            // Seguridad personal
            Route::get(
                '/profile/password',
                [InstitutionProfileController::class, 'editPassword']
            )->name('profile.password.edit');

            Route::put(
                '/profile/password',
                [InstitutionProfileController::class, 'updatePassword']
            )->middleware('throttle:6,1')
                ->name('profile.password.update');

            // ==========================================
            // MI INSTITUCIÓN
            // ==========================================
    
            Route::get(
                '/settings',
                [InstitutionSettingsController::class, 'show']
            )->name('settings.show');

            Route::post(
                '/settings/logo',
                [InstitutionSettingsController::class, 'updateLogo']
            )->middleware('throttle:10,1')
                ->name('settings.logo.update');

            Route::delete(
                '/settings/logo',
                [InstitutionSettingsController::class, 'removeLogo']
            )->name('settings.logo.remove');

            /*
            |--------------------------------------------------------------------------
            | Gestión académica institucional
            |--------------------------------------------------------------------------
            */
            // Centro de Gestión Escolar institucional.
            Route::get(
                '/academic/gestion',
                SchoolManagementCenter::class
            )->name('academic.management');

            Route::livewire(
                '/academic/cycles',
                ManageAcademicCycles::class
            )->name('academic.cycles.index');

            Route::livewire(
                '/academic/cycles/{cycle}/prepare',
                PrepareAcademicCycle::class
            )->whereNumber('cycle')
                ->name('academic.cycles.prepare');

            // Revisión y activación de ciclos escolares
            Route::livewire(
                '/academic/cycles/activation',
                ActivateCycle::class
            )->name('academic.cycles.activation');

            // Programas académicos institucionales
            Route::livewire(
                '/academic/programs',
                ManagePrograms::class
            )->name('academic.programs.index');

            // Reglas de evaluación institucionales
            Route::livewire(
                '/academic/grading/policy',
                ManageGradingPolicy::class
            )->name('academic.grading.policy');

            // Catálogo institucional de asignaturas
            Route::livewire(
                '/academic/subjects',
                ManageSubjects::class
            )->name('academic.subjects.index');

            // Planes de estudio institucionales
            Route::livewire(
                '/academic/study-plans',
                ManageStudyPlans::class
            )->name('academic.study-plans.index');

            // Administración de grupos escolares
            Route::livewire(
                '/academic/groups',
                ManageGroups::class
            )->name('academic.groups.index');

            // Asignación de planes a grupos
            Route::livewire(
                '/academic/groups/study-plans',
                AssignStudyPlan::class
            )->name('academic.groups.study-plans');

            // Administración institucional de docentes
            Route::livewire(
                '/academic/teachers',
                ManageTeachers::class
            )->name('academic.teachers.index');

            // Asignación académica de docentes
            Route::livewire(
                '/academic/teachers/assignments',
                ManageTeacherAssignments::class
            )->name('academic.teachers.assignments');

            Route::livewire(
                '/academic/students',
                ManageStudents::class
            )->name('academic.students.index');

            Route::livewire(
                '/academic/enrollments',
                ManageEnrollments::class
            )->name('academic.enrollments.index');

            Route::livewire(
                '/academic/students/{student}',
                StudentProfile::class
            )->whereNumber('student')
                ->name('academic.students.show');

            Route::livewire(
                '/academic/guardians',
                ManageGuardians::class
            )->name('academic.guardians.index');

            Route::get(
                '/documentos/solicitudes',
                \App\Livewire\Institution\AcademicDocumentRequests::class
            )->name('documents.requests');

            Route::get(
                '/documentos/solicitudes/{documentRequest}',
                \App\Livewire\Institution\AcademicDocumentRequestDetail::class
            )->name('documents.requests.show');

            // ==========================================
            // PORTAL INSTITUCIONAL DEL DOCENTE
            // ==========================================
    
            Route::livewire(
                '/docente',
                TeacherDashboard::class
            )->name('teacher.dashboard');

            Route::livewire(
                '/docente/clases/{assignment}',
                TeacherClassroom::class
            )
                ->whereNumber('assignment')
                ->name('teacher.classroom');

            Route::livewire(
                '/docente/clases/{assignment}/calificaciones',
                TeacherGradebook::class
            )
                ->whereNumber('assignment')
                ->name('teacher.grades');

            // Portal institucional del alumno.
            Route::get(
                '/alumno',
                \App\Livewire\Students\StudentDashboard::class
            )->name('student.dashboard');

            // Portal institucional familiar.
            Route::get(
                '/familiar',
                \App\Livewire\Guardians\GuardianDashboard::class
            )->name('guardian.dashboard');

            Route::get(
                '/academic/cycles/{cycle}/grades/publications',
                \App\Livewire\Academic\Grades\PublishGrades::class
            )->name('academic.grades.publications');
            Route::get(
                '/academic/grades/corrections',
                \App\Livewire\Academic\Grades\AcademicGradeCorrections::class
            )->name('academic.grades.corrections');

            Route::get(
                '/alumno/boleta/{enrollment}',
                \App\Livewire\Students\StudentReportCard::class
            )->name('student.report-card');

            Route::get(
                '/alumno/kardex',
                \App\Livewire\Students\StudentTranscript::class
            )->name('student.transcript');

            Route::get(
                '/alumno/documentos/solicitudes',
                \App\Livewire\Students\StudentDocumentRequests::class
            )->name('student.document-requests');

            Route::get(
                '/academic/groups/basic',
                ManageBasicGroups::class
            )->name('academic.groups.basic');

        });
    });


// Compatibilidad temporal con enlaces del portal anterior.
Route::middleware([
    'auth',
    EnsureInstitutionAccess::class,
])->group(function () {

    Route::get('/teacher', function () {
        return redirect()->route('institution.teacher.dashboard');
    })->name('teacher.dashboard');

    Route::get('/teacher/classes/{assignment}', function (int $assignment) {
        return redirect()->route(
            'institution.teacher.classroom',
            ['assignment' => $assignment]
        );
    })
        ->whereNumber('assignment')
        ->name('teacher.classroom');

    Route::get('/teacher/classes/{assignment}/grades', function (int $assignment) {
        return redirect()->route(
            'institution.teacher.grades',
            ['assignment' => $assignment]
        );
    })
        ->whereNumber('assignment')
        ->name('teacher.grades');

});

Route::post('/logout', [
    LoginController::class,
    'destroy',
])->middleware('auth')->name('logout');

// Compatibilidad temporal del antiguo portal familiar.
Route::middleware([
    'auth',
    EnsureInstitutionAccess::class,
])->get('/guardian', function () {
    return redirect()->route('institution.home');
})->name('guardian.dashboard');