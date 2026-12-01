<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Services\QrCodeService;

class QrCodeController extends Controller
{
    public function show(Barang $barang, QrCodeService $qrCodeService)
    {
        return response($qrCodeService->generateSvg($barang))
            ->header('Content-Type', 'image/svg+xml');
    }
}
