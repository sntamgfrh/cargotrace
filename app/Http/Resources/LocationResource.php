<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->nama_lokasi,
            'type' => $this->jenis_lokasi,
            'city' => $this->kota,
            'country' => $this->negara,
            'address' => $this->alamat,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'description' => $this->keterangan,
        ];
    }
}
