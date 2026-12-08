<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_institutional_login_page_is_accessible(): void
    {
        $response = $this->get(
            route('institution.login')
        );

        $response->assertOk();
    }
}