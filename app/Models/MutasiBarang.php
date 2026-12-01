<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiBarang extends Model
{
    protected $table = 'mutasi_barangs';

    protected $fillable = [
        'barang_id',
        'kode_inventaris',
        'nama_barang',
        'unit_asal_id',
        'unit_asal_nama',
        'unit_tujuan_id',
        'unit_tujuan_nama',
        'pic_asal_id',
        'pic_asal_nama',
        'pic_tujuan_id',
        'pic_tujuan_nama',
        'tanggal_mutasi',
        'keterangan',
        'user_id',
        'petugas_nama',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mutasi' => 'datetime',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function unitAsal(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_asal_id');
    }

    public function unitTujuan(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_tujuan_id');
    }

    public function picAsal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_asal_id');
    }

    public function picTujuan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_tujuan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
