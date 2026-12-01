<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use App\Models\User;
use App\Notifications\LaporanPenemuanNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PhaseFourDiscoveryHistoryAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_filter_all_discovery_reports_while_staf_and_guest_are_blocked(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $admin = User::factory()->create(['role' => 'admin']);
        $stafA = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafB = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitB->id]);

        $barangA = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-A-001',
            'nama' => 'Laptop Alpha',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $barangB = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafB->id,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-B-001',
            'nama' => 'Proyektor Beta',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $barangA->id,
            'nama_penemu' => 'Penemu Satu',
            'lokasi_penemuan' => 'Lobi Gedung A',
            'keterangan' => 'Ditemukan pagi hari',
            'waktu_lapor' => now()->subMinute(),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $barangB->id,
            'nama_penemu' => 'Penemu Dua',
            'lokasi_penemuan' => 'Ruang Rapat B',
            'keterangan' => 'Tertinggal di meja',
            'waktu_lapor' => now(),
        ]);

        // Guest & Staf ditolak
        $this->get(route('admin.laporan-penemuan'))->assertRedirect(route('login'));
        $this->actingAs($stafA)->get(route('admin.laporan-penemuan'))->assertStatus(403);

        // Admin melihat semua laporan + link navigasi
        $allResponse = $this->actingAs($admin)->get(route('admin.laporan-penemuan'));
        $allResponse->assertStatus(200);
        $allResponse->assertSee('Laptop Alpha');
        $allResponse->assertSee('Proyektor Beta');
        $allResponse->assertSee('Penemu Satu');
        $allResponse->assertSee('Penemu Dua');
        $allResponse->assertSee(route('admin.laporan-penemuan'), false);
        $allResponse->assertSee(route('admin.laporan-kerusakan'), false);

        // Filter berdasarkan unit kerja
        $filteredUnit = $this->actingAs($admin)->get(route('admin.laporan-penemuan', [
            'unit_kerja_id' => $unitA->id,
        ]));
        $filteredUnit->assertStatus(200);
        $filteredUnit->assertSee('Laptop Alpha');
        $filteredUnit->assertDontSee('Proyektor Beta');

        // Filter pencarian q
        $searched = $this->actingAs($admin)->get(route('admin.laporan-penemuan', [
            'q' => 'Penemu Dua',
        ]));
        $searched->assertStatus(200);
        $searched->assertSee('Proyektor Beta');
        $searched->assertDontSee('Laptop Alpha');
    }

    public function test_staf_only_sees_discovery_reports_for_own_individual_and_unit_shared_assets(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $admin = User::factory()->create(['role' => 'admin']);
        $stafA1 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafA2 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafB = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitB->id]);

        $individuMilikA1 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA1->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-IND-A1',
            'nama' => 'Tablet Milik A1',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $individuMilikA2 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA2->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-IND-A2',
            'nama' => 'Kamera Milik A2',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $bersamaUnitA = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-SHR-A',
            'nama' => 'Printer Bersama A',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $bersamaUnitB = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-SHR-B',
            'nama' => 'Scanner Bersama B',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $individuMilikA1->id,
            'nama_penemu' => 'Pelapor A1',
            'lokasi_penemuan' => 'Kantin',
            'waktu_lapor' => now(),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $individuMilikA2->id,
            'nama_penemu' => 'Pelapor A2',
            'lokasi_penemuan' => 'Parkiran',
            'waktu_lapor' => now(),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $bersamaUnitA->id,
            'nama_penemu' => 'Pelapor Bersama A',
            'lokasi_penemuan' => 'Koridor A',
            'waktu_lapor' => now(),
        ]);

        LaporanPenemuan::create([
            'barang_id' => $bersamaUnitB->id,
            'nama_penemu' => 'Pelapor Bersama B',
            'lokasi_penemuan' => 'Koridor B',
            'waktu_lapor' => now(),
        ]);

        // Guest dan Admin tidak boleh mengakses halaman Staf
        $this->get(route('staf.laporan-penemuan'))->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('staf.laporan-penemuan'))->assertStatus(403);

        // Staf A1 hanya melihat individu miliknya & bersama unit A
        $response = $this->actingAs($stafA1)->get(route('staf.laporan-penemuan'));
        $response->assertStatus(200);
        $response->assertSee('Tablet Milik A1');
        $response->assertSee('Printer Bersama A');
        $response->assertDontSee('Kamera Milik A2');
        $response->assertDontSee('Scanner Bersama B');
    }

    public function test_shared_asset_discovery_notifies_unit_staff_and_staf_can_read_only_own_notifications(): void
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $stafA = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitA->id]);
        $stafB = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unitB->id]);
        $admin = User::factory()->create(['role' => 'admin']);

        $bersamaUnitA = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-SHR-99',
            'nama' => 'Proyektor Unit Alpha',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $this->post(route('publik.barang.laporan-penemuan', $bersamaUnitA->qr_token), [
            'nama_penemu' => 'Warga Kampus',
            'lokasi_penemuan' => 'Aula Utama',
            'keterangan' => 'Dititipkan ke satpam',
        ])->assertRedirect();

        // Hanya staf di unit A yang menerima notifikasi
        $this->assertSame(1, $stafA->fresh()->unreadNotifications()->count());
        $this->assertSame(0, $stafB->fresh()->unreadNotifications()->count());

        $notifA = $stafA->fresh()->notifications()->first();
        $this->assertNotNull($notifA);
        $this->assertSame(LaporanPenemuanNotification::class, $notifA->type);

        // Guest ditolak pada endpoint notifikasi Staf
        $this->get(route('staf.notifikasi.index'))->assertRedirect(route('login'));
        $this->post(route('staf.notifikasi.read', $notifA->id))->assertRedirect(route('login'));

        // Header Staf A menampilkan badge unread = 1 & isi notifikasi; Staf B tidak melihatnya
        $stafAPage = $this->actingAs($stafA)->get(route('staf.notifikasi.index'));
        $stafAPage->assertStatus(200);
        $stafAPage->assertSee('Proyektor Unit Alpha');
        $stafAPage->assertSee('Warga Kampus');
        $stafAPage->assertSee('1 belum dibaca');

        $stafBPage = $this->actingAs($stafB)->get(route('staf.notifikasi.index'));
        $stafBPage->assertStatus(200);
        $stafBPage->assertDontSee('Proyektor Unit Alpha');
        $stafBPage->assertSee('0 belum dibaca');

        // Staf B tidak dapat menandai notifikasi milik Staf A sebagai dibaca
        $this->actingAs($stafB)
            ->post(route('staf.notifikasi.read', $notifA->id))
            ->assertNotFound();
        $this->assertNull($notifA->fresh()->read_at);

        // Admin ditolak pada endpoint notifikasi Staf
        $this->actingAs($admin)->get(route('staf.notifikasi.index'))->assertStatus(403);
        $this->actingAs($admin)->post(route('staf.notifikasi.read', $notifA->id))->assertStatus(403);

        // Staf A dapat menandai notifikasinya sendiri sebagai dibaca
        $this->actingAs($stafA)
            ->from(route('staf.notifikasi.index'))
            ->post(route('staf.notifikasi.read', $notifA->id))
            ->assertRedirect(route('staf.notifikasi.index'))
            ->assertSessionHas('success');

        $this->assertNotNull($notifA->fresh()->read_at);
        $this->assertSame(0, $stafA->fresh()->unreadNotifications()->count());
    }

    public function test_staf_can_mark_all_own_notifications_as_read_without_affecting_others(): void
    {
        $unit = UnitKerja::create(['nama' => 'Unit Umum']);
        $kategori = Kategori::create(['nama' => 'Umum']);

        $staf1 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unit->id]);
        $staf2 = User::factory()->create(['role' => 'staf', 'unit_kerja_id' => $unit->id]);

        $barang1 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf1->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-S1',
            'nama' => 'Barang Staf 1',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $barang2 = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $staf2->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-S2',
            'nama' => 'Barang Staf 2',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $this->post(route('publik.barang.laporan-penemuan', $barang1->qr_token), [
            'nama_penemu' => 'Penemu 1',
            'lokasi_penemuan' => 'Lokasi 1',
        ]);
        $this->post(route('publik.barang.laporan-penemuan', $barang2->qr_token), [
            'nama_penemu' => 'Penemu 2',
            'lokasi_penemuan' => 'Lokasi 2',
        ]);

        $this->assertSame(1, $staf1->fresh()->unreadNotifications()->count());
        $this->assertSame(1, $staf2->fresh()->unreadNotifications()->count());

        $this->actingAs($staf1)
            ->from(route('staf.notifikasi.index'))
            ->post(route('staf.notifikasi.read-all'))
            ->assertRedirect(route('staf.notifikasi.index'))
            ->assertSessionHas('success');

        $this->assertSame(0, $staf1->fresh()->unreadNotifications()->count());
        $this->assertSame(1, $staf2->fresh()->unreadNotifications()->count());
    }
}
