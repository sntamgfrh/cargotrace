<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\RiwayatPengiriman;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentLifecycleRulesTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
    }

    private function authOperator(): static
    {
        $token = 'lifecycle-token';
        $this->operator->forceFill(['api_token_hash' => hash('sha256', $token)])->save();

        return $this->withHeader('Authorization', 'Bearer '.$token);
    }

    public function test_created_to_delivered_is_rejected(): void
    {
        $shipment = Pengiriman::query()->firstOrFail();
        $shipment->update(['status' => 'created']);
        $shipment->riwayat()->delete();
        $shipment->riwayat()->create([
            'status' => 'created', 'lokasi' => 'Jakarta', 'waktu_kejadian' => now()->subMinute(),
            'jenis_event' => 'status_update', 'user_id' => $this->operator->id,
        ]);

        $this->authOperator()->postJson('/api/shipments/'.$shipment->id.'/tracking', [
            'status' => 'delivered', 'lokasi' => 'Bandung', 'waktu_kejadian' => now()->toDateTimeString(),
        ])->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_delivered_to_created_is_rejected(): void
    {
        $shipment = Pengiriman::query()->firstOrFail();
        $shipment->update(['status' => 'delivered']);
        $shipment->riwayat()->delete();
        $shipment->riwayat()->create([
            'status' => 'delivered', 'lokasi' => 'Bandung', 'waktu_kejadian' => now()->subMinute(),
            'jenis_event' => 'status_update', 'user_id' => $this->operator->id,
        ]);

        $this->authOperator()->postJson('/api/shipments/'.$shipment->id.'/tracking', [
            'status' => 'created', 'lokasi' => 'Jakarta', 'waktu_kejadian' => now()->toDateTimeString(),
        ])->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_same_status_tracking_event_is_rejected(): void
    {
        $shipment = Pengiriman::query()->firstOrFail();
        $shipment->update(['status' => 'created']);
        $shipment->riwayat()->delete();

        $this->authOperator()->postJson('/api/shipments/'.$shipment->id.'/tracking', [
            'status' => 'created', 'lokasi' => 'Jakarta', 'waktu_kejadian' => now()->toDateTimeString(),
        ])->assertUnprocessable()->assertJsonValidationErrors('status');
    }
}
