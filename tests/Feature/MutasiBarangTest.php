<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\MutasiBarang;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MutasiBarangTest extends TestCase
{
    use RefreshDatabase;

    private function seedContext(): array
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $unitC = UnitKerja::create(['nama' => 'Unit Gamma']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Mutasi']);
        $stafA = User::factory()->create([
            'role' => 'staf',
            'name' => 'Staf Alpha',
            'unit_kerja_id' => $unitA->id,
            'nomor_whatsapp' => '081211111111',
        ]);
        $stafB = User::factory()->create([
            'role' => 'staf',
            'name' => 'Staf Beta',
            'unit_kerja_id' => $unitB->id,
            'nomor_whatsapp' => '081222222222',
        ]);

        $barangIndividu = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA->id,
            'no_wa_pic' => '081211111111',
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-MUT-001',
            'nama' => 'Laptop Operasional',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'lokasi_penempatan' => 'Ruang Alpha Lt 1',
            'qr_token' => Str::random(32),
        ]);

        $barangBersama = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-MUT-002',
            'nama' => 'Proyektor Bersama',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'lokasi_penempatan' => 'Ruang Rapat A',
            'qr_token' => Str::random(32),
        ]);

        return compact('unitA', 'unitB', 'unitC', 'kategori', 'admin', 'stafA', 'stafB', 'barangIndividu', 'barangBersama');
    }

    public function test_guest_and_staf_cannot_access_admin_mutasi_barang_routes(): void
    {
        $ctx = $this->seedContext();

        $this->get(route('admin.mutasi-barang.index'))->assertRedirect(route('login'));
        $this->get(route('admin.mutasi-barang.create'))->assertRedirect(route('login'));
        $this->post(route('admin.mutasi-barang.store'), [])->assertRedirect(route('login'));

        $this->actingAs($ctx['stafA'])->get(route('admin.mutasi-barang.index'))->assertStatus(403);
        $this->actingAs($ctx['stafA'])->get(route('admin.mutasi-barang.create'))->assertStatus(403);
        $this->actingAs($ctx['stafA'])->post(route('admin.mutasi-barang.store'), [])->assertStatus(403);
    }

    public function test_admin_can_mutate_shared_asset_between_units_without_touching_lokasi_penempatan(): void
    {
        $ctx = $this->seedContext();

        $response = $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangBersama']->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'keterangan' => 'Dipindahkan ke Unit Beta untuk kebutuhan presentasi rapat.',
            ]);

        $response->assertRedirect(route('admin.mutasi-barang.index'));
        $response->assertSessionHas('success');

        $barang = $ctx['barangBersama']->fresh();
        $this->assertSame($ctx['unitB']->id, $barang->unit_kerja_id);
        $this->assertNull($barang->user_id);
        $this->assertSame('Ruang Rapat A', $barang->lokasi_penempatan);

        $mutasi = MutasiBarang::firstOrFail();
        $this->assertSame($barang->id, $mutasi->barang_id);
        $this->assertSame('INV-MUT-002', $mutasi->kode_inventaris);
        $this->assertSame('Proyektor Bersama', $mutasi->nama_barang);
        $this->assertSame($ctx['unitA']->id, $mutasi->unit_asal_id);
        $this->assertSame('Unit Alpha', $mutasi->unit_asal_nama);
        $this->assertSame($ctx['unitB']->id, $mutasi->unit_tujuan_id);
        $this->assertSame('Unit Beta', $mutasi->unit_tujuan_nama);
        $this->assertNull($mutasi->pic_asal_id);
        $this->assertNull($mutasi->pic_tujuan_id);
        $this->assertSame($ctx['admin']->id, $mutasi->user_id);
        $this->assertSame('Admin Mutasi', $mutasi->petugas_nama);
    }

    public function test_individual_asset_mutation_requires_valid_pic_from_target_unit(): void
    {
        $ctx = $this->seedContext();

        // Tanpa PIC tujuan -> ditolak
        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangIndividu']->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'keterangan' => 'Pemindahan laptop individu ke Unit Beta.',
            ])
            ->assertSessionHasErrors('pic_tujuan_id');

        // PIC berasal dari unit lain (stafA di Unit A, padahal tujuan Unit B) -> ditolak
        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangIndividu']->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'pic_tujuan_id' => $ctx['stafA']->id,
                'keterangan' => 'Pemindahan laptop individu ke Unit Beta.',
            ])
            ->assertSessionHasErrors('pic_tujuan_id');

        // PIC valid dari Unit B -> berhasil
        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangIndividu']->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'pic_tujuan_id' => $ctx['stafB']->id,
                'keterangan' => 'Penugasan ulang perangkat ke Staf Beta.',
            ])
            ->assertRedirect(route('admin.mutasi-barang.index'));

        $barang = $ctx['barangIndividu']->fresh();
        $this->assertSame($ctx['unitB']->id, $barang->unit_kerja_id);
        $this->assertSame($ctx['stafB']->id, $barang->user_id);
        $this->assertSame('081222222222', $barang->no_wa_pic);
        $this->assertSame('Ruang Alpha Lt 1', $barang->lokasi_penempatan);

        $mutasi = MutasiBarang::firstOrFail();
        $this->assertSame('Staf Alpha', $mutasi->pic_asal_nama);
        $this->assertSame('Staf Beta', $mutasi->pic_tujuan_nama);
    }

    public function test_mutation_validates_different_target_unit_and_required_keterangan(): void
    {
        $ctx = $this->seedContext();

        // Unit tujuan sama dengan unit asal -> ditolak
        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangBersama']->id,
                'unit_tujuan_id' => $ctx['unitA']->id,
                'keterangan' => 'Coba mutasi ke unit yang sama.',
            ])
            ->assertSessionHasErrors('unit_tujuan_id');

        // Keterangan kosong -> ditolak
        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $ctx['barangBersama']->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'keterangan' => '   ',
            ])
            ->assertSessionHasErrors('keterangan');

        $this->assertDatabaseCount('mutasi_barangs', 0);
    }

    public function test_barang_with_mutation_history_cannot_be_deleted_and_snapshot_survives_unit_deletion(): void
    {
        $ctx = $this->seedContext();

        // Pindahkan barangBersama dari Unit A ke Unit C (Unit C lalu kita biarkan, sementara Unit kosong baru akan dihapus)
        $unitSementara = UnitKerja::create(['nama' => 'Unit Sementara']);
        $barangSementara = Barang::create([
            'kategori_id' => $ctx['kategori']->id,
            'user_id' => null,
            'unit_kerja_id' => $unitSementara->id,
            'kode_inventaris' => 'INV-MUT-009',
            'nama' => 'Scanner Portabel',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $this->actingAs($ctx['admin'])
            ->post(route('admin.mutasi-barang.store'), [
                'barang_id' => $barangSementara->id,
                'unit_tujuan_id' => $ctx['unitB']->id,
                'keterangan' => 'Unit Sementara dibubarkan, aset dipindah ke Unit Beta.',
            ])
            ->assertRedirect(route('admin.mutasi-barang.index'));

        // Penghapusan barang yang sudah memiliki riwayat mutasi HARUS ditolak
        $this->actingAs($ctx['admin'])
            ->from(route('admin.katalog'))
            ->delete(route('admin.barang.destroy', $barangSementara))
            ->assertRedirect(route('admin.katalog'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('barangs', ['id' => $barangSementara->id]);
        $this->assertDatabaseCount('mutasi_barangs', 1);

        // Unit Sementara kini kosong (0 user, 0 barang) -> boleh dihapus, snapshot riwayat tetap terbaca
        $this->actingAs($ctx['admin'])
            ->delete(route('admin.unit-kerja.destroy', $unitSementara))
            ->assertRedirect(route('admin.unit-kerja.index'))
            ->assertSessionHas('success');

        $mutasi = MutasiBarang::firstOrFail();
        $this->assertNull($mutasi->unit_asal_id);
        $this->assertSame('Unit Sementara', $mutasi->unit_asal_nama);

        $this->actingAs($ctx['admin'])
            ->get(route('admin.mutasi-barang.index'))
            ->assertStatus(200)
            ->assertSee('Unit Sementara')
            ->assertSee('Unit Beta')
            ->assertSee('Scanner Portabel')
            ->assertSee('INV-MUT-009');
    }

    public function test_mutasi_index_supports_safe_search_filter_and_pagination(): void
    {
        $ctx = $this->seedContext();

        for ($i = 1; $i <= 12; $i++) {
            MutasiBarang::create([
                'barang_id' => $ctx['barangBersama']->id,
                'kode_inventaris' => sprintf('INV-PG-%03d', $i),
                'nama_barang' => "Barang Mutasi {$i}",
                'unit_asal_id' => $ctx['unitA']->id,
                'unit_asal_nama' => $ctx['unitA']->nama,
                'unit_tujuan_id' => $i % 2 === 0 ? $ctx['unitB']->id : $ctx['unitC']->id,
                'unit_tujuan_nama' => $i % 2 === 0 ? $ctx['unitB']->nama : $ctx['unitC']->nama,
                'tanggal_mutasi' => now()->subMinutes(20 - $i),
                'keterangan' => "Mutasi catatan ke-{$i}",
                'user_id' => $ctx['admin']->id,
                'petugas_nama' => $ctx['admin']->name,
            ]);
        }

        // Pagination 10 per halaman
        $page1 = $this->actingAs($ctx['admin'])->get(route('admin.mutasi-barang.index'));
        $page1->assertStatus(200)->assertSee('INV-PG-012')->assertDontSee('INV-PG-001');

        $page2 = $this->actingAs($ctx['admin'])->get(route('admin.mutasi-barang.index', ['page' => 2]));
        $page2->assertStatus(200)->assertSee('INV-PG-001');

        // Wildcard '%' di-escape
        $wildcard = $this->actingAs($ctx['admin'])->get(route('admin.mutasi-barang.index', ['q' => '%']));
        $wildcard->assertStatus(200)->assertDontSee('Barang Mutasi 12');

        // Filter unit kerja
        $filtered = $this->actingAs($ctx['admin'])->get(route('admin.mutasi-barang.index', ['unit_kerja_id' => $ctx['unitC']->id]));
        $filtered->assertStatus(200)->assertSee('INV-PG-011')->assertDontSee('INV-PG-012');
    }
}
