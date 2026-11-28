<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Lokasi;
use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Models\ShipmentException;
use App\Policies\AuditLogPolicy;
use App\Policies\LokasiPolicy;
use App\Policies\PengirimanPolicy;
use App\Policies\PerusahaanPengirimanPolicy;
use App\Policies\ShipmentExceptionPolicy;
use Illuminate\Support\Facades\Gate;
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
    }
}
