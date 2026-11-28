@extends('layouts.admin')

@section('title', 'Tambah User | CargoTrace')

@section('content')
<header class="page-head"><div><h1>Tambah User</h1><p class="subtitle">Buat akun untuk Administrator, Operator Logistik, atau Customer.</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>Form Pengguna Baru</h2><p>Lengkapi data akun dan pilih role yang sesuai.</p></div></div><div class="panel-body">
<form method="POST" action="{{ route('users.store') }}">@csrf
<div class="form-grid">
<div class="field"><label>Nama Lengkap</label><input name="name" value="{{ old('name') }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label>Password</label><input type="password" name="password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required></div>
<div class="field"><label>Role</label><select name="peran" required><option value="">Pilih Role</option><option value="administrator" @selected(old('peran')==='administrator')>Administrator</option><option value="operator_logistik" @selected(old('peran')==='operator_logistik')>Operator Logistik</option><option value="pelanggan" @selected(old('peran')==='pelanggan')>Customer</option></select></div>
<div class="field"><label>Telepon</label><input name="telepon" value="{{ old('telepon') }}"></div>
<div class="field full"><label>Alamat</label><textarea name="alamat">{{ old('alamat') }}</textarea></div>
</div>
<div class="actions"><button class="btn" type="submit">Simpan User</button><a class="btn secondary" href="{{ route('users.index') }}">Batal</a></div>
</form></div></section>
@endsection
