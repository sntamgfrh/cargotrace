<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace | Detail Pengiriman</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}
        :root{--bg:#080f1d;--panel:#111d30;--panel-light:#16243a;--border:#24334b;--text:#f3f6fc;--muted:#8b9bb2;--blue:#4388ff;--green:#2cc98b;--orange:#f5a623;--red:#f15b69}
        body{background:var(--bg);color:var(--text)}
        .sidebar{width:245px;height:100vh;position:fixed;left:0;top:0;padding:25px 15px;background:linear-gradient(180deg,#0c1729,#091322);border-right:1px solid #1c2b40}
        .logo{display:flex;align-items:center;gap:11px;margin-bottom:38px;padding:0 8px;font-size:21px;font-weight:800}
        .logo-icon{width:39px;height:39px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#78b8ff,#3166d8)}
        .logo span{color:#78b8ff}
        .menu-title{color:var(--muted);font-size:10px;font-weight:700;letter-spacing:1.4px;padding:0 13px;margin-bottom:12px}
        .menu{display:flex;align-items:center;gap:12px;padding:12px 13px;margin-bottom:7px;border-radius:9px;color:#9aabc2;text-decoration:none;font-size:13px;font-weight:500}
        .menu:hover,.menu.active{background:linear-gradient(100deg,#2859a5,#3477d9);color:white}
        .menu-icon{width:19px;text-align:center}
        .main{margin-left:245px;padding:25px 30px 40px}
        .topbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:30px}
        .breadcrumb{color:var(--muted);font-size:12px;margin-bottom:10px}
        .breadcrumb span{color:var(--blue)}
        h1{font-size:23px;font-weight:800}
        .subtitle{color:var(--muted);font-size:12px;margin-top:8px;line-height:1.6}
        .button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 16px;border-radius:9px;background:linear-gradient(135deg,#397ce7,#2860c5);color:white;text-decoration:none;border:0;font-size:11px;font-weight:700;cursor:pointer}
        .button.secondary{background:#17263a;border:1px solid var(--border);color:#d5e1f1}
        .status-banner{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:20px;margin-bottom:22px;background:linear-gradient(110deg,#142943,#111d30);border:1px solid #294665;border-radius:14px}
        .status-label{color:#91a6c0;font-size:11px;margin-bottom:10px}
        .status-value{font-size:19px;font-weight:800}
        .status-description{color:var(--muted);font-size:11px;margin-top:8px}
        .badge{display:inline-block;padding:8px 12px;border-radius:20px;font-size:10px;font-weight:700;background:#24334b;color:#c8d7e9;white-space:nowrap}
        .badge.green{background:#153b32;color:#53d9a5}
        .badge.orange{background:#44351d;color:#f5bd54}
        .badge.red{background:#452630;color:#ff8b99}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
        .panel{background:linear-gradient(145deg,#121f33,#101a2b);border:1px solid var(--border);border-radius:14px;padding:20px;min-width:0;margin-bottom:20px}
        .panel-title{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:20px}
        .panel-title h2{font-size:14px;font-weight:700}
        .panel-title small{color:var(--muted);font-size:10px}
        .info-row{display:flex;justify-content:space-between;gap:20px;padding:13px 0;border-bottom:1px solid #202f44}
        .info-row:last-child{border-bottom:none}
        .info-label{color:var(--muted);font-size:11px}
        .info-value{font-size:11px;font-weight:600;text-align:right;overflow-wrap:anywhere;max-width:60%}
        .person-card{display:flex;gap:13px;align-items:flex-start;padding:15px;border:1px solid #25364e;background:#142137;border-radius:10px;margin-bottom:12px}
        .person-icon{width:38px;height:38px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#203957;color:#79b7ff;font-weight:800}
        .person-name{font-size:12px;font-weight:700;margin-bottom:7px}
        .person-detail{color:var(--muted);font-size:11px;line-height:1.7;overflow-wrap:anywhere}
        .route{display:grid;grid-template-columns:1fr 35px 1fr;align-items:center;gap:10px;margin:8px 0 20px}
        .route-label{color:var(--muted);font-size:10px;margin-bottom:8px}
        .route-city{font-size:13px;font-weight:700;overflow-wrap:anywhere}
        .route-country{color:var(--muted);font-size:10px;margin-top:5px}
        .route-arrow{color:var(--blue);text-align:center;font-size:20px}
        .timeline{position:relative;padding-left:25px}
        .timeline-item{position:relative;padding:0 0 24px 18px;border-left:1px solid #2b405c}
        .timeline-item:last-child{border-left-color:transparent;padding-bottom:0}
        .timeline-dot{position:absolute;left:-6px;top:1px;width:11px;height:11px;border-radius:50%;background:#4388ff;border:2px solid #111d30}
        .timeline-title{font-size:11px;font-weight:700;margin-bottom:6px}
        .timeline-description{color:var(--muted);font-size:10px;line-height:1.6}
        .timeline-date{color:#73869f;font-size:10px;margin-top:7px}
        .empty{color:var(--muted);background:#142137;border:1px dashed #2b405c;border-radius:10px;padding:20px;text-align:center;font-size:11px;line-height:1.7}
        .footer-note{color:#70829a;font-size:10px;line-height:1.7;margin-top:18px}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:600px}
        th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #24334b;font-size:11px}
        th{color:#8b9bb2;font-weight:600}
        td{color:#dce6f4}
        .invoice-head{display:flex;justify-content:space-between;gap:15px;align-items:flex-start;margin-bottom:20px}
        .invoice-number{font-size:18px;font-weight:800;color:#79b7ff;margin-top:7px}
        .total-row{display:flex;justify-content:space-between;gap:15px;padding:17px 0;margin-top:8px;border-top:1px solid #34445d;font-size:14px;font-weight:800}
        .print-note{color:var(--muted);font-size:10px;line-height:1.7;margin-top:15px}
        #shipmentMap{height:360px;border-radius:10px;overflow:hidden;background:#0b1729}
        .operation-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:15px}
        .operation-form input,.operation-form select,.operation-form textarea{width:100%;padding:11px;background:#0b1729;border:1px solid #2a3c55;border-radius:8px;color:#f3f6fc;font:11px Inter,sans-serif}
        .operation-form textarea{grid-column:1/-1;min-height:70px}
        .operation-form button{grid-column:1/-1}
        .exception-row{padding:13px 0;border-bottom:1px solid #24334b;font-size:11px;line-height:1.7}
        .success-alert{padding:12px 14px;margin-bottom:18px;border:1px solid #23634f;border-radius:8px;background:#123b32;color:#67e0b1;font-size:11px}
        .error-alert{padding:12px 14px;margin-bottom:18px;border:1px solid #633344;border-radius:8px;background:#3a202d;color:#ff8994;font-size:11px;line-height:1.7}
        .error-alert strong{display:block;margin-bottom:5px;color:#ff8994}
        @media(max-width:1100px){.sidebar{width:215px}.main{margin-left:215px;padding:22px}.grid{grid-template-columns:1fr}}
        @media(max-width:760px){.sidebar{width:68px;padding:20px 8px}.logo{justify-content:center;padding:0}.logo-text,.menu-title,.menu-text{display:none}.menu{justify-content:center;padding:13px 5px}.main{margin-left:68px;padding:18px 12px}.topbar{align-items:flex-start;flex-wrap:wrap}.status-banner{align-items:flex-start;flex-direction:column}.route{grid-template-columns:1fr 25px 1fr;gap:5px}}
        /* Tampilan cetak: hanya bagian faktur yang dicetak, bukan seluruh detail pengiriman. */
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            html, body {
                width: 100% !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #111 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Sembunyikan sidebar, header, peta, timeline, form, dan semua bagian lain. */
            .sidebar,
            #logout-form,
            .topbar,
            .main > *:not(#faktur),
            .no-print,
            .global-language,
            .language-switcher {
                display: none !important;
            }

            .main {
                display: block !important;
                width: 100% !important;
                max-width: none !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            #faktur {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 8mm !important;
                overflow: visible !important;
                color: #111 !important;
                background: #fff !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                page-break-inside: avoid;
                break-inside: avoid-page;
            }

            #faktur * {
                color: #111 !important;
                box-shadow: none !important;
                text-shadow: none !important;
            }

            #faktur .subtitle,
            #faktur .info-label,
            #faktur .print-note,
            #faktur th {
                color: #555 !important;
            }

            #faktur .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 8mm !important;
            }

            #faktur .table-wrap {
                width: 100% !important;
                overflow: visible !important;
            }

            #faktur table {
                width: 100% !important;
                min-width: 0 !important;
                border-collapse: collapse !important;
            }

            #faktur th,
            #faktur td {
                border-color: #d1d5db !important;
                color: #111 !important;
            }

            #faktur .info-row,
            #faktur .total-row {
                border-color: #d1d5db !important;
            }

            #faktur .print-note {
                margin-top: 8mm !important;
            }
        }
    </style>
    @include('partials.sidebar-style')
</head>
<body>

@include('partials.sidebar')

<main class="main">
    @php
        $status = $pengiriman->status ?? 'menunggu';
        $statusLabel = [
            'menunggu' => 'Menunggu',
            'pending' => 'Menunggu',
            'created' => 'Dibuat',
            'booked' => 'Dipesan',
            'diproses' => 'Sedang Diproses',
            'dalam perjalanan' => 'Dalam Perjalanan',
            'dikirim' => 'Dikirim',
            'in_transit' => 'Dalam Perjalanan',
            'picked_up' => 'Sudah Dijemput',
            'selesai' => 'Selesai',
            'terkirim' => 'Terkirim',
            'diterima' => 'Diterima',
            'delivered' => 'Terkirim',
            'dibatalkan' => 'Dibatalkan',
        ];
        $statusText = $statusLabel[$status] ?? \App\Support\Label::status($status);
        $badgeClass = in_array($status, ['selesai','terkirim','diterima','delivered']) ? 'green' : (in_array($status, ['dibatalkan']) ? 'red' : 'orange');
        $biaya = (float) ($pengiriman->biaya_pengiriman ?? 0);
        $formatRupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
    @endphp

    <header class="topbar">
        <div>
            <div class="breadcrumb">Dasbor / Pengiriman / <span>Detail Pengiriman</span></div>
            <h1>Detail Pengiriman</h1>
            <p class="subtitle">Informasi lengkap, pelacakan, tahapan transportasi, dan faktur pengiriman CargoTrace.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('pengiriman.index') }}" class="button secondary">← Kembali</a>
            <button onclick="window.print()" class="button">Cetak Detail</button>
        </div>
    </header>

    @if(session('success'))
        <div class="success-alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error-alert" role="alert">
            <strong>Perubahan Status Ditolak</strong>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-alert" role="alert">
            <strong>Perubahan Status Ditolak</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="status-banner">
        <div>
            <div class="status-label">STATUS PENGIRIMAN</div>
            <div class="status-value">{{ $statusText }}</div>
            <div class="status-description">Nomor resi: {{ $pengiriman->nomor_resi }}</div>
        </div>
        <span class="badge {{ $badgeClass }}">{{ strtoupper($statusText) }}</span>
    </section>

    <div class="grid">
        <section class="panel">
            <div class="panel-title"><h2>Informasi Pengirim</h2><small>Data asal paket</small></div>
            <div class="person-card">
                <div class="person-icon">P</div>
                <div>
                    <div class="person-name">{{ $pengiriman->nama_pengirim ?? '-' }}</div>
                    <div class="person-detail">
                        Telepon: {{ $pengiriman->telepon_pengirim ?? '-' }}<br>
                        Alamat: {{ $pengiriman->alamat_pengirim ?? '-' }}
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-title"><h2>Informasi Penerima</h2><small>Data tujuan paket</small></div>
            <div class="person-card">
                <div class="person-icon">P</div>
                <div>
                    <div class="person-name">{{ $pengiriman->nama_penerima ?? '-' }}</div>
                    <div class="person-detail">
                        Telepon: {{ $pengiriman->telepon_penerima ?? '-' }}<br>
                        Alamat: {{ $pengiriman->alamat_penerima ?? '-' }}
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-title"><h2>Informasi Paket</h2><small>Rincian pengiriman</small></div>
            <div class="info-row"><span class="info-label">Nomor Resi</span><span class="info-value">{{ $pengiriman->nomor_resi }}</span></div>
            <div class="info-row"><span class="info-label">Deskripsi Paket</span><span class="info-value">{{ $pengiriman->deskripsi_paket ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Jenis Barang</span><span class="info-value">{{ $pengiriman->jenis_barang ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Berat</span><span class="info-value">{{ $pengiriman->berat ?? '-' }} kg</span></div>
            <div class="info-row"><span class="info-label">Volume</span><span class="info-value">{{ $pengiriman->volume ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Jenis Layanan</span><span class="info-value">{{ $pengiriman->jenis_layanan ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Biaya Pengiriman</span><span class="info-value">{{ $formatRupiah($biaya) }}</span></div>
        </section>

        <section class="panel">
            <div class="panel-title"><h2>Rute Pengiriman</h2><small>Asal dan tujuan</small></div>
            <div class="route">
                <div>
                    <div class="route-label">KOTA ASAL</div>
                    <div class="route-city">{{ $pengiriman->kota_asal ?? $pengiriman->lokasiAsal->nama_lokasi ?? '-' }}</div>
                    <div class="route-country">{{ $pengiriman->negara_asal ?? '-' }}</div>
                </div>
                <div class="route-arrow">→</div>
                <div>
                    <div class="route-label">KOTA TUJUAN</div>
                    <div class="route-city">{{ $pengiriman->kota_tujuan ?? $pengiriman->lokasiTujuan->nama_lokasi ?? '-' }}</div>
                    <div class="route-country">{{ $pengiriman->negara_tujuan ?? '-' }}</div>
                </div>
            </div>
            <div class="info-row"><span class="info-label">Perusahaan Pengiriman</span><span class="info-value">{{ $pengiriman->perusahaanPengiriman->nama_perusahaan ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Estimasi Keberangkatan</span><span class="info-value">{{ $pengiriman->estimasi_keberangkatan?->format('d-m-Y H:i') ?? '-' }}</span></div>
            <div class="info-row"><span class="info-label">Perkiraan Tiba</span><span class="info-value">{{ $pengiriman->perkiraan_tiba?->format('d-m-Y H:i') ?? '-' }}</span></div>
        </section>
    </div>

    <section class="panel">
        <div class="panel-title">
            <h2>Tahapan Transportasi</h2>
            <small>Perjalanan darat, laut, dan udara</small>
        </div>

        @forelse($pengiriman->tahapanTransportasi ?? [] as $tahap)
            @php
                $jenisArmada = $tahap->armada->jenis_transportasi ?? '';
                $jenisLabel = [
                    'truk' => 'Darat',
                    'kapal_laut' => 'Laut',
                    'pesawat' => 'Udara',
                ][$jenisArmada] ?? ucfirst(str_replace('_', ' ', $jenisArmada ?: 'Transportasi'));
            @endphp
            <div class="info-row">
                <span class="info-label">Tahap {{ $tahap->urutan }} · {{ $jenisLabel }}</span>
                <span class="info-value">{{ \App\Support\Label::status($tahap->status ?? 'menunggu') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Armada</span>
                <span class="info-value">{{ $tahap->armada->nama_armada ?? $tahap->armada->kode_armada ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Rute Tahap</span>
                <span class="info-value">{{ $tahap->lokasi_asal ?? '-' }} → {{ $tahap->lokasi_tujuan ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu Berangkat</span>
                <span class="info-value">{{ $tahap->waktu_berangkat?->format('d-m-Y H:i') ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu Tiba</span>
                <span class="info-value">{{ $tahap->waktu_tiba?->format('d-m-Y H:i') ?? '-' }}</span>
            </div>
        @empty
            <div class="empty">Belum ada tahapan transportasi yang tercatat untuk pengiriman ini.</div>
        @endforelse
        <p class="footer-note">Sistem mendukung transportasi darat menggunakan truk, laut menggunakan kapal, dan udara menggunakan pesawat. Tahapan ditampilkan berdasarkan data yang tersimpan.</p>
    </section>

    <section class="panel">
        <div class="panel-title">
            <h2>Linimasa Pelacakan</h2>
            <small>Riwayat status pengiriman</small>
        </div>

        @forelse($pengiriman->riwayat ?? [] as $item)
            <div class="timeline">
                <div class="timeline-item">
                    <span class="timeline-dot"></span>
                    <div class="timeline-title">{{ \App\Support\Label::status($item->status ?? 'created') }}</div>
                    <div class="timeline-description">
                        {{ $item->keterangan ?? 'Status pengiriman diperbarui.' }}<br>
                        Lokasi: {{ $item->lokasi ?? '-' }}
                    </div>
                    <div class="timeline-date">{{ $item->waktu_kejadian?->format('d M Y, H:i') ?? $item->created_at?->format('d M Y, H:i') ?? '-' }}</div>
                </div>
            </div>
        @empty
            <div class="empty">Riwayat pelacakan belum tersedia. Perubahan status akan ditampilkan di sini setelah data tracking dicatat.</div>
        @endforelse
    </section>

    <section class="panel">
        <div class="panel-title"><h2>Peta Perjalanan</h2><small>Asal, tracking point, dan tujuan</small></div>
        <div id="shipmentMap"></div>
        <p class="footer-note" id="mapMessage">Peta menggunakan koordinat lokasi dan tracking event yang tersimpan.</p>
    </section>

    <section class="panel">
        <div class="panel-title"><h2>Perbarui Data Pengiriman</h2><small>ETA, perkiraan tiba, ambang keterlambatan, catatan</small></div>
        <form class="operation-form" method="POST" action="{{ route('pengiriman.update', $pengiriman) }}">
            @csrf @method('PATCH')
            <label>Estimasi Keberangkatan<input type="datetime-local" name="estimasi_keberangkatan" value="{{ $pengiriman->estimasi_keberangkatan?->format('Y-m-d\TH:i') }}"></label>
            <label>Perkiraan Tiba (target)<input type="datetime-local" name="perkiraan_tiba" value="{{ $pengiriman->perkiraan_tiba?->format('Y-m-d\TH:i') }}"></label>
            <label>Estimasi Tiba Terbaru (ETA)<input type="datetime-local" name="estimated_arrival" value="{{ $pengiriman->estimated_arrival?->format('Y-m-d\TH:i') }}"></label>
            <label>Ambang Keterlambatan (jam)<input type="number" name="delay_threshold_hours" min="1" max="240" required value="{{ $pengiriman->delay_threshold_hours ?? 12 }}"></label>
            <textarea name="catatan" placeholder="Catatan">{{ $pengiriman->catatan }}</textarea>
            <button class="button" type="submit">Simpan Perubahan</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-title"><h2>Kelola Riwayat Pelacakan</h2><small>Hanya Administrator dan Operator</small></div>
        <form class="operation-form" method="POST" action="{{ route('pengiriman.tracking.store', $pengiriman) }}">
            @csrf
            <select name="status" required>
                <option value="">Pilih status berikutnya</option>
                <option value="created">Dibuat</option>
                <option value="booked">Dipesan</option>
                <option value="picked_up">Diambil</option>
                <option value="in_transit">Dalam Perjalanan</option>
                <option value="delivered">Terkirim</option>
            </select>
            <input name="lokasi" required placeholder="Lokasi kejadian">
            <input type="datetime-local" name="waktu_kejadian" required value="{{ now()->format('Y-m-d\TH:i') }}">
            <input name="latitude" type="number" step="0.0000001" min="-90" max="90" placeholder="Latitude (opsional)">
            <input name="longitude" type="number" step="0.0000001" min="-180" max="180" placeholder="Longitude (opsional)">
            <textarea name="keterangan" placeholder="Deskripsi tracking event"></textarea>
            <button class="button" type="submit">Simpan Riwayat Pelacakan</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-title"><h2>Manajemen Kendala</h2><small>Catat dan tindak lanjuti gangguan pengiriman</small></div>
        @forelse($pengiriman->exceptions ?? [] as $exception)
            <div class="exception-row">
                <strong>{{ \App\Support\Label::jenisKendala($exception->jenis) }}</strong> · Tingkat: {{ \App\Support\Label::tingkat($exception->severity) }} · {{ \App\Support\Label::statusKendala($exception->status) }}
                <div>{{ $exception->deskripsi }}</div>
                <small>Deteksi: {{ $exception->detected_at?->format('d M Y H:i') ?? '-' }}</small>
                @if($exception->status !== 'RESOLVED')
                    <form method="POST" action="{{ route('exceptions.update', $exception) }}" style="margin-top:8px">
                        @csrf @method('PATCH')
                        <select name="status" style="padding:8px;background:#0b1729;border:1px solid #2a3c55;color:#fff;border-radius:7px">
                            <option value="INVESTIGATING">Sedang Ditangani</option>
                            <option value="RESOLVED">Selesai</option>
                        </select>
                        <button class="button secondary" type="submit">Perbarui Status</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="empty">Belum ada kendala pada pengiriman ini.</div>
        @endforelse
        <form class="operation-form" method="POST" action="{{ route('pengiriman.exceptions.store', $pengiriman) }}">
            @csrf
            <select name="jenis" required>
                <option value="">Pilih jenis kendala</option>
                <option value="CUSTOMS_HOLD">Tertahan di Bea Cukai</option>
                <option value="WEATHER_DELAY">Keterlambatan Cuaca</option>
                <option value="PORT_CONGESTION">Kepadatan Pelabuhan</option>
                <option value="DAMAGED">Barang Rusak</option>
                <option value="MISROUTED">Salah Rute</option>
                <option value="DOCUMENTATION_ISSUE">Masalah Dokumen</option>
            </select>
            <select name="severity" required>
                <option value="LOW">Rendah</option><option value="MEDIUM">Sedang</option><option value="HIGH">Tinggi</option>
            </select>
            <textarea name="deskripsi" required placeholder="Jelaskan gangguan yang terjadi"></textarea>
            <button class="button" type="submit">Catat Kendala</button>
        </form>
    </section>

    <section class="panel" id="faktur">
        <div class="invoice-head">
            <div>
                <div class="panel-title" style="margin-bottom:8px"><h2>Faktur Pengiriman</h2></div>
                <div class="invoice-number">INV-{{ $pengiriman->nomor_resi }}</div>
                <p class="subtitle">Dokumen rincian biaya pengiriman CargoTrace</p>
            </div>
            <button class="button no-print" onclick="window.print()">Cetak Faktur</button>
        </div>

        <div class="grid">
            <div>
                <div class="info-row"><span class="info-label">Nomor Faktur</span><span class="info-value">INV-{{ $pengiriman->nomor_resi }}</span></div>
                <div class="info-row"><span class="info-label">Tanggal Dibuat</span><span class="info-value">{{ $pengiriman->created_at?->format('d-m-Y') ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Nomor Resi</span><span class="info-value">{{ $pengiriman->nomor_resi }}</span></div>
            </div>
            <div>
                <div class="info-row"><span class="info-label">Pengirim</span><span class="info-value">{{ $pengiriman->nama_pengirim ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Penerima</span><span class="info-value">{{ $pengiriman->nama_penerima ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">Perusahaan</span><span class="info-value">{{ $pengiriman->perusahaanPengiriman->nama_perusahaan ?? '-' }}</span></div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Deskripsi</th><th>Berat</th><th>Layanan</th><th>Biaya</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $pengiriman->deskripsi_paket ?? 'Pengiriman paket' }}</td>
                        <td>{{ $pengiriman->berat ?? '-' }} kg</td>
                        <td>{{ $pengiriman->jenis_layanan ?? '-' }}</td>
                        <td>{{ $formatRupiah($biaya) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="total-row">
            <span>Total Biaya Pengiriman</span>
            <span>{{ $formatRupiah($biaya) }}</span>
        </div>
        <p class="print-note">Catatan: Faktur ini merupakan rincian biaya pengiriman dan bukan bukti pembayaran. Status pembayaran tidak ditampilkan karena data pembayaran belum tersedia.</p>
    </section>

    <p class="footer-note">CargoTrace · Detail pengiriman dan dokumentasi perjalanan logistik.</p>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const shipmentPoints = @json($mapPoints);
const shipmentMap = L.map('shipmentMap').setView([0,0],2);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap contributors'}).addTo(shipmentMap);
const usablePoints = shipmentPoints.filter(p => Number.isFinite(Number(p.lat)) && Number.isFinite(Number(p.lng)));
if (usablePoints.length) {
    const bounds = [];
    usablePoints.forEach(p => {
        const point = [Number(p.lat), Number(p.lng)];
        bounds.push(point);
        L.marker(point).addTo(shipmentMap).bindPopup(p.label);
    });
    if (bounds.length > 1) L.polyline(bounds,{color:'#4388ff',weight:4}).addTo(shipmentMap);
    shipmentMap.fitBounds(bounds,{padding:[30,30]});
    document.getElementById('mapMessage').textContent = 'Peta menampilkan titik koordinat yang telah disimpan pada lokasi dan tracking event.';
} else {
    document.getElementById('mapMessage').textContent = 'Koordinat belum tersedia. Lengkapi latitude/longitude lokasi Gudang dan tracking event agar marker tampil.';
}
setTimeout(() => shipmentMap.invalidateSize(), 150);
</script>
@include('partials.global-language')
</body>
</html>
