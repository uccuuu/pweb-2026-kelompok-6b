<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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

    /**
     * Memeriksa apakah path/nilai foto merupakan URL eksternal HTTP/HTTPS.
     */
    public static function isExternalUrl(?string $value): bool
    {
        if (! is_string($value) || trim($value) === '') {
            return false;
        }

        return str_starts_with($value, 'http://') || str_starts_with($value, 'https://');
    }

    /**
     * Menghasilkan URL foto barang yang aman baik dari URL eksternal maupun storage lokal.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (! is_string($this->foto) || trim($this->foto) === '') {
            return null;
        }

        if (self::isExternalUrl($this->foto)) {
            return $this->foto;
        }

        return Storage::disk('public')->url($this->foto);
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

    public function mutasiBarangs(): HasMany
    {
        return $this->hasMany(MutasiBarang::class)
            ->orderByDesc('tanggal_mutasi')
            ->orderByDesc('id');
    }
}
