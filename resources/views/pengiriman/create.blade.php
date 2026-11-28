<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengiriman | CargoTrace</title>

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

        input, textarea, select, button {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* LAYOUT */
        .layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 245px;
            background: linear-gradient(180deg, #0c1729, #091322);
            border-right: 1px solid #1c2b40;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: linear-gradient(135deg, #78b8ff, #3166d8);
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
            background: linear-gradient(90deg, #2859a5, #3477d9);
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

        /* MAIN CONTENT */
        .main {
            margin-left: 245px;
            padding: 25px 30px;
            max-width: 1800px;
        }

        /* TOPBAR */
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

        /* PAGE HEADER */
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

        /* BUTTON */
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

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #1b2a40;
            border: 1px solid #2a3b53;
            color: #b5c5d9;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-secondary:hover {
            background: #243750;
            color: white;
        }

        /* FORM PANEL */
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
            padding: 19px 22px;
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
            line-height: 1.6;
        }

        .panel-badge {
            background: #1c2d45;
            border: 1px solid #2b405d;
            color: #a8bfdc;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .form-content {
            padding: 24px;
        }

        /* SECTION TITLE */
        .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 12px;
            font-weight: 700;
            margin: 25px 0 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #243249;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        .section-icon {
            width: 31px;
            height: 31px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #4388ff18;
            color: #75aaff;
            font-size: 14px;
        }

        /* FORM GRID */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            color: #b8c7db;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required {
            color: #f15b69;
            margin-left: 3px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #2a3b53;
            border-radius: 8px;
            background: #0c1728;
            color: #e7edf7;
            font-size: 11px;
            outline: none;
            transition: .2s;
        }

        input::placeholder,
        textarea::placeholder {
            color: #667991;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #4388ff;
            box-shadow: 0 0 0 3px #4388ff15;
        }

        select {
            cursor: pointer;
        }

        select option {
            background: #111d30;
            color: #e7edf7;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.7;
        }

        .field-help {
            color: #71839d;
            font-size: 9px;
            margin-top: 7px;
            line-height: 1.6;
        }

        /* HASIL PENCARIAN GEOAPIFY */
        .geo-tujuan-results {
            display: none;
            margin-top: 7px;
            background: #111d30;
            border: 1px solid #2a3b53;
            border-radius: 8px;
            overflow: hidden;
            max-height: 240px;
            overflow-y: auto;
        }

        .geo-tujuan-results.show {
            display: block;
        }

        .geo-tujuan-item {
            display: block;
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 0;
            border-bottom: 1px solid #24334b;
            color: #e7edf7;
            text-align: left;
            cursor: pointer;
        }

        .geo-tujuan-item:hover {
            background: #1b2d46;
        }

        .geo-tujuan-item strong {
            display: block;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .geo-tujuan-item small {
            color: #8b9bb2;
            font-size: 9px;
        }

        /* VALIDATION ERROR */
        .error {
            color: #f47783;
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.5;
        }

        input.is-invalid,
        textarea.is-invalid,
        select.is-invalid {
            border-color: #f15b69;
        }

        /* ALERT */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 22px;
            background: #f15b6912;
            border: 1px solid #f15b6935;
            border-radius: 9px;
            color: #f18b95;
            font-size: 10px;
            line-height: 1.7;
        }

        .alert-icon {
            font-size: 14px;
        }

        /* FORM FOOTER */
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 23px;
            margin-top: 28px;
            border-top: 1px solid #243249;
        }

        .form-note {
            color: #71839d;
            font-size: 9px;
            line-height: 1.7;
        }

        .buttons {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1250px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
                padding: 22px;
            }
        }

        @media (max-width: 900px) {
            .page-header {
                align-items: flex-start;
            }

            .search-box {
                width: 180px;
            }

            .form-content {
                padding: 20px;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 68px;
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
                width: calc(100% - 68px);
                padding: 17px 12px;
            }

            .topbar {
                flex-wrap: wrap;
            }

            .topbar-right {
                width: 100%;
            }

            .search-box {
                flex: 1;
                width: auto;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .buttons {
                width: 100%;
            }

            .buttons a,
            .buttons button {
                flex: 1;
            }
        }

        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 19px;
            }

            .panel-header {
                padding: 15px;
            }

            .form-content {
                padding: 16px;
            }

            .buttons {
                flex-direction: column-reverse;
            }

            .buttons a,
            .buttons button {
                width: 100%;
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
    </style>

    @include('partials.sidebar-style')
</head>

<body>

<div class="layout">

    @include('partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('pengiriman.index') }}">Pengiriman</a>
                    <span>/</span>
                    <strong>Tambah Pengiriman</strong>
                </div>
            </div>

            <div class="topbar-right">
                <form action="{{ route('pengiriman.index') }}" method="GET" class="search-box">
                    <span>⌕</span>
                    <input type="text" name="search" placeholder="Cari pengiriman...">
                </form>

                <div class="notification">♧</div>
            </div>
        </div>

        <header class="page-header">
            <div>
                <h1>Tambah Pengiriman</h1>
                <p>
                    Masukkan informasi paket yang akan dikirim
                    dan lengkapi data pengiriman CargoTrace.
                </p>
            </div>
        </header>

        <section class="panel">

            <div class="panel-header">
                <div class="panel-title">
                    <h2>Form Pengiriman Baru</h2>
                    <p>
                        Lengkapi informasi pengiriman, pengirim,
                        penerima, dan paket.
                    </p>
                </div>

                <div class="panel-badge">FORMULIR</div>
            </div>

            <div class="form-content">

                @if ($errors->any())
                    <div class="alert">
                        <span class="alert-icon">⚠</span>
                        <div>
                            Terdapat data yang belum sesuai.
                            Silakan periksa kembali formulir
                            sebelum menyimpan pengiriman.
                        </div>
                    </div>
                @endif

                <form action="{{ route('pengiriman.store') }}" method="POST">
                    @csrf

                    <!-- INFORMASI PENGIRIMAN -->

                    <h2 class="section-title">
                        <span class="section-icon">▣</span>
                        Informasi Pengiriman
                    </h2>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nomor_resi">
                                Nomor Resi <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nomor_resi"
                                name="nomor_resi"
                                value="{{ old('nomor_resi') }}"
                                placeholder="Masukkan nomor resi"
                                class="@error('nomor_resi') is-invalid @enderror"
                                required
                            >

                            @error('nomor_resi')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jenis_layanan">
                                Jenis Layanan <span class="required">*</span>
                            </label>

                            <select
                                id="jenis_layanan"
                                name="jenis_layanan"
                                class="@error('jenis_layanan') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih layanan</option>
                                <option value="Reguler" {{ old('jenis_layanan') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                                <option value="Express" {{ old('jenis_layanan') == 'Express' ? 'selected' : '' }}>Express</option>
                                <option value="Same Day" {{ old('jenis_layanan') == 'Same Day' ? 'selected' : '' }}>Same Day</option>
                            </select>

                            @error('jenis_layanan')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <h2 class="section-title">
                        <span class="section-icon">◎</span>
                        Data Shipment dan Referensi
                    </h2>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="customer_id">Customer <span class="required">*</span></label>

                            <select id="customer_id" name="customer_id" required>
                                <option value="">Pilih Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                        {{ $customer->name }} — {{ $customer->email }}
                                    </option>
                                @endforeach
                            </select>

                            @error('customer_id')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="perusahaan_pengiriman_id">Perusahaan Pengiriman</label>

                            <select id="perusahaan_pengiriman_id" name="perusahaan_pengiriman_id">
                                <option value="">Pilih Perusahaan Pengiriman</option>
                                @foreach($perusahaan as $carrier)
                                    <option value="{{ $carrier->id }}" @selected(old('perusahaan_pengiriman_id') == $carrier->id)>
                                        {{ $carrier->nama_perusahaan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="lokasi_asal_id">Lokasi Asal</label>

                            <select id="lokasi_asal_id" name="lokasi_asal_id">
                                <option value="">Pilih Lokasi Asal</option>
                                @foreach($lokasis as $lokasi)
                                    <option value="{{ $lokasi->id }}" @selected(old('lokasi_asal_id') == $lokasi->id)>
                                        {{ $lokasi->nama_lokasi }} — {{ $lokasi->kota }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="lokasi_tujuan_id">Lokasi Tujuan</label>

                            <select id="lokasi_tujuan_id" name="lokasi_tujuan_id">
                                <option value="">Pilih Lokasi Tujuan</option>
                                @foreach($lokasis as $lokasi)
                                    <option value="{{ $lokasi->id }}" @selected(old('lokasi_tujuan_id') == $lokasi->id)>
                                        {{ $lokasi->nama_lokasi }} — {{ $lokasi->kota }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jenis_barang">Jenis Barang</label>
                            <input type="text" id="jenis_barang" name="jenis_barang" value="{{ old('jenis_barang') }}" placeholder="Contoh: General Cargo">
                        </div>

                        <div class="form-group">
                            <label for="volume">Volume (m³)</label>
                            <input type="number" step="0.01" min="0" id="volume" name="volume" value="{{ old('volume') }}" placeholder="0.00">
                        </div>

                        <div class="form-group">
                            <label for="perkiraan_tiba">Target Tiba</label>
                            <input type="datetime-local" id="perkiraan_tiba" name="perkiraan_tiba" value="{{ old('perkiraan_tiba') }}">
                        </div>

                        <div class="form-group">
                            <label for="estimated_arrival">Perkiraan Tiba Terbaru</label>
                            <input type="datetime-local" id="estimated_arrival" name="estimated_arrival" value="{{ old('estimated_arrival') }}">
                        </div>

                        <div class="form-group">
                            <label for="delay_threshold_hours">Ambang Keterlambatan (jam)</label>
                            <input type="number" min="1" max="240" id="delay_threshold_hours" name="delay_threshold_hours" value="{{ old('delay_threshold_hours', 12) }}">
                        </div>

                    </div>

                    <!-- DATA PENGIRIM -->

                    <h2 class="section-title">
                        <span class="section-icon">♙</span>
                        Data Pengirim
                    </h2>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nama_pengirim">
                                Nama Pengirim <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_pengirim"
                                name="nama_pengirim"
                                value="{{ old('nama_pengirim') }}"
                                placeholder="Masukkan nama pengirim"
                                class="@error('nama_pengirim') is-invalid @enderror"
                                required
                            >

                            @error('nama_pengirim')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="telepon_pengirim">
                                Telepon Pengirim <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="telepon_pengirim"
                                name="telepon_pengirim"
                                value="{{ old('telepon_pengirim') }}"
                                placeholder="Masukkan nomor telepon"
                                class="@error('telepon_pengirim') is-invalid @enderror"
                                required
                            >

                            @error('telepon_pengirim')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="alamat_pengirim">
                                Alamat Pengirim <span class="required">*</span>
                            </label>

                            <textarea
                                id="alamat_pengirim"
                                name="alamat_pengirim"
                                placeholder="Masukkan alamat lengkap pengirim"
                                class="@error('alamat_pengirim') is-invalid @enderror"
                                required
                            >{{ old('alamat_pengirim') }}</textarea>

                            @error('alamat_pengirim')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kota_asal">
                                Kota Asal <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="kota_asal"
                                name="kota_asal"
                                value="{{ old('kota_asal') }}"
                                placeholder="Masukkan kota asal"
                                class="@error('kota_asal') is-invalid @enderror"
                                required
                            >

                            @error('kota_asal')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="negara_asal">
                                Negara Asal <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="negara_asal"
                                name="negara_asal"
                                value="{{ old('negara_asal', 'Indonesia') }}"
                                placeholder="Masukkan negara asal"
                                class="@error('negara_asal') is-invalid @enderror"
                                required
                            >

                            @error('negara_asal')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <!-- DATA PENERIMA -->

                    <h2 class="section-title">
                        <span class="section-icon">♧</span>
                        Data Penerima
                    </h2>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nama_penerima">
                                Nama Penerima <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_penerima"
                                name="nama_penerima"
                                value="{{ old('nama_penerima') }}"
                                placeholder="Masukkan nama penerima"
                                class="@error('nama_penerima') is-invalid @enderror"
                                required
                            >

                            @error('nama_penerima')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="telepon_penerima">
                                Telepon Penerima <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="telepon_penerima"
                                name="telepon_penerima"
                                value="{{ old('telepon_penerima') }}"
                                placeholder="Masukkan nomor telepon"
                                class="@error('telepon_penerima') is-invalid @enderror"
                                required
                            >

                            @error('telepon_penerima')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="alamat_penerima">
                                Alamat Penerima <span class="required">*</span>
                            </label>

                            <textarea
                                id="alamat_penerima"
                                name="alamat_penerima"
                                placeholder="Masukkan alamat lengkap penerima"
                                class="@error('alamat_penerima') is-invalid @enderror"
                                required
                            >{{ old('alamat_penerima') }}</textarea>

                            @error('alamat_penerima')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kota_tujuan">
                                Kota Tujuan <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="kota_tujuan"
                                name="kota_tujuan"
                                value="{{ old('kota_tujuan') }}"
                                placeholder="Masukkan kota tujuan"
                                class="@error('kota_tujuan') is-invalid @enderror"
                                autocomplete="off"
                                required
                            >

                            <!-- Daftar pilihan hasil pencarian Geoapify -->
                            <div id="geo-tujuan-results" class="geo-tujuan-results"></div>

                            <p id="geo-tujuan-status" class="field-help">
                                Ketik minimal 3 huruf, lalu pilih lokasi dari hasil pencarian.
                            </p>

                            <!-- Koordinat dan detail lokasi yang dipilih -->
                            <input type="hidden" name="geo_tujuan_latitude" id="geo_tujuan_latitude">
                            <input type="hidden" name="geo_tujuan_longitude" id="geo_tujuan_longitude">
                            <input type="hidden" name="geo_tujuan_nama" id="geo_tujuan_nama">
                            <input type="hidden" name="geo_tujuan_alamat" id="geo_tujuan_alamat">

                            @error('kota_tujuan')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="negara_tujuan">
                                Negara Tujuan <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="negara_tujuan"
                                name="negara_tujuan"
                                value="{{ old('negara_tujuan', 'Indonesia') }}"
                                placeholder="Masukkan negara tujuan"
                                class="@error('negara_tujuan') is-invalid @enderror"
                                required
                            >

                            @error('negara_tujuan')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <!-- INFORMASI PAKET -->

                    <h2 class="section-title">
                        <span class="section-icon">▣</span>
                        Informasi Paket
                    </h2>

                    <div class="form-grid">

                        <div class="form-group full">
                            <label for="deskripsi_paket">
                                Deskripsi Paket <span class="required">*</span>
                            </label>

                            <textarea
                                id="deskripsi_paket"
                                name="deskripsi_paket"
                                placeholder="Jelaskan isi paket yang dikirim"
                                class="@error('deskripsi_paket') is-invalid @enderror"
                                required
                            >{{ old('deskripsi_paket') }}</textarea>

                            @error('deskripsi_paket')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="berat">
                                Berat Paket (kg) <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                id="berat"
                                name="berat"
                                step="0.01"
                                min="0.01"
                                value="{{ old('berat') }}"
                                placeholder="Contoh: 2.50"
                                class="@error('berat') is-invalid @enderror"
                                required
                            >

                            <span class="field-help">
                                Masukkan berat paket dalam kilogram.
                            </span>

                            @error('berat')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="biaya_pengiriman">
                                Biaya Pengiriman (Rp) <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                id="biaya_pengiriman"
                                name="biaya_pengiriman"
                                min="0"
                                step="0.01"
                                value="{{ old('biaya_pengiriman') }}"
                                placeholder="Contoh: 25000"
                                class="@error('biaya_pengiriman') is-invalid @enderror"
                                required
                            >

                            <span class="field-help">
                                Masukkan biaya pengiriman dalam rupiah.
                            </span>

                            @error('biaya_pengiriman')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <!-- FORM FOOTER -->

                    <div class="form-footer">

                        <div class="form-note">
                            <span class="required">*</span>
                            Wajib diisi sebelum menyimpan pengiriman.
                        </div>

                        <div class="buttons">
                            <a href="{{ route('pengiriman.index') }}" class="btn-secondary">
                                ← Kembali
                            </a>

                            <button type="submit" class="btn-primary">
                                <span>✓</span>
                                Simpan Pengiriman
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </section>

    </main>

</div>

<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display: none;">
    @csrf
</form>

@include('partials.global-language')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kotaInput = document.getElementById('kota_tujuan');
    const negaraInput = document.getElementById('negara_tujuan');
    const resultsBox = document.getElementById('geo-tujuan-results');
    const statusText = document.getElementById('geo-tujuan-status');

    const latitudeInput = document.getElementById('geo_tujuan_latitude');
    const longitudeInput = document.getElementById('geo_tujuan_longitude');
    const namaInput = document.getElementById('geo_tujuan_nama');
    const alamatInput = document.getElementById('geo_tujuan_alamat');

    const searchUrl = @json(route('geocoding.search'));

    let timer = null;
    let requestNumber = 0;

    function clearSelectedLocation() {
        latitudeInput.value = '';
        longitudeInput.value = '';
        namaInput.value = '';
        alamatInput.value = '';
    }

    function hideResults() {
        resultsBox.innerHTML = '';
        resultsBox.classList.remove('show');
    }

    function showStatus(message) {
        statusText.textContent = message;
    }

    function getCity(properties) {
        return properties.city
            || properties.town
            || properties.village
            || properties.municipality
            || properties.county
            || properties.name
            || '';
    }

    function displayResults(features) {
        hideResults();

        if (!features.length) {
            showStatus('Lokasi tidak ditemukan. Coba nama kota atau negara lain.');
            return;
        }

        features.forEach(function (feature) {
            const properties = feature.properties || {};
            const coordinates = feature.geometry?.coordinates;

            if (!coordinates || coordinates.length < 2) {
                return;
            }

            const longitude = coordinates[0];
            const latitude = coordinates[1];

            const city = getCity(properties);
            const country = properties.country || '';
            const placeName = properties.name || city || properties.formatted || 'Lokasi';
            const formatted = properties.formatted || [city, country].filter(Boolean).join(', ');

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'geo-tujuan-item';

            const title = document.createElement('strong');
            title.textContent = placeName;

            const description = document.createElement('small');
            description.textContent = formatted;

            button.appendChild(title);
            button.appendChild(description);

            button.addEventListener('click', function () {
                kotaInput.value = city;
                negaraInput.value = country;

                latitudeInput.value = latitude;
                longitudeInput.value = longitude;
                namaInput.value = placeName;
                alamatInput.value = formatted;

                hideResults();
                showStatus('Lokasi tujuan berhasil dipilih. Koordinat sudah tercatat.');
            });

            resultsBox.appendChild(button);
        });

        if (resultsBox.children.length) {
            resultsBox.classList.add('show');
            showStatus('Pilih salah satu lokasi yang sesuai.');
        } else {
            showStatus('Lokasi tidak ditemukan. Coba kata kunci lain.');
        }
    }

    async function searchLocation(query, currentRequest) {
        try {
            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('q', query);

            const response = await fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Pencarian lokasi gagal.');
            }

            const data = await response.json();

            if (currentRequest !== requestNumber) {
                return;
            }

            displayResults(data.features || []);

        } catch (error) {
            if (currentRequest !== requestNumber) {
                return;
            }

            hideResults();
            showStatus('Tidak dapat mencari lokasi. Periksa koneksi lalu coba lagi.');
            console.error(error);
        }
    }

    kotaInput.addEventListener('input', function () {
        clearSelectedLocation();
        hideResults();

        const query = kotaInput.value.trim();

        requestNumber++;
        const currentRequest = requestNumber;

        clearTimeout(timer);

        if (query.length < 3) {
            showStatus('Ketik minimal 3 huruf untuk mencari lokasi.');
            return;
        }

        showStatus('Sedang mencari lokasi...');

        timer = setTimeout(function () {
            searchLocation(query, currentRequest);
        }, 500);
    });

    document.addEventListener('click', function (event) {
        if (
            !resultsBox.contains(event.target)
            && event.target !== kotaInput
        ) {
            hideResults();
        }
    });
});
</script>

</body>
</html>
