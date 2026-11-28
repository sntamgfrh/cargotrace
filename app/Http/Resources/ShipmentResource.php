<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_resi' => $this->nomor_resi,
            'status' => $this->status,
            'customer_id' => $this->customer_id,
            'perusahaan_pengiriman_id' => $this->perusahaan_pengiriman_id,
            'lokasi_asal_id' => $this->lokasi_asal_id,
            'lokasi_tujuan_id' => $this->lokasi_tujuan_id,
            'nama_pengirim' => $this->nama_pengirim,
            'nama_penerima' => $this->nama_penerima,
            'kota_asal' => $this->kota_asal,
            'negara_asal' => $this->negara_asal,
            'kota_tujuan' => $this->kota_tujuan,
            'negara_tujuan' => $this->negara_tujuan,
            'jenis_barang' => $this->jenis_barang,
            'berat' => $this->berat,
            'volume' => $this->volume,
            'perkiraan_tiba' => $this->perkiraan_tiba?->toISOString(),
            'estimated_arrival' => $this->estimated_arrival?->toISOString(),
            'delay_threshold_hours' => $this->delay_threshold_hours,
            'catatan' => $this->catatan,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'customer' => $this->whenLoaded('customer'),
            'carrier' => $this->whenLoaded('perusahaanPengiriman'),
            'origin' => $this->whenLoaded('lokasiAsal'),
            'destination' => $this->whenLoaded('lokasiTujuan'),
            'tracking_events' => $this->whenLoaded('riwayat'),
            'exceptions' => $this->whenLoaded('exceptions'),
            'items' => $this->whenLoaded('items'),
        ];
    }
}
