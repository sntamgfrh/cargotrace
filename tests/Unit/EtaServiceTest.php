<?php

namespace Tests\Unit;

use App\Models\Pengiriman;
use App\Services\EtaService;
use Carbon\Carbon;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    public function test_eta_later_than_expected_is_marked_delayed_and_explained(): void
    {
        config(['cargotrace.severity_thresholds' => ['low_max_hours' => 6, 'medium_max_hours' => 24]]);
        $shipment = new Pengiriman();
        $shipment->perkiraan_tiba = Carbon::parse('2026-11-23 10:00:00');
        $shipment->estimated_arrival = Carbon::parse('2026-11-23 18:00:00');
        $shipment->delay_threshold_hours = 12;

        $result = app(EtaService::class)->evaluate($shipment);

        $this->assertTrue($result['is_delayed']);
        $this->assertSame(8.0, $result['delay_hours']);
        $this->assertSame('MEDIUM', $result['severity']);
        $this->assertFalse($result['threshold_exceeded']);
        $this->assertStringContainsString('melewati target tiba', $result['delay_reason']);
        $this->assertSame(6.0, $result['severity_thresholds']['low_max_hours']);
        $this->assertSame(24.0, $result['severity_thresholds']['medium_max_hours']);
    }

    public function test_eta_before_expected_is_not_delayed(): void
    {
        $shipment = new Pengiriman();
        $shipment->perkiraan_tiba = Carbon::parse('2026-11-24 10:00:00');
        $shipment->estimated_arrival = Carbon::parse('2026-11-24 08:00:00');

        $result = app(EtaService::class)->evaluate($shipment);

        $this->assertFalse($result['is_delayed']);
        $this->assertNull($result['severity']);
    }

    public function test_severity_boundaries_at_six_and_twenty_four_hours(): void
    {
        config(['cargotrace.severity_thresholds' => ['low_max_hours' => 6, 'medium_max_hours' => 24]]);
        $expected = Carbon::parse('2026-11-23 10:00:00');

        foreach ([[6, 'LOW'], [24, 'MEDIUM'], [24.01, 'HIGH']] as [$hours, $expectedSeverity]) {
            $shipment = new Pengiriman();
            $shipment->perkiraan_tiba = $expected->copy();
            $shipment->estimated_arrival = $expected->copy()->addMinutes((int) round($hours * 60));
            $shipment->delay_threshold_hours = 12;

            $this->assertSame($expectedSeverity, app(EtaService::class)->evaluate($shipment)['severity']);
        }
    }

    public function test_severity_boundaries_can_be_changed_for_group_scenario(): void
    {
        config(['cargotrace.severity_thresholds' => ['low_max_hours' => 12, 'medium_max_hours' => 18]]);
        $expected = Carbon::parse('2026-11-23 10:00:00');

        foreach ([[12, 'LOW'], [18, 'MEDIUM'], [19, 'HIGH']] as [$hours, $expectedSeverity]) {
            $shipment = new Pengiriman();
            $shipment->perkiraan_tiba = $expected->copy();
            $shipment->estimated_arrival = $expected->copy()->addHours($hours);

            $this->assertSame($expectedSeverity, app(EtaService::class)->evaluate($shipment)['severity']);
        }
    }
}
