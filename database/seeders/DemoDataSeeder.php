<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    /**
     * Mengisi data demo secara idempotent tanpa menghapus atau menimpa
     * akun maupun data pengguna yang sudah ada.
     *
     * Kredensial akun demo WAJIB diberikan melalui environment variables:
     * - DEMO_ADMIN_EMAIL
     * - DEMO_ADMIN_PASSWORD
     * - DEMO_STAF_PASSWORD
     */
    public function run(): void
    {
        $adminEmail = trim((string) env('DEMO_ADMIN_EMAIL', ''));
        $adminPassword = (string) env('DEMO_ADMIN_PASSWORD', '');
        $stafPassword = (string) env('DEMO_STAF_PASSWORD', '');

        if ($adminEmail === '' || $adminPassword === '' || $stafPassword === '') {
            throw new RuntimeException(
                'Environment variable DEMO_ADMIN_EMAIL, DEMO_ADMIN_PASSWORD, dan DEMO_STAF_PASSWORD wajib diisi sebelum menjalankan DemoDataSeeder.'
            );
        }

        // 1. Unit Kerja (idempotent berdasarkan nama)
        $unitDefs = [
            'Unit Administrasi' => 'Mengelola surat-menyurat, arsip, dan operasional administrasi kantor.',
            'Unit Akademik' => 'Mengelola jadwal, ruang rapat, serta perangkat pendukung kegiatan akademik.',
            'Unit Keuangan' => 'Mengelola anggaran, pembukuan, dan pelaporan keuangan unit kerja.',
            'Unit Teknologi Informasi' => 'Mengelola infrastruktur jaringan, komputer, dan layanan TI kantor.',
        ];

        $units = [];
        foreach ($unitDefs as $nama => $keterangan) {
            $units[$nama] = UnitKerja::firstOrCreate(
                ['nama' => $nama],
                ['keterangan' => $keterangan]
            );
        }

        // 2. Kategori Barang (idempotent berdasarkan nama)
        $kategoriDefs = [
            'Elektronik' => 'Laptop, monitor, tablet, kamera, dan perangkat elektronik kerja.',
            'Furnitur' => 'Meja kerja, kursi kantor, lemari arsip, dan perlengkapan ruang.',
            'Peralatan Kantor' => 'Printer, proyektor, mesin fotokopi, dan peralatan operasional harian.',
            'Perangkat Jaringan' => 'Router, access point, switch, dan perangkat konektivitas.',
        ];

        $kategoris = [];
        foreach ($kategoriDefs as $nama => $deskripsi) {
            $kategoris[$nama] = Kategori::firstOrCreate(
                ['nama' => $nama],
                ['deskripsi' => $deskripsi]
            );
        }

        // 3. Akun Admin & Staf Demo (firstOrCreate berdasarkan email — tidak menimpa akun existing)
        User::firstOrCreate(
            ['email' => strtolower($adminEmail)],
            [
                'name' => 'Admin Demo Inventra',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        $budi = User::firstOrCreate(
            ['email' => 'budi.demo@inventra.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make($stafPassword),
                'role' => 'staf',
                'unit_kerja_id' => $units['Unit Administrasi']->id,
                'jabatan' => 'Staf Administrasi',
            ]
        );

        $sari = User::firstOrCreate(
            ['email' => 'sari.demo@inventra.test'],
            [
                'name' => 'Sari Wulandari',
                'password' => Hash::make($stafPassword),
                'role' => 'staf',
                'unit_kerja_id' => $units['Unit Teknologi Informasi']->id,
                'jabatan' => 'Teknisi TI',
            ]
        );

        $rizky = User::firstOrCreate(
            ['email' => 'rizky.demo@inventra.test'],
            [
                'name' => 'Rizky Pratama',
                'password' => Hash::make($stafPassword),
                'role' => 'staf',
                'unit_kerja_id' => $units['Unit Keuangan']->id,
                'jabatan' => 'Analis Keuangan',
            ]
        );

        // 4. 10 Barang Demo (idempotent berdasarkan kode_inventaris DEMO-2026-xxx)
        $barangDefs = [
            [
                'kode_inventaris' => 'DEMO-2026-001',
                'nama' => 'Laptop Lenovo ThinkPad X1',
                'kategori' => 'Elektronik',
                'unit' => 'Unit Teknologi Informasi',
                'pic' => $sari,
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang TI Lantai 2',
                'tanggal_perolehan' => '2025-02-10',
                'deskripsi' => 'Laptop operasional harian staf TI untuk pengelolaan jaringan dan server.',
                'foto' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-002',
                'nama' => 'MacBook Air M2 Kantor',
                'kategori' => 'Elektronik',
                'unit' => 'Unit Administrasi',
                'pic' => $budi,
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang Administrasi Lantai 1',
                'tanggal_perolehan' => '2025-03-15',
                'deskripsi' => 'Perangkat kerja untuk penyusunan dokumen dan administrasi unit.',
                'foto' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-003',
                'nama' => 'Monitor Dell UltraSharp 27"',
                'kategori' => 'Elektronik',
                'unit' => 'Unit Keuangan',
                'pic' => $rizky,
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang Keuangan Meja 03',
                'tanggal_perolehan' => '2025-01-20',
                'deskripsi' => 'Monitor layar lebar untuk analisis laporan anggaran dan rekonsiliasi.',
                'foto' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-004',
                'nama' => 'Printer Epson EcoTank L3250',
                'kategori' => 'Peralatan Kantor',
                'unit' => 'Unit Administrasi',
                'pic' => null,
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Butuh Pemeliharaan',
                'lokasi_penempatan' => 'Area Cetak Bersama Lantai 1',
                'tanggal_perolehan' => '2024-08-05',
                'deskripsi' => 'Printer bersama unit administrasi untuk pencetakan surat resmi.',
                'foto' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-005',
                'nama' => 'Proyektor Epson EB-X51',
                'kategori' => 'Peralatan Kantor',
                'unit' => 'Unit Akademik',
                'pic' => null,
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang Rapat Utama',
                'tanggal_perolehan' => '2024-11-12',
                'deskripsi' => 'Proyektor presentasi ruang rapat bersama Unit Akademik.',
                'foto' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-006',
                'nama' => 'Router MikroTik RB4011',
                'kategori' => 'Perangkat Jaringan',
                'unit' => 'Unit Teknologi Informasi',
                'pic' => null,
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang Server Lantai 2',
                'tanggal_perolehan' => '2024-06-18',
                'deskripsi' => 'Router inti distribusi jaringan lokal seluruh lantai gedung.',
                'foto' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-007',
                'nama' => 'Meja Kerja Kayu Minimalis',
                'kategori' => 'Furnitur',
                'unit' => 'Unit Administrasi',
                'pic' => null,
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang Kerja Bersama A',
                'tanggal_perolehan' => '2023-09-01',
                'deskripsi' => 'Meja kerja operasional unit administrasi.',
                'foto' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-008',
                'nama' => 'Kursi Ergonomis Kantor',
                'kategori' => 'Furnitur',
                'unit' => 'Unit Keuangan',
                'pic' => null,
                'jenis_penggunaan' => Barang::JENIS_BERSAMA,
                'kondisi' => 'Rusak',
                'lokasi_penempatan' => 'Ruang Keuangan Lantai 1',
                'tanggal_perolehan' => '2023-05-22',
                'deskripsi' => 'Kursi kerja ergonomis dengan sandaran jaring.',
                'foto' => 'https://images.unsplash.com/photo-1580480055273-228ff5388ef8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-009',
                'nama' => 'Kamera DSLR Canon EOS',
                'kategori' => 'Elektronik',
                'unit' => 'Unit Akademik',
                'pic' => $budi,
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Lemari Dokumentasi Akademik',
                'tanggal_perolehan' => '2024-10-08',
                'deskripsi' => 'Kamera dokumentasi resmi kegiatan seminar dan rapat unit kerja.',
                'foto' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'kode_inventaris' => 'DEMO-2026-010',
                'nama' => 'Tablet iPad Air Inventaris',
                'kategori' => 'Elektronik',
                'unit' => 'Unit Teknologi Informasi',
                'pic' => $sari,
                'jenis_penggunaan' => Barang::JENIS_INDIVIDU,
                'kondisi' => 'Baik',
                'lokasi_penempatan' => 'Ruang TI Lantai 2',
                'tanggal_perolehan' => '2025-04-02',
                'deskripsi' => 'Tablet untuk inspeksi aset lapangan dan pemindaian QR inventaris.',
                'foto' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        $barangs = [];
        foreach ($barangDefs as $item) {
            $barangs[$item['kode_inventaris']] = Barang::firstOrCreate(
                ['kode_inventaris' => $item['kode_inventaris']],
                [
                    'kategori_id' => $kategoris[$item['kategori']]->id,
                    'unit_kerja_id' => $units[$item['unit']]->id,
                    'user_id' => $item['pic']?->id,
                    'nama' => $item['nama'],
                    'jenis_penggunaan' => $item['jenis_penggunaan'],
                    'kondisi' => $item['kondisi'],
                    'lokasi_penempatan' => $item['lokasi_penempatan'],
                    'tanggal_perolehan' => $item['tanggal_perolehan'],
                    'deskripsi' => $item['deskripsi'],
                    'foto' => $item['foto'],
                    'qr_token' => Str::random(40),
                ]
            );
        }

        // 5. Contoh Laporan Penemuan (idempotent, tanpa mengirim notifikasi palsu)
        LaporanPenemuan::firstOrCreate(
            [
                'barang_id' => $barangs['DEMO-2026-001']->id,
                'nama_penemu' => 'Andi Wijaya (Demo)',
                'lokasi_penemuan' => 'Ruang Rapat Lantai 2',
            ],
            [
                'keterangan' => 'Laptop tertinggal di atas meja rapat setelah sesi pagi, sudah diamankan di resepsionis.',
                'waktu_lapor' => now()->subHours(5),
            ]
        );

        LaporanPenemuan::firstOrCreate(
            [
                'barang_id' => $barangs['DEMO-2026-005']->id,
                'nama_penemu' => 'Nadia Kusuma (Demo)',
                'lokasi_penemuan' => 'Koridor Aula Utama',
            ],
            [
                'keterangan' => 'Tas proyektor ditemukan di bangku tunggu koridor dalam kondisi aman.',
                'waktu_lapor' => now()->subDay(),
            ]
        );

        // 6. Contoh Laporan Kerusakan (idempotent)
        LaporanKerusakan::firstOrCreate(
            [
                'barang_id' => $barangs['DEMO-2026-004']->id,
                'nama_pelapor' => 'Pelapor Publik',
                'deskripsi' => 'Paper jam berulang di baki kertas dan hasil cetak bergaris.',
            ],
            [
                'user_id' => null,
                'status' => LaporanKerusakan::STATUS_BARU,
                'waktu_lapor' => now()->subHours(3),
            ]
        );

        LaporanKerusakan::firstOrCreate(
            [
                'barang_id' => $barangs['DEMO-2026-008']->id,
                'nama_pelapor' => 'Rizky Pratama',
                'deskripsi' => 'Hidrolik kursi turun sendiri dan satu roda patah.',
            ],
            [
                'user_id' => $rizky->id,
                'status' => LaporanKerusakan::STATUS_DITANDAI,
                'waktu_lapor' => now()->subDays(2),
            ]
        );
    }
}
