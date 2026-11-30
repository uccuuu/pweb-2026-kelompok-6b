<?php

namespace App\Http\Controllers\Admin;

use App\Models\UnitKerja;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori dengan pencarian, jumlah barang, dan pagination.
     */
    public function index(Request $request): View
{
    $rawQuery = $request->query('q', '');
    $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

    $query = Kategori::query()
        ->withCount('barangs')
        ->orderBy('nama');

    if ($q !== '') {
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
        $query->whereRaw("nama LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
    }

    $kategoris = $query->paginate(10)->withQueryString();

    $unitKerjas = UnitKerja::query()
        ->withCount(['users', 'barangs'])
        ->orderBy('nama')
        ->get();

    return view('admin.kategori', [
        'kategoris' => $kategoris,
        'unitKerjas' => $unitKerjas,
        'q' => $q,
    ]);
}

    /**
     * Menampilkan formulir tambah kategori.
     */
    public function create(): View
    {
        return view('admin.kategori.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(KategoriRequest $request): RedirectResponse
    {
        $kategori = Kategori::create($request->validated());

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir ubah kategori.
     */
    public function edit(Kategori $kategori): View
    {
        return view('admin.kategori.edit', [
            'kategori' => $kategori,
        ]);
    }

    /**
     * Memperbarui data kategori yang ada.
     */
    public function update(KategoriRequest $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil diperbarui.");
    }

    /**
     * Menghapus kategori jika tidak lagi digunakan oleh barang.
     */
    public function destroy(Kategori $kategori): RedirectResponse
    {
        $kategori->loadCount('barangs');

        if ($kategori->barangs_count > 0) {
            return redirect()
                ->back()
                ->with('error', $this->buildRestrictedDeleteMessage($kategori));
        }

        $nama = $kategori->nama;

        try {
            $kategori->delete();
        } catch (QueryException $e) {
            // Pengaman race condition: muat ulang relasi, lempar ulang jika penyebabnya bukan FK.
            $kategori->loadCount('barangs');

            if ($kategori->barangs_count === 0) {
                throw $e;
            }

            return redirect()
                ->back()
                ->with('error', $this->buildRestrictedDeleteMessage($kategori));
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Menyusun pesan error saat kategori masih digunakan oleh barang.
     */
    private function buildRestrictedDeleteMessage(Kategori $kategori): string
    {
        return "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih digunakan oleh {$kategori->barangs_count} barang.";
    }
}
