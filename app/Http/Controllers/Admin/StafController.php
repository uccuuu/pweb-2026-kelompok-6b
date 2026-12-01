<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StafRequest;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StafController extends Controller
{
    /**
     * Menampilkan daftar akun Staf dengan pencarian, filter unit kerja, dan pagination.
     */
    public function index(Request $request): View
    {
        $rawQuery = $request->query('q', '');
        $q = is_string($rawQuery) ? mb_substr(trim($rawQuery), 0, 100) : '';

        $unitKerjaId = $request->filled('unit_kerja_id')
            ? (int) $request->query('unit_kerja_id')
            : null;

        $query = User::query()
            ->where('role', 'staf')
            ->with('unitKerja')
            ->withCount('barangs')
            ->orderBy('name');

        if ($q !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);
            $pattern = "%{$escaped}%";

            $query->where(function ($subQuery) use ($pattern) {
                $subQuery->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("email LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("jabatan LIKE ? ESCAPE '!'", [$pattern]);
            });
        }

        if ($unitKerjaId !== null && $unitKerjaId > 0) {
            $query->where('unit_kerja_id', $unitKerjaId);
        }

        $stafs = $query->paginate(10)->withQueryString();
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.staf.index', compact(
            'stafs',
            'unitKerjas',
            'q',
            'unitKerjaId'
        ));
    }

    /**
     * Menampilkan formulir tambah akun Staf baru.
     */
    public function create(): View
    {
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.staf.create', compact('unitKerjas'));
    }

    /**
     * Menyimpan akun Staf baru (role selalu dikunci ke 'staf').
     */
    public function store(StafRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $staf = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staf',
            'unit_kerja_id' => $validated['unit_kerja_id'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
        ]);

        return redirect()
            ->route('admin.staf.index')
            ->with('success', "Akun staf \"{$staf->name}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit akun Staf.
     */
    public function edit(User $staf): View
    {
        $this->ensureTargetIsStaf($staf);

        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('admin.staf.edit', compact('staf', 'unitKerjas'));
    }

    /**
     * Memperbarui data akun Staf tanpa mengubah role maupun password lama.
     */
    public function update(StafRequest $request, User $staf): RedirectResponse
    {
        $this->ensureTargetIsStaf($staf);

        $validated = $request->validated();

        $staf->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'unit_kerja_id' => $validated['unit_kerja_id'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
        ]);

        return redirect()
            ->route('admin.staf.index')
            ->with('success', "Data staf \"{$staf->name}\" berhasil diperbarui.");
    }

    /**
     * Menghapus akun Staf jika tidak masih menjadi PIC barang.
     */
    public function destroy(User $staf): RedirectResponse
    {
        $this->ensureTargetIsStaf($staf);

        $staf->loadCount('barangs');

        if ($staf->barangs_count > 0) {
            return redirect()
                ->back()
                ->with('error', "Akun staf \"{$staf->name}\" tidak dapat dihapus karena masih menjadi penanggung jawab untuk {$staf->barangs_count} barang.");
        }

        $nama = $staf->name;
        $staf->delete();

        return redirect()
            ->route('admin.staf.index')
            ->with('success', "Akun staf \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Mencegah Admin mengubah atau menghapus akun Admin melalui manajemen Staf.
     */
    private function ensureTargetIsStaf(User $user): void
    {
        if (! $user->isStaf()) {
            abort(403, 'Akun Admin tidak dapat dikelola melalui menu manajemen Staf.');
        }
    }
}
