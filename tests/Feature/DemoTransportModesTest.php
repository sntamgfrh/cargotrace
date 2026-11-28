<?php

namespace Tests\Feature;

use App\Models\Armada;
use App\Models\Pengiriman;
use App\Models\TahapanTransportasi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoTransportModesTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_covers_land_sea_and_air_shipments_with_assigned_fleet(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Pengiriman::whereIn('nomor_resi', [
            'CT-DEMO-2026-001',
            'CT-DEMO-2026-002',
            'CT-DEMO-2026-003',
            'CT-DEMO-2026-004',
        ])->count());

        $this->assertSame(3, Armada::whereIn('kode_armada', [
            'CT-TRUCK-01',
            'CT-SHIP-01',
            'CT-AIR-01',
        ])->count());

        $this->assertDatabaseHas('tahapan_transportasi', [
            'pengiriman_id' => Pengiriman::where('nomor_resi', 'CT-DEMO-2026-001')->value('id'),
            'armada_id' => Armada::where('kode_armada', 'CT-TRUCK-01')->value('id'),
        ]);

        $this->assertDatabaseHas('tahapan_transportasi', [
            'pengiriman_id' => Pengiriman::where('nomor_resi', 'CT-DEMO-2026-002')->value('id'),
            'armada_id' => Armada::where('kode_armada', 'CT-SHIP-01')->value('id'),
        ]);

        $this->assertDatabaseHas('tahapan_transportasi', [
            'pengiriman_id' => Pengiriman::where('nomor_resi', 'CT-DEMO-2026-003')->value('id'),
            'armada_id' => Armada::where('kode_armada', 'CT-AIR-01')->value('id'),
        ]);

        $international = Pengiriman::where('nomor_resi', 'CT-DEMO-2026-004')->firstOrFail();
        $this->assertSame('China', $international->negara_asal);
        $this->assertSame('Netherlands', $international->negara_tujuan);
        $this->assertNotNull($international->lokasiAsal->latitude);
        $this->assertNotNull($international->lokasiTujuan->longitude);

        $this->assertSame(
            ['kapal_laut', 'pesawat', 'truk'],
            Armada::whereIn('kode_armada', ['CT-TRUCK-01', 'CT-SHIP-01', 'CT-AIR-01'])
                ->orderBy('jenis_transportasi')
                ->pluck('jenis_transportasi')
                ->all()
        );
    }
}
