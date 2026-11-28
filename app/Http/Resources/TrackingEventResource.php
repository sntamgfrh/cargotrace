<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->pengiriman_id,
            'status' => $this->status,
            'event_type' => $this->jenis_event ?: 'status_update',
            'location' => $this->lokasi,
            'description' => $this->keterangan,
            'happened_at' => $this->waktu_kejadian?->toISOString(),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
