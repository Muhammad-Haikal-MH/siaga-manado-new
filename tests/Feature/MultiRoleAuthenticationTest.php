<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiRoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_breeze_login_and_registration_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Log in');
        $this->get('/register')->assertOk()->assertSee('Register');
    }

    public function test_public_registration_always_creates_a_masyarakat_account(): void
    {
        $response = $this->post('/register', [
            'name' => 'Warga Baru',
            'email' => 'warga@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => User::ROLE_ADMIN_BPBD,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'warga@example.test',
            'role' => User::ROLE_MASYARAKAT,
        ]);
    }

    public function test_login_and_dashboard_route_dispatch_by_role(): void
    {
        $dashboards = [
            User::ROLE_MASYARAKAT => 'home',
            User::ROLE_ADMIN_SIAGAMANADO => 'admin.dashboard',
            User::ROLE_ADMIN_BPBD => 'bpbd.dashboard',
            User::ROLE_PETUGAS_BPBD => 'petugas.dashboard',
        ];

        foreach ($dashboards as $role => $dashboard) {
            $user = User::factory()->create([
                'email' => "{$role}@example.test",
                'role' => $role,
            ]);

            $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route($dashboard, absolute: false));

            $this->get('/dashboard')->assertRedirect(route($dashboard));
            $this->post('/logout');
        }
    }

    public function test_role_groups_deny_guests_and_users_with_the_wrong_role(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/bpbd')->assertRedirect(route('login'));
        $this->get('/petugas')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => User::ROLE_MASYARAKAT]))
            ->get('/admin')
            ->assertForbidden();

        $this->get('/petugas')->assertForbidden();
    }

    public function test_public_information_pages_remain_available_to_guests(): void
    {
        $this->get('/')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/mitigasi')->assertOk();
    }
}
