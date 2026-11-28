<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarrierResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->nama_perusahaan,
            'code' => $this->kode_perusahaan,
            'email' => $this->email,
            'phone' => $this->telepon,
            'address' => $this->alamat,
            'city' => $this->kota,
            'country' => $this->negara,
            'website' => $this->website,
            'status' => $this->status,
            'shipments_count' => $this->whenCounted('pengiriman'),
        ];
    }
}
