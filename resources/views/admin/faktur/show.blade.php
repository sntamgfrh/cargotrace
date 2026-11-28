<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Faktur | CargoTrace</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Inter',sans-serif;
            background:#080f1d;
            color:#f3f6fc;
            font-size:12px;
        }
        a { text-decoration:none; }

        .sidebar {
            width:245px;
            height:100vh;
            position:fixed;
            top:0;
            left:0;
            background:linear-gradient(180deg,#0c1729,#091322);
            border-right:1px solid #1c2b40;
            padding:25px 15px;
            display:flex;
            flex-direction:column;
            z-index:10;
        }
        .brand {
            display:flex;
            align-items:center;
            gap:11px;
            padding:0 7px;
            margin-bottom:35px;
        }
        .brand-logo {
            width:39px;
            height:39px;
            border-radius:11px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#4388ff,#2860c5);
            color:white;
            font-size:21px;
            font-weight:800;
        }
        .brand-name { font-size:17px; font-weight:800; }
        .brand-name span { color:#4388ff; }
        .brand-caption {
            font-size:8px;
            color:#8193aa;
            letter-spacing:1px;
            margin-top:4px;
        }
        .nav-label {
            color:#667b98;
            font-size:9px;
            font-weight:700;
            letter-spacing:1px;
            padding:0 10px;
            margin-bottom:12px;
        }
        .nav-menu { display:flex; flex-direction:column; gap:5px; }
        .nav-menu a {
            display:flex;
            align-items:center;
            gap:12px;
            padding:11px 10px;
            border-radius:8px;
            color:#91a2ba;
            font-size:10px;
            font-weight:600;
            transition:.2s;
        }
        .nav-menu a:hover { color:white; background:#172941; }
        .nav-menu a.active {
            color:white;
            background:linear-gradient(90deg,#2859a5,#3477d9);
            box-shadow:0 5px 15px #102b50;
        }
        .nav-icon {
            width:19px;
            height:19px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .nav-icon svg {
            width:17px;
            height:17px;
            fill:none;
            stroke:currentColor;
            stroke-width:1.7;
            stroke-linecap:round;
            stroke-linejoin:round;
        }
        .sidebar-bottom { margin-top:auto; }
        .support-card {
            background:#14243a;
            border:1px solid #263b57;
            border-radius:10px;
            padding:14px;
            margin-bottom:20px;
        }
        .support-card h4 { font-size:10px; margin-bottom:7px; }
        .support-card p {
            color:#91a2ba;
            font-size:9px;
            line-height:1.7;
            margin-bottom:12px;
        }
        .support-card a {
            display:block;
            text-align:center;
            background:#253d5b;
            color:#d9e9ff;
            padding:9px;
            border-radius:7px;
            font-size:10px;
            font-weight:600;
        }
        .profile {
            display:flex;
            align-items:center;
            gap:10px;
            border-top:1px solid #243249;
            padding:18px 7px 0;
        }
        .profile-avatar {
            width:35px;
            height:35px;
            min-width:35px;
            border-radius:50%;
            background:linear-gradient(135deg,#d8e9ff,#6e96c5);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#10223a;
            font-weight:800;
            font-size:11px;
        }
        .profile-name { font-size:10px; font-weight:700; }
        .profile-role { color:#8092aa; font-size:9px; margin-top:4px; }

        .main { margin-left:245px; padding:25px 30px; min-height:100vh; }
        .topbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:30px;
        }
        .breadcrumb {
            display:flex;
            align-items:center;
            gap:8px;
            color:#71839d;
            font-size:10px;
        }
        .breadcrumb span { color:#52647d; }
        .breadcrumb strong { color:#a9bad0; font-weight:500; }
        .notification {
            width:39px;
            height:39px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#111d30;
            border:1px solid #24334b;
            border-radius:10px;
            color:#a6b8d0;
            font-size:17px;
        }
        .page-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:22px;
        }
        .page-header h1 { font-size:22px; font-weight:800; }
        .page-header p { color:#8b9bb2; font-size:11px; margin-top:8px; }
        .actions { display:flex; gap:9px; flex-wrap:wrap; }
        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:10px 14px;
            border-radius:7px;
            font-size:10px;
            font-weight:700;
            cursor:pointer;
            border:1px solid transparent;
        }
        .btn-primary { background:linear-gradient(135deg,#397ce7,#2860c5); color:white; }
        .btn-secondary { background:#1a2a40; color:#a9bad0; border-color:#30435d; }

        .invoice-card {
            background:#111d30;
            border:1px solid #24334b;
            border-radius:12px;
            overflow:hidden;
        }
        .invoice-header {
            padding:25px;
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:20px;
            border-bottom:1px solid #24334b;
        }
        .invoice-brand {
            font-size:21px;
            font-weight:800;
        }
        .invoice-brand span { color:#4388ff; }
        .invoice-caption {
            color:#8193aa;
            font-size:9px;
            letter-spacing:1px;
            margin-top:6px;
        }
        .invoice-number { text-align:right; }
        .invoice-number h2 {
            color:#8bbaff;
            font-size:17px;
            margin-bottom:7px;
        }
        .invoice-number p { color:#8193aa; font-size:10px; line-height:1.8; }
        .invoice-body { padding:25px; }
        .section-title {
            color:#8bbaff;
            font-size:10px;
            font-weight:800;
            letter-spacing:.8px;
            margin-bottom:13px;
        }
        .info-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:15px;
            margin-bottom:25px;
        }
        .info-box {
            background:#0c1728;
            border:1px solid #24364f;
            border-radius:9px;
            padding:17px;
        }
        .info-box h3 { font-size:11px; margin-bottom:12px; }
        .info-row {
            display:flex;
            justify-content:space-between;
            gap:15px;
            padding:8px 0;
            border-bottom:1px solid #1d2c42;
            font-size:10px;
        }
        .info-row:last-child { border-bottom:0; }
        .info-row span:first-child { color:#8193aa; }
        .info-row span:last-child {
            color:#e4ecf7;
            text-align:right;
            font-weight:600;
        }
        .route-box {
            display:grid;
            grid-template-columns:1fr auto 1fr;
            align-items:center;
            gap:15px;
            background:#0c1728;
            border:1px solid #24364f;
            border-radius:9px;
            padding:20px;
            margin-bottom:25px;
        }
        .route-place small {
            display:block;
            color:#8193aa;
            font-size:9px;
            margin-bottom:7px;
        }
        .route-place strong { font-size:13px; }
        .route-place p { color:#8193aa; font-size:10px; margin-top:5px; }
        .route-arrow { color:#4388ff; font-size:22px; }
        .cost-table {
            width:100%;
            border-collapse:collapse;
            margin-bottom:20px;
        }
        .cost-table th {
            background:#142239;
            color:#8195b0;
            text-align:left;
            font-size:9px;
            padding:13px;
            letter-spacing:.5px;
        }
        .cost-table td {
            padding:15px 13px;
            border-bottom:1px solid #24334b;
            font-size:10px;
            color:#dce5f2;
        }
        .cost-table td:last-child { text-align:right; font-weight:700; }
        .total-box {
            display:flex;
            justify-content:flex-end;
        }
        .total-inner {
            width:300px;
            background:#14233a;
            border:1px solid #29466c;
            border-radius:9px;
            padding:17px;
        }
        .total-row {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            color:#a9bad0;
            font-size:10px;
        }
        .total-row strong { color:#68e0b2; font-size:19px; }
        .invoice-note {
            border-top:1px solid #24334b;
            margin-top:25px;
            padding-top:18px;
            color:#8193aa;
            font-size:10px;
            line-height:1.8;
        }
        .invoice-note strong { color:#cbd8e8; }
        .footer {
            display:flex;
            justify-content:space-between;
            gap:15px;
            margin-top:25px;
            color:#71839d;
            font-size:9px;
        }

        @media(max-width:760px) {
            .sidebar { width:68px; min-width:68px; max-width:68px; padding:20px 8px; }
            .brand { justify-content:center; padding:0; margin-bottom:30px; }
            .brand-text,.nav-label,.nav-menu a .nav-text,.support-card,.profile-info { display:none; }
            .nav-menu a { justify-content:center; padding:13px 5px; }
            .profile { justify-content:center; padding:15px 0 0; }
            .main { margin-left:68px; padding:20px 15px; }
            .page-header { flex-direction:column; align-items:flex-start; }
            .info-grid { grid-template-columns:1fr; }
        }
        @media(max-width:480px) {
            .main { padding:18px 10px; }
            .invoice-header { flex-direction:column; }
            .invoice-number { text-align:left; }
            .route-box { grid-template-columns:1fr; }
            .route-arrow { transform:rotate(90deg); text-align:center; }
            .total-inner { width:100%; }
            .footer { flex-direction:column; }
        }

        @media print {
            body { background:white; color:#111; }
            .sidebar,.topbar,.page-header,.no-print { display:none !important; }
            .main { margin:0; padding:0; }
            .invoice-card { border:0; background:white; color:#111; }
            .invoice-header,.invoice-body { padding:15px 20px; }
            .invoice-brand,.invoice-number h2,.section-title,
            .route-place strong,.info-box h3 { color:#111; }
            .invoice-caption,.invoice-number p,.route-place small,
            .route-place p,.info-row span:first-child,.invoice-note,
            .footer { color:#555; }
            .info-box,.route-box,.total-inner { background:white; border:1px solid #ccc; }
            .info-row { border-color:#ddd; }
            .info-row span:last-child,.cost-table td { color:#111; }
            .cost-table th { background:#eee; color:#333; }
            .cost-table td { border-color:#ddd; }
            .total-row strong { color:#111; }
        }
    </style>
    @include('partials.sidebar-style')
</head>
<body>

@include('partials.sidebar')

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<main class="main">
    <div class="topbar">
        <div class="breadcrumb">
            Dashboard <span>/</span>
            <a href="{{ route('admin.faktur.index') }}" style="color:#8193aa;">Faktur</a>
            <span>/</span> <strong>Detail Faktur</strong>
        </div>
        <div class="notification">♧</div>
    </div>

    <header class="page-header">
        <div>
            <h1>Detail Faktur Pengiriman</h1>
            <p>Rincian informasi dan biaya pengiriman CargoTrace.</p>
        </div>
        <div class="actions no-print">
            <a href="{{ route('admin.faktur.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Faktur</button>
        </div>
    </header>

    <section class="invoice-card">
        <div class="invoice-header">
            <div>
                <div class="invoice-brand">Cargo<span>Trace</span></div>
                <div class="invoice-caption">LOGISTICS MANAGEMENT</div>
            </div>
            <div class="invoice-number">
                <h2>FAKTUR PENGIRIMAN</h2>
                <p>
                    Nomor Faktur: INV-{{ $pengiriman->nomor_resi }}<br>
                    Nomor Resi: {{ $pengiriman->nomor_resi }}<br>
                    Tanggal: {{ $pengiriman->created_at ? $pengiriman->created_at->format('d F Y') : '-' }}
                </p>
            </div>
        </div>

        <div class="invoice-body">
            <div class="section-title">INFORMASI PENGIRIM DAN PENERIMA</div>

            <div class="info-grid">
                <div class="info-box">
                    <h3>Informasi Pengirim</h3>
                    <div class="info-row">
                        <span>Nama</span>
                        <span>{{ $pengiriman->nama_pengirim ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Telepon</span>
                        <span>{{ $pengiriman->telepon_pengirim ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Alamat</span>
                        <span>{{ $pengiriman->alamat_pengirim ?? '-' }}</span>
                    </div>
                </div>

                <div class="info-box">
                    <h3>Informasi Penerima</h3>
                    <div class="info-row">
                        <span>Nama</span>
                        <span>{{ $pengiriman->nama_penerima ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Telepon</span>
                        <span>{{ $pengiriman->telepon_penerima ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Alamat</span>
                        <span>{{ $pengiriman->alamat_penerima ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">RUTE PENGIRIMAN</div>

            <div class="route-box">
                <div class="route-place">
                    <small>LOKASI ASAL</small>
                    <strong>{{ $pengiriman->kota_asal ?? '-' }}</strong>
                    <p>{{ $pengiriman->negara_asal ?? '-' }}</p>
                </div>
                <div class="route-arrow">→</div>
                <div class="route-place">
                    <small>LOKASI TUJUAN</small>
                    <strong>{{ $pengiriman->kota_tujuan ?? '-' }}</strong>
                    <p>{{ $pengiriman->negara_tujuan ?? '-' }}</p>
                </div>
            </div>

            <div class="section-title">RINCIAN PENGIRIMAN</div>

            <div class="info-grid">
                <div class="info-box">
                    <h3>Informasi Paket</h3>
                    <div class="info-row">
                        <span>Deskripsi Paket</span>
                        <span>{{ $pengiriman->deskripsi_paket ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Jenis Barang</span>
                        <span>{{ $pengiriman->jenis_barang ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Berat</span>
                        <span>{{ $pengiriman->berat !== null ? $pengiriman->berat . ' kg' : '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Volume</span>
                        <span>{{ $pengiriman->volume !== null ? $pengiriman->volume . ' m³' : '-' }}</span>
                    </div>
                </div>

                <div class="info-box">
                    <h3>Informasi Layanan</h3>
                    <div class="info-row">
                        <span>Perusahaan</span>
                        <span>{{ $pengiriman->perusahaanPengiriman->nama_perusahaan ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Jenis Layanan</span>
                        <span>{{ $pengiriman->jenis_layanan ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span>Status Pengiriman</span>
                        <span>{{ \App\Support\Label::status($pengiriman->status ?? 'created') }}</span>
                    </div>
                    <div class="info-row">
                        <span>Estimasi Tiba</span>
                        <span>{{ $pengiriman->perkiraan_tiba ? $pengiriman->perkiraan_tiba->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="section-title">RINCIAN BIAYA</div>

            <table class="cost-table">
                <thead>
                    <tr>
                        <th>DESKRIPSI</th>
                        <th>JUMLAH</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Biaya layanan pengiriman {{ $pengiriman->jenis_layanan ?? '' }}</td>
                        <td class="currency-amount" data-idr="{{ (float) $pengiriman->biaya_pengiriman }}">
                            Rp {{ number_format((float) $pengiriman->biaya_pengiriman, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="total-box">
                <div class="total-inner">
                    <div class="total-row">
                        <span>Total Biaya Pengiriman</span>
                        <strong class="currency-amount" data-idr="{{ (float) $pengiriman->biaya_pengiriman }}">Rp {{ number_format((float) $pengiriman->biaya_pengiriman, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <div class="invoice-note">
                <strong>Catatan:</strong><br>
                Dokumen ini merupakan rincian informasi biaya pengiriman berdasarkan data yang tercatat di CargoTrace.
                Dokumen ini bukan bukti pembayaran dan tidak menunjukkan status pelunasan.
            </div>

            <div class="footer">
                <span>CargoTrace Logistics Management</span>
                <span>Nomor Resi: {{ $pengiriman->nomor_resi }}</span>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const names = { IDR:'Rupiah Indonesia', USD:'Dolar Amerika', CNY:'Yuan Tiongkok', JPY:'Yen Jepang', EUR:'Euro', GBP:'Pound Sterling', SGD:'Dolar Singapura', MYR:'Ringgit Malaysia' };
    const options = { IDR:['id-ID',0], USD:['en-US',2], CNY:['zh-CN',2], JPY:['ja-JP',0], EUR:['de-DE',2], GBP:['en-GB',2], SGD:['en-SG',2], MYR:['ms-MY',2] };
    let currency = 'IDR';
    try { currency = localStorage.getItem('cargotrace_currency') || 'IDR'; } catch (error) {}
    if (!Object.prototype.hasOwnProperty.call(names, currency)) currency = 'IDR';
    const elements = document.querySelectorAll('.currency-amount[data-idr]');
    function render(rates) {
        const config = options[currency];
        elements.forEach((element) => {
            const amount = Number(element.dataset.idr || 0) * Number(rates[currency] || 1);
            element.textContent = new Intl.NumberFormat(config[0], { style:'currency', currency, minimumFractionDigits:config[1], maximumFractionDigits:config[1] }).format(amount);
        });
    }
    async function applyCurrency() {
        if (currency === 'IDR') { render({IDR:1}); return; }
        const cacheKey = 'cargotrace_idr_exchange_rates_v1';
        try {
            const cached = JSON.parse(localStorage.getItem(cacheKey) || 'null');
            if (cached && cached.timestamp && Date.now() - cached.timestamp < 6*60*60*1000 && cached.rates && Number.isFinite(Number(cached.rates[currency]))) { render(cached.rates); return; }
        } catch (error) {}
        try {
            const response = await fetch('https://open.er-api.com/v6/latest/IDR', {cache:'no-store'});
            if (!response.ok) throw new Error('Kurs tidak tersedia');
            const data = await response.json();
            if (data.result !== 'success' || !Number.isFinite(Number(data.rates?.[currency]))) throw new Error('Kurs tidak valid');
            localStorage.setItem(cacheKey, JSON.stringify({timestamp:Date.now(), rates:data.rates}));
            render(data.rates);
        } catch (error) {
            console.warn('Konversi mata uang faktur gagal:', error);
            elements.forEach((element) => { element.textContent = new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(Number(element.dataset.idr || 0)); });
        }
    }
    applyCurrency();
})();
</script>

@include('partials.global-language')
</body>
</html>
