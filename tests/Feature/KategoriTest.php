<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createStaf(): User
    {
        return User::factory()->create(['role' => 'staf']);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public static function kategoriRoutesProvider(): array
    {
        return [
            'index' => ['get', 'admin.kategori.index', false],
            'create' => ['get', 'admin.kategori.create', false],
            'store' => ['post', 'admin.kategori.store', false],
            'edit' => ['get', 'admin.kategori.edit', true],
            'update' => ['put', 'admin.kategori.update', true],
            'destroy' => ['delete', 'admin.kategori.destroy', true],
        ];
    }

    #[DataProvider('kategoriRoutesProvider')]
    public function test_guest_is_redirected_to_login_for_all_kategori_routes(string $method, string $routeName, bool $needsModel): void
    {
        $kategori = Kategori::create(['nama' => 'Kategori Uji Akses']);
        $url = $needsModel ? route($routeName, $kategori) : route($routeName);

        $response = $this->{$method}($url);

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('kategoriRoutesProvider')]
    public function test_staf_is_forbidden_for_all_kategori_routes(string $method, string $routeName, bool $needsModel): void
    {
        $kategori = Kategori::create(['nama' => 'Kategori Uji Staf']);
        $staf = $this->createStaf();
        $url = $needsModel ? route($routeName, $kategori) : route($routeName);

        $response = $this->actingAs($staf)->{$method}($url);

        $response->assertStatus(403);
    }

    public function test_admin_can_render_index_create_and_edit_pages(): void
    {
        $admin = $this->createAdmin();
        $kategori = Kategori::create([
            'nama' => 'Elektronik',
            'deskripsi' => 'Perangkat elektronik kantor',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.kategori.index'))
            ->assertStatus(200)
            ->assertSee('Kategori Barang')
            ->assertSee('Elektronik')
            ->assertSee('Perangkat elektronik kantor')
            ->assertDontSee('KAT-ELK')
            ->assertSee(route('admin.kategori.create'), false)
            ->assertSee(route('admin.kategori.edit', $kategori), false)
            ->assertSee(route('admin.kategori.destroy', $kategori), false)
            ->assertSee(route('admin.unit-kerja.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.kategori.create'))
            ->assertStatus(200)
            ->assertSee('Tambah Kategori Barang')
            ->assertSee(route('admin.kategori.store'), false)
            ->assertSee(route('admin.unit-kerja.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.kategori.edit', $kategori))
            ->assertStatus(200)
            ->assertSee('Edit Kategori Barang')
            ->assertSee('Elektronik')
            ->assertSee(route('admin.kategori.update', $kategori), false)
            ->assertSee(route('admin.unit-kerja.index'), false);
    }

    public function test_index_provides_ordered_kategoris_with_barangs_count_and_query_string(): void
    {
        $admin = $this->createAdmin();
        Kategori::create(['nama' => 'Kategori Z']);
        $kategoriA = Kategori::create(['nama' => 'Kategori A']);

        Barang::create([
            'kategori_id' => $kategoriA->id,
            'kode_inventaris' => 'INV-KAT-001',
            'nama' => 'Laptop',
            'kondisi' => 'Baik',
            'qr_token' => Str::random(32),
        ]);
        Barang::create([
            'kategori_id' => $kategoriA->id,
            'kode_inventaris' => 'INV-KAT-002',
            'nama' => 'Monitor',
            'kondisi' => 'Baik',
            'qr_token' => Str::random(32),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kategori.index'));

        $response->assertStatus(200);
        $response->assertViewHas('kategoris');
        $response->assertViewHas('q', '');

        $items = $response->viewData('kategoris')->items();
        $this->assertCount(2, $items);
        $this->assertSame('Kategori A', $items[0]->nama);
        $this->assertSame('Kategori Z', $items[1]->nama);
        $this->assertSame(2, $items[0]->barangs_count);
        $this->assertSame(0, $items[1]->barangs_count);
    }

    public function test_index_search_filters_by_name_and_treats_wildcards_as_literal(): void
    {
        $admin = $this->createAdmin();
        Kategori::create(['nama' => 'Kategori 100% Baru']);
        Kategori::create(['nama' => 'Kategori_Khusus']);
        Kategori::create(['nama' => 'Kategori Biasa']);

        $responsePercent = $this->actingAs($admin)->get(route('admin.kategori.index', ['q' => '%']));
        $responsePercent->assertStatus(200);
        $responsePercent->assertViewHas('q', '%');
        $percentNames = collect($responsePercent->viewData('kategoris')->items())->pluck('nama')->all();
        $this->assertSame(['Kategori 100% Baru'], $percentNames);

        $responseUnderscore = $this->actingAs($admin)->get(route('admin.kategori.index', ['q' => '_']));
        $underscoreNames = collect($responseUnderscore->viewData('kategoris')->items())->pluck('nama')->all();
        $this->assertSame(['Kategori_Khusus'], $underscoreNames);

        $responseNormal = $this->actingAs($admin)->get(route('admin.kategori.index', ['q' => 'Biasa']));
        $normalNames = collect($responseNormal->viewData('kategoris')->items())->pluck('nama')->all();
        $this->assertSame(['Kategori Biasa'], $normalNames);
    }

    public function test_index_paginates_ten_per_page_preserves_query_and_handles_out_of_range_page(): void
    {
        $admin = $this->createAdmin();
        for ($i = 1; $i <= 12; $i++) {
            Kategori::create(['nama' => sprintf('Kategori %02d', $i)]);
        }

        $response = $this->actingAs($admin)->get(route('admin.kategori.index', ['q' => 'Kategori']));
        $response->assertStatus(200);
        $paginator = $response->viewData('kategoris');

        $this->assertCount(10, $paginator->items());
        $this->assertSame(12, $paginator->total());
        $this->assertStringContainsString('q=Kategori', $paginator->nextPageUrl() ?? '');

        $outOfRangeResponse = $this->actingAs($admin)->get(route('admin.kategori.index', ['page' => 999]));
        $outOfRangeResponse->assertStatus(200);
        $this->assertCount(0, $outOfRangeResponse->viewData('kategoris')->items());
    }

    public function test_admin_can_store_kategori_trims_whitespace_and_stores_empty_deskripsi_as_null(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.kategori.store'), [
            'nama' => '  Peralatan Kantor  ',
            'deskripsi' => '   ',
        ]);

        $response->assertRedirect(route('admin.kategori.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kategoris', [
            'nama' => 'Peralatan Kantor',
            'deskripsi' => null,
        ]);
    }

    public function test_store_validates_nama_and_deskripsi(): void
    {
        $admin = $this->createAdmin();
        Kategori::create(['nama' => 'Elektronik']);

        // Nama kosong
        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), ['nama' => '   ', 'deskripsi' => ''])
            ->assertSessionHasErrors('nama');

        // Nama duplikat (termasuk dengan spasi pinggir)
        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), ['nama' => '  Elektronik  '])
            ->assertSessionHasErrors('nama');

        // Nama melebihi 255 karakter
        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), ['nama' => str_repeat('a', 256)])
            ->assertSessionHasErrors('nama');

        // Deskripsi melebihi 1000 karakter
        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), [
                'nama' => 'Kategori Baru',
                'deskripsi' => str_repeat('b', 1001),
            ])
            ->assertSessionHasErrors('deskripsi');
    }

    public function test_admin_can_update_kategori_including_keeping_same_name(): void
    {
        $admin = $this->createAdmin();
        $kategori = Kategori::create(['nama' => 'Kategori Lama', 'deskripsi' => 'Deskripsi lama']);

        // Simpan dengan nama yang sama
        $sameNameResponse = $this->actingAs($admin)->put(route('admin.kategori.update', $kategori), [
            'nama' => 'Kategori Lama',
            'deskripsi' => '   ',
        ]);
        $sameNameResponse->assertRedirect(route('admin.kategori.index'));
        $sameNameResponse->assertSessionHas('success');
        $this->assertDatabaseHas('kategoris', [
            'id' => $kategori->id,
            'nama' => 'Kategori Lama',
            'deskripsi' => null,
        ]);

        // Ubah ke nama baru
        $renameResponse = $this->actingAs($admin)->put(route('admin.kategori.update', $kategori), [
            'nama' => 'Kategori Baru',
            'deskripsi' => 'Deskripsi baru',
        ]);
        $renameResponse->assertRedirect(route('admin.kategori.index'));
        $renameResponse->assertSessionHas('success');
        $this->assertDatabaseHas('kategoris', [
            'id' => $kategori->id,
            'nama' => 'Kategori Baru',
            'deskripsi' => 'Deskripsi baru',
        ]);
    }

    public function test_update_rejects_duplicate_name_belonging_to_another_kategori(): void
    {
        $admin = $this->createAdmin();
        Kategori::create(['nama' => 'Kategori Satu']);
        $kategoriDua = Kategori::create(['nama' => 'Kategori Dua']);

        $response = $this->actingAs($admin)->put(route('admin.kategori.update', $kategoriDua), [
            'nama' => 'Kategori Satu',
        ]);

        $response->assertSessionHasErrors('nama');
        $this->assertDatabaseHas('kategoris', [
            'id' => $kategoriDua->id,
            'nama' => 'Kategori Dua',
        ]);
    }

    public function test_admin_can_destroy_empty_kategori_without_affecting_others(): void
    {
        $admin = $this->createAdmin();
        $kategoriKosong = Kategori::create(['nama' => 'Kategori Kosong']);
        $kategoriLain = Kategori::create(['nama' => 'Kategori Lain']);

        $response = $this->actingAs($admin)->delete(route('admin.kategori.destroy', $kategoriKosong));

        $response->assertRedirect(route('admin.kategori.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('kategoris', ['id' => $kategoriKosong->id]);
        $this->assertDatabaseHas('kategoris', ['id' => $kategoriLain->id]);
    }

    public function test_destroy_is_blocked_when_kategori_still_has_barangs(): void
    {
        $admin = $this->createAdmin();
        $kategoriWithBarang = Kategori::create(['nama' => 'Kategori Berbarang']);
        Barang::create([
            'kategori_id' => $kategoriWithBarang->id,
            'kode_inventaris' => 'INV-KAT-003',
            'nama' => 'Proyektor',
            'kondisi' => 'Baik',
            'qr_token' => Str::random(32),
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.kategori.index'))
            ->delete(route('admin.kategori.destroy', $kategoriWithBarang));

        $response->assertRedirect(route('admin.kategori.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('kategoris', ['id' => $kategoriWithBarang->id]);
    }
}
