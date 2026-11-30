<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LaporanKerusakan;
use Illuminate\Http\Request;

class InformasiBarangPublikController extends Controller
{
    /**
     * Menampilkan informasi barang berdasarkan token QR.
     */
    public function show(string $qr_token)
    {
        $barang = Barang::with([
            'kategori',
            'pic',
            'unitKerja',
        ])
            ->where('qr_token', $qr_token)
            ->firstOrFail();

        return view('publik.informasi-barang', compact('barang'));
    }

    /**
     * Menyimpan laporan kerusakan dari halaman publik.
     */
    public function storeLaporanKerusakan(
        Request $request,
        string $qr_token
    ) {
        $barang = Barang::where('qr_token', $qr_token)
            ->firstOrFail();

        $validated = $request->validate([
            'deskripsi' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
        ], [
            'deskripsi.required' => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi.min' => 'Deskripsi kerusakan minimal 10 karakter.',
            'deskripsi.max' => 'Deskripsi kerusakan maksimal 2.000 karakter.',
        ]);

        $laporan = $barang->laporanKerusakans()->create([
            'user_id' => null,
            'nama_pelapor' => 'Pelapor Publik',
            'deskripsi' => $validated['deskripsi'],
            'status' => LaporanKerusakan::STATUS_BARU,
            'waktu_lapor' => now(),
        ]);

        return redirect()->route('publik.barang.laporan-sukses', [
            'qr_token' => $barang->qr_token,
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * Menampilkan halaman sukses setelah laporan berhasil disimpan.
     */
    public function showLaporanSukses(
        string $qr_token,
        int $laporan_id
    ) {
        $barang = Barang::with([
            'kategori',
            'pic',
            'unitKerja',
        ])
            ->where('qr_token', $qr_token)
            ->firstOrFail();

        $laporan = LaporanKerusakan::where('barang_id', $barang->id)
            ->whereKey($laporan_id)
            ->firstOrFail();

        return view('publik.laporan-kerusakan-sukses', compact(
            'barang',
            'laporan'
        ));
    }
}
