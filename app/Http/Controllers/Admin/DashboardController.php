<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Admin berbasis agregasi dan data aktual database.
     */
    public function index(): View
    {
        $totalBarang = Barang::count();
        $totalIndividu = Barang::where('jenis_penggunaan', Barang::JENIS_INDIVIDU)->count();
        $totalBersama = Barang::where('jenis_penggunaan', Barang::JENIS_BERSAMA)->count();
        $totalLaporanKerusakan = LaporanKerusakan::count();
        $jumlahLaporanBaru = LaporanKerusakan::where('status', LaporanKerusakan::STATUS_BARU)->count();
        $totalLaporanPenemuan = LaporanPenemuan::count();
        $totalKategori = Kategori::count();
        $totalUnitKerja = UnitKerja::count();

        $statistik = [
            [
                'judul' => 'Total Aset Kantor',
                'jumlah' => $totalBarang,
                'satuan' => 'Unit',
                'ikon' => 'inventory_2',
                'warna_ikon' => 'bg-secondary-container/40 text-secondary',
                'warna_teks' => 'text-on-surface',
            ],
            [
                'judul' => 'Aset Individu',
                'jumlah' => $totalIndividu,
                'satuan' => 'Barang',
                'ikon' => 'person_check',
                'warna_ikon' => 'bg-surface-container text-on-surface',
                'warna_teks' => 'text-on-surface',
            ],
            [
                'judul' => 'Aset Bersama',
                'jumlah' => $totalBersama,
                'satuan' => 'Barang',
                'ikon' => 'group_work',
                'warna_ikon' => 'bg-tertiary-container text-tertiary',
                'warna_teks' => 'text-on-surface',
            ],
            [
                'judul' => 'Laporan Penemuan',
                'jumlah' => $totalLaporanPenemuan,
                'satuan' => 'Laporan',
                'ikon' => 'assignment_turned_in',
                'warna_ikon' => 'bg-primary-container/60 text-on-primary-container',
                'warna_teks' => 'text-on-surface',
            ],
        ];

        $laporanKerusakan = LaporanKerusakan::with([
            'barang.unitKerja',
            'pelapor',
        ])
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(function (LaporanKerusakan $laporan) {
                $barang = $laporan->barang;
                $isBaru = $laporan->status === LaporanKerusakan::STATUS_BARU;
                $waktu = $laporan->waktu_lapor ?? $laporan->created_at;

                return [
                    'barang' => $barang?->nama ?? 'Barang tidak ditemukan',
                    'kode' => $barang?->kode_inventaris ?? '-',
                    'unit' => $barang?->unitKerja?->nama ?? 'Tanpa Unit Kerja',
                    'pelapor' => $laporan->pelapor?->name ?? $laporan->nama_pelapor,
                    'waktu' => $waktu ? $waktu->diffForHumans() : '-',
                    'deskripsi' => $laporan->deskripsi,
                    'kode_qr' => $barang?->qr_token ?? '-',
                    'ikon' => 'devices',
                    'status' => $laporan->status,
                    'status_class' => $isBaru
                        ? 'bg-error/10 text-error'
                        : 'bg-primary/20 text-on-surface',
                ];
            })
            ->all();

        $palette = [
            'bg-secondary',
            'bg-secondary-fixed-dim',
            'bg-primary-container',
            'bg-tertiary-fixed-dim',
        ];

        $distribusiUnit = UnitKerja::query()
            ->withCount('barangs')
            ->orderByDesc('barangs_count')
            ->orderBy('nama')
            ->get()
            ->values()
            ->map(function (UnitKerja $unit, int $index) use ($totalBarang, $palette) {
                $persentase = $totalBarang > 0
                    ? (int) round(($unit->barangs_count / $totalBarang) * 100)
                    : 0;

                return [
                    'nama' => $unit->nama,
                    'jumlah' => $unit->barangs_count,
                    'persentase' => $persentase,
                    'warna' => $palette[$index % count($palette)],
                ];
            })
            ->all();

        $asetTerbaru = Barang::with(['pic', 'unitKerja'])
            ->latest()
            ->orderByDesc('id')
            ->take(2)
            ->get()
            ->map(function (Barang $barang) {
                $isIndividu = $barang->jenis_penggunaan === Barang::JENIS_INDIVIDU;

                return [
                    'id' => $barang->id,
                    'nama' => $barang->nama,
                    'kode' => $barang->kode_inventaris,
                    'lokasi' => $barang->lokasi_penempatan ?: ($barang->unitKerja?->nama ?? 'Belum ditentukan'),
                    'pic' => $barang->pic?->name ?? 'Belum ditentukan',
                    'jabatan' => $barang->pic?->jabatan ?? ($isIndividu ? 'Penanggung jawab' : 'Aset Bersama'),
                    'jenis' => $barang->jenis_penggunaan ?? Barang::JENIS_INDIVIDU,
                    'jenis_class' => $isIndividu
                        ? 'bg-secondary/10 text-secondary'
                        : 'bg-surface-container-high text-tertiary',
                    'kondisi' => $barang->kondisi,
                    'foto_pic' => $barang->pic?->foto
                        ? Storage::disk('public')->url($barang->pic->foto)
                        : null,
                    'foto_barang' => $barang->foto
                        ? Storage::disk('public')->url($barang->foto)
                        : null,
                    'edit_url' => route('admin.barang.edit', $barang),
                ];
            })
            ->all();

        return view('admin.dashboard', compact(
            'statistik',
            'laporanKerusakan',
            'jumlahLaporanBaru',
            'totalLaporanKerusakan',
            'totalLaporanPenemuan',
            'totalKategori',
            'totalUnitKerja',
            'distribusiUnit',
            'totalBarang',
            'asetTerbaru'
        ));
    }
}
