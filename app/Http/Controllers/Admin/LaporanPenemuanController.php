<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanPenemuan;
use App\Models\UnitKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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

        $status = $request->query('status', '');
        $status = is_string($status) && in_array($status, LaporanPenemuan::allStatuses(), true)
            ? $status
            : '';

        $query = LaporanPenemuan::with([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
            'penangan',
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

        if ($status !== '') {
            $query->where('status', $status);
        }

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalLaporan = LaporanPenemuan::count();
        $menungguVerifikasi = LaporanPenemuan::where('status', LaporanPenemuan::STATUS_MENUNGGU_VERIFIKASI)->count();
        $unitKerjas = UnitKerja::orderBy('nama')->get();
        $statuses = LaporanPenemuan::allStatuses();

        return view('admin.laporan-penemuan', compact(
            'laporans',
            'totalLaporan',
            'menungguVerifikasi',
            'unitKerjas',
            'statuses',
            'q',
            'unitKerjaId',
            'status'
        ));
    }

    /**
     * Menampilkan halaman detail laporan penemuan beserta riwayat status.
     */
    public function show(LaporanPenemuan $laporanPenemuan): View
    {
        $laporanPenemuan->load([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
            'penangan',
            'statusHistories.user',
        ]);

        return view('admin.laporan-penemuan-detail', [
            'laporan' => $laporanPenemuan,
            'isAdmin' => true,
            'backUrl' => route('admin.laporan-penemuan'),
            'statusActionUrl' => route('admin.laporan-penemuan.status', $laporanPenemuan),
        ]);
    }

    /**
     * Memperbarui status laporan penemuan sesuai alur yang diizinkan.
     */
    public function updateStatus(Request $request, LaporanPenemuan $laporanPenemuan): RedirectResponse
    {
        $request->merge([
            'catatan' => is_string($request->input('catatan'))
                ? trim($request->input('catatan'))
                : $request->input('catatan'),
        ]);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(LaporanPenemuan::allStatuses())],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status tujuan tidak valid.',
            'catatan.max' => 'Catatan penanganan maksimal 2.000 karakter.',
        ]);

        $targetStatus = $validated['status'];
        $catatan = $validated['catatan'] !== '' ? $validated['catatan'] : null;

        if (! $laporanPenemuan->canTransitionTo($targetStatus)) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => "Perubahan status dari \"{$laporanPenemuan->status}\" ke \"{$targetStatus}\" tidak sesuai alur penanganan.",
                ]);
        }

        if (LaporanPenemuan::requiresNoteForStatus($targetStatus) && ($catatan === null || mb_strlen($catatan) < 5)) {
            $pesan = $targetStatus === LaporanPenemuan::STATUS_DITOLAK
                ? 'Alasan penolakan wajib diisi minimal 5 karakter.'
                : 'Catatan hasil akhir wajib diisi minimal 5 karakter saat menyelesaikan laporan.';

            return back()
                ->withInput()
                ->withErrors(['catatan' => $pesan]);
        }

        $statusSebelum = $laporanPenemuan->status;
        $user = auth()->user();

        DB::transaction(function () use ($laporanPenemuan, $statusSebelum, $targetStatus, $catatan, $user) {
            $laporanPenemuan->update([
                'status' => $targetStatus,
                'catatan_penanganan' => $catatan ?? $laporanPenemuan->catatan_penanganan,
                'ditangani_oleh' => $user->id,
                'ditangani_pada' => now(),
            ]);

            $laporanPenemuan->statusHistories()->create([
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => $targetStatus,
                'catatan' => $catatan,
                'user_id' => $user->id,
            ]);
        });

        return redirect()
            ->route('admin.laporan-penemuan.show', $laporanPenemuan)
            ->with('success', "Status laporan penemuan berhasil diperbarui menjadi \"{$targetStatus}\".");
    }
}
