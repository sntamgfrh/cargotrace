<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Manajemen Pengiriman</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tambahan library peta Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 245px;
            padding: 26px 17px;
            background: linear-gradient(180deg, #0b1425, #101c30);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 30px;
            border-bottom: 1px solid var(--border);
        }

        .brand h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand h2 span {
            color: var(--blue);
        }

        .brand p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
        }

        .nav-title {
            margin: 27px 12px 12px;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 9px;
            color: #a8b6ca;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: linear-gradient(100deg, #2563eb, #4388ff);
            box-shadow: 0 7px 20px #2563eb30;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .logout-form button {
            width: 100%;
            border: 0;
            cursor: pointer;
            text-align: left;
            background: transparent;
        }

        .main {
            min-height: 100vh;
            margin-left: 245px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .eyebrow {
            margin-bottom: 8px;
            color: var(--blue);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* Preferensi mata uang pada halaman Pengiriman */
        .currency-panel {
            margin: 0 0 22px; padding: 18px 20px;
            background: linear-gradient(145deg, #111d30, #16243a);
            border: 1px solid var(--border); border-radius: 14px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 18px; flex-wrap: wrap;
        }
        .currency-panel-info { flex: 1 1 260px; min-width: 0; }
        .currency-panel-info h3 { font-size: 13px; font-weight: 800; margin-bottom: 6px; }
        .currency-panel-info p { color: var(--muted); font-size: 10px; line-height: 1.6; }
        .currency-controls { flex: 0 1 340px; min-width: 220px; }
        .currency-controls label { display:block; color:#a9bad0; font-size:10px; font-weight:700; margin-bottom:7px; }
        .currency-controls select { width:100%; background:#0d192a; border:1px solid #2a3b52; color:#e7edf7; border-radius:8px; padding:10px 12px; font-size:11px; outline:none; }
        .currency-controls select:focus { border-color:var(--blue); }
        .currency-status { color:#53d5a0; font-size:10px; margin-top:8px; }
        @media (max-width: 640px) { .currency-panel { align-items:stretch; } .currency-controls { flex-basis:100%; } }

        .page-title {
            font-size: 25px;
            font-weight: 800;
        }

        .page-description {
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .primary-btn:hover {
            background: #2f70e5;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border: 1px solid #2cc98b55;
            border-radius: 9px;
            background: #2cc98b12;
            color: var(--green);
            font-size: 12px;
        }

        .alert.error {
            border-color: #f15b6955;
            background: #f15b6912;
            color: var(--red);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--panel);
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-number {
            margin-top: 12px;
            font-size: 25px;
            font-weight: 800;
        }

        .stat-note {
            margin-top: 7px;
            color: var(--muted);
            font-size: 10px;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--panel);
        }

        .tabs {
            display: flex;
            gap: 5px;
            overflow-x: auto;
            padding: 13px;
            border-bottom: 1px solid var(--border);
            background: #0e192b;
        }

        .tab-btn {
            flex-shrink: 0;
            padding: 11px 15px;
            border: 1px solid transparent;
            border-radius: 7px;
            background: transparent;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .tab-btn:hover {
            color: white;
            background: var(--panel-light);
        }

        .tab-btn.active {
            border-color: #4388ff55;
            background: #4388ff19;
            color: #72a8ff;
        }

        .tab-content {
            display: none;
            padding: 22px;
        }

        .tab-content.active {
            display: block;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .section-heading p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
        }

        .search-form {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
        }

        .search-input {
            width: 100%;
            max-width: 340px;
            padding: 11px 13px;
            outline: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #0b1628;
            color: white;
            font-size: 11px;
        }

        .search-input:focus {
            border-color: var(--blue);
        }

        .search-btn {
            padding: 0 17px;
            border: 0;
            border-radius: 8px;
            background: var(--panel-light);
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            padding: 13px 12px;
            border-bottom: 1px solid var(--border);
            color: #8293ad;
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #24334b99;
            color: #dce5f2;
            font-size: 11px;
        }

        tbody tr:hover {
            background: #16243a70;
        }

        .muted {
            color: var(--muted);
        }

        .small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            background: #4388ff19;
            color: #78aaff;
            font-size: 9px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.green {
            background: #2cc98b19;
            color: var(--green);
        }

        .status.orange {
            background: #f5a62319;
            color: var(--orange);
        }

        .status.red {
            background: #f15b6919;
            color: var(--red);
        }

        .action-link {
            color: #78aaff;
            font-size: 10px;
            font-weight: 700;
        }

        .empty {
            padding: 35px 15px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        .tracking-list {
            display: grid;
            gap: 14px;
        }

        .tracking-card,
        .stage-card,
        .invoice-card {
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #0d192b;
        }

        .tracking-top,
        .stage-top,
        .invoice-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .tracking-card h4,
        .stage-card h4,
        .invoice-card h4 {
            font-size: 12px;
        }

        .tracking-card p,
        .stage-card p,
        .invoice-card p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .timeline {
            margin: 16px 0 0 5px;
            padding-left: 18px;
            border-left: 2px solid #2a3d59;
        }

        .timeline-item {
            position: relative;
            padding: 0 0 17px 7px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            position: absolute;
            top: 2px;
            left: -25px;
            width: 9px;
            height: 9px;
            border: 2px solid var(--blue);
            border-radius: 50%;
            background: var(--panel);
            content: "";
        }

        .timeline-item strong {
            font-size: 10px;
        }

        .timeline-item span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .stage-grid,
        .invoice-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .transport-type {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 9px;
            border-radius: 6px;
            background: #4388ff19;
            color: #78aaff;
            font-size: 9px;
            font-weight: 700;
        }

        .transport-type.sea {
            background: #2cc98b19;
            color: var(--green);
        }

        .transport-type.air {
            background: #f5a62319;
            color: var(--orange);
        }

        .invoice-price {
            margin-top: 13px;
            color: white;
            font-size: 19px;
            font-weight: 800;
        }

        .invoice-footnote {
            margin-top: 18px;
            padding: 12px 14px;
            border: 1px solid #f5a62344;
            border-radius: 8px;
            background: #f5a62310;
            color: #e9b75e;
            font-size: 10px;
            line-height: 1.7;
        }

        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 18px;
            color: var(--muted);
            font-size: 10px;
        }

        .pagination-wrap nav {
            display: flex;
            gap: 5px;
        }

        .pagination-wrap nav a,
        .pagination-wrap nav span {
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: #dce5f2;
            font-size: 10px;
        }

        .pagination-wrap nav span[aria-current="page"] {
            border-color: var(--blue);
            background: var(--blue);
            color: white;
        }

        /* TAMBAHAN KHUSUS PETA DUNIA */
        .world-map-card {
            margin-bottom: 18px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #0d192b;
        }

        .world-map-heading {
            margin-bottom: 13px;
        }

        .world-map-heading h4 {
            font-size: 12px;
            font-weight: 700;
        }

        .world-map-heading p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        #cargoWorldMap {
            width: 100%;
            height: 440px;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            background: #101c30;
            z-index: 1;
        }

        .map-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 12px;
            color: var(--muted);
            font-size: 10px;
        }

        .map-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            margin-right: 6px;
            border-radius: 50%;
        }

        .map-dot.origin {
            background: #2cc98b;
        }

        .map-dot.destination {
            background: #f5a623;
        }

        .map-dot.route {
            background: #4388ff;
        }

        .map-note {
            margin-top: 10px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* Warna popup peta mengikuti tema CargoTrace */
        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background: #111d30;
            color: #f3f6fc;
        }

        .leaflet-popup-content {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            line-height: 1.7;
        }

        .leaflet-container a.leaflet-popup-close-button {
            color: #f3f6fc;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 17px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .nav-title {
                margin-top: 17px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                gap: 9px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-number {
                font-size: 21px;
            }

            .stage-grid,
            .invoice-grid {
                grid-template-columns: 1fr;
            }

            .tab-content {
                padding: 15px;
            }

            #cargoWorldMap {
                height: 340px;
            }
        }
    /* SIDEBAR - SAMA PERSIS DENGAN DASHBOARD */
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

.sidebar::-webkit-scrollbar { width: 5px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb {
    background: #344967;
    border-radius: 10px;
}

/* BRAND */
.sidebar .brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 12px;
    margin-bottom: 35px;
    flex-shrink: 0;
    border: 0;
}

.brand-logo {
    width: 39px;
    height: 39px;
    min-width: 39px;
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

.brand-name span { color: #76aaff; }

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

.sidebar .nav-menu {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex-shrink: 0;
}

.sidebar .nav-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #91a2ba;
    padding: 12px 13px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 500;
    transition: .2s;
    text-decoration: none;
}

.sidebar .nav-menu a:hover {
    background: #17263b;
    color: white;
}

.sidebar .nav-menu a.active {
    background: linear-gradient(90deg,#2859a5,#3477d9);
    color: white;
    box-shadow: 0 5px 18px #3477d925;
}

.sidebar .nav-menu .nav-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(120,190,255,.35);
    border-radius: 7px;
    background: linear-gradient(
        135deg,
        rgba(95,165,255,.24),
        rgba(30,105,220,.10),
        rgba(80,210,255,.16)
    );
    box-shadow: 0 2px 7px rgba(0,100,255,.12);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    transition: all .25s ease;
}

.sidebar .nav-menu .nav-icon svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: #9ed8ff;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.sidebar .nav-menu a:hover .nav-icon,
.sidebar .nav-menu a.active .nav-icon {
    border-color: rgba(100,195,255,.85);
    background: rgba(55,145,255,.3);
    box-shadow: 0 0 8px rgba(40,145,255,.25);
}

.sidebar .nav-menu a.active .nav-icon svg {
    stroke: #ffffff;
}

/* SIDEBAR BOTTOM */
.sidebar-bottom {
    margin-top: auto;
    flex-shrink: 0;
    padding-top: 0;
    border-top: 0;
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

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    border-top: 1px solid #243249;
    padding: 18px 7px 0;
}

.avatar {
    width: 35px;
    height: 35px;
    min-width: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg,#d8e9ff,#6e96c5);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #10223a;
    font-weight: 800;
    font-size: 11px;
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
}

/* RESPONSIVE SIDEBAR SAMA DENGAN DASHBOARD */
@media(max-width:1024px) {
    .sidebar {
        width: 215px;
        min-width: 215px;
        max-width: 215px;
    }

    .main {
        margin-left: 215px;
        padding: 22px;
    }
}

@media(max-width:760px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 68px;
        min-width: 68px;
        max-width: 68px;
        height: 100vh;
        padding: 20px 8px;
    }

    .sidebar .brand {
        justify-content: center;
        padding: 0;
    }

    .brand-name,
    .brand-caption,
    .nav-label,
    .nav-text,
    .nav-count,
    .sidebar-bottom {
        display: none;
    }

    .sidebar .nav-menu a {
        justify-content: center;
        padding: 13px 5px;
    }

    .sidebar .nav-icon {
        font-size: 18px;
    }

    .main {
        margin-left: 68px;
        width: calc(100% - 68px);
        padding: 17px 12px;
    }
}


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
</style>
    @include('partials.sidebar-style')
</head>

<body>

@php
    $semuaPengiriman = $pengiriman->getCollection();

    $totalPengiriman = $pengiriman->total();

    $totalMenunggu = $semuaPengiriman->filter(function ($item) {
        return in_array(strtolower($item->status ?? ''), [
            'menunggu', 'pending', 'created', 'booked'
        ]);
    })->count();

    $totalBerjalan = $semuaPengiriman->filter(function ($item) {
        return in_array(strtolower($item->status ?? ''), [
            'dalam perjalanan', 'dikirim', 'in_transit', 'picked_up'
        ]);
    })->count();

    $totalSelesai = $semuaPengiriman->filter(function ($item) {
        return in_array(strtolower($item->status ?? ''), [
            'selesai', 'terkirim', 'diterima', 'delivered'
        ]);
    })->count();

    $formatStatus = function ($status) {
        $status = strtolower($status ?? 'menunggu');

        if (in_array($status, ['selesai', 'terkirim', 'diterima', 'delivered'])) {
            return 'green';
        }

        if (in_array($status, ['menunggu', 'pending', 'created', 'booked'])) {
            return 'orange';
        }

        if (in_array($status, ['gagal', 'dibatalkan', 'cancelled', 'failed'])) {
            return 'red';
        }

        return '';
    };

    $jenisTransportasi = function ($jenis) {
        return match ($jenis) {
            'truk' => ['Darat', ''],
            'kapal_laut' => ['Laut', 'sea'],
            'pesawat' => ['Udara', 'air'],
            default => ['Belum ditentukan', ''],
        };
    };
@endphp

@include('partials.sidebar')

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<main class="main">

    <div class="topbar">
        <div>
            <div class="eyebrow">Administrator / Pengiriman</div>
            <h1 class="page-title">Manajemen Pengiriman</h1>
            <p class="page-description">
                Kelola pemesanan, data pengiriman, pelacakan, rute transportasi, dan faktur dalam satu halaman.
            </p>
        </div>

        <a href="{{ route('pengiriman.create') }}" class="primary-btn">
            + Tambah Pengiriman
        </a>
    </div>

    {{-- PENGATURAN MATA UANG --}}
    <section class="currency-panel" aria-label="Pengaturan Mata Uang">
        <div class="currency-panel-info">
            <h3>Pengaturan Mata Uang</h3>
            <p>Pilih mata uang untuk preferensi tampilan nilai transaksi logistik. Pilihan tersimpan di perangkat ini dan dapat digunakan kembali saat membuka CargoTrace.</p>
        </div>
        <div class="currency-controls">
            <label for="shipmentCurrency">Mata Uang</label>
            <select id="shipmentCurrency">
                <option value="IDR">IDR - Rupiah Indonesia (Rp)</option>
                <option value="USD">USD - Dolar Amerika ($)</option>
                <option value="CNY">CNY - Yuan Tiongkok (Ã‚Â¥)</option>
                <option value="JPY">JPY - Yen Jepang (Ã‚Â¥)</option>
                <option value="EUR">EUR - Euro (Ã¢â€šÂ¬)</option>
                <option value="GBP">GBP - Pound Sterling (Ã‚Â£)</option>
                <option value="SGD">SGD - Dolar Singapura (S$)</option>
                <option value="MYR">MYR - Ringgit Malaysia (RM)</option>
            </select>
            <div class="currency-status" id="shipmentCurrencyStatus">Mata uang aktif: IDR - Rupiah Indonesia</div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Pengiriman</div>
            <div class="stat-number">{{ number_format($totalPengiriman) }}</div>
            <div class="stat-note">Seluruh data pengiriman</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-number">{{ number_format($totalMenunggu) }}</div>
            <div class="stat-note">Pada halaman saat ini</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Dalam Perjalanan</div>
            <div class="stat-number">{{ number_format($totalBerjalan) }}</div>
            <div class="stat-note">Pada halaman saat ini</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-number">{{ number_format($totalSelesai) }}</div>
            <div class="stat-note">Pada halaman saat ini</div>
        </div>
    </section>

    <section class="panel">

        <div class="tabs">
            <button type="button" class="tab-btn active" data-tab="pemesanan">
                Pemesanan
            </button>

            <button type="button" class="tab-btn" data-tab="data-pengiriman">
                Data Pengiriman
            </button>

            <button type="button" class="tab-btn" data-tab="pelacakan">
                Pelacakan
            </button>

            <button type="button" class="tab-btn" data-tab="rute-transportasi">
                Rute & Transportasi
            </button>

            <button type="button" class="tab-btn" data-tab="faktur">
                Faktur
            </button>
        </div>

        {{-- TAB PEMESANAN --}}
        <div class="tab-content active" id="pemesanan">
            <div class="section-heading">
                <div>
                    <h3>Daftar Pemesanan</h3>
                    <p>Daftar permintaan pengiriman yang tercatat di CargoTrace.</p>
                </div>
            </div>

            <form action="{{ route('pengiriman.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    class="search-input"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor resi, pengirim, penerima..."
                >
                <select name="status" class="search-input" style="max-width:150px">
                    <option value="">Semua Status</option>
                    @foreach(['menunggu'=>'Menunggu','created'=>'Dibuat','booked'=>'Dipesan','picked_up'=>'Diambil','in_transit'=>'Dalam Perjalanan','delivered'=>'Terkirim'] as $value=>$label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="carrier" class="search-input" style="max-width:170px">
                    <option value="">Semua Perusahaan Pengiriman</option>
                    @foreach($perusahaan as $carrier)
                        <option value="{{ $carrier->id }}" @selected((string)request('carrier') === (string)$carrier->id)>{{ $carrier->nama_perusahaan }}</option>
                    @endforeach
                </select>
                <input type="text" name="origin" class="search-input" style="max-width:140px" value="{{ request('origin') }}" placeholder="Kota asal">
                <input type="text" name="destination" class="search-input" style="max-width:140px" value="{{ request('destination') }}" placeholder="Kota tujuan">
                <input type="date" name="date_from" class="search-input" style="max-width:145px" value="{{ request('date_from') }}" aria-label="Dari tanggal">
                <input type="date" name="date_to" class="search-input" style="max-width:145px" value="{{ request('date_to') }}" aria-label="Sampai tanggal">
                <button class="search-btn" type="submit">Filter</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Rute</th>
                            <th>Tanggal Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaPengiriman as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nomor_resi }}</strong>
                                </td>
                                <td>{{ $item->nama_pengirim }}</td>
                                <td>{{ $item->nama_penerima }}</td>
                                <td>
                                    {{ $item->kota_asal }} &rarr; {{ $item->kota_tujuan }}
                                </td>
                                <td>
                                    {{ $item->created_at?->format('d M Y') ?? '-' }}
                                </td>
                                <td>
                                    <span class="status {{ $formatStatus($item->status) }}">
                                        {{ \App\Support\Label::status($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a class="action-link" href="{{ route('pengiriman.show', $item) }}">
                                        Lihat Detail
                                    </a>

                                    <form action="{{ route('pengiriman.destroy', $item) }}"
                                          method="POST"
                                          style="display:inline-block; margin-left:10px;"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengiriman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data pemesanan pengiriman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB DATA PENGIRIMAN --}}
        <div class="tab-content" id="data-pengiriman">
            <div class="section-heading">
                <div>
                    <h3>Data Pengiriman</h3>
                    <p>Informasi pengirim, penerima, paket, dan perusahaan pengiriman.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Resi</th>
                            <th>Pengirim</th>
                            <th>Telepon Pengirim</th>
                            <th>Penerima</th>
                            <th>Telepon Penerima</th>
                            <th>Perusahaan</th>
                            <th>Berat</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaPengiriman as $item)
                            <tr>
                                <td><strong>{{ $item->nomor_resi }}</strong></td>
                                <td>{{ $item->nama_pengirim }}</td>
                                <td>{{ $item->telepon_pengirim ?? '-' }}</td>
                                <td>{{ $item->nama_penerima }}</td>
                                <td>{{ $item->telepon_penerima ?? '-' }}</td>
                                <td>{{ $item->perusahaanPengiriman?->nama_perusahaan ?? '-' }}</td>
                                <td>{{ $item->berat ?? '-' }} kg</td>
                                <td>
                                    Rp {{ number_format((float) $item->biaya_pengiriman, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">Belum ada data pengiriman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB PELACAKAN --}}
        <div class="tab-content" id="pelacakan">
            <div class="section-heading">
                <div>
                    <h3>Pelacakan Pengiriman</h3>
                    <p>Riwayat status dan lokasi perjalanan setiap paket.</p>
                </div>
            </div>

            <div class="tracking-list">
                @forelse($semuaPengiriman as $item)
                    <article class="tracking-card">
                        <div class="tracking-top">
                            <div>
                                <h4>{{ $item->nomor_resi }}</h4>
                                <p>
                                    {{ $item->kota_asal }} &rarr; {{ $item->kota_tujuan }}
                                </p>
                            </div>

                            <span class="status {{ $formatStatus($item->status) }}">
                                {{ \App\Support\Label::status($item->status) }}
                            </span>
                        </div>

                        @if($item->riwayat->isNotEmpty())
                            <div class="timeline">
                                @foreach($item->riwayat as $riwayat)
                                    <div class="timeline-item">
                                        <strong>
                                            {{ \App\Support\Label::status($riwayat->status) }}
                                        </strong>
                                        <span>
                                            {{ $riwayat->lokasi ?? 'Lokasi belum dicatat' }}
                                        </span>
                                        @if($riwayat->keterangan)
                                            <span>{{ $riwayat->keterangan }}</span>
                                        @endif
                                        <span>
                                            {{ $riwayat->waktu_kejadian
                                                ? \Carbon\Carbon::parse($riwayat->waktu_kejadian)->format('d M Y, H:i')
                                                : '-' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p>Belum ada riwayat pelacakan untuk pengiriman ini.</p>
                        @endif
                    </article>
                @empty
                    <div class="empty">Belum ada pengiriman yang dapat dilacak.</div>
                @endforelse
            </div>
        </div>

        {{-- TAB RUTE DAN TRANSPORTASI --}}
        <div class="tab-content" id="rute-transportasi">
            <div class="section-heading">
                <div>
                    <h3>Rute dan Transportasi</h3>
                    <p>
                        Tahapan perjalanan pengiriman melalui jalur darat, laut, dan udara.
                    </p>
                </div>
            </div>

            <!-- TAMBAHAN PETA DUNIA -->
            <div class="world-map-card">
                <div class="world-map-heading">
                    <h4>Peta Dunia Pengiriman CargoTrace</h4>
                    <p>
                        Peta lokasi asal dan tujuan pengiriman dari berbagai negara di seluruh dunia.
                    </p>
                </div>

                <div id="cargoWorldMap"></div>

                <div class="map-legend">
                    <span>
                        <span class="map-dot origin"></span>
                        Lokasi Asal
                    </span>

                    <span>
                        <span class="map-dot destination"></span>
                        Lokasi Tujuan
                    </span>

                    <span>
                        <span class="map-dot route"></span>
                        Jalur Pengiriman
                    </span>
                </div>

                <div class="map-note" id="cargoMapNote">
                    Peta menampilkan lokasi berdasarkan kota dan negara pada data pengiriman.
                </div>
            </div>
            <!-- AKHIR TAMBAHAN PETA DUNIA -->

            <div class="stage-grid">
                @forelse($semuaPengiriman as $item)
                    @forelse($item->tahapanTransportasi as $tahap)
                        @php
                            [$labelTransportasi, $classTransportasi] =
                                $jenisTransportasi($tahap->armada?->jenis_transportasi);
                        @endphp

                        <article class="stage-card">
                            <div class="stage-top">
                                <div>
                                    <h4>{{ $item->nomor_resi }}</h4>
                                    <p>Tahap perjalanan ke-{{ $tahap->urutan }}</p>
                                </div>

                                <span class="status {{ $formatStatus($tahap->status) }}">
                                    {{ \App\Support\Label::status($tahap->status) }}
                                </span>
                            </div>

                            <div class="transport-type {{ $classTransportasi }}">
                                Transportasi {{ $labelTransportasi }}
                            </div>

                            <p>
                                <strong>Armada:</strong>
                                {{ $tahap->armada?->nama_armada ?? 'Belum tersedia' }}
                            </p>

                            <p>
                                <strong>Kode Armada:</strong>
                                {{ $tahap->armada?->kode_armada ?? '-' }}
                            </p>

                            <p>
                                <strong>Asal:</strong>
                                {{ $tahap->lokasi_asal }}
                            </p>

                            <p>
                                <strong>Tujuan:</strong>
                                {{ $tahap->lokasi_tujuan }}
                            </p>

                            <p>
                                <strong>Berangkat:</strong>
                                {{ $tahap->waktu_berangkat?->format('d M Y H:i') ?? 'Belum dijadwalkan' }}
                            </p>

                            <p>
                                <strong>Tiba:</strong>
                                {{ $tahap->waktu_tiba?->format('d M Y H:i') ?? 'Belum tiba' }}
                            </p>
                        </article>
                    @empty
                        @if($loop->first)
                            <article class="stage-card">
                                <h4>{{ $item->nomor_resi }}</h4>
                                <p>Belum ada tahapan transportasi yang dicatat.</p>
                                <p>
                                    Rute pengiriman:
                                    {{ $item->kota_asal }} &rarr; {{ $item->kota_tujuan }}
                                </p>
                            </article>
                        @endif
                    @endforelse
                @empty
                    <div class="empty">Belum ada data rute pengiriman.</div>
                @endforelse
            </div>

            <div class="invoice-footnote">
                Jenis transportasi mengikuti data armada: truk untuk jalur darat,
                kapal laut untuk jalur laut, dan pesawat untuk jalur udara.
                Tahapan yang tampil di sini berasal dari data yang sudah tersimpan.
            </div>
        </div>

        {{-- TAB FAKTUR --}}
        <div class="tab-content" id="faktur">
            <div class="section-heading">
                <div>
                    <h3>Faktur Pengiriman</h3>
                    <p>Ringkasan biaya pengiriman berdasarkan data transaksi pengiriman.</p>
                </div>
            </div>

            <div class="invoice-grid">
                @forelse($semuaPengiriman as $item)
                    <article class="invoice-card">
                        <div class="invoice-top">
                            <div>
                                <h4>Faktur Pengiriman</h4>
                                <p>Nomor resi: {{ $item->nomor_resi }}</p>
                            </div>

                            <span class="status {{ $formatStatus($item->status) }}">
                                {{ \App\Support\Label::status($item->status) }}
                            </span>
                        </div>

                        <p>
                            <strong>Pengirim:</strong>
                            {{ $item->nama_pengirim }}
                        </p>

                        <p>
                            <strong>Penerima:</strong>
                            {{ $item->nama_penerima }}
                        </p>

                        <p>
                            <strong>Rute:</strong>
                            {{ $item->kota_asal }} &rarr; {{ $item->kota_tujuan }}
                        </p>

                        <p>
                            <strong>Perusahaan:</strong>
                            {{ $item->perusahaanPengiriman?->nama_perusahaan ?? '-' }}
                        </p>

                        <div class="invoice-price currency-amount" data-idr="{{ (float) $item->biaya_pengiriman }}">
                            Rp {{ number_format((float) $item->biaya_pengiriman, 0, ',', '.') }}
                        </div>

                        <p>Biaya pengiriman tercatat</p>

                        <p style="margin-top: 14px;">
                            <a
                                href="{{ route('admin.faktur.show', $item) }}"
                                class="action-link"
                            >
                                Buka Detail Faktur
                            </a>
                        </p>
                    </article>
                @empty
                    <div class="empty">Belum ada data faktur pengiriman.</div>
                @endforelse
            </div>

            <div class="invoice-footnote">
                Catatan: bagian ini menampilkan ringkasan biaya dari data pengiriman.
                Status pembayaran atau bukti pembayaran tidak disimpulkan dari biaya
                tersebut. Detail faktur dibuka melalui halaman faktur yang sudah ada.
            </div>
        </div>

    </section>

    <div class="pagination-wrap">
        <span>
            Menampilkan {{ $pengiriman->firstItem() ?? 0 }}
            sampai {{ $pengiriman->lastItem() ?? 0 }}
            dari {{ $pengiriman->total() }} data
        </span>

        {{ $pengiriman->links() }}
    </div>

</main>

<!-- Library JavaScript Leaflet -->
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    crossorigin=""
></script>

<script>
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.dataset.tab;

            tabButtons.forEach((item) => {
                item.classList.remove('active');
            });

            tabContents.forEach((content) => {
                content.classList.remove('active');
            });

            button.classList.add('active');

            const selectedContent = document.getElementById(target);

            if (selectedContent) {
                selectedContent.classList.add('active');
            }

            // Memperbaiki ukuran peta ketika tab Rute dibuka
            if (target === 'rute-transportasi' && window.cargoMap) {
                setTimeout(() => {
                    window.cargoMap.invalidateSize();
                }, 150);
            }
        });
    });

    // DATA LOKASI DARI DATABASE PENGIRIMAN
   const shipmentMapData = {{ Illuminate\Support\Js::from(
    $semuaPengiriman->map(fn ($item) => [
        'resi' => $item->nomor_resi,
        'origin' => trim(($item->kota_asal ?? '') . ', ' . ($item->negara_asal ?? ''), ', '),
        'destination' => trim(($item->kota_tujuan ?? '') . ', ' . ($item->negara_tujuan ?? ''), ', '),
    ])->values()
) }};

    // Mencegah teks data pengiriman dibaca sebagai HTML
    function escapeMapText(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // Menjalankan peta setelah halaman selesai dimuat
    document.addEventListener('DOMContentLoaded', function () {
        const mapElement = document.getElementById('cargoWorldMap');
        const mapNote = document.getElementById('cargoMapNote');

        if (!mapElement || typeof L === 'undefined') {
            if (mapNote) {
                mapNote.textContent = 'Peta gagal dimuat. Periksa koneksi internet dan coba muat ulang halaman.';
            }
            return;
        }

        // Tampilan awal seluruh dunia
        window.cargoMap = L.map('cargoWorldMap', {
            worldCopyJump: true,
            minZoom: 2
        }).setView([20, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(window.cargoMap);

        const geocodeCache = new Map();

        let jumlahLokasiDitemukan = 0;
        let jumlahRuteDitampilkan = 0;

        // Mengubah nama kota dan negara menjadi koordinat peta
        async function findCoordinates(place) {
            if (!place || !place.trim()) {
                return null;
            }

            if (geocodeCache.has(place)) {
                return geocodeCache.get(place);
            }

            try {
                const url =
                    'https://photon.komoot.io/api/?limit=1&q=' +
                    encodeURIComponent(place);

                const response = await fetch(url);

                if (!response.ok) {
                    return null;
                }

                const data = await response.json();
                const feature = data.features?.[0];

                const coordinates = feature
                    ? [
                        feature.geometry.coordinates[1],
                        feature.geometry.coordinates[0]
                    ]
                    : null;

                geocodeCache.set(place, coordinates);

                return coordinates;
            } catch (error) {
                console.error('Gagal mencari lokasi:', place, error);
                return null;
            }
        }

        // Memberi jeda antarpermintaan pencarian lokasi
        function wait(milliseconds) {
            return new Promise(resolve => setTimeout(resolve, milliseconds));
        }

        // Membuat marker lokasi asal
        function addOriginMarker(coordinates, place, resi) {
            L.circleMarker(coordinates, {
                radius: 7,
                color: '#2cc98b',
                weight: 2,
                fillColor: '#2cc98b',
                fillOpacity: 0.9
            })
            .addTo(window.cargoMap)
            .bindPopup(
                '<strong>Lokasi Asal</strong><br>' +
                escapeMapText(place) +
                '<br><br><strong>No. Resi:</strong><br>' +
                escapeMapText(resi)
            );
        }

        // Membuat marker lokasi tujuan
        function addDestinationMarker(coordinates, place, resi) {
            L.circleMarker(coordinates, {
                radius: 7,
                color: '#f5a623',
                weight: 2,
                fillColor: '#f5a623',
                fillOpacity: 0.9
            })
            .addTo(window.cargoMap)
            .bindPopup(
                '<strong>Lokasi Tujuan</strong><br>' +
                escapeMapText(place) +
                '<br><br><strong>No. Resi:</strong><br>' +
                escapeMapText(resi)
            );
        }

        // Menampilkan seluruh rute dari data pengiriman
        async function loadShipmentRoutes() {
            if (!shipmentMapData.length) {
                mapNote.textContent =
                    'Belum ada data pengiriman. Peta dunia tetap tersedia dan dapat digeser atau diperbesar.';
                return;
            }

            mapNote.textContent =
                'Sedang mencari koordinat lokasi asal dan tujuan pengiriman...';

            for (const shipment of shipmentMapData) {
                const originName = shipment.origin;
                const destinationName = shipment.destination;

                if (!originName || !destinationName) {
                    continue;
                }

                const originCoordinates = await findCoordinates(originName);

                await wait(500);

                const destinationCoordinates = await findCoordinates(destinationName);

                if (originCoordinates) {
                    addOriginMarker(
                        originCoordinates,
                        originName,
                        shipment.resi
                    );

                    jumlahLokasiDitemukan++;
                }

                if (destinationCoordinates) {
                    addDestinationMarker(
                        destinationCoordinates,
                        destinationName,
                        shipment.resi
                    );

                    jumlahLokasiDitemukan++;
                }

                if (originCoordinates && destinationCoordinates) {
                    L.polyline(
                        [originCoordinates, destinationCoordinates],
                        {
                            color: '#4388ff',
                            weight: 2,
                            opacity: 0.8,
                            dashArray: '7 7'
                        }
                    )
                    .addTo(window.cargoMap)
                    .bindPopup(
                        '<strong>Rute Pengiriman</strong><br>' +
                        escapeMapText(shipment.resi) +
                        '<br><br>' +
                        escapeMapText(originName) +
                        ' \u2192 ' +
                        escapeMapText(destinationName)
                    );

                    jumlahRuteDitampilkan++;
                }

                await wait(500);
            }

            if (jumlahRuteDitampilkan > 0) {
                mapNote.textContent =
                    'Peta dunia menampilkan ' +
                    jumlahRuteDitampilkan +
                    ' rute pengiriman dan ' +
                    jumlahLokasiDitemukan +
                    ' titik lokasi. Kamu dapat menggeser dan memperbesar peta untuk melihat lokasi di seluruh dunia.';
            } else {
                mapNote.textContent =
                    'Peta dunia berhasil dimuat, tetapi koordinat lokasi pengiriman belum ditemukan. Periksa kembali nama kota dan negara pada data pengiriman.';
            }
        }

        loadShipmentRoutes();

        // Memperbaiki tampilan ukuran peta setelah halaman aktif
        setTimeout(() => {
            window.cargoMap.invalidateSize();
        }, 300);
    });
</script>

<script>
(function () {
    const select = document.getElementById('shipmentCurrency');
    const status = document.getElementById('shipmentCurrencyStatus');
    if (!select || !status) return;

    const names = {
        IDR: 'Rupiah Indonesia', USD: 'Dolar Amerika', CNY: 'Yuan Tiongkok',
        JPY: 'Yen Jepang', EUR: 'Euro', GBP: 'Pound Sterling',
        SGD: 'Dolar Singapura', MYR: 'Ringgit Malaysia'
    };

    let saved = 'IDR';
    try { saved = localStorage.getItem('cargotrace_currency') || 'IDR'; }
    catch (error) { saved = 'IDR'; }
    if (!Object.prototype.hasOwnProperty.call(names, saved)) saved = 'IDR';
    select.value = saved;

    const currencyOptions = {
        IDR: { locale: 'id-ID', digits: 0 }, USD: { locale: 'en-US', digits: 2 },
        CNY: { locale: 'zh-CN', digits: 2 }, JPY: { locale: 'ja-JP', digits: 0 },
        EUR: { locale: 'de-DE', digits: 2 }, GBP: { locale: 'en-GB', digits: 2 },
        SGD: { locale: 'en-SG', digits: 2 }, MYR: { locale: 'ms-MY', digits: 2 }
    };
    const cacheKey = 'cargotrace_idr_exchange_rates_v1';
    let rates = { IDR: 1 };

    function formatMoney(idrValue) {
        const amount = Number(idrValue || 0) * Number(rates[saved] || 1);
        const digits = currencyOptions[saved].digits;
        return new Intl.NumberFormat(currencyOptions[saved].locale, {
            style: 'currency', currency: saved,
            minimumFractionDigits: digits, maximumFractionDigits: digits
        }).format(amount);
    }

    function renderAmounts() {
        document.querySelectorAll('.currency-amount[data-idr]').forEach((element) => {
            element.textContent = formatMoney(element.dataset.idr);
        });
    }

    async function loadRates() {
        if (saved === 'IDR') { rates = { IDR: 1 }; renderAmounts(); return; }
        try {
            const cached = JSON.parse(localStorage.getItem(cacheKey) || 'null');
            if (cached && cached.timestamp && Date.now() - cached.timestamp < 6 * 60 * 60 * 1000 && cached.rates) {
                rates = cached.rates;
            }
        } catch (error) { /* Abaikan cache yang tidak valid. */ }
        if (rates[saved]) renderAmounts();
        try {
            const response = await fetch('https://open.er-api.com/v6/latest/IDR', { cache: 'no-store' });
            if (!response.ok) throw new Error('Gagal mengambil kurs mata uang.');
            const data = await response.json();
            if (data.result !== 'success' || !data.rates || !Number.isFinite(Number(data.rates[saved]))) {
                throw new Error('Kurs mata uang tidak tersedia.');
            }
            rates = data.rates;
            localStorage.setItem(cacheKey, JSON.stringify({ timestamp: Date.now(), rates }));
            renderAmounts();
        } catch (error) {
            console.warn('Kurs terbaru tidak dapat dimuat:', error);
            if (!rates[saved]) {
                status.textContent = 'Kurs ' + saved + ' gagal dimuat. Periksa koneksi internet.';
                rates = { IDR: 1 };
                renderAmounts();
            }
        }
    }

    function updateStatus() {
        status.textContent = 'Mata uang aktif: ' + saved + ' - ' + names[saved];
    }

    select.addEventListener('change', function () {
        saved = names[this.value] ? this.value : 'IDR';
        try { localStorage.setItem('cargotrace_currency', saved); }
        catch (error) { console.error('Preferensi mata uang gagal disimpan:', error); }
        updateStatus();
        loadRates();
    });
    updateStatus();
    loadRates();
})();
</script>

@include('partials.global-language')
</body>
</html>


