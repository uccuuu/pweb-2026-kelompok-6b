<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\User;
use App\Notifications\LaporanPenemuanNotification;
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
     * Menyimpan laporan penemuan barang dari halaman publik tanpa login.
     */
    public function storeLaporanPenemuan(
        Request $request,
        string $qr_token
    ) {
        $barang = Barang::with('pic')
            ->where('qr_token', $qr_token)
            ->firstOrFail();

        $request->merge([
            'nama_penemu' => is_string($request->input('nama_penemu'))
                ? trim($request->input('nama_penemu'))
                : $request->input('nama_penemu'),
            'lokasi_penemuan' => is_string($request->input('lokasi_penemuan'))
                ? trim($request->input('lokasi_penemuan'))
                : $request->input('lokasi_penemuan'),
            'keterangan' => is_string($request->input('keterangan'))
                ? (trim($request->input('keterangan')) === '' ? null : trim($request->input('keterangan')))
                : $request->input('keterangan'),
        ]);

        $validated = $request->validate([
            'nama_penemu' => ['required', 'string', 'max:150'],
            'lokasi_penemuan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_penemu.required' => 'Nama penemu wajib diisi.',
            'nama_penemu.max' => 'Nama penemu maksimal 150 karakter.',
            'lokasi_penemuan.required' => 'Lokasi penemuan wajib diisi.',
            'lokasi_penemuan.max' => 'Lokasi penemuan maksimal 255 karakter.',
            'keterangan.max' => 'Keterangan tambahan maksimal 2.000 karakter.',
        ]);

        $laporan = $barang->laporanPenemuans()->create([
            'nama_penemu' => $validated['nama_penemu'],
            'lokasi_penemuan' => $validated['lokasi_penemuan'],
            'keterangan' => $validated['keterangan'] ?? null,
            'waktu_lapor' => now(),
        ]);

        $recipients = collect();

        if ($barang->pic) {
            $recipients->push($barang->pic);
        }

        if ($barang->jenis_penggunaan === Barang::JENIS_BERSAMA && $barang->unit_kerja_id !== null) {
            $unitStaff = User::query()
                ->where('role', 'staf')
                ->where('unit_kerja_id', $barang->unit_kerja_id)
                ->get();

            $recipients = $recipients->merge($unitStaff);
        }

        $recipients->unique('id')->each(function (User $recipient) use ($laporan, $barang) {
            $recipient->notify(new LaporanPenemuanNotification($laporan, $barang));
        });

        return redirect()->route('publik.barang.laporan-penemuan-sukses', [
            'qr_token' => $barang->qr_token,
            'laporan_id' => $laporan->id,
        ]);
    }

    /**
     * Menampilkan halaman sukses setelah laporan penemuan berhasil disimpan.
     */
    public function showLaporanPenemuanSukses(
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

        $laporan = LaporanPenemuan::where('barang_id', $barang->id)
            ->whereKey($laporan_id)
            ->firstOrFail();

        return view('publik.laporan-penemuan-sukses', compact(
            'barang',
            'laporan'
        ));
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
     * Menampilkan halaman sukses setelah laporan kerusakan berhasil disimpan.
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
