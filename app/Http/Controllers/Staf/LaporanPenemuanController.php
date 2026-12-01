<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LaporanPenemuan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanPenemuanController extends Controller
{
    /**
     * Menampilkan riwayat laporan penemuan untuk barang individu milik Staf
     * dan barang bersama dalam unit kerjanya.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $query = LaporanPenemuan::with([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
        ])->whereHas('barang', function ($barangQuery) use ($user) {
            $barangQuery->where(function ($scopeQuery) use ($user) {
                $scopeQuery->where(function ($individuQuery) use ($user) {
                    $individuQuery->where('jenis_penggunaan', Barang::JENIS_INDIVIDU)
                        ->where('user_id', $user->id);
                });

                if ($user->unit_kerja_id !== null) {
                    $scopeQuery->orWhere(function ($bersamaQuery) use ($user) {
                        $bersamaQuery->where('jenis_penggunaan', Barang::JENIS_BERSAMA)
                            ->where('unit_kerja_id', $user->unit_kerja_id);
                    });
                }
            });
        });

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

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('staf.laporan-penemuan', compact('laporans', 'q'));
    }
}
