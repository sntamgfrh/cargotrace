<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'name' => $this->nama_barang,
            'description' => $this->deskripsi,
            'quantity' => $this->kuantitas,
            'weight' => $this->berat,
            'volume' => $this->volume,
        ];
    }
}
