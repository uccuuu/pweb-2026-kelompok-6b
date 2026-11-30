<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class LaporanKerusakanController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanKerusakan::with([
            'barang.unitKerja',
            'pelapor',
        ]);

        // Pencarian laporan, barang, kode inventaris, dan pelapor
        $query->when($request->filled('q'), function ($q) use ($request) {
            $keyword = $request->q;

            $q->where(function ($subQuery) use ($keyword) {
                $subQuery->where('nama_pelapor', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('barang', function ($barangQuery) use ($keyword) {
                        $barangQuery->where('nama', 'like', "%{$keyword}%")
                            ->orWhere('kode_inventaris', 'like', "%{$keyword}%");
                    });
            });
        });

        // Filter status laporan
        $query->when(
            in_array($request->status, [
                LaporanKerusakan::STATUS_BARU,
                LaporanKerusakan::STATUS_DITANDAI,
            ], true),
            fn ($q) => $q->where('status', $request->status)
        );

        // Filter unit kerja
        $query->when($request->filled('unit_kerja_id'), function ($q) use ($request) {
            $q->whereHas('barang', function ($barangQuery) use ($request) {
                $barangQuery->where('unit_kerja_id', $request->unit_kerja_id);
            });
        });

        // Filter sumber laporan
        if ($request->sumber === 'publik') {
            $query->whereNull('user_id');
        } elseif ($request->sumber === 'staf') {
            $query->whereNotNull('user_id');
        }

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->paginate(10)
            ->withQueryString();

        // Statistik laporan
        $totalLaporan = LaporanKerusakan::count();

        $laporanBaru = LaporanKerusakan::where(
            'status',
            LaporanKerusakan::STATUS_BARU
        )->count();

        $laporanPublik = LaporanKerusakan::whereNull('user_id')->count();

        $laporanStaf = LaporanKerusakan::whereNotNull('user_id')->count();

        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.laporan-kerusakan', compact(
            'laporans',
            'totalLaporan',
            'laporanBaru',
            'laporanPublik',
            'laporanStaf',
            'unitKerjas'
        ));
    }
}
