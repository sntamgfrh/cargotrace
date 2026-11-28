<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\ShipmentException;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentApiQualityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $this->operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $this->customer = User::where('email', 'customer@cargotrace.test')->firstOrFail();
    }

    private function apiAs(User $user): static
    {
        $token = 'quality-token-'.$user->id;
        $user->forceFill(['api_token_hash' => hash('sha256', $token)])->save();

        return $this->withHeader('Authorization', 'Bearer '.$token);
    }

    private function shipmentPayload(array $overrides = []): array
    {
        return array_merge([
            'nomor_resi' => 'CT-API-'.uniqid(),
            'nama_pengirim' => 'API Sender',
            'telepon_pengirim' => '+621111111111',
            'alamat_pengirim' => 'Jakarta, Indonesia',
            'nama_penerima' => 'API Receiver',
            'telepon_penerima' => '+622222222222',
            'alamat_penerima' => 'Bandung, Indonesia',
            'kota_asal' => 'Jakarta',
            'negara_asal' => 'Indonesia',
            'kota_tujuan' => 'Bandung',
            'negara_tujuan' => 'Indonesia',
            'deskripsi_paket' => 'API integration test package',
            'berat' => 3.5,
            'jenis_layanan' => 'Regular',
            'biaya_pengiriman' => 25000,
            'customer_id' => $this->customer->id,
        ], $overrides);
    }

    public function test_admin_can_create_update_archive_shipment_and_audit_is_written(): void
    {
        $created = $this->apiAs($this->admin)
            ->postJson('/api/shipments', $this->shipmentPayload())
            ->assertCreated()
            ->assertJsonPath('data.status', 'created');

        $id = $created->json('data.id');

        $this->patchJson('/api/shipments/'.$id, [
            'catatan' => 'Updated through API',
            'delay_threshold_hours' => 18,
        ])->assertOk()->assertJsonPath('data.catatan', 'Updated through API');

        $this->assertDatabaseHas('audit_logs', ['aksi' => 'shipment.created', 'entity_id' => $id]);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'shipment.updated', 'entity_id' => $id]);

        $this->deleteJson('/api/shipments/'.$id)->assertOk();
        $this->assertSoftDeleted('shipments', ['id' => $id]);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'shipment.archived', 'entity_id' => $id]);
    }

    public function test_invalid_shipment_payload_returns_422(): void
    {
        $this->apiAs($this->admin)
            ->postJson('/api/shipments', ['nomor_resi' => 'CT-INVALID'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_pengirim', 'customer_id', 'berat']);
    }

    public function test_customer_cannot_create_shipment_and_cannot_read_someone_elses_shipment(): void
    {
        $this->apiAs($this->customer)
            ->postJson('/api/shipments', $this->shipmentPayload())
            ->assertForbidden();

        $otherCustomer = User::factory()->create(['peran' => 'pelanggan']);
        $otherShipment = Pengiriman::query()->where('customer_id', $this->customer->id)->firstOrFail();
        $otherShipment->update(['customer_id' => $otherCustomer->id]);

        $this->getJson('/api/shipments/'.$otherShipment->id)->assertNotFound();
    }


    public function test_admin_can_create_carrier_and_location(): void
    {
        $this->apiAs($this->admin)
            ->postJson('/api/carriers', [
                'nama_perusahaan' => 'UAS Carrier',
                'kode_perusahaan' => 'UAS-CARRIER-01',
                'negara' => 'Indonesia',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'UAS-CARRIER-01');

        $this->postJson('/api/locations', [
            'nama_lokasi' => 'UAS Test Hub',
            'jenis_lokasi' => 'Warehouse',
            'kota' => 'Lhokseumawe',
            'negara' => 'Indonesia',
            'latitude' => 5.18,
            'longitude' => 97.15,
        ])->assertCreated()->assertJsonPath('data.name', 'UAS Test Hub');
    }

    public function test_api_exception_status_uses_the_required_lifecycle(): void
    {
        $shipment = Pengiriman::query()->firstOrFail();
        $created = $this->apiAs($this->operator)
            ->postJson('/api/shipments/'.$shipment->id.'/exceptions', [
                'jenis' => 'WEATHER_DELAY',
                'severity' => 'MEDIUM',
                'deskripsi' => 'Storm is affecting the route',
            ])
            ->assertCreated();

        $exceptionId = $created->json('data.id');
        $this->patchJson('/api/exceptions/'.$exceptionId, ['status' => 'INVESTIGATING'])->assertOk();
        $this->patchJson('/api/exceptions/'.$exceptionId, ['status' => 'RESOLVED'])->assertOk();
        $this->patchJson('/api/exceptions/'.$exceptionId, ['status' => 'OPEN'])
            ->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_operator_can_add_shipment_item_and_item_change_is_audited(): void
    {
        $shipment = Pengiriman::query()->firstOrFail();

        $this->apiAs($this->operator)
            ->postJson('/api/shipments/'.$shipment->id.'/items', [
                'nama_barang' => 'Test carton',
                'kuantitas' => 2,
                'berat' => 4.5,
                'volume' => 0.2,
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Test carton');

        $this->assertDatabaseHas('audit_logs', [
            'aksi' => 'shipment_item.created',
            'entity_id' => $shipment->id,
        ]);
    }
}
