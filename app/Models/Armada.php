<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    protected $table = 'armada';

    protected $fillable = [
        'perusahaan_pengiriman_id',
        'kode_armada',
        'nama_armada',
        'jenis_transportasi',
        'nomor_identitas',
        'kapasitas',
        'satuan_kapasitas',
        'status',
    ];

    public function perusahaanPengiriman(): BelongsTo
    {
        return $this->belongsTo(PerusahaanPengiriman::class);
    }

    public function tahapanTransportasi(): HasMany
    {
        return $this->hasMany(TahapanTransportasi::class);
    }
}