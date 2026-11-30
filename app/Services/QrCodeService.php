<?php

namespace App\Services;

use App\Models\Barang;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeService
{
    /**
     * Menghasilkan gambar QR Code berformat SVG yang mengarah ke halaman publik barang.
     */
    public function generateSvg(Barang $barang): string
    {
        $url = route('publik.barang.show', $barang->qr_token);

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $url,
            size: 300,
            margin: 10,
        ))->build();

        return $result->getString();
    }
}
