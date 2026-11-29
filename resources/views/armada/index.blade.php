<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Manajemen Armada</title>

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

        button {
            cursor: pointer;
        }

        /* SIDEBAR - SAMA DENGAN DASHBOARD */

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
            flex-shrink: 0;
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

        .nav-menu .nav-icon {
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
            transition: all .25s ease;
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
            padding: 25px 30px;
            max-width: 1800px;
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

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #111d30;
            border: 1px solid #24334b;
            border-radius: 9px;
            padding: 11px 14px;
            width: 230px;
        }

        .search-box span {
            color: #71839d;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #f3f6fc;
            font-size: 10px;
        }

        .search-box input::placeholder {
            color: #71839d;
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
            background: linear-gradient(135deg,#397ce7,#2860c5);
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
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg,#142239,#101b2d);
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
            background: linear-gradient(145deg,#121f33,#101a2b);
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

        /* FILTER */

        .filter-form {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 15px 20px;
            border-bottom: 1px solid #243249;
            flex-wrap: wrap;
        }

        .filter-form select {
            background: #17263b;
            border: 1px solid #2b405d;
            color: #c8d4e5;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 10px;
            outline: none;
        }

        .filter-form select option {
            background: #17263b;
            color: #ffffff;
        }

        .filter-form select option:disabled {
            color: #6f819b;
        }

        .btn-filter {
            background: #253d5b;
            color: #d9e9ff;
            border: 1px solid #2b405d;
            padding: 9px 13px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 600;
        }

        .btn-reset {
            color: #8b9bb2;
            font-size: 10px;
            padding: 8px;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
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

        .company-name {
            color: #e7edf7;
            font-weight: 700;
        }

        .company-code {
            color: #78aaff;
            font-weight: 700;
        }

        .transport-type {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            background: #4388ff18;
            color: #8bb9ff;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
        }

        .status::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
        }

        .status-aktif {
            background: #2cc98b18;
            color: #39d69a;
        }

        .status-aktif::before {
            background: #2cc98b;
        }

        .status-nonaktif {
            background: #f15b6918;
            color: #f47783;
        }

        .status-nonaktif::before {
            background: #f15b69;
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
            background: linear-gradient(135deg,#397ce7,#2860c5);
            color: white;
            border-color: #397ce7;
        }

        .pagination-wrapper nav span[aria-disabled="true"] {
            opacity: .35;
        }

        /* ALERT */

        .alert-success,
        .alert-error {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .alert-success {
            background: #123b32;
            border: 1px solid #23634f;
            color: #67e0b1;
        }

        .alert-error {
            background: #3a202d;
            border: 1px solid #633344;
            color: #ff8994;
        }

        /* RESPONSIVE - MENGIKUTI DASHBOARD */

        @media(max-width:1250px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
                padding: 22px;
            }

            .stats {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media(max-width:760px) {
            .sidebar {
                width: 68px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-name,
            .brand-caption,
            .nav-label,
            .nav-text,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .nav-icon {
                font-size: 18px;
            }

            .main {
                margin-left: 68px;
                width: calc(100% - 68px);
                padding: 17px 12px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-right {
                width: 100%;
            }

            .search-box {
                flex: 1;
                width: auto;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                gap: 9px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-value {
                font-size: 23px;
            }

            .panel {
                padding: 0;
            }

            .panel-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form {
                align-items: stretch;
            }

            .filter-form select,
            .btn-filter {
                width: 100%;
            }

            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media(max-width:420px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 17px 10px;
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
        }
    </style>
    @include('partials.sidebar-style')
</head>

<body>

<div class="layout">

    <!-- SIDEBAR SAMA PERSIS DENGAN DASHBOARD -->

    @include('partials.sidebar')

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <div class="breadcrumb">
                    Dashboard
                    <span>/</span>
                    <strong>Manajemen Armada</strong>
                </div>
            </div>

            <div class="topbar-right">

                <form action="{{ route('armada.index') }}"
                      method="GET"
                      class="search-box">

                    <span>⌕</span>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari kode atau nama armada..."
                        value="{{ request('search') }}"
                    >

                    @if(request('jenis_transportasi'))
                        <input type="hidden"
                               name="jenis_transportasi"
                               value="{{ request('jenis_transportasi') }}">
                    @endif

                    @if(request('status'))
                        <input type="hidden"
                               name="status"
                               value="{{ request('status') }}">
                    @endif

                </form>

                <div class="notification">♧</div>

            </div>

        </div>

        <!-- PAGE HEADER -->

        <header class="page-header">

            <div>
                <h1>Manajemen Armada</h1>
                <p>
                    Kelola armada transportasi darat, laut, dan udara
                    yang digunakan untuk proses pengiriman CargoTrace.
                </p>
            </div>

            <a href="{{ route('armada.create') }}" class="btn-primary">
                <span>+</span>
                Tambah Armada
            </a>

        </header>

        <!-- NOTIFICATION -->

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ERROR -->

        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STATISTICS -->

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Armada</div>
                    <div class="stat-icon icon-blue">▣</div>
                </div>

                <div class="stat-value">
                    {{ $totalArmada }}
                </div>

                <div class="stat-description">
                    Seluruh armada terdaftar
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Armada Aktif</div>
                    <div class="stat-icon icon-green">✓</div>
                </div>

                <div class="stat-value">
                    {{ $totalAktif }}
                </div>

                <div class="stat-description">
                    Armada yang siap digunakan
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Perusahaan Terdaftar</div>
                    <div class="stat-icon icon-orange">▤</div>
                </div>

                <div class="stat-value">
                    {{ $totalPerusahaan }}
                </div>

                <div class="stat-description">
                    Perusahaan pengiriman terdaftar
                </div>
            </div>

        </section>

        <!-- TABLE PANEL -->

        <section class="panel">

            <div class="panel-header">

                <div class="panel-title">
                    <h2>Daftar Armada Transportasi</h2>
                    <p>
                        Daftar truk, kapal laut, dan pesawat
                        yang terdaftar dalam sistem CargoTrace.
                    </p>
                </div>

                <div class="table-count">
                    {{ $armada->total() }} DATA
                </div>

            </div>

            <!-- FILTER -->

            <form action="{{ route('armada.index') }}"
                  method="GET"
                  class="filter-form">

                <select name="jenis_transportasi">
                    <option value="">Semua Transportasi</option>

                    <option value="truk"
                        {{ request('jenis_transportasi') === 'truk' ? 'selected' : '' }}>
                        Truk (Darat)
                    </option>

                    <option value="kapal_laut"
                        {{ request('jenis_transportasi') === 'kapal_laut' ? 'selected' : '' }}>
                        Kapal Laut
                    </option>

                    <option value="pesawat"
                        {{ request('jenis_transportasi') === 'pesawat' ? 'selected' : '' }}>
                        Pesawat (Udara)
                    </option>
                </select>

                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="aktif"
                        {{ request('status') === 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ request('status') === 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                <input
                    type="hidden"
                    name="search"
                    value="{{ request('search') }}"
                >

                <button type="submit" class="btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('armada.index') }}" class="btn-reset">
                    Reset
                </a>

            </form>

            <!-- TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>KODE ARMADA</th>
                            <th>NAMA ARMADA</th>
                            <th>JENIS TRANSPORTASI</th>
                            <th>PERUSAHAAN</th>
                            <th>NOMOR IDENTITAS</th>
                            <th>KAPASITAS</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($armada as $item)

                            <tr>

                                <td>
                                    <span class="company-code">
                                        {{ $item->kode_armada }}
                                    </span>
                                </td>

                                <td>
                                    <span class="company-name">
                                        {{ $item->nama_armada }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->jenis_transportasi === 'truk')
                                        <span class="transport-type">Truk (Darat)</span>
                                    @elseif ($item->jenis_transportasi === 'kapal_laut')
                                        <span class="transport-type">Kapal Laut</span>
                                    @elseif ($item->jenis_transportasi === 'pesawat')
                                        <span class="transport-type">Pesawat (Udara)</span>
                                    @else
                                        <span class="transport-type">-</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->perusahaanPengiriman?->nama_perusahaan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nomor_identitas ?: '-' }}
                                </td>

                                <td>
                                    @if ($item->kapasitas !== null)
                                        {{ number_format((float) $item->kapasitas, 2, ',', '.') }}
                                        {{ $item->satuan_kapasitas }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($item->status === 'aktif')
                                        <span class="status status-aktif">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status status-nonaktif">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-group">

                                        <a
                                            href="{{ route('armada.edit', $item) }}"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('armada.destroy', $item) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus armada ini?')">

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
                                <td colspan="8">

                                    <div class="empty">

                                        <div class="empty-icon">▣</div>

                                        <h3>Belum Ada Armada</h3>

                                        <p>
                                            Data armada belum tersedia.
                                            Silakan tambahkan truk, kapal laut,
                                            atau pesawat untuk mulai mengelola
                                            transportasi pengiriman.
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
                    {{ $armada->count() }}
                    dari
                    {{ $armada->total() }}
                    data armada
                </div>

                <div>
                    {{ $armada->links() }}
                </div>

            </div>

        </section>

        <!-- FORM PENUGASAN ARMADA -->

        @php
            $statusSelesai = ['selesai', 'completed', 'terkirim', 'diterima', 'dibatalkan', 'cancelled'];

            // ID armada yang masih punya tahapan aktif
            $armadaDipakai = \App\Models\TahapanTransportasi::whereNotIn('status', $statusSelesai)
                ->pluck('armada_id')
                ->all();

            // Semua armada terdaftar (tanpa filter)
            $semuaArmada = \App\Models\Armada::orderBy('kode_armada')->get();

            $jumlahTersedia = $semuaArmada
                ->filter(fn ($a) => $a->status === 'aktif' && ! in_array($a->id, $armadaDipakai))
                ->count();

            $pengirimanList = \App\Models\Pengiriman::orderByDesc('id')
                ->limit(100)
                ->get(['id', 'nomor_resi']);
        @endphp

        <section class="panel" style="margin-top:25px;">

            <div class="panel-header">
                <div class="panel-title">
                    <h2>Tugaskan Armada ke Pengiriman</h2>
                    <p>
                        Pilih pengiriman dan armada. Lokasi asal dan tujuan
                        diambil otomatis dari data pengiriman.
                    </p>
                </div>
                <div class="table-count">
                    {{ $jumlahTersedia }} DARI {{ $semuaArmada->count() }} ARMADA TERSEDIA
                </div>
            </div>

            <form action="{{ route('armada.penugasan.store') }}"
                  method="POST"
                  class="filter-form"
                  style="border-bottom:none;">
                @csrf

                <select name="pengiriman_id" required>
                    <option value="">Pilih pengiriman</option>
                    @foreach ($pengirimanList as $p)
                        <option value="{{ $p->id }}">
                            #{{ $p->id }} - {{ $p->nomor_resi }}
                        </option>
                    @endforeach
                </select>

                <select name="armada_id" required>
                    <option value="">Pilih armada</option>
                    @foreach ($semuaArmada as $a)
                        @php
                            $dipakai = in_array($a->id, $armadaDipakai);
                            $aktif = $a->status === 'aktif';
                        @endphp
                        <option value="{{ $a->id }}" @disabled($dipakai || ! $aktif)>
                            {{ $a->kode_armada }} - {{ $a->nama_armada }}
                            @if (! $aktif)
                                (nonaktif)
                            @elseif ($dipakai)
                                (sedang digunakan)
                            @endif
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-filter">
                    Tugaskan
                </button>
            </form>

        </section>

    </main>

</div>

<!-- LOGOUT FORM -->

<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display:none;">
    @csrf
</form>

@include('partials.global-language')
</body>
</html>