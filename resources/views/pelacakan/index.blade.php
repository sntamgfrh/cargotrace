<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelacakan Pengiriman | CargoTrace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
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
            flex-shrink: 0;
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
            white-space: nowrap;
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
            padding-top: 25px;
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

        /* MAIN CONTENT */
        .main {
            margin-left: 245px;
            padding: 25px 30px;
            min-height: 100vh;
            max-width: 1800px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: #8494aa;
            font-size: 12px;
        }

        .breadcrumb span {
            color: #60a5fa;
            font-weight: 600;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg,#78b8ff,#3166d8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: white;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
            color: #f3f6fc;
        }

        .user-role {
            font-size: 10px;
            color: #8293aa;
            margin-top: 3px;
        }

        /* PAGE HEADING */
        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 25px;
            font-weight: 800;
            color: #f3f6fc;
            margin-bottom: 9px;
            letter-spacing: -.7px;
        }

        .heading p {
            color: #8494aa;
            line-height: 1.7;
            font-size: 12px;
        }

        /* CARDS */
        .search-card,
        .result-card,
        .empty-state {
            background: #111d30;
            border: 1px solid #24334b;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(0,0,0,.12);
            margin-bottom: 22px;
        }

        .search-card h2 {
            font-size: 16px;
            font-weight: 700;
            color: #f3f6fc;
            margin-bottom: 9px;
        }

        .search-card p {
            color: #8494aa;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        /* SEARCH FORM */
        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 13px 15px;
            background: #0b1729;
            border: 1px solid #2a3c55;
            border-radius: 8px;
            outline: none;
            color: #fff;
            font-size: 12px;
        }

        .search-form input::placeholder {
            color: #71839d;
        }

        .search-form input:focus {
            border-color: #3478df;
        }

        .search-form button {
            background: linear-gradient(100deg,#1554bd,#2378f4);
            border: none;
            color: white;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .search-form button:hover {
            filter: brightness(1.12);
        }

        /* TRACKING RESULT */
        .result-header {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding-bottom: 22px;
            border-bottom: 1px solid #26364d;
        }

        .resi-label {
            color: #8494aa;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .resi-number {
            font-size: 19px;
            font-weight: 800;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 30px;
            background: #193b67;
            color: #75b5ff;
            font-size: 11px;
            font-weight: 700;
        }

        .status.selesai {
            background: #123e34;
            color: #4ade80;
        }

        .status.menunggu {
            background: #493719;
            color: #fbbf24;
        }

        .information {
            display: grid;
            grid-template-columns: repeat(2,1fr);
            gap: 24px;
            padding: 23px 0;
            border-bottom: 1px solid #26364d;
        }

        .info-label {
            color: #8494aa;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .info-value {
            font-weight: 600;
            font-size: 12px;
            color: #f3f6fc;
            overflow-wrap: anywhere;
        }

        /* TIMELINE */
        .timeline-title {
            margin: 27px 0;
            font-size: 16px;
            font-weight: 700;
            color: #f3f6fc;
        }

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: #2a3c55;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 28px;
        }

        .timeline-dot {
            position: absolute;
            left: -31px;
            top: 4px;
            width: 14px;
            height: 14px;
            background: #3478df;
            border: 3px solid #193b67;
            border-radius: 50%;
        }

        .timeline-item h3 {
            font-size: 12px;
            font-weight: 700;
            color: #f3f6fc;
            margin-bottom: 7px;
        }

        .timeline-item p {
            color: #8494aa;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 3px;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state h2 {
            font-size: 16px;
            color: #f3f6fc;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #8494aa;
            line-height: 1.7;
            font-size: 12px;
        }

        /* ALERT */
        .alert {
            background: #451f2a;
            color: #fda4af;
            padding: 15px;
            border: 1px solid #713044;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        /* TABLET */
        @media (max-width: 1250px) and (min-width: 761px) {
            .sidebar {
                width: 215px;
                min-width: 215px;
                max-width: 215px;
            }

            .main {
                margin-left: 215px;
            }
        }

        /* MOBILE */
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
                width: 24px;
            }

            .main {
                margin-left: 68px;
                width: calc(100% - 68px);
                padding: 17px 12px;
            }

            .user-profile > div:last-child {
                display: none;
            }

            .information {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
            }

            .search-form button {
                width: 100%;
            }

            .heading h1 {
                font-size: 21px;
            }

            .search-card,
            .result-card,
            .empty-state {
                padding: 18px;
            }
        }
    </style>
    @include('partials.sidebar-style')
