<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\LaporanPenemuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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

        $status = $request->query('status', '');
        $status = is_string($status) && in_array($status, LaporanPenemuan::allStatuses(), true)
            ? $status
            : '';

        $query = LaporanPenemuan::with([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
            'penangan',
        ])->visibleToStaf($user);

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

        if ($status !== '') {
            $query->where('status', $status);
        }

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = LaporanPenemuan::allStatuses();

        return view('staf.laporan-penemuan', compact('laporans', 'q', 'status', 'statuses'));
    }

    /**
     * Menampilkan detail laporan penemuan milik tanggung jawab Staf.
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

        abort_unless($laporanPenemuan->canBeAccessedBy(auth()->user()), 403);

        return view('staf.laporan-penemuan-detail', [
            'laporan' => $laporanPenemuan,
            'isAdmin' => false,
            'backUrl' => route('staf.laporan-penemuan'),
            'statusActionUrl' => route('staf.laporan-penemuan.status', $laporanPenemuan),
        ]);
    }

    /**
     * Memperbarui status laporan penemuan oleh Staf PIC / unit terkait.
     */
    public function updateStatus(Request $request, LaporanPenemuan $laporanPenemuan): RedirectResponse
    {
        $laporanPenemuan->load('barang');
        abort_unless($laporanPenemuan->canBeAccessedBy(auth()->user()), 403);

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
            ->route('staf.laporan-penemuan.show', $laporanPenemuan)
            ->with('success', "Status laporan penemuan berhasil diperbarui menjadi \"{$targetStatus}\".");
    }
}
