<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\MutasiBarang;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Unit kerja
        $units = [];
        foreach (['Unit Administrasi', 'Unit Akademik', 'Unit Keuangan', 'Unit Teknologi Informasi'] as $nama) {
            $units[$nama] = UnitKerja::firstOrCreate(['nama' => $nama]);
        }

        // Kategori
        $kategori = [];
        foreach (['Elektronik', 'Furnitur', 'Peralatan Kantor', 'Perangkat Jaringan'] as $nama) {
            $kategori[$nama] = Kategori::firstOrCreate(['nama' => $nama]);
        }

        // Akun uji (password semua: "password")
        $admin = User::firstOrCreate(['email' => 'admin@inventra.test'], [
            'name' => 'Admin Inventra',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $budi = User::firstOrCreate(['email' => 'budi@inventra.test'], [
            'name' => 'Budi Santoso',
            'password' => 'password',
            'role' => 'staf',
            'unit_kerja_id' => $units['Unit Administrasi']->id,
            'jabatan' => 'Staf Administrasi',
        ]);

        $sari = User::firstOrCreate(['email' => 'sari@inventra.test'], [
            'name' => 'Sari Wulandari',
            'password' => 'password',
            'role' => 'staf',
            'unit_kerja_id' => $units['Unit Teknologi Informasi']->id,
            'jabatan' => 'Teknisi IT',
        ]);

        // Barang contoh: [kode, nama, kategori, PIC, unit, kondisi, jenis, lokasi]
        $barangs = [
            ['INV-001', 'Laptop Lenovo ThinkPad', 'Elektronik', $sari, 'Unit Teknologi Informasi', 'Baik', 'Individu', 'Ruang IT'],
            ['INV-002', 'Mesin Fotokopi Canon', 'Peralatan Kantor', $budi, 'Unit Administrasi', 'Butuh Pemeliharaan', 'Bersama', 'Ruang Administrasi'],
            ['INV-003', 'Meja Kerja Kayu', 'Furnitur', $budi, 'Unit Administrasi', 'Baik', 'Individu', 'Ruang Administrasi'],
            ['INV-004', 'Router Cisco', 'Perangkat Jaringan', $sari, 'Unit Teknologi Informasi', 'Baik', 'Bersama', 'Ruang Server'],
            ['INV-005', 'Printer Epson L3210', 'Elektronik', $budi, 'Unit Keuangan', 'Rusak', 'Bersama', 'Ruang Keuangan'],
            ['INV-006', 'Proyektor Epson', 'Elektronik', $sari, 'Unit Akademik', 'Baik', 'Bersama', 'Ruang Rapat'],
        ];

        $createdBarangs = [];
        foreach ($barangs as [$kode, $nama, $kat, $pic, $unit, $kondisi, $jenis, $lokasi]) {
            $createdBarangs[$kode] = Barang::firstOrCreate(['kode_inventaris' => $kode], [
                'nama' => $nama,
                'kategori_id' => $kategori[$kat]->id,
                'user_id' => $pic->id,
                'unit_kerja_id' => $units[$unit]->id,
                'kondisi' => $kondisi,
                'jenis_penggunaan' => $jenis,
                'lokasi_penempatan' => $lokasi,
                'qr_token' => Str::random(40),
            ]);
        }

        // Contoh laporan penemuan (idempotent)
        $penemuan = LaporanPenemuan::firstOrCreate([
            'barang_id' => $createdBarangs['INV-001']->id,
            'nama_penemu' => 'Raka Pratama',
            'lokasi_penemuan' => 'Ruang Rapat Lantai 2',
        ], [
            'keterangan' => 'Tertinggal di meja rapat setelah kegiatan selesai, diamankan sementara di resepsionis.',
            'status' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
            'waktu_lapor' => now()->subHours(3),
        ]);

        if ($penemuan->statusHistories()->count() === 0) {
            $penemuan->statusHistories()->create([
                'status_sebelum' => null,
                'status_sesudah' => $penemuan->status,
                'catatan' => 'Laporan penemuan dikirim melalui QR publik.',
                'user_id' => null,
            ]);
        }

        // Contoh laporan kerusakan (idempotent)
        $kerusakan = LaporanKerusakan::firstOrCreate([
            'barang_id' => $createdBarangs['INV-005']->id,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => 'Printer tidak dapat menarik kertas dan lampu indikator berkedip merah.',
        ], [
            'user_id' => null,
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now()->subHours(2),
        ]);

        if ($kerusakan->statusHistories()->count() === 0) {
            $kerusakan->statusHistories()->create([
                'status_sebelum' => null,
                'status_sesudah' => $kerusakan->status,
                'catatan' => 'Laporan kerusakan dikirim melalui QR publik.',
                'user_id' => null,
            ]);
        }

        // Contoh riwayat mutasi barang antar-Unit Kerja (idempotent)
        MutasiBarang::firstOrCreate([
            'barang_id' => $createdBarangs['INV-006']->id,
            'unit_asal_id' => $units['Unit Teknologi Informasi']->id,
            'unit_tujuan_id' => $units['Unit Akademik']->id,
        ], [
            'kode_inventaris' => $createdBarangs['INV-006']->kode_inventaris,
            'nama_barang' => $createdBarangs['INV-006']->nama,
            'unit_asal_nama' => 'Unit Teknologi Informasi',
            'unit_tujuan_nama' => 'Unit Akademik',
            'pic_asal_id' => null,
            'pic_asal_nama' => null,
            'pic_tujuan_id' => null,
            'pic_tujuan_nama' => null,
            'tanggal_mutasi' => now()->subDay(),
            'keterangan' => 'Pemindahan proyektor bersama untuk kebutuhan presentasi ruang rapat Unit Akademik.',
            'user_id' => $admin->id,
            'petugas_nama' => $admin->name,
        ]);
    }
}