</head>

<body>

    <!-- SIDEBAR -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div class="breadcrumb">
                Ruang Kerja / <span>Pelacakan Pengiriman</span>
            </div>

            <div class="user-profile">
                <div class="user-avatar">A</div>
                <div>
                    <div class="user-name">Admin</div>
                    <div class="user-role">Manajer Operasional</div>
                </div>
            </div>
        </div>

        <section class="heading">
            <h1>Pelacakan Pengiriman</h1>
            <p>
                Lacak perjalanan paket Anda dengan memasukkan nomor resi
                pengiriman CargoTrace.
            </p>
        </section>

        <section class="search-card">
            <h2>Temukan Pengiriman</h2>
            <p>
                Masukkan nomor resi untuk melihat status dan informasi
                perjalanan pengiriman.
            </p>

            <form action="{{ route('pelacakan.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="resi"
                    placeholder="Contoh: CT-2026-001"
                    value="{{ request('resi') }}"
                    required
                >

                <button type="submit">Lacak Pengiriman</button>
            </form>
        </section>

        @if(request()->filled('resi'))

            @if($shipment)

                @php
                    $status = strtolower($shipment->status ?? 'menunggu');

                    $statusLabel = match($status) {
                        'menunggu' => 'Menunggu',
                        'dalam_perjalanan' => 'Dalam Perjalanan',
                        'selesai' => 'Selesai',
                        default => \App\Support\Label::status($status),
                    };
                @endphp

                <section class="result-card">

                    <div class="result-header">
                        <div>
                            <div class="resi-label">NOMOR RESI</div>
                            <div class="resi-number">
                                {{ $shipment->tracking_number }}
                            </div>
                        </div>

                        <div>
                            <span class="status {{ $status }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                    <div class="information">

                        <div>
                            <div class="info-label">Pengirim</div>
                            <div class="info-value">
                                {{ $shipment->sender_name ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="info-label">Penerima</div>
                            <div class="info-value">
                                {{ $shipment->receiver_name ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="info-label">Alamat Tujuan</div>
                            <div class="info-value">
                                {{ $shipment->destination ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="info-label">Dibuat Pada</div>
                            <div class="info-value">
                                {{ $shipment->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>

                    </div>

                    <h2 class="timeline-title">Riwayat Pengiriman</h2>

                    <div class="timeline">

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <h3>Pengiriman Dibuat</h3>
                            <p>
                                Paket telah terdaftar dalam sistem CargoTrace.
                            </p>
                            <p>
                                {{ $shipment->created_at?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>

                        @if(in_array($status, ['dalam_perjalanan', 'selesai']))
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>
                                <h3>Dalam Perjalanan</h3>
                                <p>
                                    Paket sedang dalam proses pengiriman
                                    menuju alamat penerima.
                                </p>
                                <p>Status saat ini: {{ $statusLabel }}</p>
                            </div>
                        @endif

                        @if($status === 'selesai')
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>
                                <h3>Pengiriman Selesai</h3>
                                <p>
                                    Paket telah menyelesaikan proses pengiriman.
                                </p>
                                <p>
                                    {{ $shipment->updated_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>
                        @endif

                    </div>
                </section>

            @else

                <div class="alert">
                    Nomor resi
                    <strong>{{ request('resi') }}</strong>
                    tidak ditemukan. Periksa kembali nomor resi Anda.
                </div>

            @endif

        @else

            <section class="empty-state">
                <h2>Mulai Pelacakan</h2>
                <p>
                    Masukkan nomor resi pada kolom di atas untuk melihat
                    informasi dan status perjalanan paket Anda.
                </p>
            </section>

        @endif

    </main>

    <!-- FORM LOG OUT -->
    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          style="display:none;">
        @csrf
    </form>

@include('partials.global-language')
</body>
</html>
