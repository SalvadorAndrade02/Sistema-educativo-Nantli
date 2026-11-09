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
});

//Rutas docente
Route::middleware(['auth'])
    ->group(function () {
        Route::livewire(
            '/teacher',
            TeacherDashboard::class
        )->name('teacher.dashboard');
    });

Route::livewire(
    '/teacher/classes/{assignment}',
    TeacherClassroom::class
)
    ->whereNumber('assignment')
    ->name('teacher.classroom');

Route::livewire(
    '/teacher/classes/{assignment}/grades',
    TeacherGradebook::class
)
    ->whereNumber('assignment')
    ->name('teacher.grades');

Route::post('/logout', [
    LoginController::class,
    'destroy',
])->middleware('auth')->name('logout');

Route::livewire(
    '/guardian',
    GuardianDashboard::class
)->name('guardian.dashboard');