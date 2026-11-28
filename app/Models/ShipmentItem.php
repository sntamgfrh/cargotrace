<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    protected $fillable = ['shipment_id', 'nama_barang', 'deskripsi', 'kuantitas', 'berat', 'volume'];

    protected function casts(): array
    {
        return ['kuantitas' => 'integer', 'berat' => 'decimal:2', 'volume' => 'decimal:2'];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Pengiriman::class, 'shipment_id');
    }
}
