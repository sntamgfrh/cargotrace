<?php

namespace Database\Seeders;

use App\Models\Armada;
use App\Models\Lokasi;
use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Models\RiwayatPengiriman;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TahapanTransportasi;
use App\Notifications\ShipmentActivityNotification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = config('cargotrace.demo_password');
        if (!is_string($demoPassword) || strlen($demoPassword) < 12) {
            throw new RuntimeException('Set CARGOTRACE_DEMO_PASSWORD to a unique password of at least 12 characters before running db:seed.');
        }

        $hashedDemoPassword = Hash::make($demoPassword);
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.test'],
            ['name' => 'CargoTrace Administrator', 'password' => $hashedDemoPassword, 'peran' => 'administrator']
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.test'],
            ['name' => 'CargoTrace Operator', 'password' => $hashedDemoPassword, 'peran' => 'operator_logistik']
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@cargotrace.test'],
            ['name' => 'Sinta Magfirah', 'password' => $hashedDemoPassword, 'peran' => 'pelanggan']
        );

        $carrier = PerusahaanPengiriman::updateOrCreate(
            ['kode_perusahaan' => 'CT-EXPRESS'],
            [
                'nama_perusahaan' => 'CargoTrace Express',
                'email' => 'support@cargotrace.test',
                'telepon' => '+62 21 555 0100',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'status' => 'aktif',
            ]
        );

        $origin = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Jakarta Hub'],
            [
                'jenis_lokasi' => 'Gudang Asal',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'alamat' => 'Jakarta, Indonesia',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'keterangan' => 'Lokasi demonstrasi asal pengiriman',
            ]
        );

        $destination = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Surabaya Hub'],
            [
                'jenis_lokasi' => 'Gudang Tujuan',
                'kota' => 'Surabaya',
                'negara' => 'Indonesia',
                'alamat' => 'Surabaya, Indonesia',
                'latitude' => -7.2575,
                'longitude' => 112.7521,
                'keterangan' => 'Lokasi demonstrasi tujuan pengiriman',
            ]
        );

        $truck = Armada::updateOrCreate(
            ['kode_armada' => 'CT-TRUCK-01'],
            ['perusahaan_pengiriman_id' => $carrier->id, 'nama_armada' => 'Truk CargoTrace 01', 'jenis_transportasi' => 'truk', 'nomor_identitas' => 'B 1234 CT', 'kapasitas' => 8000, 'satuan_kapasitas' => 'kg', 'status' => 'aktif']
        );
        $ship = Armada::updateOrCreate(
            ['kode_armada' => 'CT-SHIP-01'],
            ['perusahaan_pengiriman_id' => $carrier->id, 'nama_armada' => 'Kapal CargoTrace 01', 'jenis_transportasi' => 'kapal_laut', 'nomor_identitas' => 'IMO-CT001', 'kapasitas' => 25000, 'satuan_kapasitas' => 'ton', 'status' => 'aktif']
        );
        $plane = Armada::updateOrCreate(
            ['kode_armada' => 'CT-AIR-01'],
            ['perusahaan_pengiriman_id' => $carrier->id, 'nama_armada' => 'Pesawat CargoTrace 01', 'jenis_transportasi' => 'pesawat', 'nomor_identitas' => 'PK-CT01', 'kapasitas' => 12000, 'satuan_kapasitas' => 'kg', 'status' => 'aktif']
        );

        $shipment = Pengiriman::updateOrCreate(
            ['nomor_resi' => 'CT-DEMO-2026-001'],
            [
                'customer_id' => $customer->id,
                'perusahaan_pengiriman_id' => $carrier->id,
                'lokasi_asal_id' => $origin->id,
                'lokasi_tujuan_id' => $destination->id,
                'nama_pengirim' => 'Sinta Magfirah',
                'telepon_pengirim' => '+62 811 0000 0001',
                'alamat_pengirim' => 'Jakarta, Indonesia',
                'nama_penerima' => 'Andi Pratama',
                'telepon_penerima' => '+62 811 0000 0002',
                'alamat_penerima' => 'Surabaya, Indonesia',
                'kota_asal' => 'Jakarta',
                'negara_asal' => 'Indonesia',
                'kota_tujuan' => 'Surabaya',
                'negara_tujuan' => 'Indonesia',
                'deskripsi_paket' => 'Paket demonstrasi CargoTrace',
                'jenis_barang' => 'General Cargo',
                'berat' => 25,
                'volume' => 0.5,
                'jenis_layanan' => 'Reguler',
                'biaya_pengiriman' => 250000,
                'status' => 'in_transit',
                'estimasi_keberangkatan' => now()->subHours(3),
                'perkiraan_tiba' => now()->addHours(18),
                'estimated_arrival' => now()->addHours(18),
                'delay_threshold_hours' => 12,
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipment->id, 'nama_barang' => 'Paket demonstrasi'],
            ['deskripsi' => 'Barang contoh untuk uji alur shipment', 'kuantitas' => 1, 'berat' => 25, 'volume' => 0.5]
        );

        $timelineDarat = [
            ['status' => 'created', 'lokasi' => 'Jakarta, Indonesia', 'keterangan' => 'Shipment dibuat dan tercatat di CargoTrace.', 'waktu' => now()->subHours(5), 'lat' => -6.2088, 'lng' => 106.8456],
            ['status' => 'booked', 'lokasi' => 'Jakarta, Indonesia', 'keterangan' => 'Pemesanan dikonfirmasi oleh carrier.', 'waktu' => now()->subHours(4), 'lat' => -6.2088, 'lng' => 106.8456],
            ['status' => 'picked_up', 'lokasi' => 'Jakarta, Indonesia', 'keterangan' => 'Paket telah dijemput oleh operator.', 'waktu' => now()->subHours(3), 'lat' => -6.2088, 'lng' => 106.8456],
            ['status' => 'in_transit', 'lokasi' => 'Jalur darat Jakarta - Surabaya', 'keterangan' => 'Paket sedang dalam perjalanan melalui jalur darat.', 'waktu' => now()->subHour(), 'lat' => -6.9, 'lng' => 109.2],
        ];

        foreach ($timelineDarat as $event) {
            RiwayatPengiriman::firstOrCreate(
                ['pengiriman_id' => $shipment->id, 'status' => $event['status'], 'jenis_event' => 'status_update'],
                [
                    'lokasi' => $event['lokasi'],
                    'keterangan' => $event['keterangan'],
                    'waktu_kejadian' => $event['waktu'],
                    'latitude' => $event['lat'],
                    'longitude' => $event['lng'],
                    'user_id' => $operator->id,
                ]
            );
        }

        if (!$shipment->tahapanTransportasi()->exists()) {
            TahapanTransportasi::create([
                'pengiriman_id' => $shipment->id,
                'armada_id' => $truck->id,
                'urutan' => 1,
                'lokasi_asal' => 'Jakarta, Indonesia',
                'lokasi_tujuan' => 'Surabaya, Indonesia',
                'waktu_berangkat' => now()->subHours(3),
                'status' => 'dalam_perjalanan',
            ]);
        }

        // Demo shipment kedua: transportasi laut (Surabaya - Makassar).
        $surabayaPort = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Tanjung Perak Port'],
            [
                'jenis_lokasi' => 'Pelabuhan Asal',
                'kota' => 'Surabaya',
                'negara' => 'Indonesia',
                'alamat' => 'Pelabuhan Tanjung Perak, Surabaya, Indonesia',
                'latitude' => -7.1972,
                'longitude' => 112.7320,
                'keterangan' => 'Titik demonstrasi keberangkatan pengiriman laut.',
            ]
        );

        $makassarHub = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Makassar Port'],
            [
                'jenis_lokasi' => 'Pelabuhan Tujuan',
                'kota' => 'Makassar',
                'negara' => 'Indonesia',
                'alamat' => 'Pelabuhan Soekarno-Hatta, Makassar, Indonesia',
                'latitude' => -5.1331,
                'longitude' => 119.4120,
                'keterangan' => 'Titik demonstrasi tujuan pengiriman laut.',
            ]
        );

        $shipmentSea = Pengiriman::updateOrCreate(
            ['nomor_resi' => 'CT-DEMO-2026-002'],
            [
                'customer_id' => $customer->id,
                'perusahaan_pengiriman_id' => $carrier->id,
                'lokasi_asal_id' => $surabayaPort->id,
                'lokasi_tujuan_id' => $makassarHub->id,
                'nama_pengirim' => 'Sinta Magfirah',
                'telepon_pengirim' => '+62 811 0000 0003',
                'alamat_pengirim' => 'Surabaya, Indonesia',
                'nama_penerima' => 'Rina Amelia',
                'telepon_penerima' => '+62 811 0000 0004',
                'alamat_penerima' => 'Makassar, Indonesia',
                'kota_asal' => 'Surabaya',
                'negara_asal' => 'Indonesia',
                'kota_tujuan' => 'Makassar',
                'negara_tujuan' => 'Indonesia',
                'deskripsi_paket' => 'Komponen mesin industri untuk demonstrasi pengiriman laut.',
                'jenis_barang' => 'Industrial Components',
                'berat' => 850,
                'volume' => 3.5,
                'jenis_layanan' => 'Kargo Laut',
                'biaya_pengiriman' => 1850000,
                'status' => 'booked',
                'estimasi_keberangkatan' => now()->addHours(2),
                'perkiraan_tiba' => now()->addDays(3),
                'estimated_arrival' => now()->addDays(3),
                'delay_threshold_hours' => 18,
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipmentSea->id, 'nama_barang' => 'Komponen mesin industri'],
            ['deskripsi' => 'Barang contoh pengiriman menggunakan kapal laut.', 'kuantitas' => 5, 'berat' => 850, 'volume' => 3.5]
        );

        foreach ([
            ['status' => 'created', 'lokasi' => 'Surabaya, Indonesia', 'keterangan' => 'Shipment laut dibuat dan tercatat.', 'waktu' => now()->subHours(2), 'lat' => -7.1972, 'lng' => 112.7320],
            ['status' => 'booked', 'lokasi' => 'Pelabuhan Tanjung Perak, Surabaya', 'keterangan' => 'Booking kapal telah dikonfirmasi.', 'waktu' => now()->subHour(), 'lat' => -7.1972, 'lng' => 112.7320],
        ] as $event) {
            RiwayatPengiriman::firstOrCreate(
                ['pengiriman_id' => $shipmentSea->id, 'status' => $event['status'], 'jenis_event' => 'status_update'],
                [
                    'lokasi' => $event['lokasi'],
                    'keterangan' => $event['keterangan'],
                    'waktu_kejadian' => $event['waktu'],
                    'latitude' => $event['lat'],
                    'longitude' => $event['lng'],
                    'user_id' => $operator->id,
                ]
            );
        }

        TahapanTransportasi::updateOrCreate(
            ['pengiriman_id' => $shipmentSea->id, 'urutan' => 1],
            [
                'armada_id' => $ship->id,
                'lokasi_asal' => 'Surabaya, Indonesia',
                'lokasi_tujuan' => 'Makassar, Indonesia',
                'waktu_berangkat' => now()->addHours(2),
                'status' => 'menunggu',
            ]
        );

        // Demo shipment ketiga: transportasi udara (Jakarta - Singapore).
        $jakartaAirport = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Soekarno-Hatta Airport'],
            [
                'jenis_lokasi' => 'Bandara Asal',
                'kota' => 'Tangerang',
                'negara' => 'Indonesia',
                'alamat' => 'Bandara Internasional Soekarno-Hatta, Tangerang, Indonesia',
                'latitude' => -6.1256,
                'longitude' => 106.6559,
                'keterangan' => 'Titik demonstrasi keberangkatan pengiriman udara.',
            ]
        );

        $singaporeAirport = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Changi Airport'],
            [
                'jenis_lokasi' => 'Bandara Tujuan',
                'kota' => 'Singapore',
                'negara' => 'Singapore',
                'alamat' => 'Singapore Changi Airport, Singapore',
                'latitude' => 1.3644,
                'longitude' => 103.9915,
                'keterangan' => 'Titik demonstrasi tujuan pengiriman udara.',
            ]
        );

        $shipmentAir = Pengiriman::updateOrCreate(
            ['nomor_resi' => 'CT-DEMO-2026-003'],
            [
                'customer_id' => $customer->id,
                'perusahaan_pengiriman_id' => $carrier->id,
                'lokasi_asal_id' => $jakartaAirport->id,
                'lokasi_tujuan_id' => $singaporeAirport->id,
                'nama_pengirim' => 'Sinta Magfirah',
                'telepon_pengirim' => '+62 811 0000 0005',
                'alamat_pengirim' => 'Tangerang, Indonesia',
                'nama_penerima' => 'Michael Tan',
                'telepon_penerima' => '+65 6000 0006',
                'alamat_penerima' => 'Singapore',
                'kota_asal' => 'Tangerang',
                'negara_asal' => 'Indonesia',
                'kota_tujuan' => 'Singapore',
                'negara_tujuan' => 'Singapore',
                'deskripsi_paket' => 'Dokumen dan perangkat elektronik untuk demonstrasi pengiriman udara.',
                'jenis_barang' => 'Electronics',
                'berat' => 12,
                'volume' => 0.08,
                'jenis_layanan' => 'Kargo Udara',
                'biaya_pengiriman' => 975000,
                'status' => 'picked_up',
                'estimasi_keberangkatan' => now()->addHours(1),
                'perkiraan_tiba' => now()->addHours(10),
                'estimated_arrival' => now()->addHours(10),
                'delay_threshold_hours' => 12,
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipmentAir->id, 'nama_barang' => 'Perangkat elektronik'],
            ['deskripsi' => 'Barang contoh pengiriman menggunakan pesawat.', 'kuantitas' => 2, 'berat' => 12, 'volume' => 0.08]
        );

        foreach ([
            ['status' => 'created', 'lokasi' => 'Tangerang, Indonesia', 'keterangan' => 'Shipment udara dibuat dan tercatat.', 'waktu' => now()->subHours(3), 'lat' => -6.1256, 'lng' => 106.6559],
            ['status' => 'booked', 'lokasi' => 'Bandara Soekarno-Hatta, Tangerang', 'keterangan' => 'Booking kargo udara telah dikonfirmasi.', 'waktu' => now()->subHours(2), 'lat' => -6.1256, 'lng' => 106.6559],
            ['status' => 'picked_up', 'lokasi' => 'Terminal Kargo Soekarno-Hatta', 'keterangan' => 'Paket telah diterima di terminal kargo.', 'waktu' => now()->subHour(), 'lat' => -6.1256, 'lng' => 106.6559],
        ] as $event) {
            RiwayatPengiriman::firstOrCreate(
                ['pengiriman_id' => $shipmentAir->id, 'status' => $event['status'], 'jenis_event' => 'status_update'],
                [
                    'lokasi' => $event['lokasi'],
                    'keterangan' => $event['keterangan'],
                    'waktu_kejadian' => $event['waktu'],
                    'latitude' => $event['lat'],
                    'longitude' => $event['lng'],
                    'user_id' => $operator->id,
                ]
            );
        }

        TahapanTransportasi::updateOrCreate(
            ['pengiriman_id' => $shipmentAir->id, 'urutan' => 1],
            [
                'armada_id' => $plane->id,
                'lokasi_asal' => 'Tangerang, Indonesia',
                'lokasi_tujuan' => 'Singapore',
                'waktu_berangkat' => now()->addHour(),
                'status' => 'menunggu',
            ]
        );

        // Demo shipment keempat: pengiriman lintas benua (Shanghai, China -> Rotterdam, Netherlands).
        $shanghaiPort = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Shanghai Port'],
            ['jenis_lokasi' => 'International Seaport', 'kota' => 'Shanghai', 'negara' => 'China',
             'alamat' => 'Port of Shanghai, Shanghai, China', 'latitude' => 31.2304, 'longitude' => 121.4737,
             'keterangan' => 'Pelabuhan internasional asal untuk demo global.']
        );
        $rotterdamPort = Lokasi::updateOrCreate(
            ['nama_lokasi' => 'CargoTrace Rotterdam Port'],
            ['jenis_lokasi' => 'International Seaport', 'kota' => 'Rotterdam', 'negara' => 'Netherlands',
             'alamat' => 'Port of Rotterdam, Rotterdam, Netherlands', 'latitude' => 51.9244, 'longitude' => 4.4777,
             'keterangan' => 'Pelabuhan internasional tujuan untuk demo global.']
        );
        $shipmentGlobal = Pengiriman::updateOrCreate(
            ['nomor_resi' => 'CT-DEMO-2026-004'],
            [
                'customer_id' => $customer->id, 'perusahaan_pengiriman_id' => $carrier->id,
                'lokasi_asal_id' => $shanghaiPort->id, 'lokasi_tujuan_id' => $rotterdamPort->id,
                'nama_pengirim' => 'Sinta Magfirah', 'telepon_pengirim' => '+86 21 5555 0101',
                'alamat_pengirim' => 'Shanghai, China', 'nama_penerima' => 'Rotterdam Import BV',
                'telepon_penerima' => '+31 10 555 0102', 'alamat_penerima' => 'Rotterdam, Netherlands',
                'kota_asal' => 'Shanghai', 'negara_asal' => 'China', 'kota_tujuan' => 'Rotterdam', 'negara_tujuan' => 'Netherlands',
                'deskripsi_paket' => 'Industrial spare parts for international sea freight demonstration.',
                'jenis_barang' => 'Industrial Machinery Parts', 'berat' => 4200, 'volume' => 18.5,
                'jenis_layanan' => 'International Sea Freight', 'biaya_pengiriman' => 12500000,
                'status' => 'in_transit', 'estimasi_keberangkatan' => now()->subDays(4),
                'perkiraan_tiba' => now()->addDays(18), 'estimated_arrival' => now()->addDays(18),
                'delay_threshold_hours' => 24,
            ]
        );
        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipmentGlobal->id, 'nama_barang' => 'Industrial spare parts'],
            ['deskripsi' => 'International sea freight demo cargo.', 'kuantitas' => 24, 'berat' => 4200, 'volume' => 18.5]
        );
        foreach ([
            ['status'=>'created','lokasi'=>'Shanghai, China','keterangan'=>'International shipment created.','waktu'=>now()->subDays(5),'lat'=>31.2304,'lng'=>121.4737],
            ['status'=>'booked','lokasi'=>'Port of Shanghai, China','keterangan'=>'Ocean carrier booking confirmed.','waktu'=>now()->subDays(4)->subHours(2),'lat'=>31.2304,'lng'=>121.4737],
            ['status'=>'picked_up','lokasi'=>'Port of Shanghai, China','keterangan'=>'Cargo loaded for international transport.','waktu'=>now()->subDays(4),'lat'=>31.2304,'lng'=>121.4737],
            ['status'=>'in_transit','lokasi'=>'South China Sea','keterangan'=>'Vessel is in transit toward Europe.','waktu'=>now()->subDays(2),'lat'=>18.0,'lng'=>114.0],
        ] as $event) {
            RiwayatPengiriman::firstOrCreate(
                ['pengiriman_id'=>$shipmentGlobal->id,'status'=>$event['status'],'jenis_event'=>'status_update'],
                ['lokasi'=>$event['lokasi'],'keterangan'=>$event['keterangan'],'waktu_kejadian'=>$event['waktu'],
                 'latitude'=>$event['lat'],'longitude'=>$event['lng'],'user_id'=>$operator->id]
            );
        }
        TahapanTransportasi::updateOrCreate(
            ['pengiriman_id'=>$shipmentGlobal->id,'urutan'=>1],
            ['armada_id'=>$ship->id,'lokasi_asal'=>'Shanghai, China','lokasi_tujuan'=>'Rotterdam, Netherlands',
             'waktu_berangkat'=>now()->subDays(4),'status'=>'dalam_perjalanan']
        );

        // Demo shipment kelima: generic customer shipment for UI demonstration.
        $shipmentLima = Pengiriman::updateOrCreate(
            ['nomor_resi' => 'CT-DEMO-2026-005'],
            [
                'customer_id' => $customer->id, 'perusahaan_pengiriman_id' => $carrier->id,
                'lokasi_asal_id' => $origin->id, 'lokasi_tujuan_id' => $destination->id,
                'nama_pengirim' => 'Sinta Magfirah', 'telepon_pengirim' => '+62 811 0000 0005',
                'alamat_pengirim' => 'Jakarta, Indonesia', 'nama_penerima' => 'Nadia Putri',
                'telepon_penerima' => '+62 811 0000 0006', 'alamat_penerima' => 'Surabaya, Indonesia',
                'kota_asal' => 'Jakarta', 'negara_asal' => 'Indonesia', 'kota_tujuan' => 'Surabaya', 'negara_tujuan' => 'Indonesia',
                'deskripsi_paket' => 'General parcel used for the CargoTrace demonstration.',
                'jenis_barang' => 'Paket Umum', 'berat' => 6, 'volume' => 0.2,
                'jenis_layanan' => 'Reguler', 'biaya_pengiriman' => 120000,
                'status' => 'booked', 'estimasi_keberangkatan' => now()->addHours(6),
                'perkiraan_tiba' => now()->addDays(2), 'estimated_arrival' => now()->addDays(2),
                'delay_threshold_hours' => 12,
            ]
        );
        foreach ([
            ['status'=>'created','lokasi'=>'Jakarta, Indonesia','keterangan'=>'Shipment dibuat dan tercatat di CargoTrace.','waktu'=>now()->subHours(3)],
            ['status'=>'booked','lokasi'=>'Jakarta, Indonesia','keterangan'=>'Pemesanan dikonfirmasi oleh carrier.','waktu'=>now()->subHours(2)],
        ] as $event) {
            RiwayatPengiriman::firstOrCreate(
                ['pengiriman_id'=>$shipmentLima->id,'status'=>$event['status'],'jenis_event'=>'status_update'],
                ['lokasi'=>$event['lokasi'],'keterangan'=>$event['keterangan'],'waktu_kejadian'=>$event['waktu'],
                 'latitude'=>-6.2088,'longitude'=>106.8456,'user_id'=>$operator->id]
            );
        }

        // Seed one useful in-app notification for the operator demo account (only once).
        if (!$operator->notifications()->exists()) {
            $operator->notify(new ShipmentActivityNotification(
                'Data demo CargoTrace siap dipantau',
                'Lima shipment demo telah tersedia, termasuk rute internasional Shanghai, China ke Rotterdam, Netherlands.',
                null,
                ['demo'=>true, 'shipment_count'=>5]
            ));
        }

    }
}
