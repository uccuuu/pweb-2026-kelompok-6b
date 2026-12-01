<?php
namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class BarangController extends Controller
{
    /**
     * Menampilkan daftar seluruh inventaris secara read-only untuk Staf (UC-11).
     */
    public function katalog(Request $request)
    {
        $query = Barang::with(['kategori', 'pic', 'unitKerja']);

        if ($request->filled('search')) {
            $search = mb_substr(trim((string) $request->input('search')), 0, 100);
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);

            $query->where(function ($q) use ($escaped) {
                $q->whereRaw("nama LIKE ? ESCAPE '!'", ["%{$escaped}%"])
                    ->orWhereRaw("kode_inventaris LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', (int) $request->input('kategori_id'));
        }

        if ($request->filled('unit_kerja')) {
            $unitKerja = (string) $request->input('unit_kerja');
            $query->whereHas('unitKerja', fn ($q) => $q->where('nama', $unitKerja));
        }

        if (in_array($request->input('jenis_penggunaan'), [Barang::JENIS_INDIVIDU, Barang::JENIS_BERSAMA], true)) {
            $query->where('jenis_penggunaan', $request->input('jenis_penggunaan'));
        }

        if (in_array($request->input('kondisi'), ['Baik', 'Butuh Pemeliharaan', 'Rusak'], true)) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        $barangs = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Barang $barang) => $this->formatBarang($barang));

        $daftarKategori = Kategori::orderBy('nama')->get(['id', 'nama']);
        $daftarUnit = UnitKerja::orderBy('nama')->pluck('nama');
        $daftarJenis = collect([Barang::JENIS_INDIVIDU, Barang::JENIS_BERSAMA]);
        $daftarKondisi = collect(['Baik', 'Butuh Pemeliharaan', 'Rusak']);

        return view('staf.inventaris', compact(
            'barangs',
            'daftarKategori',
            'daftarUnit',
            'daftarJenis',
            'daftarKondisi'
        ));
    }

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

    public function downloadQr(Barang $barang, QrCodeService $qrCodeService)
    {
        $user = auth()->user();

        $isAuthorized = $barang->jenis_penggunaan === Barang::JENIS_INDIVIDU
            ? (int) $barang->user_id === (int) $user->id
            : $user->unit_kerja_id !== null && (int) $barang->unit_kerja_id === (int) $user->unit_kerja_id;

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki izin untuk mengunduh QR Code barang ini.');
        }

        $safeKode = preg_replace('/[^A-Za-z0-9_-]/', '-', $barang->kode_inventaris);

        return response($qrCodeService->generateSvg($barang))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', "attachment; filename=\"qr-{$safeKode}.svg\"");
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
            'unit_kerja' => $barang->unitKerja?->nama ?? '-',
            'jenis' => $barang->jenis_penggunaan ?? Barang::JENIS_INDIVIDU,
            'qr_url' => route('publik.barang.show', $barang->qr_token),
            'qr_download_url' => route('staf.barang.qr', $barang->id),
        ];
    }
}
