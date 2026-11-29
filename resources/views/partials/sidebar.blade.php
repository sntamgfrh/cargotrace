@php
    $__user = auth()->user();
    $__peran = $__user->peran ?? 'pelanggan';
    $__icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'box' => '<path d="M12 2.8 21 7.5v9L12 21.2 3 16.5v-9L12 2.8Z"/><path d="m3.5 7.7 8.5 4.6 8.5-4.6M12 12.3v8.5M7.5 5.2l9 4.7"/>',
        'truck' => '<path d="M2 7h12v11H2zM14 11h4l4 4v3h-8z"/><path d="M16 11v4h6M5 18h1M18 18h1"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/><path d="M4 4h7M2 6h8"/>',
        'warehouse' => '<path d="M3 10 12 3l9 7v11H3V10Z"/><path d="M8 21v-7h8v7M8 10h8M10 17h4"/>',
        'chart' => '<path d="M3 20h18"/><rect x="4" y="12" width="4" height="8" rx="1"/><rect x="10" y="8" width="4" height="12" rx="1"/><rect x="16" y="4" width="4" height="16" rx="1"/><path d="m4 9 6-4 4 1 6-4"/>',
        'news' => '<path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/><path d="M7 2v2M17 2v2"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-4 2.5-6 6.5-6s6.5 2 6.5 6"/><path d="M16 5.5a3.5 3.5 0 0 1 0 6.5"/><path d="M18 14c2.2.8 3.5 2.5 3.5 5"/>',
        'logout' => '<path d="M10 4H4v16h6"/><path d="M14 8l4 4-4 4"/><path d="M8 12h10"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'alert' => '<path d="M12 3.5 22 20H2L12 3.5Z"/><path d="M12 10v4.5M12 17.4v.1"/>',
        'map' => '<path d="m9 4-6 2v14l6-2 6 2 6-2V4l-6 2-6-2Z"/><path d="M9 4v14M15 6v14"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
    ];

    if ($__peran === 'administrator') {
        $__menu = [
            ['Dashboard', 'dashboard', 'grid', ['dashboard']],
            ['Pengiriman', 'pengiriman.index', 'box', ['pengiriman.*', 'admin.pemesanan.*', 'admin.faktur.*', 'rute-pengiriman.*', 'pelacakan.*']],
            ['Manajemen Carrier', 'carriers.index', 'truck', ['carriers.*']],
            ['Manajemen Armada', 'armada.index', 'truck', ['armada.*']],
            ['Gudang', 'gudang.index', 'warehouse', ['gudang.*']],
            ['Laporan dan Audit', 'admin.laporan.index', 'chart', ['admin.laporan.*']],
            ['Berita Logistik', 'berita.index', 'news', ['berita.*']],
            ['Manajemen Pengguna', 'users.index', 'users', ['users.*']],
        ];
        $__caption = 'PLATFORM LOGISTIK GLOBAL';
        $__roleLabel = 'Administrator';
        $__helpText = 'Kelola pengiriman dan pantau aktivitas logistik Anda dengan CargoTrace.';
        $__helpRoute = 'pengiriman.index'; $__helpBtn = 'Buka Daftar Pengiriman →';
    } elseif ($__peran === 'operator_logistik') {
        $__menu = [
            ['Dashboard Operasional', 'operator.dashboard', 'grid', ['operator.dashboard']],
            ['Manajemen Pengiriman', 'operator.pengiriman.index', 'box', ['operator.pengiriman.*']],
            ['Pelacakan Pengiriman', 'operator.pelacakan', 'pin', ['operator.pelacakan']],
            ['Manajemen Kendala', 'operator.kendala.index', 'alert', ['operator.kendala.*']],
            ['Peta dan Rute', 'operator.peta', 'map', ['operator.peta']],
            ['Manajemen Armada', 'armada.index', 'truck', ['armada.*']],
            ['Berita Logistik', 'berita.index', 'news', ['berita.*']],
        ];
        $__caption = 'PLATFORM LOGISTIK GLOBAL';
        $__roleLabel = 'Operator Logistik';
        $__helpText = 'Kelola pengiriman, tambahkan riwayat pelacakan, dan tangani kendala operasional.';
        $__helpRoute = 'operator.pengiriman.index'; $__helpBtn = 'Buka Daftar Pengiriman →';
    } else {
        $__menu = [
            ['Dashboard', 'customer.dashboard', 'grid', ['customer.dashboard']],
            ['Pengiriman Saya', 'customer.pengiriman.index', 'box', ['customer.pengiriman.*']],
            ['Pelacakan Pengiriman', 'customer.pelacakan', 'pin', ['customer.pelacakan']],
            ['Riwayat Perjalanan', 'customer.riwayat', 'clock', ['customer.riwayat']],
            ['Informasi Kendala', 'customer.kendala', 'alert', ['customer.kendala']],
            ['Berita Logistik', 'berita.index', 'news', ['berita.*']],
            ['Profil Saya', 'customer.profil', 'user', ['customer.profil*']],
        ];
        $__caption = 'PLATFORM LOGISTIK GLOBAL';
        $__roleLabel = 'Customer';
        $__helpText = 'Pantau status, perkiraan tiba, dan riwayat perjalanan pengiriman Anda.';
        $__helpRoute = 'customer.pelacakan'; $__helpBtn = 'Lacak Pengiriman →';
    }
@endphp
<aside class="sidebar {{ $__peran === 'pelanggan' ? 'theme-customer' : '' }}">
    <div class="brand">
        <div class="brand-logo">C</div>
        <div>
            <div class="brand-name">Cargo<span>Trace</span></div>
            <div class="brand-caption">{{ $__caption }}</div>
        </div>
    </div>

    <div class="ct-language-switch">
        <label for="globalLanguage">BAHASA / LANGUAGE</label>
        <select id="globalLanguage" aria-label="Pilih bahasa tampilan">
            <option value="id">🇮🇩 Bahasa Indonesia</option>
            <option value="en">🇬🇧 English</option>
            <option value="zh">🇨🇳 中文</option>
            <option value="es">🇪🇸 Español</option>
            <option value="ar">🇸🇦 العربية</option>
            <option value="fr">🇫🇷 Français</option>
        </select>
    </div>

    <div class="nav-label">RUANG KERJA</div>

    <nav class="nav-menu">
        @foreach($__menu as [$__label, $__route, $__icon, $__patterns])
            <a href="{{ route($__route) }}" class="{{ request()->routeIs(...$__patterns) ? 'active' : '' }}">
                <span class="nav-icon"><svg viewBox="0 0 24 24">{!! $__icons[$__icon] !!}</svg></span>
                <span class="nav-text">{{ $__label }}</span>
            </a>
        @endforeach

        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
            <span class="nav-icon"><svg viewBox="0 0 24 24">{!! $__icons['logout'] !!}</svg></span>
            <span class="nav-text">Keluar</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="support-card">
            <h4>Butuh bantuan?</h4>
            <p>{{ $__helpText }}</p>
            <a href="{{ route($__helpRoute) }}">{{ $__helpBtn }}</a>
        </div>
        <div class="profile">
            <div class="avatar">{{ strtoupper(mb_substr($__user->name ?? 'CT', 0, 2)) }}</div>
            <div>
                <div class="profile-name">{{ $__user->name ?? 'CargoTrace User' }}</div>
                <div class="profile-role">{{ $__roleLabel }}</div>
            </div>
        </div>
    </div>
    <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
</aside>
