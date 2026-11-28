<?php

namespace Database\Seeders;

use App\Models\User;
use App\Notifications\ShipmentActivityNotification;
use Illuminate\Database\Seeder;

class AdminNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('peran', 'administrator')->first();

        if (!$admin || $admin->notifications()->exists()) {
            return;
        }

        $admin->notify(new ShipmentActivityNotification(
            'Dashboard CargoTrace siap digunakan',
            'Notifikasi Admin aktif. Aktivitas shipment, tracking, dan exception dari pengguna lain akan muncul di sini.',
            route('dashboard'),
            ['demo' => true, 'role' => 'administrator']
        ));
    }
}
