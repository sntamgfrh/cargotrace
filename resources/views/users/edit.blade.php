@extends('layouts.admin')

@section('title', 'Edit User | CargoTrace')

@section('content')
<header class="page-head"><div><h1>Edit User</h1><p class="subtitle">Perbarui informasi akun dan hak akses pengguna.</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p></div></div><div class="panel-body">
<form method="POST" action="{{ route('users.update',$user) }}">@csrf @method('PUT')
<div class="form-grid">
<div class="field"><label>Nama Lengkap</label><input name="name" value="{{ old('name',$user->name) }}" required></div>
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required></div>
<div class="field"><label>Password Baru (opsional)</label><input type="password" name="password" placeholder="Kosongkan jika tidak diubah"></div>
<div class="field"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation"></div>
<div class="field"><label>Role</label><select name="peran" required><option value="administrator" @selected(old('peran',$user->peran)==='administrator')>Administrator</option><option value="operator_logistik" @selected(old('peran',$user->peran)==='operator_logistik')>Operator Logistik</option><option value="pelanggan" @selected(old('peran',$user->peran)==='pelanggan')>Customer</option></select></div>
<div class="field"><label>Telepon</label><input name="telepon" value="{{ old('telepon',$user->telepon) }}"></div>
<div class="field full"><label>Alamat</label><textarea name="alamat">{{ old('alamat',$user->alamat) }}</textarea></div>
</div>
<div class="actions"><button class="btn" type="submit">Simpan Perubahan</button><a class="btn secondary" href="{{ route('users.index') }}">Batal</a></div>
</form></div></section>
@endsection
