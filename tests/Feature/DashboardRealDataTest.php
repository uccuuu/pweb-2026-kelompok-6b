<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardRealDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_handles_empty_database_without_dummy_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('totalBarang', 0);
        $response->assertViewHas('totalLaporanKerusakan', 0);
        $response->assertViewHas('totalLaporanPenemuan', 0);
        $response->assertSee('Belum ada laporan kerusakan.');
        $response->assertSee('Belum ada data distribusi unit kerja.');
        $response->assertSee('Belum ada aset baru.');
        $response->assertSee('0 Barang Total');

        // Pastikan angka/teks dummy lama tidak muncul
        $response->assertDontSee('128 Barang Total');
        $response->assertDontSee('Nadia Putri');
        $response->assertDontSee('Handoko sumitro');
    }

    public function test_admin_dashboard_reflects_actual_database_counts_and_updates_when_data_changes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $staf = User::factory()->create([
            'name' => 'Siti Aminah',
            'role' => 'staf',
            'unit_kerja_id' => $unitA->id,
            'jabatan' => 'Analis',
        ]);

        $barang1 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-DASH-01',
            'nama' => 'Laptop Dashboard 1',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'lokasi_penempatan' => 'Ruang Alpha',
            'qr_token' => Str::random(32),
        ]);

        $barang2 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-DASH-02',
            'nama' => 'Proyektor Dashboard 2',
            'kondisi' => 'Butuh Pemeliharaan',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'lokasi_penempatan' => 'Ruang Beta',
            'qr_token' => Str::random(32),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $barang1->id,
            'nama_penemu' => 'Penemu Satu',
            'lokasi_penemuan' => 'Lobi',
            'waktu_lapor' => now(),
        ]);

        LaporanKerusakan::create([
            'barang_id' => $barang2->id,
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Lampu proyektor redup dan berkedip.',
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('totalBarang', 2);
        $response->assertViewHas('totalLaporanPenemuan', 1);
        $response->assertViewHas('totalLaporanKerusakan', 1);
        $response->assertViewHas('jumlahLaporanBaru', 1);
        $response->assertSee('2 Barang Total');
        $response->assertSee('Unit Alpha');
        $response->assertSee('Unit Beta');
        $response->assertSee('Laptop Dashboard 1');
        $response->assertSee('Proyektor Dashboard 2');
        $response->assertSee('Lampu proyektor redup dan berkedip.');
        $response->assertSee('Laporan Penemuan (1)');

        // Tambah 1 barang individu lagi dan pastikan dashboard ikut berubah
        Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-DASH-03',
            'nama' => 'Monitor Tambahan',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $updated = $this->actingAs($admin)->get(route('admin.dashboard'));
        $updated->assertStatus(200);
        $updated->assertViewHas('totalBarang', 3);
        $updated->assertSee('3 Barang Total');
        $updated->assertSee('Monitor Tambahan');
    }

    public function test_staf_dashboard_only_shows_own_individual_and_unit_shared_data(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $stafA1 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafA2 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafB = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitB->id]);

        $barangA1 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA1->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-SA1',
            'nama' => 'Laptop A1',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $barangA2 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA2->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-SA2',
            'nama' => 'Laptop A2 Rahasia',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $barangBersamaA = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-SBA',
            'nama' => 'Printer Unit A',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $barangBersamaB = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-SBB',
            'nama' => 'Scanner Unit B Rahasia',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $barangA1->id,
            'nama_penemu' => 'Penemu A1',
            'lokasi_penemuan' => 'Koridor A',
            'waktu_lapor' => now(),
        ]);
        LaporanPenemuan::create([
            'barang_id' => $barangBersamaA->id,
            'nama_penemu' => 'Penemu Bersama A',
            'lokasi_penemuan' => 'Lobby A',
            'waktu_lapor' => now(),
        ]);
        LaporanPenemuan::create([
            'barang_id' => $barangA2->id,
            'nama_penemu' => 'Penemu A2',
            'lokasi_penemuan' => 'Parkiran',
            'waktu_lapor' => now(),
        ]);
        LaporanPenemuan::create([
            'barang_id' => $barangBersamaB->id,
            'nama_penemu' => 'Penemu B',
            'lokasi_penemuan' => 'Gedung B',
            'waktu_lapor' => now(),
        ]);

        $response = $this->actingAs($stafA1)->get(route('staf.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('jumlahBarangIndividu', 1);
        $response->assertViewHas('jumlahBarangBersama', 1);
        $response->assertViewHas('jumlahLaporanPenemuan', 2);
        $response->assertSee('Laptop A1');
        $response->assertSee('Printer Unit A');
        $response->assertDontSee('Laptop A2 Rahasia');
        $response->assertDontSee('Scanner Unit B Rahasia');
    }

    public function test_dashboard_routes_enforce_authentication_and_role_middleware(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staf = User::factory()->create(['role' => 'staf']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('staf.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($staf)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($admin)->get(route('staf.dashboard'))->assertStatus(403);
    }
}
