<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
public function index()
{
    $query = Barang::with(['pic', 'unitKerja']);

    if (request()->filled('search')) {
        $search = request('search');

        $query->where(function ($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('kode_inventaris', 'like', '%' . $search . '%');
        });
    }

    $barangs = $query
        ->latest()
        ->get()
        ->map(function ($barang) {
            return [
                'id' => $barang->id,
                'nama' => $barang->nama,
                'kode' => $barang->kode_inventaris,
                'qr_url' => route('admin.barang.qr', $barang->id),
                'pic' => $barang->pic?->name ?? 'Belum ditentukan',
                'lokasi' => $barang->unitKerja?->nama ?? '-',
                'jenis' => $barang->jenis_penggunaan,
                'kondisi' => $barang->kondisi,
                'foto_barang' => $barang->foto
                    ? asset('storage/' . $barang->foto)
                    : null,
                'foto_pic' => null,
            ];
        });

    return view('admin.katalog', compact('barangs'));
}

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        $users = User::where('role', 'staf')
            ->orderBy('name')
            ->get();

        return view('admin.tambah-barang', compact(
            'kategoris',
            'unitKerjas',
            'users'
        ));
    }

    public function edit(Barang $barang)
{
    $kategoris = Kategori::orderBy('nama')->get();
    $unitKerjas = UnitKerja::orderBy('nama')->get();

    $users = User::where('role', 'staf')
        ->orderBy('name')
        ->get();

    return view('admin.edit-barang', compact(
        'barang',
        'kategoris',
        'unitKerjas',
        'users'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_penggunaan' => [
                'required',
                Rule::in(['Individu', 'Bersama']),
            ],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'unit_kerja_id' => ['required', 'exists:unit_kerjas,id'],
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', 'staf')
                        ->where('unit_kerja_id', $request->unit_kerja_id)
                ),
            ],
            'kondisi' => [
                'required',
                Rule::in(['Baik', 'Butuh Pemeliharaan', 'Rusak']),
            ],
            'tanggal_perolehan' => ['nullable', 'date'],
            'lokasi_penempatan' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'kategori_id.required' => 'Kategori barang wajib dipilih.',
            'unit_kerja_id.required' => 'Unit kerja wajib dipilih.',
            'nama.required' => 'Nama barang wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        do {
            $kodeInventaris = 'INV-' . date('Y') . '-' . random_int(100000, 999999);
        } while (Barang::where('kode_inventaris', $kodeInventaris)->exists());

        $validated['kode_inventaris'] = $kodeInventaris;
        $validated['qr_token'] = Str::random(64);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        try {
            $barang = Barang::create($validated);
        } catch (\Throwable $exception) {
            if (!empty($validated['foto'])) {
                Storage::disk('public')->delete($validated['foto']);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.katalog')
            ->with('success', "Barang {$barang->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Barang $barang)
{
    $validated = $request->validate([
        'jenis_penggunaan' => [
            'required',
            Rule::in(['Individu', 'Bersama']),
        ],
        'kategori_id' => ['required', 'exists:kategoris,id'],
        'nama' => ['required', 'string', 'max:255'],
        'unit_kerja_id' => ['required', 'exists:unit_kerjas,id'],
        'user_id' => [
            'nullable',
            Rule::exists('users', 'id')->where(
                fn ($query) => $query
                    ->where('role', 'staf')
                    ->where('unit_kerja_id', $request->unit_kerja_id)
            ),
        ],
        'kondisi' => [
            'required',
            Rule::in(['Baik', 'Butuh Pemeliharaan', 'Rusak']),
        ],
        'lokasi_penempatan' => ['nullable', 'string', 'max:255'],
        'deskripsi' => ['nullable', 'string'],
        'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    ], [
        'kategori_id.required' => 'Kategori barang wajib dipilih.',
        'unit_kerja_id.required' => 'Unit kerja wajib dipilih.',
        'nama.required' => 'Nama barang wajib diisi.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.max' => 'Ukuran foto maksimal 5 MB.',
    ]);

    $fotoLama = $barang->foto;
    $fotoBaru = null;

    if ($request->hasFile('foto')) {
        $fotoBaru = $request->file('foto')->store('barang', 'public');
        $validated['foto'] = $fotoBaru;
    }

    try {
        $barang->update($validated);
    } catch (\Throwable $exception) {
        if ($fotoBaru) {
            Storage::disk('public')->delete($fotoBaru);
        }

        throw $exception;
    }

    if ($fotoBaru && $fotoLama) {
        Storage::disk('public')->delete($fotoLama);
    }

    return redirect()
        ->route('admin.katalog')
        ->with('success', "Barang {$barang->nama} berhasil diperbarui.");
}

public function destroy(Barang $barang)
{
    $namaBarang = $barang->nama;
    $fotoLama = $barang->foto;

    $barang->delete();

    if ($fotoLama) {
        Storage::disk('public')->delete($fotoLama);
    }

    return redirect()
        ->route('admin.katalog')
        ->with('success', "Barang {$namaBarang} berhasil dihapus.");
}
}
