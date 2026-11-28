<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahapanTransportasi extends Model
{
    protected $table = 'tahapan_transportasi';

    protected $fillable = [
        'pengiriman_id',
        'armada_id',
        'urutan',
        'lokasi_asal',
        'lokasi_tujuan',
        'waktu_berangkat',
        'waktu_tiba',
        'status',
    ];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'waktu_tiba' => 'datetime',
    ];

    public function pengiriman(): BelongsTo
    {
        return $this->belongsTo(Pengiriman::class);
    }

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }
}