<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_health_endpoint_returns_a_successful_response(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_login_page_renders_without_a_database_connection(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Sistem');
    }
}
