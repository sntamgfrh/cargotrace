<?php

namespace App\Policies;

use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PengirimanPolicy
{
    private function isOperatorOrAdmin(User $user): bool
    {
        return in_array($user->peran, ['administrator', 'operator_logistik'], true);
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->peran, ['administrator', 'operator_logistik', 'pelanggan'], true);
    }

    public function view(User $user, Pengiriman $shipment): bool|Response
    {
        if ($this->isOperatorOrAdmin($user)) {
            return true;
        }

        if ($user->peran === 'pelanggan') {
            return (int) $shipment->customer_id === (int) $user->id
                ? true
                : Response::denyAsNotFound();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->isOperatorOrAdmin($user);
    }

    public function update(User $user, Pengiriman $shipment): bool
    {
        return $this->isOperatorOrAdmin($user);
    }

    public function delete(User $user, Pengiriman $shipment): bool
    {
        return $user->peran === 'administrator';
    }

    public function addTracking(User $user, Pengiriman $shipment): bool
    {
        return $this->isOperatorOrAdmin($user);
    }

    public function addItem(User $user, Pengiriman $shipment): bool
    {
        return $this->isOperatorOrAdmin($user);
    }

    public function manageExceptions(User $user, Pengiriman $shipment): bool
    {
        return $this->isOperatorOrAdmin($user);
    }
}
