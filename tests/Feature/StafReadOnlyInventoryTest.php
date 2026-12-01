<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StafReadOnlyInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_staf_can_view_all_inventory_read_only_without_write_controls_or_private_whatsapp(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $stafA = User::factory()->create([
            'name' => 'Staf Alpha',
            'role' => 'staf',
            'unit_kerja_id' => $unitA->id,
        ]);

        $stafB = User::factory()->create([
            'name' => 'Staf Beta',
            'role' => 'staf',
            'unit_kerja_id' => $unitB->id,
            'nomor_whatsapp' => '081234560000',
        ]);

        Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-RO-01',
            'nama' => 'Laptop Alpha',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafB->id,
            'no_wa_pic' => '081299990000',
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-RO-02',
            'nama' => 'Proyektor Beta',
            'kondisi' => 'Rusak',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $response = $this->actingAs($stafA)->get(route('staf.inventaris.index'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Inventaris Kantor');
        $response->assertSee('Mode Hanya Baca (Read-Only)');
        $response->assertSee('Laptop Alpha');
        $response->assertSee('Proyektor Beta');
        $response->assertSee('Unit Alpha');
        $response->assertSee('Unit Beta');

        // Tidak ada aksi tulis maupun kebocoran kontak privat
        $response->assertDontSee(route('admin.barang.create'), false);
        $response->assertDontSee(route('admin.barang.store'), false);
        $response->assertDontSee('Tambah Barang');
        $response->assertDontSee('081234560000');
        $response->assertDontSee('081299990000');
    }

    public function test_staf_inventory_supports_search_filters_and_pagination(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kat1 = Kategori::create(['nama' => 'Elektronik']);
        $kat2 = Kategori::create(['nama' => 'Furnitur']);

        $staf = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);

        for ($i = 1; $i <= 14; $i++) {
            Barang::create([
                'kategori_id' => $kat1->id,
                'user_id' => $staf->id,
                'unit_kerja_id' => $unitA->id,
                'kode_inventaris' => sprintf('INV-PG-%03d', $i),
                'nama' => sprintf('Laptop Kantor %02d', $i),
                'kondisi' => 'Baik',
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'qr_token' => Str::random(32),
            ]);
        }

        Barang::create([
            'kategori_id' => $kat2->id,
            'user_id' => null,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-MEJA-01',
            'nama' => 'Meja Rapat Besar',
            'kondisi' => 'Butuh Pemeliharaan',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        // Pagination 12 per halaman
        $page1 = $this->actingAs($staf)->get(route('staf.inventaris.index'));
        $page1->assertStatus(200);
        $paginator = $page1->viewData('barangs');
        $this->assertCount(12, $paginator->items());
        $this->assertSame(15, $paginator->total());

        // Filter kombinasi
        $filtered = $this->actingAs($staf)->get(route('staf.inventaris.index', [
            'search' => 'Meja',
            'kategori_id' => $kat2->id,
            'unit_kerja' => 'Unit Beta',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'kondisi' => 'Butuh Pemeliharaan',
        ]));
        $filtered->assertStatus(200);
        $filtered->assertSee('Meja Rapat Besar');
        $filtered->assertDontSee('Laptop Kantor 01');
    }

    public function test_staf_cannot_perform_write_actions_and_unauthorized_roles_are_blocked(): void
    {
        $unit = UnitKerja::create(['nama' => 'Unit Alpha']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $staf = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unit->id]);
        $admin = User::factory()->create(['role' => 'admin']);

        $barang = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-LOCK-01',
            'nama' => 'Router Utama',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        // Guest dan Admin ditolak pada route Staf
        $this->get(route('staf.inventaris.index'))->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('staf.inventaris.index'))->assertStatus(403);

        // Staf tidak bisa mengirim method tulis ke /staf/inventaris maupun endpoint barang Admin
        $this->actingAs($staf)->post(route('staf.inventaris.index'), [])->assertStatus(405);
        $this->actingAs($staf)->post(route('admin.barang.store'), ['nama' => 'Ilegal'])->assertStatus(403);
        $this->actingAs($staf)->put(route('admin.barang.update', $barang), ['nama' => 'Ilegal'])->assertStatus(403);
        $this->actingAs($staf)->delete(route('admin.barang.destroy', $barang))->assertStatus(403);
    }

    public function test_staf_inventory_handles_empty_results_gracefully(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);

        $response = $this->actingAs($staf)->get(route('staf.inventaris.index', [
            'search' => 'BarangYangTidakAda',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Barang inventaris tidak ditemukan');
    }
}
