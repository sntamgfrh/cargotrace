@extends('layouts.admin')

@section('title', 'Manajemen Pengguna | CargoTrace')

@section('content')
<header class="page-head">
    <div><h1>Manajemen Pengguna</h1><p class="subtitle">Kelola akun Administrator, Operator Logistik, dan Customer.</p></div>
    <a class="btn" href="{{ route('users.create') }}">+ Tambah User</a>
</header>
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert" style="background:#3a202d;border-color:#633344;color:#ff8994">{{ session('error') }}</div>@endif
<section class="panel">
    <div class="panel-head"><div><h2>Daftar Pengguna</h2><p>{{ $users->total() }} akun terdaftar di CargoTrace</p></div>
        <form class="search" method="GET" action="{{ route('users.index') }}"><input name="search" value="{{ $search }}" placeholder="Cari nama, email, telepon, atau role"><button class="btn" type="submit">Cari</button></form>
    </div>
    <div class="table-wrap"><table><thead><tr><th>NAMA</th><th>EMAIL</th><th>ROLE</th><th>TELEPON</th><th>AKSI</th></tr></thead><tbody>
    @forelse($users as $user)
        <tr><td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td><td><span class="role">{{ strtoupper(str_replace('_',' ',$user->peran)) }}</span></td><td>{{ $user->telepon ?? '-' }}</td>
        <td style="display:flex;gap:7px;align-items:center"><a class="btn secondary" href="{{ route('users.edit',$user) }}">Edit</a>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('users.destroy',$user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
            @endif
        </td></tr>
    @empty<tr><td colspan="5" style="text-align:center;padding:35px;color:#8b9bb2">Belum ada data pengguna.</td></tr>@endforelse
    </tbody></table></div>
    <div class="pagination">{{ $users->links() }}</div>
</section>
@endsection
