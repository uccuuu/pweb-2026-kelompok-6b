<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UnitKerjaTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createStaf(?UnitKerja $unitKerja = null): User
    {
        return User::factory()->create([
            'role' => 'staf',
            'unit_kerja_id' => $unitKerja?->id,
        ]);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public static function unitKerjaRoutesProvider(): array
    {
        return [
            'index' => ['get', 'admin.unit-kerja.index', false],
            'create' => ['get', 'admin.unit-kerja.create', false],
            'store' => ['post', 'admin.unit-kerja.store', false],
            'edit' => ['get', 'admin.unit-kerja.edit', true],
            'update' => ['put', 'admin.unit-kerja.update', true],
            'destroy' => ['delete', 'admin.unit-kerja.destroy', true],
        ];
    }

    #[DataProvider('unitKerjaRoutesProvider')]
    public function test_guest_is_redirected_to_login_for_all_unit_kerja_routes(string $method, string $routeName, bool $needsModel): void
    {
        $unit = UnitKerja::create(['nama' => 'Unit Uji Akses']);
        $url = $needsModel ? route($routeName, $unit) : route($routeName);

        $response = $this->{$method}($url);

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('unitKerjaRoutesProvider')]
    public function test_staf_is_forbidden_for_all_unit_kerja_routes(string $method, string $routeName, bool $needsModel): void
    {
        $unit = UnitKerja::create(['nama' => 'Unit Uji Staf']);
        $staf = $this->createStaf();
        $url = $needsModel ? route($routeName, $unit) : route($routeName);

        $response = $this->actingAs($staf)->{$method}($url);

        $response->assertStatus(403);
    }

    public function test_admin_can_render_index_create_and_edit_pages(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create([
            'nama' => 'Unit Administrasi',
            'keterangan' => 'Mengelola administrasi umum',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.unit-kerja.index'))
            ->assertStatus(200)
            ->assertSee('Unit Kerja')
            ->assertSee('Unit Administrasi')
            ->assertSee('Mengelola administrasi umum')
            ->assertSee(route('admin.unit-kerja.create'), false)
            ->assertSee(route('admin.unit-kerja.edit', $unit), false)
            ->assertSee(route('admin.unit-kerja.destroy', $unit), false)
            ->assertSee(route('admin.kategori.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.unit-kerja.create'))
            ->assertStatus(200)
            ->assertSee('Tambah Unit Kerja')
            ->assertSee(route('admin.unit-kerja.store'), false)
            ->assertSee(route('admin.kategori.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.unit-kerja.edit', $unit))
            ->assertStatus(200)
            ->assertSee('Edit Unit Kerja')
            ->assertSee('Unit Administrasi')
            ->assertSee(route('admin.unit-kerja.update', $unit), false)
            ->assertSee(route('admin.kategori.index'), false);
    }

    public function test_index_provides_ordered_units_with_counts_and_query_string(): void
    {
        $admin = $this->createAdmin();
        $unitZ = UnitKerja::create(['nama' => 'Unit Z']);
        $unitA = UnitKerja::create(['nama' => 'Unit A']);

        $staf1 = $this->createStaf($unitA);
        $this->createStaf($unitA);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf1->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-001',
            'nama' => 'Laptop',
            'kondisi' => 'Baik',
            'qr_token' => Str::random(32),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.unit-kerja.index'));

        $response->assertStatus(200);
        $response->assertViewHas('unitKerjas');
        $response->assertViewHas('q', '');

        $items = $response->viewData('unitKerjas')->items();
        $this->assertCount(2, $items);
        $this->assertSame('Unit A', $items[0]->nama);
        $this->assertSame('Unit Z', $items[1]->nama);
        $this->assertSame(2, $items[0]->users_count);
        $this->assertSame(1, $items[0]->barangs_count);
        $this->assertSame(0, $items[1]->users_count);
        $this->assertSame(0, $items[1]->barangs_count);
    }

    public function test_index_search_filters_by_name_and_treats_wildcards_as_literal(): void
    {
        $admin = $this->createAdmin();
        UnitKerja::create(['nama' => 'Unit 100% Resmi']);
        UnitKerja::create(['nama' => 'Unit_Khusus']);
        UnitKerja::create(['nama' => 'Unit Biasa']);

        $responsePercent = $this->actingAs($admin)->get(route('admin.unit-kerja.index', ['q' => '%']));
        $responsePercent->assertStatus(200);
        $responsePercent->assertViewHas('q', '%');
        $percentNames = collect($responsePercent->viewData('unitKerjas')->items())->pluck('nama')->all();
        $this->assertSame(['Unit 100% Resmi'], $percentNames);

        $responseUnderscore = $this->actingAs($admin)->get(route('admin.unit-kerja.index', ['q' => '_']));
        $underscoreNames = collect($responseUnderscore->viewData('unitKerjas')->items())->pluck('nama')->all();
        $this->assertSame(['Unit_Khusus'], $underscoreNames);

        $responseNormal = $this->actingAs($admin)->get(route('admin.unit-kerja.index', ['q' => 'Biasa']));
        $normalNames = collect($responseNormal->viewData('unitKerjas')->items())->pluck('nama')->all();
        $this->assertSame(['Unit Biasa'], $normalNames);
    }

    public function test_index_paginates_ten_per_page_preserves_query_and_handles_out_of_range_page(): void
    {
        $admin = $this->createAdmin();
        for ($i = 1; $i <= 12; $i++) {
            UnitKerja::create(['nama' => sprintf('Unit Kerja %02d', $i)]);
        }

        $response = $this->actingAs($admin)->get(route('admin.unit-kerja.index', ['q' => 'Unit Kerja']));
        $response->assertStatus(200);
        $paginator = $response->viewData('unitKerjas');

        $this->assertCount(10, $paginator->items());
        $this->assertSame(12, $paginator->total());
        $this->assertStringContainsString('q=Unit%20Kerja', $paginator->nextPageUrl() ?? '');

        $outOfRangeResponse = $this->actingAs($admin)->get(route('admin.unit-kerja.index', ['page' => 999]));
        $outOfRangeResponse->assertStatus(200);
        $this->assertCount(0, $outOfRangeResponse->viewData('unitKerjas')->items());
    }

    public function test_admin_can_store_unit_kerja_and_trims_whitespace(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.unit-kerja.store'), [
            'nama' => '  Unit Keuangan  ',
            'keterangan' => '  Mengelola anggaran  ',
        ]);

        $response->assertRedirect(route('admin.unit-kerja.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('unit_kerjas', [
            'nama' => 'Unit Keuangan',
            'keterangan' => 'Mengelola anggaran',
        ]);
    }

    public function test_store_validates_nama_and_keterangan(): void
    {
        $admin = $this->createAdmin();
        UnitKerja::create(['nama' => 'Unit IT']);

        // Nama kosong
        $this->actingAs($admin)
            ->post(route('admin.unit-kerja.store'), ['nama' => '   ', 'keterangan' => ''])
            ->assertSessionHasErrors('nama');

        // Nama duplikat (termasuk yang punya spasi pinggir)
        $this->actingAs($admin)
            ->post(route('admin.unit-kerja.store'), ['nama' => '  Unit IT  '])
            ->assertSessionHasErrors('nama');

        // Nama melebihi 255 karakter
        $this->actingAs($admin)
            ->post(route('admin.unit-kerja.store'), ['nama' => str_repeat('a', 256)])
            ->assertSessionHasErrors('nama');

        // Keterangan melebihi 1000 karakter
        $this->actingAs($admin)
            ->post(route('admin.unit-kerja.store'), [
                'nama' => 'Unit Baru',
                'keterangan' => str_repeat('b', 1001),
            ])
            ->assertSessionHasErrors('keterangan');
    }

    public function test_admin_can_update_unit_kerja_including_keeping_same_name(): void
    {
        $admin = $this->createAdmin();
        $unit = UnitKerja::create(['nama' => 'Unit Lama', 'keterangan' => 'Keterangan lama']);

        // Simpan dengan nama yang sama
        $sameNameResponse = $this->actingAs($admin)->put(route('admin.unit-kerja.update', $unit), [
            'nama' => 'Unit Lama',
            'keterangan' => '   ',
        ]);
        $sameNameResponse->assertRedirect(route('admin.unit-kerja.index'));
        $sameNameResponse->assertSessionHas('success');
        $this->assertDatabaseHas('unit_kerjas', [
            'id' => $unit->id,
            'nama' => 'Unit Lama',
            'keterangan' => null,
        ]);

        // Ubah ke nama baru
        $renameResponse = $this->actingAs($admin)->put(route('admin.unit-kerja.update', $unit), [
            'nama' => 'Unit Baru',
            'keterangan' => 'Keterangan baru',
        ]);
        $renameResponse->assertRedirect(route('admin.unit-kerja.index'));
        $renameResponse->assertSessionHas('success');
        $this->assertDatabaseHas('unit_kerjas', [
            'id' => $unit->id,
            'nama' => 'Unit Baru',
            'keterangan' => 'Keterangan baru',
        ]);
    }

    public function test_update_rejects_duplicate_name_belonging_to_another_unit(): void
    {
        $admin = $this->createAdmin();
        UnitKerja::create(['nama' => 'Unit Satu']);
        $unitDua = UnitKerja::create(['nama' => 'Unit Dua']);

        $response = $this->actingAs($admin)->put(route('admin.unit-kerja.update', $unitDua), [
            'nama' => 'Unit Satu',
        ]);

        $response->assertSessionHasErrors('nama');
        $this->assertDatabaseHas('unit_kerjas', [
            'id' => $unitDua->id,
            'nama' => 'Unit Dua',
        ]);
    }

    public function test_admin_can_destroy_empty_unit_kerja_without_affecting_others(): void
    {
        $admin = $this->createAdmin();
        $unitKosong = UnitKerja::create(['nama' => 'Unit Kosong']);
        $unitLain = UnitKerja::create(['nama' => 'Unit Lain']);

        $response = $this->actingAs($admin)->delete(route('admin.unit-kerja.destroy', $unitKosong));

        $response->assertRedirect(route('admin.unit-kerja.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('unit_kerjas', ['id' => $unitKosong->id]);
        $this->assertDatabaseHas('unit_kerjas', ['id' => $unitLain->id]);
    }

    public function test_destroy_is_blocked_when_unit_kerja_still_has_users_or_barangs(): void
    {
        $admin = $this->createAdmin();

        $unitWithUser = UnitKerja::create(['nama' => 'Unit Beruser']);
        $this->createStaf($unitWithUser);

        $userResponse = $this->actingAs($admin)
            ->from(route('admin.unit-kerja.index'))
            ->delete(route('admin.unit-kerja.destroy', $unitWithUser));

        $userResponse->assertRedirect(route('admin.unit-kerja.index'));
        $userResponse->assertSessionHas('error');
        $this->assertDatabaseHas('unit_kerjas', ['id' => $unitWithUser->id]);

        $unitWithBarang = UnitKerja::create(['nama' => 'Unit Berbarang']);
        $kategori = Kategori::create(['nama' => 'Furnitur']);
        Barang::create([
            'kategori_id' => $kategori->id,
            'unit_kerja_id' => $unitWithBarang->id,
            'kode_inventaris' => 'INV-002',
            'nama' => 'Meja',
            'kondisi' => 'Baik',
            'qr_token' => Str::random(32),
        ]);

        $barangResponse = $this->actingAs($admin)
            ->from(route('admin.unit-kerja.index'))
            ->delete(route('admin.unit-kerja.destroy', $unitWithBarang));

        $barangResponse->assertRedirect(route('admin.unit-kerja.index'));
        $barangResponse->assertSessionHas('error');
        $this->assertDatabaseHas('unit_kerjas', ['id' => $unitWithBarang->id]);
    }
}
