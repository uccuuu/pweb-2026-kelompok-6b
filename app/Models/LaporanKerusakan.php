<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class LaporanKerusakan extends Model
{
    public const STATUS_BARU = 'Baru';
    public const STATUS_DITINJAU = 'Ditinjau';
    public const STATUS_DALAM_PERBAIKAN = 'Dalam Perbaikan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DITOLAK = 'Ditolak';

    /**
     * Alias status lama untuk kompatibilitas mundur dengan data/seeder lama.
     */
    public const STATUS_DITANDAI = 'Ditandai';

    protected $table = 'laporan_kerusakans';

    protected $fillable = [
        'barang_id',
        'user_id',
        'nama_pelapor',
        'deskripsi',
        'status',
        'catatan_penanganan',
        'ditangani_oleh',
        'ditangani_pada',
        'waktu_lapor',
    ];

    protected function casts(): array
    {
        return [
            'waktu_lapor' => 'datetime',
            'ditangani_pada' => 'datetime',
        ];
    }

    /**
     * Memetakan nilai status lama ('Ditandai') ke status aktif ('Ditinjau').
     */
    public static function normalizeStatus(?string $status): string
    {
        $value = trim((string) $status);

        if ($value === '' || $value === self::STATUS_BARU) {
            return self::STATUS_BARU;
        }

        if ($value === self::STATUS_DITANDAI) {
            return self::STATUS_DITINJAU;
        }

        return $value;
    }

    public function getNormalizedStatusAttribute(): string
    {
        return self::normalizeStatus($this->status);
    }

    /**
     * 4 tahapan utama alur penanganan laporan kerusakan (tidak termasuk penolakan).
     *
     * @return array<int, string>
     */
    public static function mainStatuses(): array
    {
        return [
            self::STATUS_BARU,
            self::STATUS_DITINJAU,
            self::STATUS_DALAM_PERBAIKAN,
            self::STATUS_SELESAI,
        ];
    }

    /**
     * Seluruh nilai status aktif yang sah disimpan di database.
     *
     * @return array<int, string>
     */
    public static function allStatuses(): array
    {
        return [
            self::STATUS_BARU,
            self::STATUS_DITINJAU,
            self::STATUS_DALAM_PERBAIKAN,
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
        return match ($this->normalized_status) {
            self::STATUS_BARU => [
                self::STATUS_DITINJAU,
                self::STATUS_DITOLAK,
            ],
            self::STATUS_DITINJAU => [
                self::STATUS_DALAM_PERBAIKAN,
                self::STATUS_SELESAI,
                self::STATUS_DITOLAK,
            ],
            self::STATUS_DALAM_PERBAIKAN => [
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
        return match ($this->normalized_status) {
            self::STATUS_BARU => 'bg-error-container text-on-error-container',
            self::STATUS_DITINJAU => 'bg-amber-100 text-amber-800',
            self::STATUS_DALAM_PERBAIKAN => 'bg-sky-100 text-sky-800',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800',
            self::STATUS_DITOLAK => 'bg-surface-container-high text-on-surface-variant',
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

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
