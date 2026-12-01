<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use App\Models\User;
use App\Notifications\LaporanKerusakanNotification;
use App\Notifications\LaporanPenemuanNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LaporanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function seedContext(): array
    {
        $unitA = UnitKerja::create(['nama' => 'Unit Alpha']);
        $unitB = UnitKerja::create(['nama' => 'Unit Beta']);
        $kategori = Kategori::create(['nama' => 'Elektronik']);

        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
        $stafA = User::factory()->create(['role' => 'staf', 'name' => 'Staf Alpha', 'unit_kerja_id' => $unitA->id]);
        $stafB = User::factory()->create(['role' => 'staf', 'name' => 'Staf Beta', 'unit_kerja_id' => $unitB->id]);

        $barangIndividuA = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => $stafA->id,
            'unit_kerja_id' => $unitA->id,
            'kode_inventaris' => 'INV-WF-001',
            'nama' => 'Laptop Alpha',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
            'qr_token' => Str::random(32),
        ]);

        $barangBersamaB = Barang::create([
            'kategori_id' => $kategori->id,
            'user_id' => null,
            'unit_kerja_id' => $unitB->id,
            'kode_inventaris' => 'INV-WF-002',
            'nama' => 'Proyektor Beta',
            'kondisi' => 'Baik',
            'jenis_penggunaan' => Barang::JENIS_BERSAMA,
            'qr_token' => Str::random(32),
        ]);

        return compact('unitA', 'unitB', 'kategori', 'admin', 'stafA', 'stafB', 'barangIndividuA', 'barangBersamaB');
    }

    public function test_laporan_penemuan_workflow_valid_and_invalid_transitions_and_history(): void
    {
        $ctx = $this->seedContext();

        // Kirim dari publik QR -> status awal Menunggu Verifikasi + history awal + notifikasi
        $this->post(route('publik.barang.laporan-penemuan', $ctx['barangIndividuA']->qr_token), [
            'nama_penemu' => 'Rina Wati',
            'lokasi_penemuan' => 'Lobi Utama',
            'keterangan' => 'Ditemukan di kursi tamu',
        ])->assertRedirect();

        $laporan = LaporanPenemuan::firstOrFail();
        $this->assertSame(LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI, $laporan->status);
        $this->assertSame(1, $laporan->statusHistories()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $ctx['stafA']->id,
            'type' => LaporanPenemuanNotification::class,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $ctx['admin']->id,
            'type' => LaporanPenemuanNotification::class,
        ]);

        // Transisi tidak valid: Menunggu Verifikasi -> Selesai langsung ditolak
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_SELESAI,
                'catatan' => 'Langsung selesai tanpa tindak lanjut',
            ])
            ->assertSessionHasErrors('status');
        $this->assertSame(LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI, $laporan->fresh()->status);

        // Transisi valid: Menunggu Verifikasi -> Ditindaklanjuti
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_DITINDAKLANJUTI,
                'catatan' => 'Sedang dicek ke pos keamanan.',
            ])
            ->assertRedirect(route('staf.laporan-penemuan.show', $laporan));

        $laporan->refresh();
        $this->assertSame(LaporanPenemuan::STATUS_DITINDAKLANJUTI, $laporan->status);
        $this->assertSame($ctx['stafA']->id, $laporan->ditangani_oleh);
        $this->assertNotNull($laporan->ditangani_pada);

        // Transisi ke Selesai tanpa catatan hasil akhir ditolak
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_SELESAI,
                'catatan' => '',
            ])
            ->assertSessionHasErrors('catatan');
        $this->assertSame(LaporanPenemuan::STATUS_DITINDAKLANJUTI, $laporan->fresh()->status);

        // Transisi valid: Ditindaklanjuti -> Selesai dengan catatan hasil akhir
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_SELESAI,
                'catatan' => 'Barang diamankan di ruang Unit Alpha dan diserahkan ke pemilik.',
            ])
            ->assertRedirect(route('staf.laporan-penemuan.show', $laporan));

        $laporan->refresh();
        $this->assertSame(LaporanPenemuan::STATUS_SELESAI, $laporan->status);
        $this->assertSame(3, $laporan->statusHistories()->count());
        $this->assertSame('Baik', $ctx['barangIndividuA']->fresh()->kondisi);

        // Transisi lanjutan dari Selesai ditolak
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_DITINDAKLANJUTI,
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_laporan_penemuan_rejection_requires_reason_and_keeps_record(): void
    {
        $ctx = $this->seedContext();

        $laporan = LaporanPenemuan::create([
            'barang_id' => $ctx['barangIndividuA']->id,
            'nama_penemu' => 'Anonim',
            'lokasi_penemuan' => 'Tidak jelas',
            'status' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
            'waktu_lapor' => now(),
        ]);

        // Menolak tanpa alasan -> gagal validasi
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_DITOLAK,
                'catatan' => '   ',
            ])
            ->assertSessionHasErrors('catatan');

        // Menolak dengan alasan -> berhasil & laporan tetap tersimpan
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-penemuan.status', $laporan), [
                'status' => LaporanPenemuan::STATUS_DITOLAK,
                'catatan' => 'Barang sebenarnya tidak pernah hilang dan masih di meja PIC.',
            ])
            ->assertRedirect(route('staf.laporan-penemuan.show', $laporan));

        $laporan->refresh();
        $this->assertSame(LaporanPenemuan::STATUS_DITOLAK, $laporan->status);
        $this->assertSame('Barang sebenarnya tidak pernah hilang dan masih di meja PIC.', $laporan->catatan_penanganan);
        $this->assertDatabaseHas('laporan_status_histories', [
            'laporan_type' => LaporanPenemuan::class,
            'laporan_id' => $laporan->id,
            'status_sebelum' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
            'status_sesudah' => LaporanPenemuan::STATUS_DITOLAK,
            'user_id' => $ctx['stafA']->id,
        ]);
    }

    public function test_laporan_kerusakan_workflow_legacy_status_and_no_auto_barang_mutation(): void
    {
        $ctx = $this->seedContext();

        // Kirim dari publik QR -> status awal Baru + notifikasi ke Admin & PIC
        $this->post(route('publik.barang.laporan-kerusakan', $ctx['barangIndividuA']->qr_token), [
            'deskripsi' => 'Layar berkedip parah dan port USB tidak berfungsi.',
        ])->assertRedirect();

        $laporan = LaporanKerusakan::firstOrFail();
        $this->assertSame(LaporanKerusakan::STATUS_BARU, $laporan->status);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $ctx['admin']->id,
            'type' => LaporanKerusakanNotification::class,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $ctx['stafA']->id,
            'type' => LaporanKerusakanNotification::class,
        ]);

        // Transisi tidak valid: Baru -> Dalam Perbaikan langsung ditolak
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_DALAM_PERBAIKAN,
            ])
            ->assertSessionHasErrors('status');

        // Baru -> Ditinjau
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_DITINJAU,
                'catatan' => 'Sudah diperiksa oleh Admin.',
            ])
            ->assertRedirect(route('admin.laporan-kerusakan.show', $laporan));

        // Ditinjau -> Dalam Perbaikan
        $this->actingAs($ctx['stafA'])
            ->patch(route('staf.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_DALAM_PERBAIKAN,
                'catatan' => 'Unit sedang ditangani di ruang TI.',
            ])
            ->assertRedirect(route('staf.laporan-kerusakan.show', $laporan));

        // Dalam Perbaikan -> Ditolak tidak diizinkan
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_DITOLAK,
                'catatan' => 'Coba tolak saat perbaikan',
            ])
            ->assertSessionHasErrors('status');

        // Dalam Perbaikan -> Selesai tanpa catatan ditolak
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_SELESAI,
                'catatan' => '',
            ])
            ->assertSessionHasErrors('catatan');

        // Dalam Perbaikan -> Selesai dengan catatan hasil akhir
        $this->actingAs($ctx['admin'])
            ->patch(route('admin.laporan-kerusakan.status', $laporan), [
                'status' => LaporanKerusakan::STATUS_SELESAI,
                'catatan' => 'Kabel konektor sudah diperbaiki dan layar normal kembali.',
            ])
            ->assertRedirect(route('admin.laporan-kerusakan.show', $laporan));

        $laporan->refresh();
        $this->assertSame(LaporanKerusakan::STATUS_SELESAI, $laporan->status);
        $this->assertSame($ctx['admin']->id, $laporan->ditangani_oleh);
        // Kondisi barang TIDAK berubah otomatis
        $this->assertSame('Baik', $ctx['barangIndividuA']->fresh()->kondisi);
        $this->assertSame(4, $laporan->statusHistories()->count());

        // Kompatibilitas status lama 'Ditandai' diperlakukan sebagai 'Ditinjau'
        $legacyLaporan = LaporanKerusakan::create([
            'barang_id' => $ctx['barangBersamaB']->id,
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Lampu proyektor meredup.',
            'status' => LaporanKerusakan::STATUS_DITANDAI,
            'waktu_lapor' => now(),
        ]);

        $this->assertSame(LaporanKerusakan::STATUS_DITINJAU, $legacyLaporan->normalized_status);
        $this->actingAs($ctx['stafB'])
            ->patch(route('staf.laporan-kerusakan.status', $legacyLaporan), [
                'status' => LaporanKerusakan::STATUS_DALAM_PERBAIKAN,
                'catatan' => 'Mulai penanganan proyektor.',
            ])
            ->assertRedirect(route('staf.laporan-kerusakan.show', $legacyLaporan));
        $this->assertSame(LaporanKerusakan::STATUS_DALAM_PERBAIKAN, $legacyLaporan->fresh()->status);
    }

    public function test_authorization_admin_can_manage_all_while_staf_is_strictly_scoped(): void
    {
        $ctx = $this->seedContext();

        $penemuanA = LaporanPenemuan::create([
            'barang_id' => $ctx['barangIndividuA']->id,
            'nama_penemu' => 'Penemu A',
            'lokasi_penemuan' => 'Lobi A',
            'status' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
            'waktu_lapor' => now(),
        ]);

        $kerusakanB = LaporanKerusakan::create([
            'barang_id' => $ctx['barangBersamaB']->id,
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Kabel HDMI rusak di ruang rapat.',
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now(),
        ]);

        // Staf B tidak boleh melihat atau mengubah laporan milik barang individu Staf A
        $this->actingAs($ctx['stafB'])->get(route('staf.laporan-penemuan.show', $penemuanA))->assertStatus(403);
        $this->actingAs($ctx['stafB'])->patch(route('staf.laporan-penemuan.status', $penemuanA), [
            'status' => LaporanPenemuan::STATUS_DITINDAKLANJUTI,
        ])->assertStatus(403);

        // Staf A tidak boleh melihat atau mengubah laporan kerusakan barang bersama Unit B
        $this->actingAs($ctx['stafA'])->get(route('staf.laporan-kerusakan.show', $kerusakanB))->assertStatus(403);
        $this->actingAs($ctx['stafA'])->patch(route('staf.laporan-kerusakan.status', $kerusakanB), [
            'status' => LaporanKerusakan::STATUS_DITINJAU,
        ])->assertStatus(403);

        // Staf B boleh mengakses laporan kerusakan barang bersama Unit B
        $this->actingAs($ctx['stafB'])->get(route('staf.laporan-kerusakan'))->assertStatus(200)->assertSee('Proyektor Beta');
        $this->actingAs($ctx['stafB'])->get(route('staf.laporan-kerusakan.show', $kerusakanB))->assertStatus(200);

        // Admin boleh melihat dan mengelola semuanya
        $this->actingAs($ctx['admin'])->get(route('admin.laporan-penemuan.show', $penemuanA))->assertStatus(200);
        $this->actingAs($ctx['admin'])->get(route('admin.laporan-kerusakan.show', $kerusakanB))->assertStatus(200);
        $this->actingAs($ctx['admin'])->get(route('admin.notifikasi.index'))->assertStatus(200);
    }

    public function test_search_wildcard_escaping_and_mobile_navigation_render_cleanly(): void
    {
        $ctx = $this->seedContext();

        LaporanKerusakan::create([
            'barang_id' => $ctx['barangIndividuA']->id,
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Kerusakan biasa tanpa persen.',
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now(),
        ]);

        // Wildcard '%' tidak boleh mencocokkan semua baris
        $res = $this->actingAs($ctx['admin'])->get(route('admin.laporan-kerusakan', ['q' => '%']));
        $res->assertStatus(200);
        $res->assertDontSee('Kerusakan biasa tanpa persen.');

        // Navigasi mobile bottom nav ter-render di layout Admin dan Staf
        $this->actingAs($ctx['admin'])->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Navigasi Mobile Admin')
            ->assertSee('Detail & Tindak Lanjut', false);

        $this->actingAs($ctx['stafA'])->get(route('staf.dashboard'))
            ->assertStatus(200)
            ->assertSee('Navigasi Mobile Staf');
    }
}
