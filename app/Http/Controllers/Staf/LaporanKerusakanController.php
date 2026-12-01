<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanKerusakanController extends Controller
{
    /**
     * Menampilkan daftar laporan kerusakan untuk barang individu milik Staf
     * dan barang bersama dalam unit kerja miliknya.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $rawStatus = is_string($request->query('status', '')) ? trim($request->query('status', '')) : '';
        $normalizedFilterStatus = $rawStatus !== '' ? LaporanKerusakan::normalizeStatus($rawStatus) : '';
        $statusFilter = in_array($normalizedFilterStatus, LaporanKerusakan::allStatuses(), true)
            ? $normalizedFilterStatus
            : '';

        $query = LaporanKerusakan::with([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
            'pelapor',
            'penangan',
        ])->visibleToStaf($user);

        if ($q !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
            $pattern = "%{$escaped}%";

            $query->where(function ($subQuery) use ($pattern) {
                $subQuery->whereRaw("nama_pelapor LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("deskripsi LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('barang', function ($barangQuery) use ($pattern) {
                        $barangQuery->whereRaw("nama LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("kode_inventaris LIKE ? ESCAPE '!'", [$pattern]);
                    });
            });
        }

        if ($statusFilter !== '') {
            if ($statusFilter === LaporanKerusakan::STATUS_DITINJAU) {
                $query->whereIn('status', [
                    LaporanKerusakan::STATUS_DITINJAU,
                    LaporanKerusakan::STATUS_DITANDAI,
                ]);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        $laporans = $query
            ->orderByDesc('waktu_lapor')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = LaporanKerusakan::allStatuses();

        return view('staf.laporan-kerusakan', compact('laporans', 'q', 'statusFilter', 'statuses'));
    }

    public function show(LaporanKerusakan $laporanKerusakan): View
    {
        $laporanKerusakan->load([
            'barang.unitKerja',
            'barang.pic',
            'barang.kategori',
            'pelapor',
            'penangan',
            'statusHistories.user',
        ]);

        abort_unless($laporanKerusakan->canBeAccessedBy(auth()->user()), 403);

        return view('staf.laporan-kerusakan-detail', [
            'laporan' => $laporanKerusakan,
            'isAdmin' => false,
            'backUrl' => route('staf.laporan-kerusakan'),
            'statusActionUrl' => route('staf.laporan-kerusakan.status', $laporanKerusakan),
        ]);
    }

    public function updateStatus(Request $request, LaporanKerusakan $laporanKerusakan): RedirectResponse
    {
        $laporanKerusakan->load('barang');
        abort_unless($laporanKerusakan->canBeAccessedBy(auth()->user()), 403);

        $request->merge([
            'catatan' => is_string($request->input('catatan'))
                ? trim($request->input('catatan'))
                : $request->input('catatan'),
        ]);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(LaporanKerusakan::allStatuses())],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status tujuan tidak valid.',
            'catatan.max' => 'Catatan penanganan maksimal 2.000 karakter.',
        ]);

        $targetStatus = $validated['status'];
        $catatan = $validated['catatan'] !== '' ? $validated['catatan'] : null;

        if (! $laporanKerusakan->canTransitionTo($targetStatus)) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => "Perubahan status dari \"{$laporanKerusakan->normalized_status}\" ke \"{$targetStatus}\" tidak sesuai alur penanganan.",
                ]);
        }

        if (LaporanKerusakan::requiresNoteForStatus($targetStatus) && ($catatan === null || mb_strlen($catatan) < 5)) {
            $pesan = $targetStatus === LaporanKerusakan::STATUS_DITOLAK
                ? 'Alasan penolakan wajib diisi minimal 5 karakter.'
                : 'Catatan hasil akhir wajib diisi minimal 5 karakter saat menyelesaikan laporan.';

            return back()
                ->withInput()
                ->withErrors(['catatan' => $pesan]);
        }

        $statusSebelum = $laporanKerusakan->normalized_status;
        $user = auth()->user();

        DB::transaction(function () use ($laporanKerusakan, $statusSebelum, $targetStatus, $catatan, $user) {
            $laporanKerusakan->update([
                'status' => $targetStatus,
                'catatan_penanganan' => $catatan ?? $laporanKerusakan->catatan_penanganan,
                'ditangani_oleh' => $user->id,
                'ditangani_pada' => now(),
            ]);

            $laporanKerusakan->statusHistories()->create([
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => $targetStatus,
                'catatan' => $catatan,
                'user_id' => $user->id,
            ]);
        });

        return redirect()
            ->route('staf.laporan-kerusakan.show', $laporanKerusakan)
            ->with('success', "Status laporan kerusakan berhasil diperbarui menjadi \"{$targetStatus}\".");
    }
}
