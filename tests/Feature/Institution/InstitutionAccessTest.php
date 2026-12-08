<?php

namespace Tests\Feature\Institution;

use Tests\TestCase;

class InstitutionAccessTest extends TestCase
{
    public function test_institutional_login_is_public(): void
    {
        $this->get(
            route('institution.login')
        )->assertOk();
    }

    public function test_institutional_dashboard_requires_login(): void
    {
        $this->get(
            route('institution.dashboard')
        )->assertRedirect(
                route('institution.login')
            );
    }

    public function test_student_portal_requires_login(): void
    {
        $this->get(
            route('institution.student.dashboard')
        )->assertRedirect(
                route('institution.login')
            );
    }

    public function test_guardian_portal_requires_login(): void
    {
        $this->get(
            route('institution.guardian.dashboard')
        )->assertRedirect(
                route('institution.login')
            );
    }

    public function test_teacher_portal_requires_login(): void
    {
        $this->get(
            route('institution.teacher.dashboard')
        )->assertRedirect(
                route('institution.login')
            );
    }
}