<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UnitKerjaRequest;
use App\Models\UnitKerja;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitKerjaController extends Controller
{
    /**
     * Menampilkan daftar unit kerja dengan pencarian, jumlah relasi, dan pagination.
     */
    public function index(Request $request): View
    {
        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $query = UnitKerja::query()
            ->withCount(['users', 'barangs'])
            ->orderBy('nama');

        if ($q !== '') {
            // Gunakan ESCAPE '!' agar wildcard LIKE bekerja konsisten di SQLite maupun MySQL.
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
            $query->whereRaw("nama LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
        }

        $unitKerjas = $query->paginate(10)->withQueryString();

        return view('admin.unit-kerja.index', [
            'unitKerjas' => $unitKerjas,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah unit kerja.
     */
    public function create(): View
    {
        return view('admin.unit-kerja.create');
    }

    /**
     * Menyimpan unit kerja baru.
     */
    public function store(UnitKerjaRequest $request): RedirectResponse
    {
        $unitKerja = UnitKerja::create($request->validated());

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', "Unit kerja \"{$unitKerja->nama}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir ubah unit kerja.
     */
    public function edit(UnitKerja $unitKerja): View
    {
        return view('admin.unit-kerja.edit', [
            'unitKerja' => $unitKerja,
        ]);
    }

    /**
     * Memperbarui data unit kerja yang ada.
     */
    public function update(UnitKerjaRequest $request, UnitKerja $unitKerja): RedirectResponse
    {
        $unitKerja->update($request->validated());

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', "Unit kerja \"{$unitKerja->nama}\" berhasil diperbarui.");
    }

    /**
     * Menghapus unit kerja jika tidak lagi memiliki pengguna atau barang terkait.
     */
    public function destroy(UnitKerja $unitKerja): RedirectResponse
    {
        $unitKerja->loadCount(['users', 'barangs']);

        if ($unitKerja->users_count > 0 || $unitKerja->barangs_count > 0) {
            return redirect()
                ->back()
                ->with('error', $this->buildRestrictedDeleteMessage($unitKerja));
        }

        $nama = $unitKerja->nama;

        try {
            $unitKerja->delete();
        } catch (QueryException) {
            // Pengaman jika terjadi race condition antara pengecekan relasi dan delete() di DB.
            $unitKerja->loadCount(['users', 'barangs']);

            return redirect()
                ->back()
                ->with('error', $this->buildRestrictedDeleteMessage($unitKerja));
        }

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', "Unit kerja \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Menyusun pesan error saat unit kerja masih terikat pada pengguna atau barang.
     */
    private function buildRestrictedDeleteMessage(UnitKerja $unitKerja): string
    {
        return "Unit kerja \"{$unitKerja->nama}\" tidak dapat dihapus karena masih digunakan oleh {$unitKerja->users_count} pengguna dan {$unitKerja->barangs_count} barang.";
    }
}
