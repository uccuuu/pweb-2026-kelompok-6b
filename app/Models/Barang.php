<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    public const JENIS_INDIVIDU = 'Individu';
    public const JENIS_BERSAMA = 'Bersama';

    protected $table = 'barangs';

    protected $fillable = [
        'kategori_id',
        'user_id',
        'no_wa_pic',
        'unit_kerja_id',
        'kode_inventaris',
        'nama',
        'kondisi',
        'jenis_penggunaan',
        'lokasi_penempatan',
        'tanggal_perolehan',
        'deskripsi',
        'foto',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perolehan' => 'date',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function laporanPenemuans(): HasMany
    {
        return $this->hasMany(LaporanPenemuan::class);
    }

    public function laporanKerusakans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }
}
