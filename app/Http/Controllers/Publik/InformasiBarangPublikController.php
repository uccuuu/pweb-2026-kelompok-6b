<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\LaporanPenemuan;
use App\Models\User;
use App\Notifications\LaporanKerusakanNotification;
use App\Notifications\LaporanPenemuanNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class InformasiBarangPublikController extends Controller
{
    /**
     * Menampilkan halaman publik untuk memindai QR Code atau mencari barang
     * menggunakan kode inventaris/token QR tanpa login.
     */
    public function showScanPage()
    {
        return view('publik.scan');
    }

    /**
     * Mencari barang berdasarkan kode inventaris, token QR, atau URL QR publik
     * lalu mengarahkan Guest ke halaman informasi barang publik.
     */
    public function searchScan(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:255'],
        ], [
            'kode.required' => 'Masukkan kode inventaris atau hasil pindai QR terlebih dahulu.',
        ]);

        $keyword = trim($validated['kode']);
        $parsedUrl = parse_url($keyword);

        if (! empty($parsedUrl['path'])) {
            $segments = array_values(array_filter(
                explode('/', trim($parsedUrl['path'], '/'))
            ));

            $keyword = end($segments) ?: $keyword;
        }

        $barang = Barang::query()
            ->where('qr_token', $keyword)
            ->orWhere('kode_inventaris', $keyword)
            ->first();

        if (! $barang) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode' => 'Barang tidak ditemukan. Periksa kembali kode inventaris atau QR Code.',
                ]);
        }

        return redirect()->route('publik.barang.show', $barang->qr_token);
    }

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

        $laporan = DB::transaction(function () use ($barang, $validated) {
            $laporan = $barang->laporanPenemuans()->create([
                'nama_penemu' => $validated['nama_penemu'],
                'lokasi_penemuan' => $validated['lokasi_penemuan'],
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
                'waktu_lapor' => now(),
            ]);

            $laporan->statusHistories()->create([
                'status_sebelum' => null,
                'status_sesudah' => LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI,
                'catatan' => 'Laporan penemuan dikirim melalui QR publik.',
                'user_id' => null,
            ]);

            return $laporan;
        });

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

        $admins = User::query()->where('role', 'admin')->get();
        $recipients = $recipients->merge($admins);

        $recipients->unique('id')->each(function (User $recipient) use ($laporan, $barang) {
            $recipient->notify(new LaporanPenemuanNotification($laporan, $barang));
        });

        return redirect()->to(URL::temporarySignedRoute(
            'publik.barang.laporan-penemuan-sukses',
            now()->addHours(2),
            [
                'qr_token' => $barang->qr_token,
                'laporan_id' => $laporan->id,
            ]
        ));
    }

    /**
     * Menampilkan halaman sukses setelah laporan penemuan berhasil disimpan.
     * Dilindungi signed URL agar ID laporan tidak dapat dienumerasi oleh publik.
     */
    public function showLaporanPenemuanSukses(
        Request $request,
        string $qr_token,
        int $laporan_id
    ) {
        abort_unless($request->hasValidSignature(), 403);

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
        $barang = Barang::with('pic')
            ->where('qr_token', $qr_token)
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

        $authUser = auth()->user();

        $laporan = DB::transaction(function () use ($barang, $validated, $authUser) {
            $laporan = $barang->laporanKerusakans()->create([
                'user_id' => $authUser?->id,
                'nama_pelapor' => $authUser?->name ?? 'Pelapor Publik',
                'deskripsi' => $validated['deskripsi'],
                'status' => LaporanKerusakan::STATUS_BARU,
                'waktu_lapor' => now(),
            ]);

            $laporan->statusHistories()->create([
                'status_sebelum' => null,
                'status_sesudah' => LaporanKerusakan::STATUS_BARU,
                'catatan' => $authUser
                    ? 'Laporan kerusakan dikirim oleh pengguna terautentikasi.'
                    : 'Laporan kerusakan dikirim melalui QR publik.',
                'user_id' => $authUser?->id,
            ]);

            return $laporan;
        });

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

        $admins = User::query()->where('role', 'admin')->get();
        $recipients = $recipients->merge($admins);

        $recipients->unique('id')->each(function (User $recipient) use ($laporan, $barang) {
            $recipient->notify(new LaporanKerusakanNotification($laporan, $barang));
        });

        return redirect()->to(URL::temporarySignedRoute(
            'publik.barang.laporan-sukses',
            now()->addHours(2),
            [
                'qr_token' => $barang->qr_token,
                'laporan_id' => $laporan->id,
            ]
        ));
    }

    /**
     * Menampilkan halaman sukses setelah laporan kerusakan berhasil disimpan.
     * Dilindungi signed URL agar ID laporan tidak dapat dienumerasi oleh publik.
     */
    public function showLaporanSukses(
        Request $request,
        string $qr_token,
        int $laporan_id
    ) {
        abort_unless($request->hasValidSignature(), 403);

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
