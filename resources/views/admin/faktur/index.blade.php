<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Faktur</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        button,input,select {
            font-family:inherit;
        }

        button {
            cursor:pointer;
        }

        .layout {
            min-height:100vh;
        }

        /* SIDEBAR - SAMA DENGAN DASHBOARD */

        .sidebar {
            position:fixed;
            top:0;
            left:0;
            bottom:0;
            width:245px;
            min-width:245px;
            max-width:245px;
            height:100vh;
            box-sizing:border-box;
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

        .sidebar::-webkit-scrollbar-track {
            background:transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background:#344967;
            border-radius:10px;
        }

        /* BRAND */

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

        /* NAVIGATION */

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

        /* IKON GLASSMORPHISM SAMA DENGAN DASHBOARD */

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

        /* SIDEBAR BOTTOM */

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

        /* PROFILE */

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

        /* MAIN */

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

        .top-actions {
            display:flex;
            align-items:center;
            gap:10px;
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

        /* STATISTICS */

        .stats {
            display:grid;
            grid-template-columns:repeat(3,minmax(0,1fr));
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
            grid-template-columns:minmax(180px,2fr) repeat(2,minmax(140px,1fr)) auto auto;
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

        .filter-form input::placeholder {
            color:#71839d;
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

        /* TABLE */

        .table-wrapper {
            width:100%;
            overflow-x:auto;
        }

        table {
            width:100%;
            min-width:850px;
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

        tbody tr {
            transition:.15s;
        }

        tbody tr:hover {
            background:#17263a;
        }

        .resi {
            color:#9ac4ff;
            font-weight:700;
            font-size:10px;
        }

        .person-name {
            font-weight:600;
            color:#e8effa;
        }

        .sub-text {
            display:block;
            color:#8294ac;
            font-size:8px;
            margin-top:5px;
        }

        .price {
            color:#51d5a0;
            font-weight:700;
            white-space:nowrap;
        }

        .detail-link {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:8px 11px;
            border-radius:7px;
            color:#82b5ff;
            background:#1b365c;
            border:1px solid #2b4e7b;
            font-size:9px;
            font-weight:700;
            white-space:nowrap;
            transition:.2s;
        }

        .detail-link:hover {
            background:#2859a5;
            color:white;
        }

        .empty-state {
            text-align:center;
            padding:55px 20px;
            color:#8294ac;
        }

        .empty-state strong {
            display:block;
            color:#dce5f2;
            font-size:13px;
            margin-bottom:7px;
        }

        /* PAGINATION */

        .pagination-wrapper {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            padding:17px 20px;
            border-top:1px solid #24354c;
        }

        .pagination-info {
            color:#8193aa;
            font-size:10px;
        }

        .pagination-wrapper nav {
            display:flex;
            align-items:center;
        }

        .pagination-wrapper nav svg {
            width:14px;
            height:14px;
        }

        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:32px;
            height:32px;
            margin-left:5px;
            border-radius:7px;
            font-size:10px;
            background:#17263b;
            border:1px solid #263951;
            color:#a6b8d0;
        }

        .pagination-wrapper nav a:hover {
            background:#25446b;
            color:white;
        }

        .pagination-wrapper nav span[aria-current="page"] {
            background:linear-gradient(135deg,#397ce7,#2860c5);
            color:white;
            border-color:#397ce7;
        }

        .pagination-wrapper nav span[aria-disabled="true"] {
            opacity:.35;
        }

        /* RESPONSIVE - MENGIKUTI DASHBOARD */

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

            .filter-form {
                grid-template-columns:repeat(3,minmax(0,1fr));
            }
        }

        @media(max-width:900px) {
            .stats {
                grid-template-columns:repeat(2,minmax(0,1fr));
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

            .pagination-wrapper {
                flex-direction:column;
                align-items:flex-start;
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

    {{-- FORM LOGOUT --}}
    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          style="display:none;">
        @csrf
    </form>

    {{-- MAIN CONTENT --}}
    <main class="main">

        <div class="topbar">
            <div class="breadcrumb">
                Dashboard <span>/</span> <strong>Faktur</strong>
            </div>

            <div class="top-actions">
                <div class="notification">♧</div>
            </div>
        </div>

        {{-- HEADER --}}
        <header class="page-header">
            <div>
                <h1>Data Faktur</h1>
                <p>Informasi rincian biaya dari seluruh pengiriman CargoTrace.</p>
            </div>

            <div class="admin-label">
                <span></span>
                Mode Administrator
            </div>
        </header>

        {{-- STATISTICS --}}
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Faktur</div>
                    <div class="stat-icon icon-blue">▤</div>
                </div>

                <div class="stat-value">
                    {{ number_format($totalFaktur) }}
                </div>

                <div class="stat-description">
                    Jumlah data faktur pengiriman
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Biaya Pengiriman</div>
                    <div class="stat-icon icon-green">Rp</div>
                </div>

                <div class="stat-value" style="font-size:20px;">
                    Rp {{ number_format((float)$totalBiaya,0,',','.') }}
                </div>

                <div class="stat-description">
                    Akumulasi biaya pada data pengiriman
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Faktur Bulan Ini</div>
                    <div class="stat-icon icon-orange">▦</div>
                </div>

                <div class="stat-value">
                    {{ number_format($fakturBulanIni) }}
                </div>

                <div class="stat-description">
                    Faktur berdasarkan tanggal pemesanan
                </div>
            </div>

        </section>

        {{-- DAFTAR FAKTUR --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h3>Daftar Faktur Pengiriman</h3>
                    <p>Pilih faktur untuk melihat rincian dan mencetak dokumen.</p>
                </div>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('admin.faktur.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari nomor resi, pengirim, penerima..."
                    value="{{ request('cari') }}"
                >

                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                    title="Tanggal mulai"
                >

                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ request('tanggal_selesai') }}"
                    title="Tanggal selesai"
                >

                <button type="submit" class="btn btn-primary">
                    Terapkan
                </button>

                <a href="{{ route('admin.faktur.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>

            </form>

            {{-- TABLE --}}
            <div class="table-wrapper">
                <table>

                    <thead>
                        <tr>
                            <th>NOMOR FAKTUR</th>
                            <th>NOMOR RESI</th>
                            <th>PENGIRIM</th>
                            <th>PENERIMA</th>
                            <th>RUTE</th>
                            <th>BIAYA PENGIRIMAN</th>
                            <th>TANGGAL</th>
                            <th>DETAIL</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($faktur as $item)

                            <tr>

                                <td>
                                    <span class="resi">
                                        INV-{{ $item->nomor_resi }}
                                    </span>

                                    <span class="sub-text">
                                        Dokumen biaya pengiriman
                                    </span>
                                </td>

                                <td>
                                    <span class="person-name">
                                        {{ $item->nomor_resi }}
                                    </span>
                                </td>

                                <td>
                                    <span class="person-name">
                                        {{ $item->nama_pengirim ?? '-' }}
                                    </span>

                                    <span class="sub-text">
                                        {{ $item->telepon_pengirim ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="person-name">
                                        {{ $item->nama_penerima ?? '-' }}
                                    </span>

                                    <span class="sub-text">
                                        {{ $item->telepon_penerima ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->kota_asal ?? '-' }}
                                    <span style="color:#4388ff;">→</span>
                                    {{ $item->kota_tujuan ?? '-' }}
                                </td>

                                <td>
                                    <span class="price">
                                        Rp {{ number_format((float)$item->biaya_pengiriman,0,',','.') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->created_at
                                        ? $item->created_at->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.faktur.show',$item->id) }}"
                                       class="detail-link">
                                        Lihat Faktur
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <strong>Belum ada data faktur</strong>
                                        Data faktur yang sesuai dengan pencarian atau filter tidak ditemukan.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $faktur->firstItem() ?? 0 }}
                    sampai {{ $faktur->lastItem() ?? 0 }}
                    dari {{ $faktur->total() }} data faktur
                </div>

                {{ $faktur->links() }}

            </div>

        </section>

    </main>
</div>
@include('partials.global-language')
</body>
</html>
