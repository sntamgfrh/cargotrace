<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\InAppNotifier;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_activity_can_create_an_administrator_notification(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();

        app(InAppNotifier::class)->sendToAdmins(
            'Tracking diperbarui',
            'Shipment demo telah diperbarui.',
            route('dashboard'),
            ['shipment_id' => 1],
            $operator
        );

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $admin->id,
            'type' => \App\Notifications\ShipmentActivityNotification::class,
        ]);
    }

    public function test_administrator_can_mark_all_own_notifications_as_read(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $admin->notify(new \App\Notifications\ShipmentActivityNotification(
            'Test notifikasi',
            'Notifikasi untuk pengujian.',
            route('dashboard')
        ));

        $this->assertGreaterThan(0, $admin->unreadNotifications()->count());

        $this->actingAs($admin)
            ->post(route('admin.notifications.read'))
            ->assertRedirect(route('dashboard'));

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_shipment_activity_is_broadcast_to_admin_operator_and_owning_customer(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $shipment = \App\Models\Pengiriman::where('nomor_resi', 'CT-DEMO-2026-001')->firstOrFail();

        $adminBefore = $admin->notifications()->count();
        $operatorBefore = $operator->notifications()->count();
        $customerBefore = $customer->notifications()->count();

        app(InAppNotifier::class)->notifyShipmentStakeholders(
            $shipment,
            'Tracking diperbarui',
            'Status shipment demo telah berubah.',
            $operator,
            ['event_id' => 999]
        );

        $this->assertSame($adminBefore + 1, $admin->notifications()->count());
        $this->assertSame($operatorBefore, $operator->notifications()->count(), 'Aktor tidak boleh menerima notifikasi atas tindakannya sendiri.');
        $this->assertSame($customerBefore + 1, $customer->notifications()->count());

        $this->assertSame(route('pengiriman.show', $shipment->id), $admin->notifications()->first()->data['url']);
        $this->assertSame(route('customer.pengiriman.show', $shipment->id), $customer->notifications()->first()->data['url']);
    }

    public function test_customer_can_mark_own_notifications_as_read(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer->notify(new \App\Notifications\ShipmentActivityNotification(
            'Pembaruan',
            'Ada pembaruan shipment.'
        ));

        $this->actingAs($customer)
            ->post(route('customer.notifications.read'))
            ->assertRedirect(route('customer.dashboard'));

        $this->assertSame(0, $customer->fresh()->unreadNotifications()->count());
    }

}
