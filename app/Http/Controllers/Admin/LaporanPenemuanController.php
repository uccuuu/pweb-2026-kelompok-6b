<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanPenemuanController extends Controller
{
    /**
     * Menampilkan seluruh riwayat laporan penemuan publik untuk Admin.
     */
    public function index(Request $request): View
    {
        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $unitKerjaId = $request->filled('unit_kerja_id')
            ? (int) $request->query('unit_kerja_id')
            : null;

        $query = LaporanPenemuan::with([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
        ]);

        if ($q !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
            $pattern = "%{$escaped}%";

            $query->where(function ($subQuery) use ($pattern) {
                $subQuery->whereRaw("nama_penemu LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("lokasi_penemuan LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("keterangan LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('barang', function ($barangQuery) use ($pattern) {
                        $barangQuery->whereRaw("nama LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("kode_inventaris LIKE ? ESCAPE '!'", [$pattern]);
                    });
            });
        }

        if ($unitKerjaId !== null && $unitKerjaId > 0) {
            $query->whereHas('barang', function ($barangQuery) use ($unitKerjaId) {
                $barangQuery->where('unit_kerja_id', $unitKerjaId);
            });
        }

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalLaporan = LaporanPenemuan::count();
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.laporan-penemuan', compact(
            'laporans',
            'totalLaporan',
            'unitKerjas',
            'q',
            'unitKerjaId'
        ));
    }
}
