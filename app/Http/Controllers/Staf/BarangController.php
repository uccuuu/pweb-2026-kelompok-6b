<?php
namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Support\Facades\Storage;


class BarangController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $barangIndividu = Barang::with(['kategori', 'pic', 'unitKerja'])
            ->where('jenis_penggunaan', Barang::JENIS_INDIVIDU)
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn ($barang) => $this->formatBarang($barang));

        $barangBersama = Barang::with(['kategori', 'pic', 'unitKerja'])
            ->where('jenis_penggunaan', Barang::JENIS_BERSAMA)
            ->where('unit_kerja_id', $user->unit_kerja_id)
            ->latest()
            ->get()
            ->map(fn ($barang) => $this->formatBarang($barang));

        return view('staf.barang-saya', compact(
            'barangIndividu',
            'barangBersama'
        ));
    }

    public function show(string $token)
{
    $barang = Barang::with(['kategori', 'pic', 'unitKerja'])
        ->where('qr_token', $token)
        ->firstOrFail();

    $tipe = $barang->jenis_penggunaan;

    return view('staf.barang-detail', [
        'barang' => $this->formatBarang($barang),
        'tipe' => $tipe,
    ]);
}

    private function formatBarang(Barang $barang): array
    {
        $pic = $barang->pic;
        $namaPic = $pic?->name ?? 'Belum ditentukan';

        $gambar = $barang->foto
            ? Storage::disk('public')->url($barang->foto)
            : 'https://placehold.co/600x400/e7eefb/474835?text=Foto+Barang';

        return [
            'nama' => $barang->nama,
            'kode' => $barang->kode_inventaris,
            'kategori' => $barang->kategori?->nama ?? 'Tanpa Kategori',
            'pic' => $namaPic,
            'jabatan' => $pic?->jabatan ?? '-',
            'inisial' => collect(explode(' ', $namaPic))
                ->filter()
                ->take(2)
                ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))
                ->implode(''),
            'kondisi' => $barang->kondisi,
            'spesifikasi' => $barang->deskripsi ?? 'Tidak ada deskripsi barang.',
            'gambar' => $gambar,
            'lokasi' => $barang->lokasi_penempatan ?? '-',
            'qr_url' => route('barang.qr.show', $barang->qr_token),
        ];
    }
}
