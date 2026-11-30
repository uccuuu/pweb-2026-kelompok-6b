<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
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
        User::firstOrCreate(['email' => 'admin@inventra.test'], [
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

        foreach ($barangs as [$kode, $nama, $kat, $pic, $unit, $kondisi, $jenis, $lokasi]) {
            Barang::firstOrCreate(['kode_inventaris' => $kode], [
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
    }
}