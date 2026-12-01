<?php

namespace App\Notifications;

use App\Models\Barang;
use App\Models\LaporanKerusakan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LaporanKerusakanNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly LaporanKerusakan $laporan,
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
            'jenis_laporan' => 'kerusakan',
            'laporan_id' => $this->laporan->id,
            'barang_id' => $this->barang->id,
            'kode_inventaris' => $this->barang->kode_inventaris,
            'nama_barang' => $this->barang->nama,
            'nama_pelapor' => $this->laporan->nama_pelapor,
            'deskripsi' => $this->laporan->deskripsi,
            'status' => $this->laporan->normalized_status,
            'waktu_lapor' => optional($this->laporan->waktu_lapor)->toIso8601String(),
        ];
    }
}
