<?php

namespace App\Policies;

use App\Models\Lokasi;
use App\Models\User;

class LokasiPolicy
{
    public function manage(User $user, Lokasi|string|null $location = null): bool
    {
        return $user->peran === 'administrator';
    }
}
