<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class ScanQrController extends Controller
{
    public function index()
    {
        return view('staf.scan-qr');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:255'],
        ], [
            'kode.required' => 'Masukkan kode inventaris atau token QR terlebih dahulu.',
        ]);

        $keyword = trim($validated['kode']);

        $parsedUrl = parse_url($keyword);

        if (! empty($parsedUrl['path'])) {
            $segments = array_values(array_filter(
                explode('/', trim($parsedUrl['path'], '/'))
            ));

            $keyword = end($segments) ?: $keyword;
        }

        $barang = Barang::with([
            'kategori',
            'pic.unitKerja',
            'unitKerja',
        ])
            ->where('kode_inventaris', $keyword)
            ->orWhere('qr_token', $keyword)
            ->first();

        if (! $barang) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode' => 'Barang tidak ditemukan. Periksa kembali kode inventaris atau QR Code.',
                ]);
        }

        return view('staf.scan-qr', compact('barang'));
    }
}
