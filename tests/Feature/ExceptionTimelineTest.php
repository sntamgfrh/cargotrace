<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\RiwayatPengiriman;
use App\Models\User;
use App\Services\ExceptionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Slide 7: the timeline must tell normal tracking events and exception events apart. */
class ExceptionTimelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_exception_changes_are_stored_as_exception_events_and_history_is_kept(): void
    {
        $this->seed(DatabaseSeeder::class);
        $shipment = Pengiriman::query()->firstOrFail();
        $actor = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $statusEventsBefore = $shipment->riwayat()->where('jenis_event', 'status_update')->count();

        $service = app(ExceptionService::class);
        $exception = $service->create($shipment, [
            'jenis' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'deskripsi' => 'Documents under review',
        ], $actor);
        $service->update($exception, ['status' => 'INVESTIGATING'], $actor);
        $service->update($exception->fresh(), ['status' => 'RESOLVED'], $actor);

        $exceptionEvents = $shipment->riwayat()->where('jenis_event', RiwayatPengiriman::TYPE_EXCEPTION)->orderBy('id')->get();

        $this->assertCount(3, $exceptionEvents);
        $this->assertSame(['OPEN', 'INVESTIGATING', 'RESOLVED'], $exceptionEvents->pluck('status')->all());
        // Normal tracking events are untouched (history is appended, never overwritten).
        $this->assertSame($statusEventsBefore, $shipment->riwayat()->where('jenis_event', 'status_update')->count());
    }

    public function test_exception_events_do_not_block_a_later_status_event(): void
    {
        $this->seed(DatabaseSeeder::class);
        $shipment = Pengiriman::where('nomor_resi', 'CT-DEMO-2026-005')->firstOrFail(); // status booked
        $actor = User::where('email', 'operator@cargotrace.test')->firstOrFail();

        app(ExceptionService::class)->create($shipment, [
            'jenis' => 'WEATHER_DELAY',
            'severity' => 'LOW',
            'deskripsi' => 'Rain',
        ], $actor);

        $this->actingAs($actor)
            ->post("/pengiriman/{$shipment->id}/tracking", [
                'status' => 'picked_up',
                'lokasi' => 'Jakarta',
                'waktu_kejadian' => now()->addMinute()->toDateTimeString(),
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('picked_up', $shipment->fresh()->status);
    }
}
