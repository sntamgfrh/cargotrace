<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerusahaanPengiriman extends Model
{
    protected $table = 'perusahaan_pengiriman';

    protected $fillable = [
        'nama_perusahaan',
        'kode_perusahaan',
        'email',
        'telepon',
        'alamat',
        'kota',
        'negara',
        'website',
        'status',
    ];

    /**
     * Relasi ke data pengiriman.
     */
    public function pengiriman(): HasMany
    {
        return $this->hasMany(Pengiriman::class, 'perusahaan_pengiriman_id');
    }
}
