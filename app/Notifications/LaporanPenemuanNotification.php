<?php

namespace App\Notifications;

use App\Models\Barang;
use App\Models\LaporanPenemuan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LaporanPenemuanNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly LaporanPenemuan $laporan,
        private readonly Barang $barang,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'jenis_laporan' => 'penemuan',
            'laporan_id' => $this->laporan->id,
            'barang_id' => $this->barang->id,
            'kode_inventaris' => $this->barang->kode_inventaris,
            'nama_barang' => $this->barang->nama,
            'nama_penemu' => $this->laporan->nama_penemu,
            'lokasi_penemuan' => $this->laporan->lokasi_penemuan,
            'keterangan' => $this->laporan->keterangan,
            'waktu_lapor' => optional($this->laporan->waktu_lapor)->toIso8601String(),
        ];
    }
}
