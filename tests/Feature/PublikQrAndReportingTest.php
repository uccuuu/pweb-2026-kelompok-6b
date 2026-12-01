<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use App\Models\User;
use App\Notifications\LaporanPenemuanNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublikQrAndReportingTest extends TestCase
{
    use RefreshDatabase;

    private function createBarangWithPic(): array
    {
        $unit = UnitKerja::create([
            'nama' => 'Unit Operasional',
            'keterangan' => 'Operasional kantor',
        ]);

        $kategori = Kategori::create([
            'nama' => 'Elektronik',
            'deskripsi' => 'Perangkat elektronik',
        ]);

        $pic = User::factory()->create([
            'name' => 'Siti Rahma',
            'role' => 'staf',
            'unit_kerja_id' => $unit->id,
            'jabatan' => 'Analis Sistem',
            'nomor_whatsapp' => '081234567899',
        ]);

        $barang = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $pic->id,
            'no_wa_pic' => '081299998888',
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-2026-0100',
            'nama' => 'Laptop Dinas Pro',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'lokasi_penempatan' => 'Ruang Kerja Lt 2',
            'qr_token' => Str::random(32),
        ]);

        return [$barang, $pic, $unit, $kategori];
    }

    public function test_public_qr_page_displays_asset_and_pic_identity_without_private_whatsapp_number(): void
    {
        [$barang] = $this->createBarangWithPic();

        $response = $this->get(route('publik.barang.show', $barang->qr_token));

        $response->assertStatus(200);
        $response->assertSee('Laptop Dinas Pro');
        $response->assertSee('INV-2026-0100');
        $response->assertSee('Elektronik');
        $response->assertSee('Siti Rahma');
        $response->assertSee('Analis Sistem');
        $response->assertSee('Unit Operasional');
        $response->assertSee(route('publik.barang.laporan-penemuan', $barang->qr_token), false);
        $response->assertSee(route('publik.barang.laporan-kerusakan', $barang->qr_token), false);

        // Pastikan kontak privat PIC tidak bocor di halaman QR publik
        $response->assertDontSee('081234567899');
        $response->assertDontSee('081299998888');
        $response->assertDontSee('6281234567899');
        $response->assertDontSee($barang->pic->email);
        $response->assertDontSee('wa.me');
    }

    public function test_login_page_links_to_public_scan_and_guest_can_lookup_asset_without_login(): void
    {
        [$barang] = $this->createBarangWithPic();

        // Halaman login menyediakan pintu masuk jelas ke alur Guest tanpa login
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee(route('publik.scan'), false);

        // Guest dapat membuka halaman publik /scan
        $this->get(route('publik.scan'))
            ->assertStatus(200)
            ->assertSee('Pindai QR atau Cari Barang Inventaris');

        // Pencarian dengan kode inventaris mengarah ke halaman QR publik barang
        $this->post(route('publik.scan.search'), ['kode' => $barang->kode_inventaris])
            ->assertRedirect(route('publik.barang.show', $barang->qr_token));

        // Pencarian dengan URL QR penuh juga mengarah ke halaman QR publik barang
        $this->post(route('publik.scan.search'), ['kode' => route('publik.barang.show', $barang->qr_token)])
            ->assertRedirect(route('publik.barang.show', $barang->qr_token));

        // Kode tidak ditemukan mengembalikan error validasi
        $this->from(route('publik.scan'))
            ->post(route('publik.scan.search'), ['kode' => 'INV-TIDAK-ADA'])
            ->assertRedirect(route('publik.scan'))
            ->assertSessionHasErrors('kode');
    }

    public function test_public_qr_page_returns_404_for_unknown_token(): void
    {
        $this->get(route('publik.barang.show', 'token-tidak-dikenal-xyz'))
            ->assertNotFound();
    }

    public function test_guest_can_submit_laporan_penemuan_and_notifies_pic_without_exposing_whatsapp(): void
    {
        [$barang, $pic] = $this->createBarangWithPic();

        $response = $this->post(route('publik.barang.laporan-penemuan', $barang->qr_token), [
            'form_type' => 'penemuan',
            'nama_penemu' => '  Budi Santoso  ',
            'lokasi_penemuan' => '  Lobi Gedung Utama  ',
            'keterangan' => '  Ditemukan di meja resepsionis  ',
        ]);

        $laporan = LaporanPenemuan::first();
        $this->assertNotNull($laporan);
        $this->assertSame($barang->id, $laporan->barang_id);
        $this->assertSame('Budi Santoso', $laporan->nama_penemu);
        $this->assertSame('Lobi Gedung Utama', $laporan->lokasi_penemuan);
        $this->assertSame('Ditemukan di meja resepsionis', $laporan->keterangan);
        $this->assertSame(LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI, $laporan->status);
        $this->assertNotNull($laporan->waktu_lapor);

        $response->assertRedirect();
        $redirectLocation = $response->headers->get('Location');
        $this->assertStringContainsString(
            route('publik.barang.laporan-penemuan-sukses', [
                'qr_token' => $barang->qr_token,
                'laporan_id' => $laporan->id,
            ]),
            (string) $redirectLocation
        );
        $this->assertStringContainsString('signature=', (string) $redirectLocation);

        // Verifikasi notifikasi database terkirim ke PIC (UC-14)
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $pic->id,
            'type' => LaporanPenemuanNotification::class,
        ]);

        // Verifikasi URL tanpa signature ditolak (mencegah enumerasi laporan orang lain)
        $this->get(route('publik.barang.laporan-penemuan-sukses', [
            'qr_token' => $barang->qr_token,
            'laporan_id' => $laporan->id,
        ]))->assertStatus(403);

        // Verifikasi halaman sukses laporan penemuan melalui signed URL
        $suksesResponse = $this->get((string) $redirectLocation);

        $suksesResponse->assertStatus(200);
        $suksesResponse->assertSee('Laporan Penemuan Berhasil Dikirim');
        $suksesResponse->assertSee('Budi Santoso');
        $suksesResponse->assertSee('Lobi Gedung Utama');
        $suksesResponse->assertSee('Ditemukan di meja resepsionis');
        $suksesResponse->assertDontSee('081234567899');
        $suksesResponse->assertDontSee('wa.me');
    }

    public function test_laporan_penemuan_validates_required_fields_and_lengths(): void
    {
        [$barang] = $this->createBarangWithPic();

        $response = $this->from(route('publik.barang.show', $barang->qr_token))
            ->post(route('publik.barang.laporan-penemuan', $barang->qr_token), [
                'form_type' => 'penemuan',
                'nama_penemu' => '   ',
                'lokasi_penemuan' => '',
                'keterangan' => str_repeat('a', 2001),
            ]);

        $response->assertRedirect(route('publik.barang.show', $barang->qr_token));
        $response->assertSessionHasErrors(['nama_penemu', 'lokasi_penemuan', 'keterangan']);
        $this->assertDatabaseCount('laporan_penemuans', 0);
    }

    public function test_laporan_penemuan_endpoint_is_rate_limited(): void
    {
        [$barang] = $this->createBarangWithPic();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('publik.barang.laporan-penemuan', $barang->qr_token), [
                'nama_penemu' => "Penemu {$i}",
                'lokasi_penemuan' => 'Ruang Rapat',
            ])->assertRedirect();
        }

        $this->post(route('publik.barang.laporan-penemuan', $barang->qr_token), [
            'nama_penemu' => 'Penemu 6',
            'lokasi_penemuan' => 'Ruang Rapat',
        ])->assertStatus(429);
    }

    public function test_existing_laporan_kerusakan_flow_remains_working_without_whatsapp_leak(): void
    {
        [$barang] = $this->createBarangWithPic();

        $response = $this->post(route('publik.barang.laporan-kerusakan', $barang->qr_token), [
            'form_type' => 'kerusakan',
            'deskripsi' => 'Layar berkedip dan engsel kanan terasa longgar.',
        ]);

        $laporan = LaporanKerusakan::first();
        $this->assertNotNull($laporan);
        $this->assertSame($barang->id, $laporan->barang_id);
        $this->assertNull($laporan->user_id);
        $this->assertSame(LaporanKerusakan::STATUS_BARU, $laporan->status);

        $response->assertRedirect();
        $redirectLocation = $response->headers->get('Location');
        $this->assertStringContainsString(
            route('publik.barang.laporan-sukses', [
                'qr_token' => $barang->qr_token,
                'laporan_id' => $laporan->id,
            ]),
            (string) $redirectLocation
        );
        $this->assertStringContainsString('signature=', (string) $redirectLocation);

        // URL tanpa signature ditolak (403)
        $this->get(route('publik.barang.laporan-sukses', [
            'qr_token' => $barang->qr_token,
            'laporan_id' => $laporan->id,
        ]))->assertStatus(403);

        $suksesResponse = $this->get((string) $redirectLocation);

        $suksesResponse->assertStatus(200);
        $suksesResponse->assertSee('Laporan Kerusakan Berhasil Dikirim');
        $suksesResponse->assertSee('Layar berkedip dan engsel kanan terasa longgar.');
        $suksesResponse->assertDontSee('081234567899');
        $suksesResponse->assertDontSee('wa.me');
    }

    public function test_success_pages_return_404_when_laporan_does_not_belong_to_barang(): void
    {
        [$barangA, $pic, $unit, $kategori] = $this->createBarangWithPic();

        $barangB = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $pic->id,
            'unit_kerja_id' => $unit->id,
            'kode_inventaris' => 'INV-2026-0101',
            'nama' => 'Proyektor Ruang B',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        $laporanPenemuan = LaporanPenemuan::create([
            'barang_id' => $barangA->id,
            'nama_penemu' => 'Ani',
            'lokasi_penemuan' => 'Koridor',
            'waktu_lapor' => now(),
        ]);

        $laporanKerusakan = LaporanKerusakan::create([
            'barang_id' => $barangA->id,
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Kabel daya putus dan tidak bisa menyala.',
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now(),
        ]);

        $this->get(URL::temporarySignedRoute('publik.barang.laporan-penemuan-sukses', now()->addHour(), [
            'qr_token' => $barangB->qr_token,
            'laporan_id' => $laporanPenemuan->id,
        ]))->assertNotFound();

        $this->get(URL::temporarySignedRoute('publik.barang.laporan-sukses', now()->addHour(), [
            'qr_token' => $barangB->qr_token,
            'laporan_id' => $laporanKerusakan->id,
        ]))->assertNotFound();
    }

    public function test_internal_reporting_and_staff_detail_routes_are_protected_from_unauthorized_access(): void
    {
        [$barang] = $this->createBarangWithPic();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.katalog'))->assertRedirect(route('login'));
        $this->get(route('admin.staf.index'))->assertRedirect(route('login'));
        $this->get(route('admin.laporan-kerusakan'))->assertRedirect(route('login'));
        $this->get(route('staf.dashboard'))->assertRedirect(route('login'));
        $this->get(route('staf.inventaris.index'))->assertRedirect(route('login'));
        $this->get(route('staf.scan-qr'))->assertRedirect(route('login'));
        $this->get(route('staf.barang-saya'))->assertRedirect(route('login'));
        $this->get(route('barang.qr.show', $barang->qr_token))->assertRedirect(route('login'));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('barang.qr.show', $barang->qr_token))
            ->assertStatus(403);
    }
}
