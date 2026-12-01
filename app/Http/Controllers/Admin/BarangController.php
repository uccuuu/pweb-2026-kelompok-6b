<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;



class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['pic', 'unitKerja']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);

            $query->where(function ($q) use ($escaped) {
                $q->whereRaw("nama LIKE ? ESCAPE '!'", ["%{$escaped}%"])
                    ->orWhereRaw("kode_inventaris LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            });
        }

        if (in_array($request->input('jenis_penggunaan'), [Barang::JENIS_INDIVIDU, Barang::JENIS_BERSAMA], true)) {
            $query->where('jenis_penggunaan', $request->input('jenis_penggunaan'));
        }

        if ($request->filled('unit_kerja')) {
            $unitKerja = (string) $request->input('unit_kerja');
            $query->whereHas('unitKerja', fn ($q) => $q->where('nama', $unitKerja));
        }

        if (in_array($request->input('kondisi'), ['Baik', 'Butuh Pemeliharaan', 'Rusak'], true)) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        $barangs = $query
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(function ($barang) {
                return [
                    'id' => $barang->id,
                    'nama' => $barang->nama,
                    'kode' => $barang->kode_inventaris,
                    'qr_url' => route('admin.barang.qr', $barang->id),
                    'pic' => $barang->pic?->name ?? 'Belum ditentukan',
                    'lokasi' => $barang->unitKerja?->nama ?? '-',
                    'jenis' => $barang->jenis_penggunaan,
                    'kondisi' => $barang->kondisi,
                    'foto_barang' => $barang->foto_url,
                    'foto_pic' => $barang->pic?->foto
                        ? asset('storage/' . $barang->pic->foto)
                        : null,
                ];
            });

        $daftarUnit = UnitKerja::orderBy('nama')->pluck('nama');
        $daftarJenis = collect([Barang::JENIS_INDIVIDU, Barang::JENIS_BERSAMA]);
        $daftarKondisi = collect(['Baik', 'Butuh Pemeliharaan', 'Rusak']);

        return view('admin.katalog', compact(
            'barangs',
            'daftarUnit',
            'daftarJenis',
            'daftarKondisi'
        ));
    }

    public function create()
{
    $kategoris = Kategori::orderBy('nama')->get();
    $unitKerjas = UnitKerja::orderBy('nama')->get();

    $users = User::where('role', 'staf')
        ->orderBy('name')
        ->get();

    $tahun = now()->year;

    $nomorTerakhir = DB::table('inventaris_sequences')
        ->where('tahun', $tahun)
        ->value('nomor_terakhir') ?? 0;

    $kodeInventaris = sprintf(
        'INV-%d-%03d',
        $tahun,
        $nomorTerakhir + 1
    );

    return view('admin.tambah-barang', compact(
        'kategoris',
        'unitKerjas',
        'users',
        'kodeInventaris'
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
            'required_if:jenis_penggunaan,Individu',
            'nullable',
            Rule::exists('users', 'id')->where(
                fn ($query) => $query
                    ->where('role', 'staf')
                    ->where('unit_kerja_id', $request->unit_kerja_id)
            ),
        ],
        'no_wa_pic' => [
            'required_if:jenis_penggunaan,Individu',
            'nullable',
            'string',
            'max:20',
            'regex:/^[0-9+\-\s()]{8,20}$/',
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
        'user_id.required_if' => 'PIC wajib dipilih untuk penggunaan individu.',
        'no_wa_pic.required_if' => 'Nomor WhatsApp PIC wajib diisi untuk penggunaan individu.',
        'no_wa_pic.regex' => 'Nomor WhatsApp PIC tidak valid.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.max' => 'Ukuran foto maksimal 5 MB.',
    ]);

    $fotoPath = null;

    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('barang', 'public');
        $validated['foto'] = $fotoPath;
    }

    try {
        $barang = DB::transaction(function () use ($validated) {
            $tahun = now()->year;

            DB::table('inventaris_sequences')->upsert(
                [[
                    'tahun' => $tahun,
                    'nomor_terakhir' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]],
                ['tahun'],
                ['tahun']
            );

            $sequence = DB::table('inventaris_sequences')
                ->where('tahun', $tahun)
                ->lockForUpdate()
                ->first();

            $nomorBerikutnya = $sequence->nomor_terakhir + 1;

            DB::table('inventaris_sequences')
                ->where('tahun', $tahun)
                ->update([
                    'nomor_terakhir' => $nomorBerikutnya,
                    'updated_at' => now(),
                ]);

            $validated['kode_inventaris'] = sprintf(
                'INV-%d-%03d',
                $tahun,
                $nomorBerikutnya
            );

            $validated['qr_token'] = Str::random(64);

            return Barang::create($validated);
        }, 5);
    } catch (\Throwable $exception) {
        if ($fotoPath) {
            Storage::disk('public')->delete($fotoPath);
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
                Rule::in([Barang::JENIS_INDIVIDU, Barang::JENIS_BERSAMA]),
            ],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'unit_kerja_id' => ['required', 'exists:unit_kerjas,id'],
            'user_id' => [
                'required_if:jenis_penggunaan,' . Barang::JENIS_INDIVIDU,
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', 'staf')
                        ->where('unit_kerja_id', $request->unit_kerja_id)
                ),
            ],
            'no_wa_pic' => [
                'required_if:jenis_penggunaan,' . Barang::JENIS_INDIVIDU,
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]{8,20}$/',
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
            'user_id.required_if' => 'PIC wajib dipilih untuk penggunaan individu.',
            'no_wa_pic.required_if' => 'Nomor WhatsApp PIC wajib diisi untuk penggunaan individu.',
            'no_wa_pic.regex' => 'Nomor WhatsApp PIC tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($validated['jenis_penggunaan'] === Barang::JENIS_BERSAMA) {
            $validated['user_id'] = null;
            $validated['no_wa_pic'] = null;
        }

        $fotoLama = $barang->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('barang', 'public');
            $validated['foto'] = $fotoBaru;
        } else {
            unset($validated['foto']);
        }

        try {
            $barang->update($validated);
        } catch (\Throwable $exception) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $exception;
        }

        if ($fotoBaru && $fotoLama && ! Barang::isExternalUrl($fotoLama)) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.katalog')
            ->with('success', "Barang {$barang->nama} berhasil diperbarui.");
    }

public function destroy(Barang $barang)
{
    if ($barang->mutasiBarangs()->exists()) {
        return redirect()
            ->back()
            ->with('error', "Barang \"{$barang->nama}\" tidak dapat dihapus karena sudah memiliki riwayat mutasi.");
    }

    $namaBarang = $barang->nama;
    $fotoLama = $barang->foto;

    $barang->delete();

    if ($fotoLama && ! Barang::isExternalUrl($fotoLama)) {
        Storage::disk('public')->delete($fotoLama);
    }

    return redirect()
        ->route('admin.katalog')
        ->with('success', "Barang {$namaBarang} berhasil dihapus.");
}
}
