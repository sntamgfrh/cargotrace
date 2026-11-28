<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Rute Pengiriman</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- LEAFLET MAP -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>
        :root {
            --bg: #080f1d;
            --sidebar: #0b1425;
            --panel: #111d30;
            --panel-light: #16243a;
            --border: #24334b;
            --text: #f3f6fc;
            --muted: #8b9bb2;
            --blue: #4388ff;
            --green: #2cc98b;
            --orange: #f5a623;
            --red: #f15b69;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: Inter, sans-serif;
            font-size: 13px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 245px;
            min-width: 245px;
            max-width: 245px;
            height: 100vh;
            box-sizing: border-box;
            background: linear-gradient(180deg,#0c1729,#091322);
            border-right: 1px solid #1c2b40;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 10;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #344967;
            border-radius: 10px;
        }

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 35px;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: linear-gradient(135deg,#78b8ff,#3166d8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
            color: white;
            box-shadow: 0 5px 20px #4388ff30;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: #76aaff;
        }

        .brand-caption {
            color: #778aa4;
            font-size: 9px;
            margin-top: 4px;
        }

        /* NAVIGATION */
        .nav-label {
            font-size: 9px;
            color: #70839d;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin: 15px 0 11px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex-shrink: 0;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #91a2ba;
            padding: 12px 13px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-menu a:hover {
            background: #17263b;
            color: white;
        }

        .nav-menu a.active {
            background: linear-gradient(90deg,#2859a5,#3477d9);
            color: white;
            box-shadow: 0 5px 18px #3477d925;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .nav-count {
            margin-left: auto;
            font-size: 9px;
            background: #253750;
            padding: 4px 7px;
            border-radius: 5px;
            color: #b9c9dc;
        }

        /* SIDEBAR BOTTOM */
        .sidebar-bottom {
            margin-top: auto;
            flex-shrink: 0;
        }

        .support-card {
            padding: 15px;
            background: linear-gradient(145deg,#172a43,#111d30);
            border: 1px solid #2a3e59;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .support-card h4 {
            font-size: 11px;
            margin-bottom: 8px;
        }

        .support-card p {
            color: #8fa2bb;
            font-size: 10px;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .support-card a {
            display: block;
            text-align: center;
            background: #253d5b;
            color: #d9e9ff;
            padding: 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 600;
        }

        /* PROFILE */
        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            border-top: 1px solid #243249;
            padding: 18px 7px 0;
        }

        .profile-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg,#d8e9ff,#6e96c5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #10223a;
            font-weight: 800;
            font-size: 11px;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 10px;
            font-weight: 700;
        }

        .profile-role {
            color: #8092aa;
            font-size: 9px;
            margin-top: 4px;
        }

        /* MAIN */
        .main {
            margin-left: 245px;
            padding: 25px 30px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #71839d;
            font-size: 10px;
            margin-bottom: 10px;
        }

        .breadcrumb span {
            color: #52647d;
        }

        .breadcrumb strong {
            color: #a9bad0;
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #111d30;
            border: 1px solid #24334b;
            border-radius: 10px;
            color: #a6b8d0;
            font-size: 17px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .page-header p {
            color: #8b9bb2;
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #397ce7, #2860c5);
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 700;
            box-shadow: 0 5px 18px #3477d925;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px #3477d940;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #142239, #101b2d);
            border: 1px solid #25364e;
            border-radius: 13px;
            padding: 19px;
            min-height: 125px;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            right: -30px;
            top: -35px;
            background: #4388ff0c;
            border-radius: 50%;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #8b9bb2;
            font-size: 10px;
            font-weight: 600;
        }

        .stat-icon {
            width: 31px;
            height: 31px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .icon-blue {
            background: #4388ff18;
            color: #69a3ff;
        }

        .icon-green {
            background: #2cc98b18;
            color: #2cc98b;
        }

        .icon-orange {
            background: #f5a62318;
            color: #f5a623;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .stat-description {
            color: #7386a0;
            font-size: 9px;
            margin-top: 7px;
        }

        /* PANEL */
        .panel {
            background: linear-gradient(145deg, #121f33, #101a2b);
            border: 1px solid #24354c;
            border-radius: 14px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 19px 20px;
            border-bottom: 1px solid #243249;
        }

        .panel-title h2 {
            font-size: 13px;
            font-weight: 700;
        }

        .panel-title p {
            color: #8192aa;
            font-size: 10px;
            margin-top: 6px;
        }

        .table-count {
            background: #1c2d45;
            border: 1px solid #2b405d;
            color: #a8bfdc;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* MAP */
        .map-panel {
            margin-bottom: 25px;
        }

        .map-container {
            padding: 15px;
        }

        #routeMap {
            width: 100%;
            height: 430px;
            border-radius: 10px;
            border: 1px solid #2a3e59;
            background: #17263b;
            z-index: 1;
        }

        .map-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            padding: 0 20px 18px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #a6b8d0;
            font-size: 10px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .legend-origin {
            background: #4388ff;
        }

        .legend-destination {
            background: #f15b69;
        }

        .legend-line {
            width: 20px;
            height: 3px;
            background: #4388ff;
            border-radius: 5px;
        }

        .map-note {
            color: #8192aa;
            font-size: 10px;
            line-height: 1.6;
            padding: 0 20px 18px;
        }

        .map-message {
            padding: 12px 15px;
            margin-bottom: 12px;
            border-radius: 8px;
            background: #1c2d45;
            border: 1px solid #2b405d;
            color: #a8bfdc;
            font-size: 10px;
            line-height: 1.6;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead {
            background: #152238;
        }

        th {
            color: #8294ad;
            font-size: 9px;
            font-weight: 700;
            text-align: left;
            padding: 14px 18px;
            white-space: nowrap;
        }

        td {
            color: #c8d4e5;
            font-size: 10px;
            padding: 15px 18px;
            border-top: 1px solid #202f44;
            white-space: nowrap;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: #17263a;
        }

        .route-code {
            color: #e7edf7;
            font-weight: 700;
        }

        .route-location {
            color: #b8c8dc;
        }

        .route-distance {
            display: inline-flex;
            padding: 6px 9px;
            border-radius: 6px;
            background: #4388ff18;
            color: #78aaff;
            font-size: 9px;
            font-weight: 700;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-edit {
            background: #1b2e48;
            border: 1px solid #2a4262;
            color: #8bb9ff;
        }

        .btn-edit:hover {
            background: #25446b;
            color: white;
        }

        .btn-delete {
            background: #3a202d;
            border: 1px solid #633344;
            color: #ff8994;
        }

        .btn-delete:hover {
            background: #633344;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #8294ad;
        }

        .empty-icon {
            font-size: 30px;
            margin-bottom: 12px;
            opacity: .7;
        }

        .empty h3 {
            color: #c7d4e5;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .empty p {
            font-size: 10px;
            line-height: 1.7;
        }

        /* PAGINATION */
        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 20px;
            border-top: 1px solid #243249;
        }

        .pagination-info {
            color: #8192aa;
            font-size: 10px;
        }

        .pagination-wrapper nav {
            display: flex;
            align-items: center;
        }

        .pagination-wrapper nav svg {
            width: 14px;
            height: 14px;
        }

        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            margin-left: 5px;
            border-radius: 7px;
            font-size: 10px;
            background: #17263b;
            border: 1px solid #263951;
            color: #a6b8d0;
        }

        .pagination-wrapper nav a:hover {
            background: #25446b;
            color: white;
        }

        .pagination-wrapper nav span[aria-current="page"] {
            background: linear-gradient(135deg, #397ce7, #2860c5);
            color: white;
            border-color: #397ce7;
        }

        .pagination-wrapper nav span[aria-disabled="true"] {
            opacity: .35;
        }

        .alert-success {
            background: #123b32;
            border: 1px solid #23634f;
            color: #67e0b1;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 1250px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
                padding: 25px 20px;
            }

            .stats {
                gap: 12px;
            }

            .stat-card {
                padding: 15px;
            }
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 68px;
                min-width: 68px;
                max-width: 68px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0;
                margin-bottom: 30px;
            }

            .brand-text,
            .nav-label,
            .nav-menu a .nav-text,
            .nav-count,
            .support-card,
            .profile-info {
                display: none;
            }

            .nav-menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .nav-icon {
                width: auto;
                font-size: 18px;
            }

            .profile {
                justify-content: center;
                padding: 15px 0 0;
            }

            .main {
                margin-left: 68px;
                padding: 20px 15px;
            }

            .topbar {
                flex-wrap: wrap;
            }

            .topbar-right {
                width: 100%;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            #routeMap {
                height: 350px;
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 18px 10px;
            }

            .page-header h1 {
                font-size: 19px;
            }

            .panel-header {
                padding: 15px;
            }

            .pagination-wrapper {
                padding: 15px;
            }

            #routeMap {
                height: 300px;
            }
        }

        /* GLASSMORPHISM SIDEBAR ICON */
        .nav-menu .nav-icon {
            width: 24px;
            height: 24px;
            min-width: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(120, 190, 255, 0.35);
            border-radius: 7px;
            background: linear-gradient(
                135deg,
                rgba(95, 165, 255, 0.24),
                rgba(30, 105, 220, 0.10),
                rgba(80, 210, 255, 0.16)
            );
            box-shadow: 0 2px 7px rgba(0, 100, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: all 0.25s ease;
        }

        .nav-menu .nav-icon svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: #9ed8ff;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nav-menu a:hover .nav-icon,
        .nav-menu a.active .nav-icon {
            border-color: rgba(100, 195, 255, 0.85);
            background: rgba(55, 145, 255, 0.3);
            box-shadow: 0 0 8px rgba(40, 145, 255, 0.25);
        }

        .nav-menu a.active .nav-icon svg {
            stroke: #ffffff;
        }

        /* LEAFLET POPUP */
        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background: #111d30;
            color: #f3f6fc;
        }

        .leaflet-popup-content {
            font-family: Inter, sans-serif;
            font-size: 11px;
            line-height: 1.7;
        }

        .leaflet-control-attribution {
            font-size: 9px !important;
        }
    </style>
    @include('partials.sidebar-style')
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <div class="breadcrumb">
                    Dashboard
                    <span>/</span>
                    <strong>Rute Pengiriman</strong>
                </div>
            </div>

            <div class="topbar-right">
                <div class="notification">♧</div>
            </div>

        </div>

        <!-- PAGE HEADER -->
        <header class="page-header">

            <div>
                <h1>Rute Pengiriman</h1>

                <p>
                    Kelola jalur perjalanan pengiriman berdasarkan
                    lokasi asal dan lokasi tujuan.
                </p>
            </div>

            <a href="{{ route('rute-pengiriman.create') }}" class="btn-primary">
                <span>+</span>
                Tambah Rute
            </a>

        </header>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- STATISTICS -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Rute</div>
                    <div class="stat-icon icon-blue">⌖</div>
                </div>

                <div class="stat-value">
                    {{ $rutes->total() }}
                </div>

                <div class="stat-description">
                    Seluruh rute pengiriman terdaftar
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Halaman Saat Ini</div>
                    <div class="stat-icon icon-green">▤</div>
                </div>

                <div class="stat-value">
                    {{ $rutes->currentPage() }}
                </div>

                <div class="stat-description">
                    Halaman data yang sedang dibuka
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Data Per Halaman</div>
                    <div class="stat-icon icon-orange">▣</div>
                </div>

                <div class="stat-value">
                    {{ $rutes->count() }}
                </div>

                <div class="stat-description">
                    Jumlah rute pada halaman ini
                </div>
            </div>

        </section>

        <!-- MAP PANEL -->
        <section class="panel map-panel">

            <div class="panel-header">

                <div class="panel-title">
                    <h2>Peta Rute Pengiriman</h2>

                    <p>
                        Tampilan lokasi asal dan tujuan seluruh rute
                        yang memiliki koordinat.
                    </p>
                </div>

                <div class="table-count">
                    OPENSTREETMAP
                </div>

            </div>

            <div class="map-container">

                <div id="mapMessage" class="map-message" style="display:none;"></div>

                <div id="routeMap"></div>

            </div>

            <div class="map-legend">
                <div class="legend-item">
                    <span class="legend-dot legend-origin"></span>
                    Lokasi Asal
                </div>

                <div class="legend-item">
                    <span class="legend-dot legend-destination"></span>
                    Lokasi Tujuan
                </div>

                <div class="legend-item">
                    <span class="legend-line"></span>
                    Garis Penghubung Rute
                </div>
            </div>

            <div class="map-note">
                Catatan: Garis pada peta merupakan penghubung langsung antara
                koordinat asal dan tujuan, bukan petunjuk jalan atau jalur
                transportasi sebenarnya.
            </div>

        </section>

        <!-- TABLE PANEL -->
        <section class="panel">

            <div class="panel-header">

                <div class="panel-title">
                    <h2>Daftar Rute Pengiriman</h2>

                    <p>
                        Informasi jalur perjalanan yang terdaftar
                        dalam sistem CargoTrace.
                    </p>
                </div>

                <div class="table-count">
                    {{ $rutes->total() }} DATA
                </div>

            </div>

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>KODE RUTE</th>
                            <th>LOKASI ASAL</th>
                            <th>LOKASI TUJUAN</th>
                            <th>JARAK</th>
                            <th>ESTIMASI WAKTU</th>
                            <th>KETERANGAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($rutes as $item)

                            <tr>

                                <td>
                                    <span class="route-code">
                                        {{ $item->kode_rute }}
                                    </span>
                                </td>

                                <td>
                                    <span class="route-location">
                                        {{ $item->lokasiAsal->nama_lokasi ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="route-location">
                                        {{ $item->lokasiTujuan->nama_lokasi ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="route-distance">
                                        {{ number_format((float) $item->jarak_km, 2, ',', '.') }} km
                                    </span>
                                </td>

                                <td>
                                    {{ $item->estimasi_waktu }}
                                </td>

                                <td>
                                    {{ $item->keterangan ?: '-' }}
                                </td>

                                <td>
                                    <div class="action-group">

                                        <a
                                            href="{{ route('rute-pengiriman.edit', $item) }}"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('rute-pengiriman.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus rute ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">

                                    <div class="empty">

                                        <div class="empty-icon">⌖</div>

                                        <h3>
                                            Belum Ada Rute Pengiriman
                                        </h3>

                                        <p>
                                            Data rute pengiriman belum tersedia.
                                            Silakan tambahkan rute untuk mulai
                                            mengelola jalur perjalanan.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan
                    {{ $rutes->count() }}
                    dari
                    {{ $rutes->total() }}
                    data rute
                </div>

                <div>
                    {{ $rutes->links() }}
                </div>

            </div>

        </section>

    </main>

</div>

<!-- LOGOUT FORM -->
<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display: none;">
    @csrf
</form>

<!-- LEAFLET JAVASCRIPT -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const map = L.map('routeMap');

    // Peta dasar OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    // Data rute dari controller Laravel
    const ruteData = {{ Illuminate\Support\Js::from($rutePeta ?? []) }};

    const semuaTitik = [];
    let jumlahRuteDenganKoordinat = 0;

    const pesan = document.getElementById('mapMessage');

    // Membuat marker lokasi
    function buatMarker(latitude, longitude, nama, jenis, warna) {

        const marker = L.circleMarker([latitude, longitude], {
            radius: 8,
            color: warna,
            fillColor: warna,
            fillOpacity: 0.9,
            weight: 2
        }).addTo(map);

        // Membuat popup dengan teks aman
        const isiPopup = document.createElement('div');

        const judul = document.createElement('strong');
        judul.textContent = nama || 'Lokasi tidak diketahui';

        const keterangan = document.createElement('div');
        keterangan.textContent = jenis;

        isiPopup.appendChild(judul);
        isiPopup.appendChild(keterangan);

        marker.bindPopup(isiPopup);

        semuaTitik.push([latitude, longitude]);

        return marker;
    }

    // Membaca seluruh rute
    ruteData.forEach(function (rute) {

        const asal = rute.lokasi_asal;
        const tujuan = rute.lokasi_tujuan;

        if (!asal || !tujuan) {
            return;
        }

        const latAsal = parseFloat(asal.latitude);
        const lngAsal = parseFloat(asal.longitude);

        const latTujuan = parseFloat(tujuan.latitude);
        const lngTujuan = parseFloat(tujuan.longitude);

        const koordinatAsalValid =
            Number.isFinite(latAsal) &&
            Number.isFinite(lngAsal) &&
            latAsal >= -90 && latAsal <= 90 &&
            lngAsal >= -180 && lngAsal <= 180;

        const koordinatTujuanValid =
            Number.isFinite(latTujuan) &&
            Number.isFinite(lngTujuan) &&
            latTujuan >= -90 && latTujuan <= 90 &&
            lngTujuan >= -180 && lngTujuan <= 180;

        if (!koordinatAsalValid || !koordinatTujuanValid) {
            return;
        }

        jumlahRuteDenganKoordinat++;

        // Marker lokasi asal
        buatMarker(
            latAsal,
            lngAsal,
            asal.nama_lokasi,
            'Lokasi Asal - ' + (rute.kode_rute || ''),
            '#4388ff'
        );

        // Marker lokasi tujuan
        buatMarker(
            latTujuan,
            lngTujuan,
            tujuan.nama_lokasi,
            'Lokasi Tujuan - ' + (rute.kode_rute || ''),
            '#f15b69'
        );

        // Garis penghubung asal dan tujuan
        L.polyline(
            [
                [latAsal, lngAsal],
                [latTujuan, lngTujuan]
            ],
            {
                color: '#4388ff',
                weight: 3,
                opacity: 0.8,
                dashArray: '8, 8'
            }
        ).addTo(map).bindPopup(
            'Rute: ' + (rute.kode_rute || '-') +
            '<br>Jarak: ' + (rute.jarak_km || '-') + ' km'
        );

    });

    // Mengatur tampilan peta
    if (semuaTitik.length > 0) {

        map.fitBounds(semuaTitik, {
            padding: [45, 45],
            maxZoom: 12
        });

        pesan.style.display = 'none';

    } else {

        // Tampilan awal jika belum ada koordinat
        map.setView([0, 118], 5);

        pesan.style.display = 'block';
        pesan.textContent =
            'Belum ada rute dengan koordinat yang lengkap. ' +
            'Isi latitude dan longitude pada lokasi asal dan tujuan ' +
            'agar rute dapat ditampilkan pada peta.';

    }

    // Memperbaiki ukuran peta setelah halaman ditampilkan
    setTimeout(function () {
        map.invalidateSize();
    }, 300);

});
</script>

@include('partials.global-language')
</body>
</html>
