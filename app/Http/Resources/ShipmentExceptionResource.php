<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentExceptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'type' => $this->jenis,
            'severity' => $this->severity,
            'status' => $this->status,
            'description' => $this->deskripsi,
            'detected_at' => $this->detected_at?->toISOString(),
            'resolved_at' => $this->resolved_at?->toISOString(),
            'created_by' => $this->created_by,
            'resolved_by' => $this->resolved_by,
        ];
    }
}
