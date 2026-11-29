<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_katalog(): void
    {
        $response = $this->get('/admin/katalog');

        $response->assertRedirect('/login');
    }

    public function test_staf_is_forbidden_when_accessing_admin_dashboard(): void
    {
        $staf = User::create([
            'name'     => 'Staf User',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->actingAs($staf)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_staf_is_forbidden_when_accessing_admin_katalog(): void
    {
        $staf = User::create([
            'name'     => 'Staf User',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->actingAs($staf)->get('/admin/katalog');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Inventaris');
    }

    public function test_admin_can_access_admin_katalog(): void
    {
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/katalog');

        $response->assertStatus(200);
        $response->assertSee('Katalog Inventaris');
    }
}
