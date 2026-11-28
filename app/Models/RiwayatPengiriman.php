<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengiriman extends Model
{
    public const TYPE_STATUS = 'status_update';
    public const TYPE_EXCEPTION = 'exception';

    protected $table = 'riwayat_pengiriman';

    protected $fillable = [
        'pengiriman_id', 'status', 'lokasi', 'keterangan', 'waktu_kejadian',
        'latitude', 'longitude', 'user_id', 'jenis_event',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kejadian' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function isException(): bool
    {
        return $this->jenis_event === self::TYPE_EXCEPTION;
    }

    public function pengiriman(): BelongsTo
    {
        return $this->belongsTo(Pengiriman::class, 'pengiriman_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
