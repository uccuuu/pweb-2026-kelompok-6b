<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminStafManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createStaf(?UnitKerja $unit = null, array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'staf',
            'unit_kerja_id' => $unit?->id,
        ], $overrides));
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public static function stafRoutesProvider(): array
    {
        return [
            'index' => ['get', 'admin.staf.index', false],
            'create' => ['get', 'admin.staf.create', false],
            'store' => ['post', 'admin.staf.store', false],
            'edit' => ['get', 'admin.staf.edit', true],
            'update' => ['put', 'admin.staf.update', true],
            'destroy' => ['delete', 'admin.staf.destroy', true],
        ];
    }

    #[DataProvider('stafRoutesProvider')]
    public function test_guest_is_redirected_to_login_for_all_admin_staf_routes(string $method, string $routeName, bool $needsModel): void
    {
        $staf = $this->createStaf();
        $url = $needsModel ? route($routeName, $staf) : route($routeName);

        $this->{$method}($url)->assertRedirect(route('login'));
    }

    #[DataProvider('stafRoutesProvider')]
    public function test_staf_is_forbidden_for_all_admin_staf_routes(string $method, string $routeName, bool $needsModel): void
    {
        $actor = $this->createStaf();
        $target = $this->createStaf();
        $url = $needsModel ? route($routeName, $target) : route($routeName);

        $this->actingAs($actor)->{$method}($url)->assertStatus(403);
    }

    public function test_admin_can_list_search_filter_and_paginate_staf_without_showing_admins(): void
    {
        $admin = $this->createAdmin();
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);

        $this->createStaf($unitA, ['name' => 'Andi Alpha', 'jabatan' => 'Analis']);
        $this->createStaf($unitB, ['name' => 'Budi Beta', 'jabatan' => 'Teknisi']);

        $response = $this->actingAs($admin)->get(route('admin.staf.index'));
        $response->assertStatus(200);
        $response->assertSee('Andi Alpha');
        $response->assertSee('Budi Beta');
        $response->assertDontSee($admin->email);
        $response->assertSee(route('admin.staf.create'), false);

        // Filter unit kerja
        $filteredUnit = $this->actingAs($admin)->get(route('admin.staf.index', [
            'unit_kerja_id' => $unitA->id,
        ]));
        $filteredUnit->assertStatus(200);
        $filteredUnit->assertSee('Andi Alpha');
        $filteredUnit->assertDontSee('Budi Beta');

        // Pencarian nama/jabatan
        $searched = $this->actingAs($admin)->get(route('admin.staf.index', [
            'q' => 'Teknisi',
        ]));
        $searched->assertStatus(200);
        $searched->assertSee('Budi Beta');
        $searched->assertDontSee('Andi Alpha');
    }

    public function test_admin_can_create_staf_and_role_is_locked_to_staf_even_if_admin_injected(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create(['nama' => 'Unit Keuangan']);

        $this->actingAs($admin)->get(route('admin.staf.create'))->assertStatus(200);

        $response = $this->actingAs($admin)->post(route('admin.staf.store'), [
            'name' => '  Citra Lestari  ',
            'email' => '  CITRA@inventra.test  ',
            'unit_kerja_id' => $unit->id,
            'jabatan' => '  Bendahara  ',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.staf.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Citra Lestari',
            'email' => 'citra@inventra.test',
            'role' => 'staf',
            'unit_kerja_id' => $unit->id,
            'jabatan' => 'Bendahara',
        ]);
    }

    public function test_store_validates_required_and_unique_fields(): void
    {
        $admin = $this->createAdmin();
        $this->createStaf(null, ['email' => 'terdaftar@inventra.test']);

        $this->actingAs($admin)->post(route('admin.staf.store'), [
            'name' => '   ',
            'email' => 'terdaftar@inventra.test',
            'unit_kerja_id' => 99999,
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['name', 'email', 'unit_kerja_id', 'password']);
    }

    public function test_admin_can_update_staf_without_changing_password_or_role(): void
    {
        $admin = $this->createAdmin();
        $unitA = UnitKerja::create(['nama' => 'Unit A']);
        $unitB = UnitKerja::create(['nama' => 'Unit B']);

        $staf = $this->createStaf($unitA, [
            'name' => 'Dewi Lama',
            'email' => 'dewi@inventra.test',
            'jabatan' => 'Staf Lama',
            'password' => Hash::make('rahasia-lama'),
        ]);
        $originalPasswordHash = $staf->password;

        $editPage = $this->actingAs($admin)->get(route('admin.staf.edit', $staf));
        $editPage->assertStatus(200);
        $editPage->assertDontSee('name="password"', false);

        $response = $this->actingAs($admin)->put(route('admin.staf.update', $staf), [
            'name' => 'Dewi Baru',
            'email' => 'dewi.baru@inventra.test',
            'unit_kerja_id' => $unitB->id,
            'jabatan' => 'Koordinator Unit B',
            'role' => 'admin',
            'password' => 'coba-ganti-password',
        ]);

        $response->assertRedirect(route('admin.staf.index'));
        $response->assertSessionHas('success');

        $staf->refresh();
        $this->assertSame('Dewi Baru', $staf->name);
        $this->assertSame('dewi.baru@inventra.test', $staf->email);
        $this->assertSame($unitB->id, $staf->unit_kerja_id);
        $this->assertSame('Koordinator Unit B', $staf->jabatan);
        $this->assertSame('staf', $staf->role);
        $this->assertSame($originalPasswordHash, $staf->password);
    }

    public function test_admin_cannot_edit_update_or_delete_another_admin_through_staf_management(): void
    {
        $admin = $this->createAdmin();
        $otherAdmin = $this->createAdmin();

        $this->actingAs($admin)->get(route('admin.staf.edit', $otherAdmin))->assertStatus(403);
        $this->actingAs($admin)->put(route('admin.staf.update', $otherAdmin), [
            'name' => 'Diubah',
            'email' => $otherAdmin->email,
        ])->assertStatus(403);
        $this->actingAs($admin)->delete(route('admin.staf.destroy', $otherAdmin))->assertStatus(403);

        $this->assertDatabaseHas('users', [
            'id' => $otherAdmin->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_delete_staf_without_barangs_but_blocked_when_staf_is_pic(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create(['nama' => 'Unit Operasional']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $stafKosong = $this->createStaf($unit, ['name' => 'Staf Bebas']);
        $stafPic = $this->createStaf($unit, ['name' => 'Staf PIC']);

        Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafPic->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-STAF-001',
            'nama' => 'Laptop PIC',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        // Staf tanpa barang dapat dihapus
        $this->actingAs($admin)
            ->delete(route('admin.staf.destroy', $stafKosong))
            ->assertRedirect(route('admin.staf.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $stafKosong->id]);

        // Staf yang masih menjadi PIC barang tidak dapat dihapus
        $this->actingAs($admin)
            ->from(route('admin.staf.index'))
            ->delete(route('admin.staf.destroy', $stafPic))
            ->assertRedirect(route('admin.staf.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $stafPic->id]);
    }
}
