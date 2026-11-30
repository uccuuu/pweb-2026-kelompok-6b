<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeController extends Controller
{
    public function show(Barang $barang)
    {
        $url = route('barang.qr.show', $barang->qr_token);

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $url,
            size: 300,
            margin: 10,
        ))->build();

        return response($result->getString())
            ->header('Content-Type', 'image/svg+xml');
    }
}
