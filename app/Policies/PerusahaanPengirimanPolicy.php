<?php

namespace App\Policies;

use App\Models\PerusahaanPengiriman;
use App\Models\User;

class PerusahaanPengirimanPolicy
{
    public function manage(User $user, PerusahaanPengiriman|string|null $carrier = null): bool
    {
        return $user->peran === 'administrator';
    }
}
