<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RutePengiriman extends Model
{
    protected $table = 'rute_pengiriman';

    protected $fillable = [
        'kode_rute',
        'lokasi_asal_id',
        'lokasi_tujuan_id',
        'jarak_km',
        'estimasi_waktu',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jarak_km' => 'decimal:2',
        ];
    }

    public function lokasiAsal(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_asal_id');
    }

    public function lokasiTujuan(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_tujuan_id');
    }
}
