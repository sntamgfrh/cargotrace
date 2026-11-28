<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CargoTrace | Pemesanan Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 245px;
            min-width: 245px;
            max-width: 245px;
            height: 100vh;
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

        .sidebar::-webkit-scrollbar-thumb {
            background: #344967;
            border-radius: 10px;
        }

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
            width: 24px;
            height: 24px;
            min-width: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(120,190,255,.35);
            border-radius: 7px;
            background: linear-gradient(135deg,rgba(95,165,255,.24),rgba(30,105,220,.10),rgba(80,210,255,.16));
            box-shadow: 0 2px 7px rgba(0,100,255,.12);
            backdrop-filter: blur(8px);
        }

        .nav-icon svg {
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
            border-color: rgba(100,195,255,.85);
            background: rgba(55,145,255,.3);
            box-shadow: 0 0 8px rgba(40,145,255,.25);
        }

        .nav-menu a.active .nav-icon svg {
            stroke: #fff;
        }

        .sidebar-bottom {
            margin-top: auto;
            flex-shrink: 0;
        }

        .support-card {
            padding: 15px;
            background: linear-gradient(145deg,#172a43,#111d30);
            border: 1px solid #2a3e59;
            border-radius: 12px;
            margin: 25px 0 20px;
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

        .profile-avatar {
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

        .main {
            margin-left: 245px;
            padding: 25px 30px;
            min-height: 100vh;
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

        .admin-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid #29466c;
            border-radius: 8px;
            color: #a9caff;
            background: #142641;
            font-size: 10px;
            font-weight: 600;
        }

        .admin-label span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .stat-card {
            background: linear-gradient(145deg,#14233a,#101c2e);
            border: 1px solid #24364f;
            border-radius: 12px;
            padding: 19px;
            min-width: 0;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: #9aabc1;
            font-size: 10px;
            font-weight: 600;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 15px;
        }

        .icon-blue {
            color: #73aaff;
            background: #1d3d6b;
        }

        .icon-orange {
            color: #ffc56a;
            background: #49351b;
        }

        .icon-green {
            color: #68e0b2;
            background: #164737;
        }

        .icon-red {
            color: #ff8d98;
            background: #4a2631;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 15px;
            letter-spacing: -.7px;
        }

        .stat-description {
            color: #71839d;
            font-size: 10px;
            margin-top: 6px;
        }

        .panel {
            background: #111d30;
            border: 1px solid #24334b;
            border-radius: 12px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 22px;
            border-bottom: 1px solid #24334b;
        }

        .panel-header h3 {
            font-size: 13px;
            font-weight: 700;
        }

        .panel-header p {
            color: #8193aa;
            font-size: 10px;
            margin-top: 6px;
        }

        .filter-form {
            padding: 18px 22px;
            display: grid;
            grid-template-columns: minmax(180px,2fr) repeat(4,minmax(120px,1fr)) auto auto;
            gap: 10px;
            border-bottom: 1px solid #24334b;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-width: 0;
            height: 38px;
            padding: 0 11px;
            border-radius: 7px;
            border: 1px solid #2a3d57;
            background: #0c1728;
            color: #e8effa;
            outline: none;
            font-size: 10px;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #4388ff;
        }

        .filter-form input::placeholder {
            color: #71839d;
        }

        .filter-form select option {
            background: #111d30;
        }

        .btn {
            height: 38px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary {
            color: white;
            background: linear-gradient(135deg,#397ce7,#2860c5);
        }

        .btn-secondary {
            color: #a9bad0;
            background: #1a2a40;
            border: 1px solid #30435d;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        thead {
            background: #142239;
        }

        th {
            padding: 14px 17px;
            text-align: left;
            color: #8195b0;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .7px;
            white-space: nowrap;
        }

        td {
            padding: 16px 17px;
            border-top: 1px solid #24334b;
            color: #dce5f2;
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #16243a;
        }

        .resi {
            color: #8bbaff;
            font-weight: 700;
            font-size: 10px;
        }

        .person-name {
            font-weight: 600;
            color: #e8effa;
        }

        .sub-text {
            display: block;
            color: #8294ac;
            font-size: 9px;
            margin-top: 5px;
        }

        .route-text {
            color: #dbe6f5;
            line-height: 1.6;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-wait {
            color: #ffc56a;
            background: #49351b;
        }

        .status-transit {
            color: #80b4ff;
            background: #1d3d6b;
        }

        .status-done {
            color: #68e0b2;
            background: #164737;
        }

        .status-problem {
            color: #ff8d98;
            background: #4a2631;
        }

        .status-neutral {
            color: #b1bfd2;
            background: #29374b;
        }

        .detail-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 11px;
            border-radius: 7px;
            color: #a9caff;
            background: #1b365c;
            border: 1px solid #2b4e7b;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .detail-link:hover {
            background: #2859a5;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #8294ac;
        }

        .empty-state strong {
            display: block;
            color: #dce5f2;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 22px;
            border-top: 1px solid #24334b;
        }

        .pagination-info {
            color: #8193aa;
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
            background: linear-gradient(135deg,#397ce7,#2860c5);
            color: white;
            border-color: #397ce7;
        }

        .pagination-wrapper nav span[aria-disabled="true"] {
            opacity: .35;
        }

        @media (max-width: 1250px) {
            .filter-form {
                grid-template-columns: repeat(3,minmax(0,1fr));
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
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .page-header {
                align-items: flex-start;
            }

            .filter-form {
                grid-template-columns: repeat(2,minmax(0,1fr));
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
            .support-card,
            .profile-info {
                display: none;
            }

            .nav-menu a {
                justify-content: center;
                padding: 13px 5px;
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

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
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
            Dashboard <span>/</span> <strong>Pemesanan</strong>
        </div>

        <div class="topbar-right">
            <div class="notification">♧</div>
        </div>
    </div>

    <header class="page-header">
        <div>
            <h1>Data Pemesanan</h1>
            <p>Pantau seluruh pemesanan dan perkembangan pengiriman CargoTrace.</p>
        </div>

        <div class="admin-label">
            <span></span>
            Mode Administrator
        </div>
    </header>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Total Pemesanan</div>
                <div class="stat-icon icon-blue">▣</div>
            </div>
            <div class="stat-value">{{ number_format($totalPemesanan) }}</div>
            <div class="stat-description">Seluruh data pemesanan</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Menunggu</div>
                <div class="stat-icon icon-orange">◷</div>
            </div>
            <div class="stat-value">{{ number_format($menunggu) }}</div>
            <div class="stat-description">Menunggu proses pengiriman</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Dalam Perjalanan</div>
                <div class="stat-icon icon-blue">➜</div>
            </div>
            <div class="stat-value">{{ number_format($dalamPerjalanan) }}</div>
            <div class="stat-description">Paket sedang dikirim</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Selesai</div>
                <div class="stat-icon icon-green">✓</div>
            </div>
            <div class="stat-value">{{ number_format($selesai) }}</div>
            <div class="stat-description">Paket telah diterima</div>
        </div>

    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h3>Daftar Seluruh Pemesanan</h3>
                <p>Administrator dapat melihat dan memantau data pemesanan.</p>
            </div>
        </div>

        <form action="{{ route('admin.pemesanan.index') }}" method="GET" class="filter-form">

            <input
                type="text"
                name="cari"
                placeholder="Cari resi, pengirim, penerima..."
                value="{{ request('cari') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                @foreach ([
                    'menunggu' => 'Menunggu',
                    'pending' => 'Menunggu',
                    'dikirim' => 'Dikirim',
                    'dalam perjalanan' => 'Dalam Perjalanan',
                    'selesai' => 'Selesai',
                    'terkirim' => 'Terkirim',
                    'diterima' => 'Diterima',
                    'dibatalkan' => 'Dibatalkan',
                    'created' => 'Dibuat',
                    'booked' => 'Dipesan',
                    'picked_up' => 'Diambil',
                    'in_transit' => 'Dalam Perjalanan',
                    'delivered' => 'Terkirim',
                ] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="perusahaan">
                <option value="">Semua Perusahaan</option>
                @foreach ($perusahaan as $item)
                    <option value="{{ $item->id }}" @selected((string) request('perusahaan') === (string) $item->id)>
                        {{ $item->nama_perusahaan }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" title="Tanggal mulai">

            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" title="Tanggal selesai">

            <button type="submit" class="btn btn-primary">Terapkan</button>

            <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary">Reset</a>

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NOMOR RESI</th>
                        <th>CUSTOMER</th>
                        <th>PENGIRIM</th>
                        <th>PENERIMA</th>
                        <th>RUTE</th>
                        <th>PERUSAHAAN</th>
                        <th>STATUS</th>
                        <th>DETAIL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengiriman as $item)

                        @php
                            $status = strtolower($item->status ?? '');

                            if (in_array($status, ['menunggu', 'pending', 'created', 'booked'])) {
                                $statusClass = 'status-wait';
                            } elseif (in_array($status, ['dikirim', 'dalam perjalanan', 'picked_up', 'in_transit'])) {
                                $statusClass = 'status-transit';
                            } elseif (in_array($status, ['selesai', 'terkirim', 'diterima', 'delivered'])) {
                                $statusClass = 'status-done';
                            } elseif (in_array($status, ['dibatalkan', 'cancelled', 'damaged', 'misrouted'])) {
                                $statusClass = 'status-problem';
                            } else {
                                $statusClass = 'status-neutral';
                            }
                        @endphp

                        <tr>
                            <td>
                                <span class="resi">{{ $item->nomor_resi }}</span>
                                <span class="sub-text">
                                    {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="person-name">{{ $item->customer->name ?? 'Customer umum' }}</span>
                                <span class="sub-text">{{ $item->customer->email ?? '-' }}</span>
                            </td>

                            <td>
                                <span class="person-name">{{ $item->nama_pengirim }}</span>
                                <span class="sub-text">{{ $item->telepon_pengirim }}</span>
                            </td>

                            <td>
                                <span class="person-name">{{ $item->nama_penerima }}</span>
                                <span class="sub-text">{{ $item->telepon_penerima }}</span>
                            </td>

                            <td>
                                <span class="route-text">
                                    {{ $item->kota_asal ?? '-' }}
                                    <span style="color:#4388ff;">→</span>
                                    {{ $item->kota_tujuan ?? '-' }}
                                </span>
                                <span class="sub-text">
                                    {{ $item->negara_asal ?? '-' }} - {{ $item->negara_tujuan ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->perusahaanPengiriman->nama_perusahaan ?? '-' }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ \App\Support\Label::status($item->status ?? 'created') }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.pemesanan.show', $item->id) }}" class="detail-link">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <strong>Belum ada data pemesanan</strong>
                                    Data pemesanan yang sesuai dengan pencarian atau filter tidak ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            <div class="pagination-info">
                Menampilkan
                {{ $pengiriman->firstItem() ?? 0 }}
                sampai
                {{ $pengiriman->lastItem() ?? 0 }}
                dari
                {{ $pengiriman->total() }}
                data pemesanan
            </div>

            {{ $pengiriman->links() }}
        </div>

    </section>

</main>

@include('partials.global-language')
</body>
</html>
