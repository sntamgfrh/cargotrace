<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\ExceptionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ExceptionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_exception_must_follow_open_investigating_resolved_cycle(): void
    {
        $this->seed(DatabaseSeeder::class);
        $shipment = Pengiriman::query()->firstOrFail();
        $actor = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $exception = app(ExceptionService::class)->create($shipment, [
            'jenis' => 'WEATHER_DELAY',
            'severity' => 'MEDIUM',
            'deskripsi' => 'Heavy rain near destination hub',
        ], $actor);

        $this->assertSame('OPEN', $exception->status);
        $exception = app(ExceptionService::class)->update($exception, ['status' => 'INVESTIGATING'], $actor);
        $this->assertSame('INVESTIGATING', $exception->status);
        $exception = app(ExceptionService::class)->update($exception, ['status' => 'RESOLVED'], $actor);

        $this->assertSame('RESOLVED', $exception->status);
        $this->assertNotNull($exception->resolved_at);
        $this->assertSame($actor->id, $exception->resolved_by);
    }

    public function test_exception_cannot_skip_investigation_or_reopen_after_resolution(): void
    {
        $this->seed(DatabaseSeeder::class);
        $shipment = Pengiriman::query()->firstOrFail();
        $actor = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'jenis' => 'DAMAGED',
            'severity' => 'LOW',
            'status' => 'OPEN',
            'deskripsi' => 'Package corner damaged',
            'detected_at' => now(),
            'created_by' => $actor->id,
        ]);

        try {
            app(ExceptionService::class)->update($exception, ['status' => 'RESOLVED'], $actor);
            $this->fail('OPEN -> RESOLVED should not be accepted.');
        } catch (ValidationException $exceptionError) {
            $this->assertArrayHasKey('status', $exceptionError->errors());
        }

        $exception->update(['status' => 'RESOLVED']);
        $this->expectException(ValidationException::class);
        app(ExceptionService::class)->update($exception, ['status' => 'OPEN'], $actor);
    }
}
