<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Tambah Armada</title>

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

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            background:var(--bg);
            color:var(--text);
            font-family:Inter,sans-serif;
            font-size:13px;
        }

        a { text-decoration:none; color:inherit; }
        button,input,select { font-family:inherit; }
        button { cursor:pointer; }

        /* SIDEBAR */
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

        .sidebar::-webkit-scrollbar { width:5px; }
        .sidebar::-webkit-scrollbar-track { background:transparent; }
        .sidebar::-webkit-scrollbar-thumb { background:#344967; border-radius:10px; }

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

        .brand-name span { color:#76aaff; }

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
            background:linear-gradient(135deg,rgba(95,165,255,.24),rgba(30,105,220,.10),rgba(80,210,255,.16));
            box-shadow:0 2px 7px rgba(0,100,255,.12);
            backdrop-filter:blur(8px);
            transition:all .25s ease;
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

        .nav-menu a.active .nav-icon svg { stroke:#fff; }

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

        .support-card h4 { font-size:11px; margin-bottom:8px; }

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

        .profile-name { font-size:10px; font-weight:700; }
        .profile-role { color:#8092aa; font-size:9px; margin-top:4px; }

        /* MAIN */
        .main {
            margin-left:245px;
            padding:25px 30px;
        }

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
            margin-bottom:10px;
        }

        .breadcrumb span { color:#52647d; }
        .breadcrumb strong { color:#a9bad0; font-weight:500; }

        .topbar-right {
            display:flex;
            align-items:center;
            gap:12px;
        }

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
            margin-bottom:25px;
        }

        .page-header h1 {
            font-size:22px;
            font-weight:800;
            letter-spacing:-.6px;
        }

        .page-header p {
            color:#8b9bb2;
            font-size:11px;
            margin-top:8px;
            line-height:1.6;
        }

        .btn-back {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            background:#17263b;
            color:#c8d8ed;
            border:1px solid #2b405d;
            padding:11px 16px;
            border-radius:9px;
            font-size:10px;
            font-weight:700;
            white-space:nowrap;
        }

        .btn-back:hover { background:#253d5b; }

        /* FORM PANEL */
        .panel {
            background:linear-gradient(145deg,#121f33,#101a2b);
            border:1px solid #24354c;
            border-radius:14px;
            overflow:hidden;
            max-width:1000px;
        }

        .panel-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            padding:19px 20px;
            border-bottom:1px solid #243249;
        }

        .panel-title h2 {
            font-size:13px;
            font-weight:700;
        }

        .panel-title p {
            color:#8192aa;
            font-size:10px;
            margin-top:6px;
        }

        .form-body { padding:22px 20px; }

        .form-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
        }

        .form-group { min-width:0; }
        .form-group.full { grid-column:1/-1; }

        .form-group label {
            display:block;
            color:#c8d4e5;
            font-size:10px;
            font-weight:700;
            margin-bottom:9px;
        }

        .required { color:#f47783; }

        .form-control {
            width:100%;
            background:#17263b;
            border:1px solid #2b405d;
            color:#e0e9f5;
            padding:12px 13px;
            border-radius:8px;
            font-size:11px;
            outline:none;
            transition:.2s;
        }

        .form-control:focus {
            border-color:#4388ff;
            box-shadow:0 0 0 3px #4388ff18;
        }

        .form-control::placeholder { color:#71839d; }

        select.form-control option {
            background:#17263b;
            color:#e0e9f5;
        }

        .form-hint {
            color:#71839d;
            font-size:9px;
            margin-top:7px;
            line-height:1.6;
        }

        .error-message {
            color:#ff8994;
            font-size:10px;
            margin-top:7px;
        }

        .form-footer {
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:10px;
            padding:17px 20px;
            border-top:1px solid #243249;
        }

        .btn-cancel {
            background:#17263b;
            color:#a6b8d0;
            border:1px solid #2b405d;
            padding:11px 16px;
            border-radius:8px;
            font-size:10px;
            font-weight:700;
        }

        .btn-cancel:hover { background:#253d5b; }

        .btn-submit {
            background:linear-gradient(135deg,#397ce7,#2860c5);
            color:white;
            border:0;
            padding:11px 18px;
            border-radius:8px;
            font-size:10px;
            font-weight:700;
            box-shadow:0 5px 18px #3477d925;
        }

        .btn-submit:hover {
            transform:translateY(-2px);
            box-shadow:0 8px 22px #3477d940;
        }

        .alert-error {
            padding:13px 16px;
            border-radius:9px;
            margin-bottom:20px;
            font-size:11px;
            background:#3a202d;
            border:1px solid #633344;
            color:#ff8994;
        }

        /* RESPONSIVE */
        @media(max-width:1250px) {
            .sidebar {
                width:215px;
                min-width:215px;
                max-width:215px;
            }

            .main { margin-left:215px; padding:25px 20px; }
        }

        @media(max-width:900px) {
            .page-header { align-items:flex-start; }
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
                margin-bottom:30px;
            }

            .brand-text,
            .nav-label,
            .nav-menu a .nav-text,
            .support-card,
            .profile-info {
                display:none;
            }

            .nav-menu a { justify-content:center; padding:13px 5px; }
            .profile { justify-content:center; padding:15px 0 0; }

            .main { margin-left:68px; padding:20px 15px; }
            .topbar { flex-wrap:wrap; }
            .page-header { flex-direction:column; align-items:flex-start; }
            .form-grid { grid-template-columns:1fr; }
            .form-group.full { grid-column:auto; }
        }

        @media(max-width:480px) {
            .main { padding:18px 10px; }
            .page-header h1 { font-size:19px; }
            .panel-header { padding:15px; }
            .form-body { padding:17px 15px; }
            .form-footer { padding:15px; }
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

        <div class="topbar">
            <div class="breadcrumb">
                Dashboard
                <span>/</span>
                <a href="{{ route('armada.index') }}">Manajemen Armada</a>
                <span>/</span>
                <strong>Tambah Armada</strong>
            </div>

            <div class="topbar-right">
                <div class="notification">♧</div>
            </div>
        </div>

        <header class="page-header">
            <div>
                <h1>Tambah Armada</h1>
                <p>
                    Tambahkan kendaraan atau alat transportasi baru
                    untuk mendukung proses pengiriman CargoTrace.
                </p>
            </div>

            <a href="{{ route('armada.index') }}" class="btn-back">
                ← Kembali
            </a>
        </header>

        @if ($errors->any())
            <div class="alert-error">
                Terdapat data yang belum sesuai. Silakan periksa kembali formulir.
            </div>
        @endif

        <section class="panel">

            <div class="panel-header">
                <div class="panel-title">
                    <h2>Informasi Armada</h2>
                    <p>Lengkapi informasi armada yang akan didaftarkan.</p>
                </div>
            </div>

            <form action="{{ route('armada.store') }}" method="POST">
                @csrf

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label>Perusahaan Pengiriman</label>
                            <select name="perusahaan_pengiriman_id" class="form-control">
                                <option value="">Pilih perusahaan (opsional)</option>

                                @foreach($perusahaan as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('perusahaan_pengiriman_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_perusahaan }}
                                    </option>
                                @endforeach
                            </select>

                            @error('perusahaan_pengiriman_id')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kode Armada <span class="required">*</span></label>
                            <input
                                type="text"
                                name="kode_armada"
                                class="form-control"
                                value="{{ old('kode_armada') }}"
                                placeholder="Contoh: ARM-001"
                                required
                            >

                            @error('kode_armada')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Nama Armada <span class="required">*</span></label>
                            <input
                                type="text"
                                name="nama_armada"
                                class="form-control"
                                value="{{ old('nama_armada') }}"
                                placeholder="Contoh: Truk Kontainer A"
                                required
                            >

                            @error('nama_armada')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Jenis Transportasi <span class="required">*</span></label>
                            <select name="jenis_transportasi" class="form-control" required>
                                <option value="">Pilih jenis transportasi</option>
                                <option value="truk" {{ old('jenis_transportasi') == 'truk' ? 'selected' : '' }}>
                                    Truk (Darat)
                                </option>
                                <option value="kapal_laut" {{ old('jenis_transportasi') == 'kapal_laut' ? 'selected' : '' }}>
                                    Kapal Laut
                                </option>
                                <option value="pesawat" {{ old('jenis_transportasi') == 'pesawat' ? 'selected' : '' }}>
                                    Pesawat (Udara)
                                </option>
                            </select>

                            @error('jenis_transportasi')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Nomor Identitas</label>
                            <input
                                type="text"
                                name="nomor_identitas"
                                class="form-control"
                                value="{{ old('nomor_identitas') }}"
                                placeholder="Nomor polisi / registrasi"
                            >

                            @error('nomor_identitas')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kapasitas</label>
                            <input
                                type="number"
                                name="kapasitas"
                                class="form-control"
                                value="{{ old('kapasitas') }}"
                                min="0"
                                step="0.01"
                                placeholder="Contoh: 20"
                            >

                            @error('kapasitas')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Satuan Kapasitas</label>
                            <input
                                type="text"
                                name="satuan_kapasitas"
                                class="form-control"
                                value="{{ old('satuan_kapasitas') }}"
                                placeholder="Contoh: ton, kg, TEU, penumpang"
                            >

                            <div class="form-hint">
                                Sesuaikan satuan kapasitas dengan jenis armada.
                            </div>

                            @error('satuan_kapasitas')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>

                            @error('status')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="form-footer">
                    <a href="{{ route('armada.index') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-submit">
                        Simpan Armada
                    </button>
                </div>

            </form>
        </section>

    </main>
</div>

<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display:none;">
    @csrf
</form>

@include('partials.global-language')
</body>
</html>
