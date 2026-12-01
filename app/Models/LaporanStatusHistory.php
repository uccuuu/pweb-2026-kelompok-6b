<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LaporanStatusHistory extends Model
{
    protected $table = 'laporan_status_histories';

    protected $fillable = [
        'laporan_type',
        'laporan_id',
        'status_sebelum',
        'status_sesudah',
        'catatan',
        'user_id',
    ];

    public function laporan(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'laporan_type', 'laporan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
