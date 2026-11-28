<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Armada - CargoTrace</title>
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
            --red:#f15b69;
        }

        * { box-sizing:border-box; margin:0; padding:0; }

        body {
            font-family:'Inter',sans-serif;
            background:var(--bg);
            color:var(--text);
            min-height:100vh;
        }

        .sidebar {
            width:245px;
            height:100vh;
            position:fixed;
            top:0;
            left:0;
            background:var(--sidebar);
            border-right:1px solid var(--border);
            padding:25px 17px;
            display:flex;
            flex-direction:column;
            overflow-y:auto;
        }

        .brand {
            font-size:23px;
            font-weight:800;
            margin:0 0 5px 8px;
        }

        .brand span { color:var(--blue); }

        .brand-sub {
            color:var(--muted);
            font-size:11px;
            margin:0 0 35px 8px;
        }

        .menu-label {
            color:#667991;
            font-size:10px;
            font-weight:700;
            letter-spacing:1.3px;
            margin:15px 8px 10px;
        }

        .nav-link {
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 13px;
            margin-bottom:5px;
            border-radius:9px;
            text-decoration:none;
            color:var(--muted);
            font-size:13px;
            font-weight:500;
            transition:.2s;
        }

        .nav-link:hover,.nav-link.active {
            background:var(--panel-light);
            color:var(--text);
        }

        .nav-link.active { border-left:3px solid var(--blue); }

        .sidebar-bottom {
            margin-top:auto;
            padding-top:20px;
        }

        .profile {
            border-top:1px solid var(--border);
            padding-top:17px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .avatar {
            width:36px;
            height:36px;
            border-radius:50%;
            background:var(--blue);
            display:grid;
            place-items:center;
            font-weight:700;
        }

        .profile-name { font-size:12px; font-weight:700; }
        .profile-role { font-size:10px; color:var(--muted); margin-top:4px; }

        .logout {
            margin-top:15px;
            width:100%;
            border:1px solid var(--border);
            color:var(--muted);
            background:transparent;
            padding:10px;
            border-radius:8px;
            cursor:pointer;
        }

        .main {
            margin-left:245px;
            padding:35px;
            max-width:1500px;
        }

        .topline {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .breadcrumb {
            color:var(--muted);
            font-size:12px;
            margin-bottom:10px;
        }

        h1 { font-size:25px; font-weight:800; }
        .subtitle { color:var(--muted); font-size:13px; margin-top:8px; }

        .back {
            color:var(--muted);
            text-decoration:none;
            font-size:13px;
            border:1px solid var(--border);
            padding:10px 15px;
            border-radius:8px;
        }

        .back:hover { color:var(--text); background:var(--panel-light); }

        .form-card {
            background:var(--panel);
            border:1px solid var(--border);
            border-radius:14px;
            padding:28px;
            max-width:850px;
        }

        .form-title { font-size:16px; font-weight:700; margin-bottom:7px; }
        .form-desc { font-size:12px; color:var(--muted); margin-bottom:25px; }

        .form-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .field { margin-bottom:3px; }

        label {
            display:block;
            font-size:12px;
            font-weight:600;
            margin-bottom:9px;
        }

        label span { color:var(--red); }

        input,select {
            width:100%;
            padding:12px 13px;
            background:#0b1628;
            border:1px solid var(--border);
            border-radius:8px;
            color:var(--text);
            font-family:inherit;
            font-size:12px;
            outline:none;
        }

        input:focus,select:focus { border-color:var(--blue); }
        input::placeholder { color:#667991; }
        select option { background:var(--panel); }

        .error {
            color:var(--red);
            font-size:11px;
            margin-top:7px;
        }

        .form-actions {
            display:flex;
            justify-content:flex-end;
            gap:10px;
            border-top:1px solid var(--border);
            margin-top:27px;
            padding-top:22px;
        }

        .btn {
            padding:11px 18px;
            border-radius:8px;
            font-family:inherit;
            font-size:12px;
            font-weight:600;
            text-decoration:none;
            cursor:pointer;
        }

        .btn-cancel {
            color:var(--muted);
            background:transparent;
            border:1px solid var(--border);
        }

        .btn-save {
            color:white;
            background:var(--blue);
            border:1px solid var(--blue);
        }

        .btn-save:hover { opacity:.9; }

        @media(max-width:1250px) {
            .sidebar { width:215px; }
            .main { margin-left:215px; }
        }

        @media(max-width:760px) {
            .sidebar { width:68px; padding:20px 8px; }
            .brand { font-size:0; margin-left:8px; }
            .brand span { font-size:19px; }
            .brand-sub,.menu-label,.nav-link span,.profile-name,
            .profile-role,.logout { display:none; }
            .nav-link { justify-content:center; padding:13px 5px; }
            .profile { justify-content:center; }
            .main { margin-left:68px; padding:22px 15px; }
            .form-grid { grid-template-columns:1fr; }
            .form-card { padding:20px; }
            .topline { align-items:flex-start; gap:15px; }
            h1 { font-size:21px; }
        }
    </style>
    @include('partials.sidebar-style')
</head>
<body>

@include('partials.sidebar')

<main class="main">
    <div class="topline">
        <div>
            <div class="breadcrumb">Manajemen Armada / Edit Armada</div>
            <h1>Edit Armada</h1>
            <p class="subtitle">Perbarui informasi armada yang sudah terdaftar.</p>
        </div>

        <a href="{{ route('armada.index') }}" class="back">Kembali</a>
    </div>

    <section class="form-card">
        <div class="form-title">Informasi Armada</div>
        <p class="form-desc">Ubah data armada sesuai informasi terbaru.</p>

        <form action="{{ route('armada.update', $armada) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label>Perusahaan Pengiriman</label>
                    <select name="perusahaan_pengiriman_id">
                        <option value="">Pilih perusahaan (opsional)</option>
                        @foreach($perusahaan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('perusahaan_pengiriman_id', $armada->perusahaan_pengiriman_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_perusahaan }}
                            </option>
                        @endforeach
                    </select>
                    @error('perusahaan_pengiriman_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Kode Armada <span>*</span></label>
                    <input type="text" name="kode_armada" value="{{ old('kode_armada', $armada->kode_armada) }}" required>
                    @error('kode_armada')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Nama Armada <span>*</span></label>
                    <input type="text" name="nama_armada" value="{{ old('nama_armada', $armada->nama_armada) }}" required>
                    @error('nama_armada')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Jenis Transportasi <span>*</span></label>
                    <select name="jenis_transportasi" required>
                        <option value="">Pilih jenis transportasi</option>
                        <option value="truk" {{ old('jenis_transportasi', $armada->jenis_transportasi) == 'truk' ? 'selected' : '' }}>Truk (Darat)</option>
                        <option value="kapal_laut" {{ old('jenis_transportasi', $armada->jenis_transportasi) == 'kapal_laut' ? 'selected' : '' }}>Kapal Laut</option>
                        <option value="pesawat" {{ old('jenis_transportasi', $armada->jenis_transportasi) == 'pesawat' ? 'selected' : '' }}>Pesawat (Udara)</option>
                    </select>
                    @error('jenis_transportasi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Nomor Identitas</label>
                    <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas', $armada->nomor_identitas) }}" placeholder="Nomor polisi / registrasi">
                    @error('nomor_identitas')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" min="0" step="0.01" value="{{ old('kapasitas', $armada->kapasitas) }}">
                    @error('kapasitas')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Satuan Kapasitas</label>
                    <input type="text" name="satuan_kapasitas" value="{{ old('satuan_kapasitas', $armada->satuan_kapasitas) }}" placeholder="Contoh: ton, kg, TEU, penumpang">
                    @error('satuan_kapasitas')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Status <span>*</span></label>
                    <select name="status" required>
                        <option value="aktif" {{ old('status', $armada->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $armada->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('armada.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</main>

@include('partials.global-language')
</body>
</html>
