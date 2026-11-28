<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    use SoftDeletes;

    protected $table = 'shipments';

    protected $fillable = [
        'customer_id',
        'perusahaan_pengiriman_id',
        'lokasi_asal_id',
        'lokasi_tujuan_id',
        'nomor_resi',
        'nama_pengirim',
        'telepon_pengirim',
        'alamat_pengirim',
        'nama_penerima',
        'telepon_penerima',
        'alamat_penerima',
        'kota_asal',
        'negara_asal',
        'kota_tujuan',
        'negara_tujuan',
        'deskripsi_paket',
        'jenis_barang',
        'berat',
        'volume',
        'jenis_layanan',
        'biaya_pengiriman',
        'status',
        'estimasi_keberangkatan',
        'perkiraan_tiba',
        'estimated_arrival',
        'delay_threshold_hours',
        'waktu_dikirim',
        'waktu_diterima',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'berat' => 'decimal:2',
            'volume' => 'decimal:2',
            'biaya_pengiriman' => 'decimal:2',
            'estimasi_keberangkatan' => 'datetime',
            'perkiraan_tiba' => 'datetime',
            'estimated_arrival' => 'datetime',
            'delay_threshold_hours' => 'integer',
            'waktu_dikirim' => 'datetime',
            'waktu_diterima' => 'datetime',
        ];
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            RiwayatPengiriman::class,
            'pengiriman_id'
        );
    }

    public function tahapanTransportasi(): HasMany
    {
        return $this->hasMany(
            TahapanTransportasi::class,
            'pengiriman_id'
        )->orderBy('urutan');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function perusahaanPengiriman(): BelongsTo
    {
        return $this->belongsTo(
            PerusahaanPengiriman::class,
            'perusahaan_pengiriman_id'
        );
    }

    public function lokasiAsal(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_asal_id');
    }

    public function lokasiTujuan(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_tujuan_id');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class, 'shipment_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class, 'shipment_id');
    }
}
