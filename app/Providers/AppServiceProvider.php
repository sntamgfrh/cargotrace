<?php

namespace App\Providers;

use App\Models\Armada;
use App\Models\AuditLog;
use App\Models\Lokasi;
use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Models\ShipmentException;
use App\Models\TahapanTransportasi;
use App\Policies\AuditLogPolicy;
use App\Policies\LokasiPolicy;
use App\Policies\PengirimanPolicy;
use App\Policies\PerusahaanPengirimanPolicy;
use App\Policies\ShipmentExceptionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(Pengiriman::class, PengirimanPolicy::class);
        Gate::policy(ShipmentException::class, ShipmentExceptionPolicy::class);
        Gate::policy(PerusahaanPengiriman::class, PerusahaanPengirimanPolicy::class);
        Gate::policy(Lokasi::class, LokasiPolicy::class);

        // Buat tahapan transportasi otomatis untuk setiap pengiriman baru
        Pengiriman::created(function (Pengiriman $pengiriman) {
            try {
                $statusSelesai = ['selesai', 'completed', 'terkirim', 'diterima', 'dibatalkan', 'cancelled'];

                // Armada aktif yang belum punya tahapan aktif
                $armadaDipakai = TahapanTransportasi::whereNotIn('status', $statusSelesai)->pluck('armada_id');
                $armada = Armada::where('status', 'aktif')
                    ->whereNotIn('id', $armadaDipakai)
                    ->orderBy('id')
                    ->first();

                if (! $armada) {
                    return; // tidak ada armada bebas, pengiriman tetap tersimpan
                }

                $asal = trim(($pengiriman->kota_asal ?? '') . ', ' . ($pengiriman->negara_asal ?? ''), ', ');
                $tujuan = trim(($pengiriman->kota_tujuan ?? '') . ', ' . ($pengiriman->negara_tujuan ?? ''), ', ');

                TahapanTransportasi::create([
                    'pengiriman_id' => $pengiriman->id,
                    'armada_id' => $armada->id,
                    'urutan' => 1,
                    'lokasi_asal' => $asal ?: '-',
                    'lokasi_tujuan' => $tujuan ?: '-',
                    'status' => 'menunggu',
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal membuat tahapan otomatis: ' . $e->getMessage());
            }
        });
    }
}