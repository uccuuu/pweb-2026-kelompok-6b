<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard ringkas Staf sesuai cakupan barang individu
     * dan barang bersama pada unit kerja miliknya.
     */
    public function index(): View
    {
        $user = auth()->user()->loadMissing('unitKerja');

        $jumlahBarangIndividu = Barang::query()
            ->where('jenis_penggunaan', Barang::JENIS_INDIVIDU)
            ->where('user_id', $user->id)
            ->count();

        $jumlahBarangBersama = $user->unit_kerja_id !== null
            ? Barang::query()
                ->where('jenis_penggunaan', Barang::JENIS_BERSAMA)
                ->where('unit_kerja_id', $user->unit_kerja_id)
                ->count()
            : 0;

        $laporanQuery = LaporanPenemuan::with(['barang.unitKerja'])
            ->visibleToStaf($user);

        $jumlahLaporanPenemuan = (clone $laporanQuery)->count();

        $jumlahLaporanKerusakan = LaporanKerusakan::query()
            ->visibleToStaf($user)
            ->count();

        $laporanTerbaru = $laporanQuery
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $unreadNotifications = $user->unreadNotifications()->count();

        return view('staf.dashboard', compact(
            'user',
            'jumlahBarangIndividu',
            'jumlahBarangBersama',
            'jumlahLaporanPenemuan',
            'jumlahLaporanKerusakan',
            'unreadNotifications',
            'laporanTerbaru'
        ));
    }
}
