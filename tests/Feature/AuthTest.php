<?php

namespace Tests\Feature;

use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Registrasi Akun Staf');
    }

    public function test_new_users_can_register_as_staf(): void
    {
        $unitKerja = UnitKerja::create([
            'nama' => 'Laboratorium Komputer',
            'keterangan' => 'Unit lab komputer',
        ]);

        $response = $this->post('/register', [
            'name'                  => 'Budi Staf',
            'email'                 => 'budi@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'unit_kerja_id'         => $unitKerja->id,
            'jabatan'               => 'Laboran',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Budi Staf', $user->name);
        $this->assertEquals('staf', $user->role);
        $this->assertEquals($unitKerja->id, $user->unit_kerja_id);
        $this->assertEquals('Laboran', $user->jabatan);

        // Pastikan password di-hash dan bukan plaintext
        $this->assertNotEquals('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_cannot_set_admin_role_even_if_injected(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Hacker User',
            'email'                 => 'hacker@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'admin', // Percobaan menyuntikkan role admin
        ]);

        $response->assertRedirect('/login');

        $user = User::where('email', 'hacker@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('staf', $user->role, 'Role harus tetap staf meskipun request menyertakan role admin');
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post('/register', [
            'name'                  => '',
            'email'                 => 'bukan-email',
            'password'              => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_registration_validates_unique_email(): void
    {
        User::create([
            'name'     => 'Existing User',
            'email'    => 'duplicate@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->post('/register', [
            'name'                  => 'New User',
            'email'                 => 'duplicate@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Inventra');
    }

    public function test_users_can_authenticate_using_login_screen(): void
    {
        $user = User::create([
            'name'     => 'Admin Demo',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $response = $this->post('/login', [
            'email'    => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');
    }

    public function test_staf_login_does_not_redirect_to_admin_dashboard(): void
    {
        $user = User::create([
            'name'     => 'Staf User',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->post('/login', [
            'email'    => 'staf@example.com',
            'password' => 'password123',
        ]);

        // Staf berhasil diautentikasi: sesi tetap aktif, diarahkan ke '/' bukan dashboard admin
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/');
        $response->assertSessionHas('success');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        User::create([
            'name'     => 'Staf Demo',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'staf@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email']);
    }

    public function test_users_can_logout(): void
    {
        $user = User::create([
            'name'     => 'Staf Demo',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
    }

    public function test_authenticated_user_cannot_access_guest_routes(): void
    {
        $user = User::create([
            'name'     => 'Staf Demo',
            'email'    => 'staf@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'staf',
        ]);

        $responseLogin = $this->actingAs($user)->get('/login');
        $responseLogin->assertRedirect();

        $responseRegister = $this->actingAs($user)->get('/register');
        $responseRegister->assertRedirect();
    }
}
