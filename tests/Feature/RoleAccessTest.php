<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\ShipmentException;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function login(string $email): User
    {
        $this->seed(DatabaseSeeder::class);
        $u = User::where('email', $email)->firstOrFail();
        $this->actingAs($u);
        return $u;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (['/dashboard', '/operator/dashboard', '/customer/dashboard', '/berita'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_three_login_pages_exist(): void
    {
        foreach (['/administrator/login', '/operator/login', '/customer/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_login_redirects_each_role_to_own_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);
        foreach ([
            ['/administrator/login', 'admin@cargotrace.test', '/dashboard'],
            ['/operator/login', 'operator@cargotrace.test', '/operator/dashboard'],
            ['/customer/login', 'customer@cargotrace.test', '/customer/dashboard'],
        ] as [$url, $email, $to]) {
            $this->post($url, ['email' => $email, 'password' => 'TestOnly-CargoTrace-2026!'])->assertRedirect($to);
            auth()->logout();
        }
        // akun tidak boleh masuk lewat pintu login role lain
        $this->post('/administrator/login', ['email' => 'customer@cargotrace.test', 'password' => 'TestOnly-CargoTrace-2026!'])->assertSessionHasErrors('email');
    }

    public function test_invalid_web_password_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->post('/administrator/login', [
            'email' => 'admin@cargotrace.test',
            'password' => 'definitely-not-the-demo-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_administrator_pages_all_render(): void
    {
        $this->login('admin@cargotrace.test');
        $p = Pengiriman::first();
        foreach (['/dashboard', '/pengiriman', '/pengiriman/tambah', '/pengiriman/'.$p->id, '/armada', '/armada/create', '/gudang', '/gudang/create',
            '/admin/laporan', '/admin/pemesanan', '/admin/faktur', '/rute-pengiriman', '/rute-pengiriman/create', '/users', '/users/create', '/pelacakan?resi='.$p->nomor_resi] as $url) {
            $this->get($url)->assertOk()->assertSee('Manajemen Pengguna', false)->assertSee('sidebar-logout-form', false);
        }
    }

    public function test_operator_has_own_pages_and_cannot_enter_administrator_pages(): void
    {
        $this->login('operator@cargotrace.test');
        $p = Pengiriman::first();
        foreach (['/operator/dashboard', '/operator/pengiriman', '/operator/pengiriman/tambah', '/operator/pengiriman/'.$p->id,
            '/operator/pelacakan?resi='.$p->nomor_resi, '/operator/kendala', '/operator/peta'] as $url) {
            $response = $this->get($url)->assertOk()->assertSee('Manajemen Kendala');
            // Kamus terjemahan di <script> memuat semua label menu, jadi hanya HTML yang terlihat yang diperiksa.
            $this->assertStringNotContainsString('Manajemen Pengguna', preg_replace('#<script\b.*?</script>#s', '', $response->getContent()));
        }
        // Operator boleh melihat daftar armada (menugaskan armada ke pengiriman).
        $this->get('/armada')->assertOk();
        foreach (['/dashboard', '/pengiriman', '/pengiriman/tambah', '/pengiriman/'.$p->id, '/gudang', '/users', '/admin/laporan', '/rute-pengiriman', '/pelacakan', '/customer/dashboard'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_administrator_can_manage_carriers_through_web_and_operator_cannot(): void
    {
        $this->login('admin@cargotrace.test');

        $this->post('/carriers', [
            'nama_perusahaan' => 'Web Test Carrier',
            'kode_perusahaan' => 'WEB-TEST-CARRIER',
            'negara' => 'Indonesia',
            'status' => 'aktif',
        ])->assertRedirect(route('carriers.index'));

        $carrier = \App\Models\PerusahaanPengiriman::where('kode_perusahaan', 'WEB-TEST-CARRIER')->firstOrFail();
        $this->get('/carriers')->assertOk()->assertSee('Web Test Carrier');
        $this->patch('/carriers/'.$carrier->id, [
            'nama_perusahaan' => 'Updated Web Test Carrier',
            'kode_perusahaan' => 'WEB-TEST-CARRIER',
            'negara' => 'Indonesia',
            'status' => 'aktif',
        ])->assertRedirect(route('carriers.index'));
        $this->assertDatabaseHas('perusahaan_pengiriman', ['id' => $carrier->id, 'nama_perusahaan' => 'Updated Web Test Carrier']);
        $this->delete('/carriers/'.$carrier->id)->assertRedirect(route('carriers.index'));
        $this->assertDatabaseMissing('perusahaan_pengiriman', ['id' => $carrier->id]);

        auth()->logout();
        $this->login('operator@cargotrace.test');
        $this->get('/carriers')->assertForbidden();
    }

    public function test_operator_can_add_tracking_and_handle_exception(): void
    {
        $this->login('operator@cargotrace.test');
        $p = Pengiriman::first();
        $p->update(['status' => 'in_transit']);
        $this->post("/pengiriman/{$p->id}/tracking", ['status' => 'delivered', 'lokasi' => 'Surabaya', 'waktu_kejadian' => now()->toDateTimeString()])->assertSessionHasNoErrors();
        $this->assertSame('delivered', $p->fresh()->status);
        // transisi mundur ditolak
        $this->post("/pengiriman/{$p->id}/tracking", ['status' => 'booked', 'lokasi' => 'X', 'waktu_kejadian' => now()->toDateTimeString()])->assertSessionHasErrors('status');
        $this->post("/pengiriman/{$p->id}/exceptions", ['jenis' => 'DAMAGED', 'severity' => 'HIGH', 'deskripsi' => 'Kardus penyok'])->assertSessionHasNoErrors();
        $x = ShipmentException::latest('id')->first();
        $this->patch("/exceptions/{$x->id}", ['status' => 'INVESTIGATING'])->assertSessionHasNoErrors();
        $this->patch("/exceptions/{$x->id}", ['status' => 'RESOLVED'])->assertSessionHasNoErrors();
        $this->assertSame('RESOLVED', $x->fresh()->status);
    }

    public function test_customer_pages_render_and_only_show_own_data(): void
    {
        $c = $this->login('customer@cargotrace.test');
        $mine = Pengiriman::where('customer_id', $c->id)->first();
        $other = User::factory()->create(['peran' => 'pelanggan']);
        $theirs = Pengiriman::create(array_merge($mine->only(['perusahaan_pengiriman_id', 'nama_pengirim', 'telepon_pengirim', 'alamat_pengirim', 'nama_penerima', 'telepon_penerima', 'alamat_penerima', 'kota_asal', 'negara_asal', 'kota_tujuan', 'negara_tujuan', 'deskripsi_paket', 'berat', 'jenis_layanan', 'biaya_pengiriman']), ['customer_id' => $other->id, 'nomor_resi' => 'CT-OTHER-1', 'status' => 'created']));

        foreach (['/customer/dashboard', '/customer/pengiriman', '/customer/pengiriman/'.$mine->id, '/customer/pelacakan?resi='.$mine->nomor_resi,
            '/customer/riwayat', '/customer/kendala', '/customer/profil', '/berita'] as $url) {
            $this->get($url)->assertOk()->assertSee('Profil Saya')->assertSee('theme-customer', false);
        }
        $this->get('/customer/pengiriman')->assertDontSee('CT-OTHER-1');
        $this->get('/customer/pengiriman/'.$theirs->id)->assertNotFound();
        $this->get('/customer/pelacakan?resi=CT-OTHER-1')->assertSee('tidak ditemukan');
        foreach (['/dashboard', '/operator/dashboard', '/pengiriman', '/pelacakan', '/users'] as $url) {
            $this->get($url)->assertForbidden();
        }
        // customer tidak bisa mengubah status / kendala
        $this->post("/pengiriman/{$mine->id}/tracking", ['status' => 'delivered', 'lokasi' => 'x', 'waktu_kejadian' => now()->toDateTimeString()])->assertForbidden();
        $x = $mine->exceptions()->create(['jenis' => 'DAMAGED', 'severity' => 'LOW', 'deskripsi' => 'uji']);
        $this->patch('/exceptions/'.$x->id, ['status' => 'RESOLVED'])->assertForbidden();
    }

    public function test_customer_cannot_escalate_role_via_profile(): void
    {
        $c = $this->login('customer@cargotrace.test');
        $this->put('/customer/profil', ['name' => 'Baru', 'email' => $c->email, 'peran' => 'administrator'])->assertSessionHasNoErrors();
        $this->assertSame('pelanggan', $c->fresh()->peran);
        $this->assertSame('Baru', $c->fresh()->name);
    }
}
