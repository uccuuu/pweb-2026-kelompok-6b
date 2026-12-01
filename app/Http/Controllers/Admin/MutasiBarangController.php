<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\MutasiBarang;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MutasiBarangController extends Controller
{
    /**
     * Menampilkan daftar riwayat mutasi barang antar-Unit Kerja.
     */
    public function index(Request $request): View
    {
        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $unitKerjaId = $request->filled('unit_kerja_id')
            ? (int) $request->query('unit_kerja_id')
            : null;

        $query = MutasiBarang::with([
            'barang',
            'unitAsal',
            'unitTujuan',
            'picAsal',
            'picTujuan',
            'petugas',
        ]);

        if ($q !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
            $pattern = "%{$escaped}%";

            $query->where(function ($subQuery) use ($pattern) {
                $subQuery->whereRaw("kode_inventaris LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("nama_barang LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("unit_asal_nama LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("unit_tujuan_nama LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("pic_asal_nama LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("pic_tujuan_nama LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("keterangan LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("petugas_nama LIKE ? ESCAPE '!'", [$pattern]);
            });
        }

        if ($unitKerjaId !== null && $unitKerjaId > 0) {
            $query->where(function ($unitQuery) use ($unitKerjaId) {
                $unitQuery->where('unit_asal_id', $unitKerjaId)
                    ->orWhere('unit_tujuan_id', $unitKerjaId);
            });
        }

        $mutasis = $query
            ->orderByDesc('tanggal_mutasi')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalMutasi = MutasiBarang::count();
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.mutasi-barang.index', compact(
            'mutasis',
            'totalMutasi',
            'unitKerjas',
            'q',
            'unitKerjaId'
        ));
    }

    /**
     * Menampilkan form pencatatan mutasi barang antar-Unit Kerja.
     */
    public function create(Request $request): View
    {
        $barangs = Barang::with(['unitKerja', 'pic'])
            ->orderBy('kode_inventaris')
            ->get();

        $unitKerjas = UnitKerja::orderBy('nama')->get();

        $stafs = User::query()
            ->where('role', 'staf')
            ->orderBy('name')
            ->get(['id', 'name', 'unit_kerja_id', 'jabatan']);

        $selectedBarangId = $request->filled('barang_id')
            ? (int) $request->query('barang_id')
            : null;

        return view('admin.mutasi-barang.create', compact(
            'barangs',
            'unitKerjas',
            'stafs',
            'selectedBarangId'
        ));
    }

    /**
     * Memindahkan satu aset barang secara penuh ke Unit Kerja tujuan
     * dan mencatat riwayat mutasi dalam satu transaksi database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'keterangan' => is_string($request->input('keterangan'))
                ? trim($request->input('keterangan'))
                : $request->input('keterangan'),
        ]);

        $validated = $request->validate([
            'barang_id' => ['required', 'integer', 'exists:barangs,id'],
            'unit_tujuan_id' => ['required', 'integer', 'exists:unit_kerjas,id'],
            'pic_tujuan_id' => ['nullable', 'integer', 'exists:users,id'],
            'keterangan' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'barang_id.required' => 'Barang yang akan dimutasi wajib dipilih.',
            'barang_id.exists' => 'Barang tidak ditemukan.',
            'unit_tujuan_id.required' => 'Unit Kerja tujuan wajib dipilih.',
            'unit_tujuan_id.exists' => 'Unit Kerja tujuan tidak valid.',
            'keterangan.required' => 'Alasan / keterangan mutasi wajib diisi.',
            'keterangan.min' => 'Keterangan mutasi minimal 5 karakter.',
            'keterangan.max' => 'Keterangan mutasi maksimal 2.000 karakter.',
        ]);

        $barang = Barang::with(['unitKerja', 'pic'])->findOrFail($validated['barang_id']);
        $unitTujuan = UnitKerja::findOrFail($validated['unit_tujuan_id']);

        if ((int) $barang->unit_kerja_id === (int) $unitTujuan->id) {
            return back()
                ->withInput()
                ->withErrors([
                    'unit_tujuan_id' => 'Unit Kerja tujuan harus berbeda dari Unit Kerja asal barang.',
                ]);
        }

        $picTujuan = null;

        if ($barang->jenis_penggunaan === Barang::JENIS_INDIVIDU) {
            $request->validate([
                'pic_tujuan_id' => [
                    'required',
                    'integer',
                    Rule::exists('users', 'id')->where(
                        fn ($query) => $query
                            ->where('role', 'staf')
                            ->where('unit_kerja_id', $unitTujuan->id)
                    ),
                ],
            ], [
                'pic_tujuan_id.required' => 'Barang berjenis Individu wajib memilih PIC baru dari Unit Kerja tujuan.',
                'pic_tujuan_id.exists' => 'PIC tujuan harus merupakan akun Staf yang terdaftar pada Unit Kerja tujuan.',
            ]);

            $picTujuan = User::findOrFail($request->input('pic_tujuan_id'));
        }

        $admin = auth()->user();

        DB::transaction(function () use ($barang, $unitTujuan, $picTujuan, $validated, $admin) {
            $unitAsal = $barang->unitKerja;
            $picAsal = $barang->pic;

            $barangUpdate = [
                'unit_kerja_id' => $unitTujuan->id,
            ];

            if ($barang->jenis_penggunaan === Barang::JENIS_INDIVIDU && $picTujuan) {
                $barangUpdate['user_id'] = $picTujuan->id;
                $barangUpdate['no_wa_pic'] = $picTujuan->nomor_whatsapp ?: $barang->no_wa_pic;
            } else {
                $barangUpdate['user_id'] = null;
                $barangUpdate['no_wa_pic'] = null;
            }

            $barang->update($barangUpdate);

            MutasiBarang::create([
                'barang_id' => $barang->id,
                'kode_inventaris' => $barang->kode_inventaris,
                'nama_barang' => $barang->nama,
                'unit_asal_id' => $unitAsal?->id,
                'unit_asal_nama' => $unitAsal?->nama ?? 'Belum ditentukan',
                'unit_tujuan_id' => $unitTujuan->id,
                'unit_tujuan_nama' => $unitTujuan->nama,
                'pic_asal_id' => $picAsal?->id,
                'pic_asal_nama' => $picAsal?->name,
                'pic_tujuan_id' => $picTujuan?->id,
                'pic_tujuan_nama' => $picTujuan?->name,
                'tanggal_mutasi' => now(),
                'keterangan' => $validated['keterangan'],
                'user_id' => $admin->id,
                'petugas_nama' => $admin->name,
            ]);
        });

        return redirect()
            ->route('admin.mutasi-barang.index')
            ->with('success', "Mutasi barang \"{$barang->nama}\" ({$barang->kode_inventaris}) ke {$unitTujuan->nama} berhasil dicatat.");
    }
}
