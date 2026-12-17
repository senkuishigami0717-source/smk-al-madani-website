<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_admin_sees_link_to_public_website(): void
    {
        $admin = User::query()->create([
            'nama' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Lihat Website')
            ->assertSee(route('home'), false);
    }

    public function test_logged_in_user_can_view_homepage_without_logging_out(): void
    {
        $guru = User::query()->create([
            'nama' => 'Guru Test',
            'email' => 'guru@example.test',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'aktif',
        ]);

        $this->actingAs($guru)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('SAMBUTAN KEPALA SEKOLAH')
            ->assertSee('Dashboard')
            ->assertSee(route('dashboard'), false)
            ->assertDontSee('>Login<', false);
    }

    public function test_guest_homepage_shows_login_button_instead_of_dashboard(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login')
            ->assertDontSee('class="btn-dashboard"', false);
    }
}
