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