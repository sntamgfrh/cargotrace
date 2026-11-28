<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Laporan</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg:#080f1d;
            --sidebar:#0b1425;
            --panel:#111d30;
            --panel-light:#16243a;
            --border:#24334b;
            --text:#f3f6fc;
            --muted:#8b9bb2;
            --blue:#4388ff;
            --green:#2cc98b;
            --orange:#f5a623;
            --red:#f15b69;
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body {
            background:var(--bg);
            color:var(--text);
            font-family:Inter,sans-serif;
            font-size:13px;
        }

        a {
            text-decoration:none;
            color:inherit;
        }

        button,input {
            font-family:inherit;
        }

        .sidebar {
            position:fixed;
            top:0;
            left:0;
            bottom:0;
            width:245px;
            min-width:245px;
            max-width:245px;
            height:100vh;
            background:linear-gradient(180deg,#0c1729,#091322);
            border-right:1px solid #1c2b40;
            padding:25px 15px;
            display:flex;
            flex-direction:column;
            overflow-y:auto;
            overflow-x:hidden;
            z-index:10;
        }

        .sidebar::-webkit-scrollbar {
            width:5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background:#344967;
            border-radius:10px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:12px;
            padding:0 12px;
            margin-bottom:35px;
            flex-shrink:0;
        }

        .brand-logo {
            width:39px;
            height:39px;
            min-width:39px;
            border-radius:12px;
            background:linear-gradient(135deg,#78b8ff,#3166d8);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:21px;
            font-weight:800;
            color:white;
            box-shadow:0 5px 20px #4388ff30;
        }

        .brand-name {
            font-size:18px;
            font-weight:800;
            letter-spacing:-.7px;
        }

        .brand-name span {
            color:#76aaff;
        }

        .brand-caption {
            color:#778aa4;
            font-size:9px;
            margin-top:4px;
        }

        .nav-label {
            font-size:9px;
            color:#70839d;
            font-weight:700;
            letter-spacing:1.5px;
            padding:0 13px;
            margin:15px 0 11px;
        }

        .nav-menu {
            display:flex;
            flex-direction:column;
            gap:5px;
            flex-shrink:0;
        }

        .nav-menu a {
            display:flex;
            align-items:center;
            gap:12px;
            color:#91a2ba;
            padding:12px 13px;
            border-radius:9px;
            font-size:11px;
            font-weight:500;
            transition:.2s;
        }

        .nav-menu a:hover {
            background:#17263b;
            color:white;
        }

        .nav-menu a.active {
            background:linear-gradient(90deg,#2859a5,#3477d9);
            color:white;
            box-shadow:0 5px 18px #3477d925;
        }

        .nav-menu .nav-icon {
            width:24px;
            height:24px;
            min-width:24px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border:1px solid rgba(120,190,255,.35);
            border-radius:7px;
            background:linear-gradient(
                135deg,
                rgba(95,165,255,.24),
                rgba(30,105,220,.10),
                rgba(80,210,255,.16)
            );
            box-shadow:0 2px 7px rgba(0,100,255,.12);
            backdrop-filter:blur(8px);
            -webkit-backdrop-filter:blur(8px);
            transition:all .25s ease;
            flex-shrink:0;
        }

        .nav-menu .nav-icon svg {
            width:14px;
            height:14px;
            fill:none;
            stroke:#9ed8ff;
            stroke-width:1.7;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .nav-menu a:hover .nav-icon,
        .nav-menu a.active .nav-icon {
            border-color:rgba(100,195,255,.85);
            background:rgba(55,145,255,.3);
            box-shadow:0 0 8px rgba(40,145,255,.25);
        }

        .nav-menu a.active .nav-icon svg {
            stroke:#fff;
        }

        .sidebar-bottom {
            margin-top:auto;
            flex-shrink:0;
        }

        .support-card {
            padding:15px;
            background:linear-gradient(145deg,#172a43,#111d30);
            border:1px solid #2a3e59;
            border-radius:12px;
            margin-bottom:20px;
        }

        .support-card h4 {
            font-size:11px;
            margin-bottom:8px;
        }

        .support-card p {
            color:#8fa2bb;
            font-size:10px;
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

        .avatar {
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

        .profile-name {
            font-size:10px;
            font-weight:700;
        }

        .profile-role {
            color:#8092aa;
            font-size:9px;
            margin-top:4px;
        }

        .main {
            margin-left:245px;
            padding:25px 30px;
            max-width:1800px;
            min-height:100vh;
        }

        .topbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:25px;
        }

        .breadcrumb {
            display:flex;
            align-items:center;
            gap:8px;
            color:#71839d;
            font-size:10px;
        }

        .breadcrumb span {
            color:#52647d;
        }

        .breadcrumb strong {
            color:#a9bad0;
            font-weight:500;
        }

        .notification {
            width:38px;
            height:38px;
            border:1px solid #26364e;
            border-radius:9px;
            background:#111d30;
            color:#b5c6dc;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:16px;
        }

        .page-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:25px;
        }

        .page-header h1 {
            font-size:22px;
            font-weight:800;
            letter-spacing:-.7px;
        }

        .page-header p {
            color:var(--muted);
            font-size:10px;
            margin-top:7px;
        }

        .admin-label {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:9px 12px;
            border:1px solid #29466c;
            border-radius:8px;
            color:#a9caff;
            background:#142641;
            font-size:10px;
            font-weight:600;
            white-space:nowrap;
        }

        .admin-label span {
            width:7px;
            height:7px;
            border-radius:50%;
            background:var(--green);
        }

        /* STATISTIK */

        .stats {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:13px;
            margin-bottom:23px;
        }

        .stat-card {
            background:linear-gradient(145deg,#142239,#101b2d);
            border:1px solid #25364e;
            border-radius:13px;
            padding:19px;
            min-width:0;
            transition:.2s;
        }

        .stat-card:hover {
            border-color:#45658c;
            transform:translateY(-2px);
        }

        .stat-top {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
        }

        .stat-label {
            color:#95a6bd;
            font-size:10px;
            font-weight:600;
        }

        .stat-icon {
            width:36px;
            height:36px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:10px;
            font-size:15px;
            flex-shrink:0;
        }

        .icon-blue {
            background:#1d3658;
            color:#79b0ff;
        }

        .icon-orange {
            background:#403222;
            color:#ffc46c;
        }

        .icon-green {
            background:#173c36;
            color:#51d5a0;
        }

        .icon-red {
            background:#402630;
            color:#ff8993;
        }

        .stat-value {
            font-size:27px;
            font-weight:800;
            margin-top:15px;
            letter-spacing:-.8px;
            overflow-wrap:anywhere;
        }

        .stat-description {
            color:#7e91aa;
            font-size:9px;
            margin-top:8px;
        }

        /* PANEL */

        .panel {
            background:linear-gradient(145deg,#121f33,#101a2b);
            border:1px solid #24354c;
            border-radius:14px;
            overflow:hidden;
            margin-bottom:20px;
        }

        .panel-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            padding:19px 20px;
            border-bottom:1px solid #24354c;
        }

        .panel-header h3 {
            font-size:12px;
            font-weight:800;
        }

        .panel-header p {
            color:#8193ab;
            font-size:9px;
            margin-top:6px;
        }

        /* FILTER */

        .filter-form {
            padding:18px 20px;
            display:grid;
            grid-template-columns:repeat(2,minmax(160px,1fr)) auto auto;
            gap:10px;
            border-bottom:1px solid #24354c;
        }

        .filter-form input {
            width:100%;
            min-width:0;
            height:38px;
            padding:0 11px;
            border-radius:8px;
            border:1px solid #2a3b52;
            background:#0d192a;
            color:#e8effa;
            outline:none;
            font-size:10px;
        }

        .filter-form input:focus {
            border-color:var(--blue);
        }

        .btn {
            height:38px;
            padding:0 15px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border:0;
            border-radius:8px;
            font-size:10px;
            font-weight:700;
            cursor:pointer;
            white-space:nowrap;
        }

        .btn-primary {
            color:white;
            background:linear-gradient(135deg,#397ce7,#2860c5);
            box-shadow:0 5px 18px #3477d925;
        }

        .btn-secondary {
            color:#d6e2f1;
            background:#17263b;
            border:1px solid #30435d;
        }

        /* GRAFIK */

        .chart-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:18px;
            margin-bottom:20px;
        }

        .chart-panel {
            background:linear-gradient(145deg,#121f33,#101a2b);
            border:1px solid #24354c;
            border-radius:14px;
            padding:20px;
            min-width:0;
        }

        .chart-title {
            font-size:12px;
            font-weight:800;
        }

        .chart-description {
            color:#8193ab;
            font-size:9px;
            margin-top:6px;
            margin-bottom:20px;
        }

        .chart-container {
            position:relative;
            height:260px;
            width:100%;
        }

        /* TABEL */

        .table-wrapper {
            width:100%;
            overflow-x:auto;
        }

        table {
            width:100%;
            min-width:550px;
            border-collapse:collapse;
        }

        thead {
            background:#152238;
        }

        th {
            padding:13px 18px;
            text-align:left;
            color:#8497af;
            font-size:8px;
            font-weight:700;
            white-space:nowrap;
        }

        td {
            padding:15px 18px;
            border-top:1px solid #202f44;
            color:#dce5f2;
            font-size:9px;
            vertical-align:middle;
        }

        tbody tr:hover {
            background:#17263a;
        }

        .status-count {
            color:#9ac4ff;
            font-weight:700;
        }

        .percentage {
            color:#51d5a0;
            font-weight:700;
        }

        /* AUDIT LOG: tampilan aktivitas yang mudah dibaca */
        .audit-table {
            min-width:760px;
        }

        .audit-action {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 9px;
            border:1px solid transparent;
            border-radius:7px;
            font-size:9px;
            font-weight:700;
            white-space:nowrap;
        }

        .audit-action--created {
            color:#70e0b1;
            background:#173c36;
            border-color:#285b4d;
        }

        .audit-action--updated {
            color:#9ac4ff;
            background:#1d3658;
            border-color:#315887;
        }

        .audit-action--deleted {
            color:#ff9ca5;
            background:#402630;
            border-color:#70404c;
        }

        .audit-action--other {
            color:#e2c58b;
            background:#393222;
            border-color:#5b4829;
        }

        .audit-entity strong {
            display:block;
            color:#e8effa;
            font-size:9px;
            font-weight:700;
            overflow-wrap:anywhere;
        }

        .audit-entity small {
            display:block;
            margin-top:4px;
            color:#8193ab;
            font-size:8px;
        }

        .audit-detail {
            min-width:230px;
            max-width:460px;
            color:#c7d4e6;
            white-space:normal;
            line-height:1.65;
            overflow-wrap:anywhere;
        }

        .audit-detail-item + .audit-detail-item {
            margin-top:3px;
        }

        .audit-detail-label {
            color:#8298b5;
            font-weight:600;
        }

        .empty-state {
            text-align:center;
            padding:35px 20px;
            color:#8294ac;
        }

        .empty-state strong {
            display:block;
            color:#dce5f2;
            font-size:12px;
            margin-bottom:7px;
        }

        .note {
            padding:15px 18px;
            border:1px solid #5b4829;
            background:#29251c;
            border-radius:10px;
            color:#d8bd83;
            font-size:10px;
            line-height:1.7;
            margin-bottom:20px;
        }

        .note strong {
            color:#ffcf76;
        }

        .footer-text {
            color:#70839d;
            font-size:9px;
            text-align:center;
            padding:15px 0;
        }

        /* PERBAIKAN PANAH PAGINATION AUDIT LOG */
.audit-pagination {
    padding: 16px 20px;
    overflow-x: auto;
    color: #dce5f2;
}

.audit-pagination nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.audit-pagination svg {
    width: 14px !important;
    height: 14px !important;
    max-width: 14px !important;
    max-height: 14px !important;
    display: inline-block !important;
    vertical-align: middle;
}

.audit-pagination a,
.audit-pagination span {
    font-size: 10px;
}

.audit-pagination a {
    color: #c8d8ed;
    text-decoration: none;
}

.audit-pagination a:hover {
    color: #ffffff;
}

.audit-pagination [aria-current="page"] span {
    background: #3477d9;
    color: #ffffff;
    border-radius: 6px;
    padding: 5px 9px;
}

        @media(max-width:1250px) {
            .sidebar {
                width:215px;
                min-width:215px;
                max-width:215px;
            }

            .main {
                margin-left:215px;
                padding:22px;
            }

            .stats {
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width:900px) {
            .chart-grid {
                grid-template-columns:1fr;
            }

            .filter-form {
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width:760px) {
            .sidebar {
                width:68px;
                min-width:68px;
                max-width:68px;
                padding:20px 8px;
            }

            .brand {
                justify-content:center;
                padding:0;
            }

            .brand > div:not(.brand-logo),
            .nav-label,
            .nav-text,
            .sidebar-bottom {
                display:none;
            }

            .nav-menu a {
                justify-content:center;
                padding:13px 5px;
            }

            .main {
                margin-left:68px;
                width:calc(100% - 68px);
                padding:17px 12px;
            }

            .topbar {
                align-items:flex-start;
                flex-direction:column;
            }

            .page-header {
                align-items:flex-start;
                flex-direction:column;
            }

            .stats {
                grid-template-columns:1fr;
                gap:9px;
            }

            .stat-card {
                padding:13px;
            }

            .filter-form {
                grid-template-columns:1fr;
            }

            .chart-container {
                height:230px;
            }
        }

        @media(max-width:420px) {
            .main {
                padding:18px 10px;
            }

            .page-header h1 {
                font-size:19px;
            }

            .panel-header {
                padding:15px;
            }
        }
    </style>
    @include('partials.sidebar-style')
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          style="display:none;">
        @csrf
    </form>

    {{-- MAIN --}}
    <main class="main">

        <div class="topbar">
            <div class="breadcrumb">
                Dashboard <span>/</span> <strong>Laporan</strong>
            </div>

            <div class="notification">♧</div>
        </div>

        <header class="page-header">
            <div>
                <h1>Laporan Pengiriman</h1>
                <p>Ringkasan dan analisis aktivitas logistik CargoTrace.</p>
            </div>

            <div class="admin-label">
                <span></span>
                Mode Administrator
            </div>
        </header>

        {{-- FILTER TANGGAL --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h3>Filter Periode Laporan</h3>
                    <p>Pilih rentang tanggal untuk melihat laporan pengiriman.</p>
                </div>
            </div>

            <form action="{{ route('admin.laporan.index') }}"
                  method="GET"
                  class="filter-form">

                <input type="date"
                       name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}"
                       title="Tanggal mulai">

                <input type="date"
                       name="tanggal_selesai"
                       value="{{ request('tanggal_selesai') }}"
                       title="Tanggal selesai">

                <button type="submit" class="btn btn-primary">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.laporan.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </form>
        </section>

        {{-- STATISTIK --}}
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Pengiriman</div>
                    <div class="stat-icon icon-blue">▤</div>
                </div>

                <div class="stat-value">
                    {{ number_format($totalPengiriman) }}
                </div>

                <div class="stat-description">
                    Seluruh data pengiriman sesuai filter
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Pengiriman Terkirim</div>
                    <div class="stat-icon icon-green">✓</div>
                </div>

                <div class="stat-value">
                    {{ number_format($totalTerkirim) }}
                </div>

                <div class="stat-description">
                    Pengiriman yang sudah diterima
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Pengiriman Terlambat</div>
                    <div class="stat-icon icon-red">!</div>
                </div>

                <div class="stat-value">
                    {{ number_format($totalTerlambat) }}
                </div>

                <div class="stat-description">
                    Estimasi tiba terlewati dan belum diterima
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Tingkat Keterlambatan</div>
                    <div class="stat-icon icon-orange">%</div>
                </div>

                <div class="stat-value">
                    {{ number_format($persentaseTerlambat,1,',','.') }}%
                </div>

                <div class="stat-description">
                    Persentase terlambat dari total pengiriman
                </div>
            </div>

        </section>

        {{-- TOTAL BIAYA --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h3>Total Biaya Pengiriman</h3>
                    <p>Akumulasi biaya dari seluruh data sesuai periode filter.</p>
                </div>
            </div>

            <div style="padding:22px 20px;">
                <div id="reportTotalBiaya"
                     data-idr="{{ (float) $totalBiaya }}"
                     style="font-size:25px;font-weight:800;color:#51d5a0;">
                    Rp {{ number_format((float) $totalBiaya, 0, ',', '.') }}
                </div>
                <div style="color:#8193ab;font-size:9px;margin-top:7px;">
                    Total biaya pengiriman tercatat
                </div>
                <div id="reportCurrencyInfo" style="color:#8193ab;font-size:9px;margin-top:8px;">
                    Nilai asli tersimpan dalam Rupiah Indonesia (IDR).
                </div>
                <div style="color:#8193ab;font-size:9px;margin-top:4px;">
                    Kurs indikatif dari
                    <a href="https://www.exchangerate-api.com" target="_blank" rel="noopener noreferrer" style="color:#9ac4ff;text-decoration:underline;">Rates By Exchange Rate API</a>.
                </div>
            </div>
        </section>

        {{-- GRAFIK --}}
        <div class="chart-grid">

            <section class="chart-panel">
                <h3 class="chart-title">Pengiriman Berdasarkan Status</h3>
                <p class="chart-description">
                    Perbandingan jumlah pengiriman pada setiap status.
                </p>

                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </section>

            <section class="chart-panel">
                <h3 class="chart-title">Pengiriman Berdasarkan Perusahaan</h3>
                <p class="chart-description">
                    Jumlah pengiriman menurut perusahaan ekspedisi.
                </p>

                <div class="chart-container">
                    <canvas id="companyChart"></canvas>
                </div>
            </section>

        </div>

        <section class="chart-panel" style="margin-bottom:20px;">
            <h3 class="chart-title">Tren Pengiriman Bulanan</h3>
            <p class="chart-description">
                Jumlah pengiriman berdasarkan bulan pembuatan data.
            </p>

            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </section>

        {{-- RINCIAN STATUS --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h3>Rincian Status Pengiriman</h3>
                    <p>Jumlah dan persentase pengiriman untuk setiap status.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>STATUS PENGIRIMAN</th>
                            <th>JUMLAH</th>
                            <th>PERSENTASE</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($statusPengiriman as $status)

                            <tr>
                                <td>
                                    {{ \App\Support\Label::status($status->status ?? 'created') }}
                                </td>

                                <td>
                                    <span class="status-count">
                                        {{ number_format($status->jumlah) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="percentage">
                                        {{ $totalPengiriman > 0
                                            ? number_format(($status->jumlah / $totalPengiriman) * 100,1,',','.')
                                            : '0,0' }}%
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <strong>Belum ada data status</strong>
                                        Data pengiriman belum tersedia untuk periode ini.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <section class="panel" style="margin-top:20px;">
            <div class="panel-header">
                <div>
                    <h3>Log Audit</h3>
                    <p>Catatan aktor, aktivitas, waktu, dan perubahan data dalam bahasa yang mudah dipahami.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>WAKTU</th>
                            <th>AKTOR</th>
                            <th>AKSI</th>
                            <th>ENTITAS</th>
                            <th>DETAIL PERUBAHAN</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($auditLogs as $log)
                        @php
                            // Normalisasi aksi audit agar tampil sebagai bahasa manusia.
                            $aksiRaw = strtolower(trim((string) ($log->aksi ?? '')));

                            $aksiMap = [
                                'location.created' => 'Lokasi ditambahkan',
                                'location.updated' => 'Lokasi diperbarui',
                                'location.deleted' => 'Lokasi dihapus',
                                'tracking.created' => 'Tracking ditambahkan',
                                'tracking.updated' => 'Tracking diperbarui',
                                'tracking.deleted' => 'Tracking dihapus',
                                'shipment.created' => 'Pengiriman dibuat',
                                'shipment.updated' => 'Pengiriman diperbarui',
                                'shipment.deleted' => 'Pengiriman dihapus',
                                'shipment.status_updated' => 'Status pengiriman diperbarui',
                                'carrier.created' => 'Carrier ditambahkan',
                                'carrier.updated' => 'Carrier diperbarui',
                                'carrier.deleted' => 'Carrier dihapus',
                                'exception.created' => 'Kendala dibuat',
                                'exception.updated' => 'Kendala diperbarui',
                                'exception.status_updated' => 'Status kendala diperbarui',
                                'shipment_exception.created' => 'Kendala dibuat',
                                'shipment_exception.updated' => 'Kendala diperbarui',
                                'user.created' => 'Pengguna ditambahkan',
                                'user.updated' => 'Data pengguna diperbarui',
                                'user.deleted' => 'Pengguna dihapus',
                            ];

                            $aksiLabel = $aksiMap[$aksiRaw]
                                ?? (filled($aksiRaw)
                                    ? \Illuminate\Support\Str::of($aksiRaw)
                                        ->replace(['.', '_', '-'], ' ')
                                        ->squish()
                                        ->ucfirst()
                                        ->toString()
                                    : 'Aktivitas sistem');

                            $aksiTone = str_contains($aksiRaw, 'created')
                                || str_contains($aksiRaw, 'added')
                                ? 'audit-action--created'
                                : (str_contains($aksiRaw, 'updated')
                                    ? 'audit-action--updated'
                                    : (str_contains($aksiRaw, 'deleted')
                                        ? 'audit-action--deleted'
                                        : 'audit-action--other'));

                            // Ambil nama class tanpa namespace, lalu ubah ke label Indonesia.
                            $entityRaw = class_basename((string) ($log->entity_type ?? ''));
                            $entityKey = strtolower($entityRaw);

                            $entityMap = [
                                'pengiriman' => 'Pengiriman',
                                'shipment' => 'Pengiriman',
                                'shipments' => 'Pengiriman',
                                'lokasi' => 'Lokasi',
                                'location' => 'Lokasi',
                                'locations' => 'Lokasi',
                                'perusahaanpengiriman' => 'Carrier',
                                'carrier' => 'Carrier',
                                'carriers' => 'Carrier',
                                'rutepengiriman' => 'Rute pengiriman',
                                'route' => 'Rute pengiriman',
                                'riwayatpengiriman' => 'Tracking',
                                'trackingevent' => 'Tracking',
                                'tracking' => 'Tracking',
                                'shipmentexception' => 'Kendala pengiriman',
                                'exception' => 'Kendala pengiriman',
                                'user' => 'Pengguna',
                                'users' => 'Pengguna',
                                'auditlog' => 'Log audit',
                            ];

                            $entityLabel = $entityMap[$entityKey]
                                ?? (filled($entityRaw)
                                    ? \Illuminate\Support\Str::headline($entityRaw)
                                    : 'Aktivitas sistem');

                            // Detail dapat berupa array hasil cast, object, atau JSON string.
                            $detailRaw = $log->detail;

                            if ($detailRaw instanceof \Illuminate\Contracts\Support\Arrayable) {
                                $detailData = $detailRaw->toArray();
                            } elseif (is_string($detailRaw)) {
                                $decodedDetail = json_decode($detailRaw, true);
                                $detailData = json_last_error() === JSON_ERROR_NONE
                                    ? $decodedDetail
                                    : ['informasi' => $detailRaw];
                            } elseif (is_object($detailRaw)) {
                                $detailData = json_decode(
                                    json_encode($detailRaw, JSON_UNESCAPED_UNICODE),
                                    true
                                ) ?? [];
                            } else {
                                $detailData = is_array($detailRaw) ? $detailRaw : [];
                            }

                            if (!is_array($detailData)) {
                                $detailData = [];
                            }

                            // Nama objek diambil dari detail jika tersedia agar Entity lebih bermakna.
                            $entityName = null;
                            foreach ([
                                'nomor_resi',
                                'shipment_number',
                                'nama_lokasi',
                                'nama_perusahaan',
                                'kode_rute',
                                'name',
                                'nama',
                            ] as $nameKey) {
                                if (isset($detailData[$nameKey]) && is_scalar($detailData[$nameKey]) && trim((string) $detailData[$nameKey]) !== '') {
                                    $entityName = (string) $detailData[$nameKey];
                                    break;
                                }
                            }

                            $entityId = $log->entity_id !== null
                                ? (string) $log->entity_id
                                : null;

                            // Label detail untuk key yang sering dipakai audit CargoTrace.
                            $detailLabelMap = [
                                'nama_lokasi' => 'Nama lokasi',
                                'nama_perusahaan' => 'Nama carrier',
                                'nomor_resi' => 'Nomor resi',
                                'shipment_number' => 'Nomor pengiriman',
                                'kode_rute' => 'Kode rute',
                                'status' => 'Status',
                                'old_status' => 'Status sebelumnya',
                                'previous_status' => 'Status sebelumnya',
                                'new_status' => 'Status baru',
                                'event_id' => 'ID event tracking',
                                'latitude' => 'Latitude',
                                'longitude' => 'Longitude',
                                'lokasi' => 'Lokasi kejadian',
                                'description' => 'Deskripsi',
                                'keterangan' => 'Keterangan',
                                'email' => 'Email',
                                'role' => 'Peran',
                                'peran' => 'Peran',
                                'quantity' => 'Jumlah',
                                'jumlah' => 'Jumlah',
                            ];

                            $detailLines = [];
                            $sensitiveKeys = [
                                'password',
                                'password_hash',
                                'token',
                                'api_key',
                                'secret',
                                'remember_token',
                            ];

                            foreach ($detailData as $detailKey => $detailValue) {
                                $keyText = strtolower((string) $detailKey);

                                // Jangan tampilkan kredensial atau token di halaman audit.
                                if (
                                    in_array($keyText, $sensitiveKeys, true)
                                    || str_contains($keyText, 'password')
                                    || str_contains($keyText, 'secret')
                                    || str_contains($keyText, 'token')
                                ) {
                                    continue;
                                }

                                $detailLabel = $detailLabelMap[$keyText]
                                    ?? \Illuminate\Support\Str::headline((string) $detailKey);

                                if (is_array($detailValue) || is_object($detailValue)) {
                                    $detailValue = json_encode(
                                        $detailValue,
                                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                                    );
                                } elseif (is_bool($detailValue)) {
                                    $detailValue = $detailValue ? 'Ya' : 'Tidak';
                                } elseif ($detailValue === null || $detailValue === '') {
                                    $detailValue = '—';
                                }

                                if ($keyText === 'status' || $keyText === 'old_status' || $keyText === 'previous_status' || $keyText === 'new_status') {
                                    $statusRaw = strtolower((string) $detailValue);
                                    $statusMap = [
                                        'created' => 'Dibuat',
                                        'booked' => 'Dipesan',
                                        'picked_up' => 'Diambil',
                                        'in_transit' => 'Dalam perjalanan',
                                        'delivered' => 'Terkirim',
                                        'open' => 'Terbuka',
                                        'investigating' => 'Sedang diselidiki',
                                        'resolved' => 'Diselesaikan',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                    $detailValue = $statusMap[$statusRaw]
                                        ?? \App\Support\Label::status((string) $detailValue);
                                }

                                $detailLines[] = [
                                    'label' => $detailLabel,
                                    'value' => (string) $detailValue,
                                ];
                            }
                        @endphp
                        <tr>
                            <td>
                                {{ $log->created_at?->format('d M Y H:i') ?? '—' }}
                            </td>
                            <td>
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td>
                                <span class="audit-action {{ $aksiTone }}">
                                    {{ $aksiLabel }}
                                </span>
                            </td>
                            <td>
                                <div class="audit-entity">
                                    <strong>
                                        {{ $entityLabel }}{{ $entityName ? ' · ' . $entityName : '' }}
                                    </strong>
                                    @if($entityId)
                                        <small>ID data: #{{ $entityId }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="audit-detail">
                                    @forelse($detailLines as $detailLine)
                                        <div class="audit-detail-item">
                                            <span class="audit-detail-label">{{ $detailLine['label'] }}:</span>
                                            {{ $detailLine['value'] }}
                                        </div>
                                    @empty
                                        <span style="color:#8193ab;">Tidak ada rincian perubahan tambahan.</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>Belum ada audit log</strong>
                                    Aktivitas penting akan tercatat di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="audit-pagination">
    {{ $auditLogs->links() }}
</div>
        </section>

        {{-- CATATAN --}}
        <div class="note">
            <strong>Catatan laporan:</strong>
            Keterlambatan dihitung dari perbandingan expected arrival dan latest ETA,
            atau expected arrival yang terlewati tanpa ETA terbaru. Exception dan audit log
            ditampilkan berdasarkan catatan operasional yang tersimpan di database.
        </div>

        <div class="footer-text">
            CargoTrace Logistics Management System
        </div>

    </main>
</div>

{{-- DATA GRAFIK DARI DATABASE --}}
<script>
// ==================================================
// FORMAT MATA UANG LAPORAN
// Membaca preferensi yang disimpan dashboard melalui localStorage.
// Nilai asli database tetap IDR; konversi hanya untuk tampilan.
// Kurs diambil dari ExchangeRate-API Open Access dan disimpan lokal.
// ==================================================
(async function applyReportCurrency() {
    const amountElement = document.getElementById('reportTotalBiaya');
    const infoElement = document.getElementById('reportCurrencyInfo');

    if (!amountElement) return;

    const currencyNames = {
        IDR: 'Rupiah Indonesia',
        USD: 'Dolar Amerika',
        CNY: 'Yuan Tiongkok',
        JPY: 'Yen Jepang',
        EUR: 'Euro',
        GBP: 'Pound Sterling',
        SGD: 'Dolar Singapura',
        MYR: 'Ringgit Malaysia'
    };

    let selectedCurrency = 'IDR';
    try {
        selectedCurrency = localStorage.getItem('cargotrace_currency') || 'IDR';
    } catch (error) {
        console.warn('Preferensi mata uang tidak dapat dibaca:', error);
    }

    if (!Object.prototype.hasOwnProperty.call(currencyNames, selectedCurrency)) {
        selectedCurrency = 'IDR';
    }

    const amountInIDR = Number(amountElement.dataset.idr || 0);
    const formatMoney = (amount, currency) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency,
        minimumFractionDigits: currency === 'IDR' || currency === 'JPY' ? 0 : 2,
        maximumFractionDigits: currency === 'IDR' || currency === 'JPY' ? 0 : 2
    }).format(amount);

    // IDR tidak memerlukan konversi.
    if (selectedCurrency === 'IDR') {
        amountElement.textContent = formatMoney(amountInIDR, 'IDR');
        if (infoElement) {
            infoElement.textContent = 'Mata uang aktif: IDR — Rupiah Indonesia. Nilai asli dari database.';
        }
        return;
    }

    // Kurs harian disimpan di browser agar tidak meminta API setiap halaman dibuka.
    const cacheKey = 'cargotrace_idr_exchange_rates_v1';
    const cacheMaxAge = 23 * 60 * 60 * 1000;
    let rateData = null;
    let cachedData = null;

    try {
        const rawCache = localStorage.getItem(cacheKey);
        if (rawCache) {
            cachedData = JSON.parse(rawCache);
            const cacheAge = Date.now() - Number(cachedData.savedAt || 0);
            if (
                cachedData.result === 'success' &&
                cachedData.rates &&
                cacheAge >= 0 &&
                cacheAge < cacheMaxAge
            ) {
                rateData = cachedData;
            }
        }
    } catch (error) {
        console.warn('Cache kurs tidak dapat dibaca:', error);
    }

    if (!rateData) {
        let timeoutId;
        try {
            const controller = new AbortController();
            timeoutId = setTimeout(() => controller.abort(), 10000);

            const response = await fetch('https://open.er-api.com/v6/latest/IDR', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Layanan kurs merespons HTTP ' + response.status);
            }

            const data = await response.json();
            if (
                data.result !== 'success' ||
                data.base_code !== 'IDR' ||
                !data.rates ||
                !Number.isFinite(Number(data.rates[selectedCurrency])) ||
                Number(data.rates[selectedCurrency]) <= 0
            ) {
                throw new Error('Data kurs untuk ' + selectedCurrency + ' tidak tersedia.');
            }

            rateData = {
                result: data.result,
                base_code: data.base_code,
                rates: data.rates,
                updatedAt: data.time_last_update_utc || null,
                nextUpdateAt: data.time_next_update_utc || null,
                savedAt: Date.now()
            };

            try {
                localStorage.setItem(cacheKey, JSON.stringify(rateData));
            } catch (error) {
                console.warn('Cache kurs tidak dapat disimpan:', error);
            }
        } catch (error) {
            console.error('Konversi mata uang gagal:', error);

            // Gunakan cache lama jika layanan kurs sedang tidak tersedia.
            if (
                cachedData &&
                cachedData.result === 'success' &&
                cachedData.rates &&
                Number.isFinite(Number(cachedData.rates[selectedCurrency])) &&
                Number(cachedData.rates[selectedCurrency]) > 0
            ) {
                rateData = cachedData;
            } else {
                amountElement.textContent = formatMoney(amountInIDR, 'IDR');
                if (infoElement) {
                    infoElement.textContent = 'Kurs ' + selectedCurrency + ' tidak dapat dimuat. Nilai ditampilkan kembali dalam IDR.';
                }
                return;
            }
        } finally {
            if (timeoutId) clearTimeout(timeoutId);
        }
    }

    const exchangeRate = Number(rateData.rates[selectedCurrency]);
    if (!Number.isFinite(exchangeRate) || exchangeRate <= 0) {
        amountElement.textContent = formatMoney(amountInIDR, 'IDR');
        if (infoElement) {
            infoElement.textContent = 'Kurs ' + selectedCurrency + ' tidak valid. Nilai ditampilkan dalam IDR.';
        }
        return;
    }

    const convertedAmount = amountInIDR * exchangeRate;
    amountElement.textContent = formatMoney(convertedAmount, selectedCurrency);

    if (infoElement) {
        const updateText = rateData.updatedAt
            ? 'Kurs diperbarui ' + rateData.updatedAt + '.'
            : 'Kurs tersimpan digunakan.';
        infoElement.textContent = 'Mata uang aktif: ' + selectedCurrency + ' — ' + currencyNames[selectedCurrency] + '. ' + updateText + ' Konversi hanya untuk tampilan; data asli tetap IDR.';
    }
})();

    const statusLabels = @json(
        $statusPengiriman->pluck('status')->map(
            fn ($status) => \App\Support\Label::status($status)
        )->values()
    );

    const statusValues = @json(
        $statusPengiriman->pluck('jumlah')->values()
    );

    const companyLabels = @json(
        $pengirimanPerusahaan->pluck('nama_perusahaan')->values()
    );

    const companyValues = @json(
        $pengirimanPerusahaan->pluck('jumlah')->values()
    );

    const monthlyLabels = @json(
        $pengirimanBulanan->pluck('bulan')->values()
    );

    const monthlyValues = @json(
        $pengirimanBulanan->pluck('jumlah')->values()
    );

    Chart.defaults.color = '#91a2ba';
    Chart.defaults.font.family = 'Inter';

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: [
                    '#4388ff',
                    '#2cc98b',
                    '#f5a623',
                    '#f15b69',
                    '#8d75e8',
                    '#32b9c7'
                ],
                borderColor: '#111d30',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('companyChart'), {
        type: 'bar',
        data: {
            labels: companyLabels,
            datasets: [{
                label: 'Jumlah Pengiriman',
                data: companyValues,
                backgroundColor: '#4388ff',
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        color: '#24354c'
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Jumlah Pengiriman',
                data: monthlyValues,
                borderColor: '#4388ff',
                backgroundColor: 'rgba(67,136,255,.15)',
                fill: true,
                tension: .35,
                pointRadius: 4,
                pointBackgroundColor: '#78b8ff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        color: '#24354c'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

@include('partials.global-language')
</body>
</html>
