<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\User;
use App\Support\Label;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UasFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_and_exception_labels_are_indonesian(): void
    {
        $this->assertSame('Dalam Perjalanan', Label::status('in_transit'));
        $this->assertSame('Terkirim', Label::status('delivered'));
        $this->assertSame('Tinggi', Label::tingkat('HIGH'));
        $this->assertSame('Tertahan di Bea Cukai', Label::jenisKendala('CUSTOMS_HOLD'));
        $this->assertSame('Sedang Ditangani', Label::statusKendala('INVESTIGATING'));
    }

    public function test_all_demo_shipments_use_sinta_magfirah_as_sender(): void
    {
        $this->seed(DatabaseSeeder::class);

        $demoResi = [
            'CT-DEMO-2026-001',
            'CT-DEMO-2026-002',
            'CT-DEMO-2026-003',
            'CT-DEMO-2026-004',
            'CT-DEMO-2026-005',
        ];

        $this->assertSame(
            5,
            Pengiriman::whereIn('nomor_resi', $demoResi)
                ->where('nama_pengirim', 'Sinta Magfirah')
                ->count()
        );

        $this->assertSame(
            'Sinta Magfirah',
            User::where('email', 'customer@cargotrace.test')->value('name')
        );
    }

    public function test_operator_can_update_shipment_eta_and_customer_cannot(): void
    {
        $this->seed(DatabaseSeeder::class);
        $p = Pengiriman::first();
        $this->actingAs(User::where('email', 'operator@cargotrace.test')->first())
            ->patch("/pengiriman/{$p->id}", ['delay_threshold_hours' => 18, 'catatan' => 'Uji'])->assertSessionHasNoErrors();
        $this->assertSame(18, $p->fresh()->delay_threshold_hours);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'shipment.updated', 'entity_id' => $p->id]);

        $this->actingAs(User::where('email', 'customer@cargotrace.test')->first())
            ->patch("/pengiriman/{$p->id}", ['delay_threshold_hours' => 1])->assertForbidden();
    }

    public function test_tracking_event_cannot_be_older_than_latest_event(): void
    {
        $this->seed(DatabaseSeeder::class);
        $p = Pengiriman::where('nomor_resi', 'CT-DEMO-2026-005')->first(); // status booked
        $this->actingAs(User::where('email', 'operator@cargotrace.test')->first())
            ->post("/pengiriman/{$p->id}/tracking", ['status' => 'picked_up', 'lokasi' => 'Jakarta', 'waktu_kejadian' => now()->subDays(3)->toDateTimeString()])
            ->assertSessionHasErrors('waktu_kejadian');
        $this->assertSame('booked', $p->fresh()->status);
    }
}
