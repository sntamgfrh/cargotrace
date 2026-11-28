<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    public function update(User $user, ShipmentException $exception): bool
    {
        return in_array($user->peran, ['administrator', 'operator_logistik'], true);
    }
}
