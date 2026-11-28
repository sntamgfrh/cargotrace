@extends('layouts.app')
@section('title', 'Profil Saya | CargoTrace')
@section('content')
<style>
.profile-hero{display:flex;align-items:center;gap:18px;padding:20px;border:1px solid var(--border);border-radius:16px;background:var(--panel);margin-bottom:18px}
.profile-avatar{width:112px;height:112px;flex:0 0 112px;border-radius:50%;object-fit:cover;border:3px solid var(--blue);background:var(--panel2)}
.profile-avatar-fallback{display:grid;place-items:center;font-size:38px;font-weight:800;color:var(--blue)}
.profile-photo-actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
@media(max-width:600px){.profile-hero{align-items:flex-start;flex-direction:column}}
</style>
<header class="page-head"><div><h1>Profil Customer</h1><p class="subtitle">Kelola informasi akun dan foto profil Anda.</p></div></header>
<section class="profile-hero">
    @if($user->avatar_path)
        <img id="profilePreview" class="profile-avatar" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path) }}" alt="Foto profil {{ $user->name }}">
    @else
        <div id="profileFallback" class="profile-avatar profile-avatar-fallback">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</div>
        <img id="profilePreview" class="profile-avatar" src="" alt="Pratinjau foto profil" hidden>
    @endif
    <div><h2>{{ $user->name }}</h2><p class="subtitle">{{ $user->email }} · Customer</p><p class="hint">Foto profil akan tampil pada dashboard Customer.</p></div>
</section>
<section class="panel"><div class="panel-head"><div><h2>Informasi Akun</h2><p>Perbarui data pribadi dan foto profil Anda.</p></div></div><div class="panel-body">
<form method="POST" enctype="multipart/form-data" action="{{ route('customer.profil.update') }}">@csrf @method('PUT')
<div class="form-grid">
    <div class="field full"><label for="foto">Foto Profil Customer</label><input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="hint">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</small>@error('foto')<small style="color:#dc2626">{{ $message }}</small>@enderror</div>
    <div class="field"><label>Nama Lengkap</label><input name="name" value="{{ old('name',$user->name) }}" required maxlength="255"></div>
    <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required></div>
    <div class="field"><label>Telepon</label><input name="telepon" value="{{ old('telepon',$user->telepon) }}"></div>
    <div class="field"><label>Password Baru (opsional)</label><input type="password" name="password" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password"></div>
    <div class="field full"><label>Alamat</label><textarea name="alamat">{{ old('alamat',$user->alamat) }}</textarea></div>
    <div class="field"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" autocomplete="new-password"></div>
</div><div class="actions"><button class="btn" type="submit">Simpan Profil</button></div></form></div></section>
<script>
document.getElementById('foto')?.addEventListener('change', function () {
    const file = this.files?.[0];
    if (!file) return;
    const preview = document.getElementById('profilePreview');
    const fallback = document.getElementById('profileFallback');
    preview.src = URL.createObjectURL(file);
    preview.hidden = false;
    if (fallback) fallback.hidden = true;
});
</script>
@endsection
