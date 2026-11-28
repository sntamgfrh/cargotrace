<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Edit Gudang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

    <style>
        :root {
            --bg:#080f1d; --panel:#111d30; --border:#24334b;
            --text:#f3f6fc; --muted:#8b9bb2; --blue:#4388ff;
        }
        * {margin:0;padding:0;box-sizing:border-box}
        body {background:var(--bg);color:var(--text);font-family:Inter,sans-serif;font-size:13px}
        a {text-decoration:none;color:inherit}
        button,input,textarea {font-family:inherit}
        .sidebar {
            position:fixed;top:0;left:0;bottom:0;width:245px;
            background:linear-gradient(180deg,#0c1729,#091322);
            border-right:1px solid #1c2b40;padding:25px 15px;
            display:flex;flex-direction:column;overflow-y:auto;z-index:10
        }
        .brand {display:flex;align-items:center;gap:12px;padding:0 12px;margin-bottom:35px}
        .brand-logo {width:39px;height:39px;border-radius:12px;background:linear-gradient(135deg,#78b8ff,#3166d8);display:flex;align-items:center;justify-content:center;font-size:21px;font-weight:800}
        .brand-name {font-size:18px;font-weight:800}
        .brand-name span {color:#76aaff}
        .brand-caption {color:#778aa4;font-size:9px;margin-top:4px}
        .nav-label {font-size:9px;color:#70839d;font-weight:700;letter-spacing:1.5px;padding:0 13px;margin:15px 0 11px}
        .nav-menu {display:flex;flex-direction:column;gap:5px}
        .nav-menu a {display:flex;align-items:center;gap:12px;color:#91a2ba;padding:12px 13px;border-radius:9px;font-size:11px}
        .nav-menu a:hover {background:#17263b;color:white}
        .nav-menu a.active {background:linear-gradient(90deg,#2859a5,#3477d9);color:white}
        .nav-icon {width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #527ca8;border-radius:7px;color:#9ed8ff}
        .sidebar-bottom {margin-top:auto}
        .support-card {padding:15px;background:linear-gradient(145deg,#172a43,#111d30);border:1px solid #2a3e59;border-radius:12px;margin:25px 0 20px}
        .support-card h4 {font-size:11px;margin-bottom:8px}
        .support-card p {color:#8fa2bb;font-size:10px;line-height:1.7;margin-bottom:12px}
        .support-card a {display:block;text-align:center;background:#253d5b;padding:9px;border-radius:7px;font-size:10px}
        .profile {display:flex;align-items:center;gap:10px;border-top:1px solid #243249;padding:18px 7px 0}
        .avatar {width:35px;height:35px;border-radius:50%;background:linear-gradient(135deg,#d8e9ff,#6e96c5);display:flex;align-items:center;justify-content:center;color:#10223a;font-weight:800}
        .profile-name {font-size:10px;font-weight:700}
        .profile-role {color:#8092aa;font-size:9px;margin-top:4px}
        .main {margin-left:245px;padding:25px 30px}
        .breadcrumb {display:flex;gap:8px;color:#71839d;font-size:10px;margin-bottom:25px}
        .breadcrumb strong {color:#a9bad0;font-weight:500}
        .page-header {margin-bottom:25px}
        .page-header h1 {font-size:22px;font-weight:800}
        .page-header p {color:var(--muted);font-size:11px;margin-top:8px;line-height:1.6}
        .panel {background:linear-gradient(145deg,#121f33,#101a2b);border:1px solid #24354c;border-radius:14px;overflow:hidden}
        .panel-header {padding:19px 20px;border-bottom:1px solid #243249}
        .panel-header h2 {font-size:13px}
        .panel-header p {color:#8192aa;font-size:10px;margin-top:6px}
        .form-body {padding:25px 20px}
        .form-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
        .form-group {display:flex;flex-direction:column;gap:9px}
        .form-group.full {grid-column:1/-1}
        .form-group label {color:#b9c9dc;font-size:10px;font-weight:700}
        .required {color:#f15b69}
        .form-control {width:100%;background:#0c1729;border:1px solid #2a3d58;border-radius:8px;padding:12px 13px;color:#f3f6fc;font-size:11px;outline:none}
        .form-control:focus {border-color:#4388ff;box-shadow:0 0 0 3px #4388ff18}
        .form-control::placeholder {color:#62758f}
        textarea.form-control {min-height:100px;resize:vertical;line-height:1.6}
        .error-message {color:#ff8994;font-size:10px}
        .form-actions {display:flex;justify-content:flex-end;gap:10px;padding:18px 20px;border-top:1px solid #243249}
        .btn {display:inline-flex;align-items:center;justify-content:center;padding:11px 17px;border-radius:8px;font-size:10px;font-weight:700;border:none;cursor:pointer}
        .btn-primary {background:linear-gradient(135deg,#397ce7,#2860c5);color:white}
        .btn-secondary {background:#1b2e48;border:1px solid #2a4262;color:#a6b8d0}
        @media(max-width:900px) {
            .sidebar {width:215px}
            .main {margin-left:215px;padding:20px}
        }
        @media(max-width:760px) {
            .sidebar {width:68px;padding:20px 8px}
            .brand {justify-content:center;padding:0}
            .brand-text,.nav-label,.nav-text,.support-card,.profile-info {display:none}
            .nav-menu a {justify-content:center;padding:13px 5px}
            .main {margin-left:68px;padding:20px 15px}
            .form-grid {grid-template-columns:1fr}
            .form-group.full {grid-column:auto}
        }

        /* LOCATION SEARCH + LEAFLET MAP */
        .geo-form-group { min-width: 0; }
        .geo-card { width:100%; padding:16px; border:1px solid #2a3d58; border-radius:12px; background:#0b1728; }
        .geo-search-row { display:flex; gap:10px; align-items:flex-start; }
        .geo-search-control { flex:1; min-width:0; position:relative; }
        .geo-search-control .form-control { min-height:42px; }
        .geo-search-button { min-height:42px; padding:0 16px; border:0; border-radius:8px; color:#fff; font-size:11px; font-weight:700; cursor:pointer; background:linear-gradient(135deg,#397ce7,#2860c5); white-space:nowrap; }
        .geo-search-button:disabled { opacity:.6; cursor:wait; }
        .geo-help { margin-top:10px; color:#91a4bd; font-size:10px; line-height:1.7; }
        .geo-status { margin:10px 0 12px; padding:9px 11px; border-radius:7px; color:#a9caff; background:#142641; font-size:10px; line-height:1.6; }
        .geo-status[data-state="success"] { color:#8ce2bf; background:#12332d; }
        .geo-status[data-state="error"] { color:#ffabb2; background:#3a202d; }
        .geo-status[data-state="loading"] { color:#ffd58a; background:#332b1c; }
        .geo-results { position:absolute; z-index:1000; top:calc(100% + 5px); left:0; right:0; max-height:260px; overflow-y:auto; background:#122139; border:1px solid #3a5273; border-radius:9px; box-shadow:0 12px 30px #0008; }
        .geo-results[hidden] { display:none; }
        .geo-result { display:block; width:100%; padding:11px 13px; border:0; border-bottom:1px solid #263b58; text-align:left; color:#edf4ff; background:transparent; cursor:pointer; }
        .geo-result:last-child { border-bottom:0; }
        .geo-result:hover, .geo-result:focus { outline:none; background:#1c3557; }
        .geo-result strong, .geo-result span { display:block; }
        .geo-result strong { font-size:11px; }
        .geo-result span { margin-top:4px; color:#91a4bd; font-size:9px; line-height:1.5; }
        .geo-result-empty { padding:13px; color:#aab9cc; font-size:10px; }
        .geo-map { z-index:1; width:100%; height:330px; border:1px solid #30445f; border-radius:9px; overflow:hidden; background:#14243a; }
        .geo-coordinate-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin-top:15px; }
        .geo-attribution { margin-top:9px; color:#7187a3; font-size:9px; line-height:1.6; }
        .geo-attribution a { color:#91bcff; text-decoration:underline; }
        @media(max-width:600px) { .geo-search-row { flex-direction:column; } .geo-search-control,.geo-search-button { width:100%; } .geo-coordinate-grid { grid-template-columns:1fr; } .geo-map { height:270px; } }
    </style>
    @include('partials.sidebar-style')
</head>
<body>

@include('partials.sidebar')

<main class="main">
    <div class="breadcrumb">
        Dashboard / <a href="{{ route('gudang.index') }}">Manajemen Gudang</a> / <strong>Edit Gudang</strong>
    </div>

    <header class="page-header">
        <h1>Edit Gudang</h1>
        <p>Perbarui informasi lokasi gudang CargoTrace.</p>
    </header>

    @if ($errors->any())
        <div style="background:#3a202d;border:1px solid #633344;color:#ff8994;padding:13px 16px;border-radius:9px;margin-bottom:20px;font-size:11px;">
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <section class="panel">
        <div class="panel-header">
            <h2>Formulir Edit Gudang</h2>
            <p>Perbarui informasi lokasi dan koordinat gudang.</p>
        </div>

        <form action="{{ route('gudang.update', $lokasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Gudang <span class="required">*</span></label>
                        <input id="nama_lokasi" class="form-control" name="nama_lokasi" value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}" required>
                        @error('nama_lokasi')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Gudang <span class="required">*</span></label>
                        <input class="form-control" name="jenis_lokasi" value="{{ old('jenis_lokasi', $lokasi->jenis_lokasi) }}" required>
                        @error('jenis_lokasi')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Kota <span class="required">*</span></label>
                        <input id="kota" class="form-control" name="kota" value="{{ old('kota', $lokasi->kota) }}" required>
                        @error('kota')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>Negara <span class="required">*</span></label>
                        <input id="negara" class="form-control" name="negara" value="{{ old('negara', $lokasi->negara) }}" required>
                        @error('negara')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group full">
                        <label>Alamat Lengkap</label>
                        <textarea id="alamat" class="form-control" name="alamat">{{ old('alamat', $lokasi->alamat) }}</textarea>
                        @error('alamat')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    @include('lokasi.partials.geocoder')

                    <div class="form-group full">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
                        @error('keterangan')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('gudang.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</main>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
    @csrf
</form>

@include('partials.global-language')
</body>
</html>
