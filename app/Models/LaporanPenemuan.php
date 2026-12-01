<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class LaporanPenemuan extends Model
{
    public const STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const STATUS_DITINDAKLANJUTI = 'Ditindaklanjuti';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DITOLAK = 'Ditolak';

    protected $table = 'laporan_penemuans';

    protected $fillable = [
        'barang_id',
        'nama_penemu',
        'lokasi_penemuan',
        'keterangan',
        'waktu_lapor',
        'status',
        'catatan_penanganan',
        'ditangani_oleh',
        'ditangani_pada',
    ];

    protected function casts(): array
    {
        return [
            'waktu_lapor' => 'datetime',
            'ditangani_pada' => 'datetime',
        ];
    }

    /**
     * 3 tahapan utama alur penanganan laporan penemuan (tidak termasuk penolakan).
     *
     * @return array<int, string>
     */
    public static function mainStatuses(): array
    {
        return [
            self::STATUS_MENUNGGU_VERIFIKASI,
            self::STATUS_DITINDAKLANJUTI,
            self::STATUS_SELESAI,
        ];
    }

    /**
     * Seluruh nilai status yang sah untuk disimpan di database.
     *
     * @return array<int, string>
     */
    public static function allStatuses(): array
    {
        return [
            self::STATUS_MENUNGGU_VERIFIKASI,
            self::STATUS_DITINDAKLANJUTI,
            self::STATUS_SELESAI,
            self::STATUS_DITOLAK,
        ];
    }

    /**
     * Transisi status yang diizinkan dari status saat ini.
     *
     * @return array<int, string>
     */
    public function allowedNextStatuses(): array
    {
        return match ($this->status ?: self::STATUS_MENUNGGU_VERIFIKASI) {
            self::STATUS_MENUNGGU_VERIFIKASI => [
                self::STATUS_DITINDAKLANJUTI,
                self::STATUS_DITOLAK,
            ],
            self::STATUS_DITINDAKLANJUTI => [
                self::STATUS_SELESAI,
            ],
            default => [],
        };
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        return in_array($targetStatus, $this->allowedNextStatuses(), true);
    }

    public static function requiresNoteForStatus(string $targetStatus): bool
    {
        return in_array($targetStatus, [
            self::STATUS_SELESAI,
            self::STATUS_DITOLAK,
        ], true);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status ?: self::STATUS_MENUNGGU_VERIFIKASI) {
            self::STATUS_MENUNGGU_VERIFIKASI => 'bg-amber-100 text-amber-800',
            self::STATUS_DITINDAKLANJUTI => 'bg-sky-100 text-sky-800',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800',
            self::STATUS_DITOLAK => 'bg-error-container text-on-error-container',
            default => 'bg-surface-container text-on-surface-variant',
        };
    }

    // ─── Scope & Otorisasi ───────────────────────────────────────────────────

    public function scopeVisibleToStaf(Builder $query, User $user): Builder
    {
        return $query->whereHas('barang', function (Builder $barangQuery) use ($user) {
            $barangQuery->where(function (Builder $scopeQuery) use ($user) {
                $scopeQuery->where(function (Builder $individuQuery) use ($user) {
                    $individuQuery->where('jenis_penggunaan', Barang::JENIS_INDIVIDU)
                        ->where('user_id', $user->id);
                });

                if ($user->unit_kerja_id !== null) {
                    $scopeQuery->orWhere(function (Builder $bersamaQuery) use ($user) {
                        $bersamaQuery->where('jenis_penggunaan', Barang::JENIS_BERSAMA)
                            ->where('unit_kerja_id', $user->unit_kerja_id);
                    });
                }
            });
        });
    }

    public function canBeAccessedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isStaf()) {
            return false;
        }

        $barang = $this->relationLoaded('barang') ? $this->barang : $this->barang()->first();
        if (! $barang) {
            return false;
        }

        if ($barang->jenis_penggunaan === Barang::JENIS_INDIVIDU) {
            return (int) $barang->user_id === (int) $user->id;
        }

        if ($barang->jenis_penggunaan === Barang::JENIS_BERSAMA) {
            return $user->unit_kerja_id !== null
                && (int) $barang->unit_kerja_id === (int) $user->unit_kerja_id;
        }

        return false;
    }

    // ─── Relasi ──────────────────────────────────────────────────────────────

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }

    public function statusHistories(): MorphMany
    {
        return $this->morphMany(LaporanStatusHistory::class, 'laporan', 'laporan_type', 'laporan_id')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
