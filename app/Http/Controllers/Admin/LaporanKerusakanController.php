<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\UnitKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanKerusakanController extends Controller
{
    public function index(Request $request): View
    {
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
            'pelapor',
            'penangan',
        ]);

        // Pencarian aman dengan escaping wildcard LIKE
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

        // Filter status laporan (termasuk kompatibilitas status lama 'Ditandai' -> 'Ditinjau')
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

        // Filter unit kerja
        $query->when($request->filled('unit_kerja_id'), function ($qBuilder) use ($request) {
            $qBuilder->whereHas('barang', function ($barangQuery) use ($request) {
                $barangQuery->where('unit_kerja_id', (int) $request->unit_kerja_id);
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
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Statistik laporan
        $totalLaporan = LaporanKerusakan::count();
        $laporanBaru = LaporanKerusakan::where('status', LaporanKerusakan::STATUS_BARU)->count();
        $laporanPublik = LaporanKerusakan::whereNull('user_id')->count();
        $laporanStaf = LaporanKerusakan::whereNotNull('user_id')->count();
        $unitKerjas = UnitKerja::orderBy('nama')->get();
        $statuses = LaporanKerusakan::allStatuses();

        return view('admin.laporan-kerusakan', compact(
            'laporans',
            'totalLaporan',
            'laporanBaru',
            'laporanPublik',
            'laporanStaf',
            'unitKerjas',
            'statuses',
            'q',
            'statusFilter'
        ));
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

        return view('admin.laporan-kerusakan-detail', [
            'laporan' => $laporanKerusakan,
            'isAdmin' => true,
            'backUrl' => route('admin.laporan-kerusakan'),
            'statusActionUrl' => route('admin.laporan-kerusakan.status', $laporanKerusakan),
        ]);
    }

    public function updateStatus(Request $request, LaporanKerusakan $laporanKerusakan): RedirectResponse
    {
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
            ->route('admin.laporan-kerusakan.show', $laporanKerusakan)
            ->with('success', "Status laporan kerusakan berhasil diperbarui menjadi \"{$targetStatus}\".");
    }
}
