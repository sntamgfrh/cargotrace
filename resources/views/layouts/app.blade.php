<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        :root{--bg:#080f1d;--panel:#111d30;--panel2:#152238;--border:#24334b;--text:#f3f6fc;--muted:#8b9bb2;--soft:#c8d4e5;--blue:#4388ff;--green:#2cc98b;--orange:#f5a623;--red:#f15b69;--input:#0b1425;--btn:linear-gradient(135deg,#397ce7,#2860c5);--btn2:#1b2e48;--btn2b:#2a4262;--btn2t:#a9c9f8;--chip:#1c3554;--chipt:#9bc5ff;--shadow:none;--link:#83b3ff}
        body.theme-customer{--bg:#eaf6ff;--panel:#ffffff;--panel2:#f1f8fe;--border:#d3e8f7;--text:#0b3a5b;--muted:#5f87a3;--soft:#27506f;--blue:#0284c7;--input:#f6fbff;--btn:linear-gradient(135deg,#0ea5e9,#0284c7);--btn2:#e3f3ff;--btn2b:#bfe0f5;--btn2t:#0369a1;--chip:#dff0fc;--chipt:#0369a1;--shadow:0 8px 28px rgba(2,132,199,.10);--link:#0284c7}
        body{font-family:Inter,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;font-size:13px}
        a{color:inherit;text-decoration:none}
        .main{margin-left:245px;padding:28px 32px;max-width:1800px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
        .breadcrumb{font-size:11px;color:var(--muted)}.breadcrumb span{color:var(--blue);margin:0 7px}
        .top-right{display:flex;align-items:center;gap:10px;font-size:10px;color:var(--muted)}
        .page-head{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:22px;flex-wrap:wrap}
        h1{font-size:23px;font-weight:800;letter-spacing:-.5px;color:var(--text)}
        .subtitle{font-size:11px;color:var(--muted);margin-top:7px;line-height:1.6}
        .panel{background:var(--panel);border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:var(--shadow);margin-bottom:20px}
        body.theme-customer .panel{border-radius:18px}
        .panel-head{padding:18px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap}
        .panel-head h2{font-size:13px;color:var(--text)}.panel-head p{font-size:10px;color:var(--muted);margin-top:5px}
        .panel-body{padding:20px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 14px;border:0;border-radius:8px;background:var(--btn);color:#fff;font:700 10px Inter,sans-serif;cursor:pointer}
        .btn.secondary{background:var(--btn2);border:1px solid var(--btn2b);color:var(--btn2t)}
        .btn.danger{background:#3a202d;border:1px solid #633344;color:#ff8994}
        .btn.sm{padding:7px 10px;font-size:9px}
        .stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}
        .stat-card{background:var(--panel);border:1px solid var(--border);border-radius:14px;padding:18px;box-shadow:var(--shadow)}
        .stat-card .lbl{font-size:10px;color:var(--muted);font-weight:600}
        .stat-card .num{font-size:28px;font-weight:800;margin-top:8px;color:var(--text)}
        .stat-card .note{font-size:9px;color:var(--muted);margin-top:6px}
        .grid-2 table{min-width:0}
        .grid-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
        .table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:680px}
        th,td{text-align:left;padding:13px 16px;border-bottom:1px solid var(--border);font-size:10px;vertical-align:middle}
        th{background:var(--panel2);color:var(--muted);font-size:9px;letter-spacing:.5px}td{color:var(--soft)}
        td strong{color:var(--text)}
        .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .field label{display:block;font-size:10px;font-weight:700;color:var(--text);margin-bottom:8px}
        .field input,.field select,.field textarea{width:100%;padding:12px 13px;border:1px solid var(--border);border-radius:8px;background:var(--input);color:var(--text);font:11px Inter,sans-serif;outline:none}
        .field textarea{min-height:85px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--blue)}
        .field.full{grid-column:1/-1}.actions{display:flex;gap:9px;margin-top:20px;flex-wrap:wrap}
        .alert{padding:12px 15px;border-radius:8px;background:#123b32;border:1px solid #23634f;color:#67e0b1;font-size:11px;margin-bottom:16px}
        body.theme-customer .alert{background:#e0f7ee;border-color:#a7e3c9;color:#0f7a52}
        .alert.err{background:#3a202d;border-color:#633344;color:#ff8994}
        body.theme-customer .alert.err{background:#fdecee;border-color:#f5b9c0;color:#b4232f}
        .error{color:#ff8994;font-size:10px;margin-top:6px;display:block}
        body.theme-customer .error{color:#b4232f}
        .search{display:flex;gap:8px;flex-wrap:wrap}.search input,.search select{background:var(--input);border:1px solid var(--border);color:var(--text);padding:10px 12px;border-radius:8px;font:11px Inter,sans-serif;min-width:0}
        .search input{min-width:220px}
        .role,.badge{display:inline-block;padding:5px 9px;border-radius:6px;background:var(--chip);color:var(--chipt);font-size:9px;font-weight:700;white-space:nowrap}
        .badge.ok{background:#123b32;color:#67e0b1}.badge.warn{background:#4a3511;color:#f5c26b}.badge.bad{background:#3a202d;color:#ff8994}
        body.theme-customer .badge.ok{background:#dcf5ea;color:#0f7a52}body.theme-customer .badge.warn{background:#fff1d6;color:#9a6200}body.theme-customer .badge.bad{background:#fde3e6;color:#b4232f}
        .pagination{padding:16px 20px;color:var(--muted);font-size:10px}
        .pagination svg{width:14px;height:14px;display:inline}.pagination nav>div:first-child{display:none}
        .pagination nav div:last-child{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
        .pagination a,.pagination span[aria-current]>span,.pagination span[aria-disabled]>span{padding:6px 10px;border:1px solid var(--border);border-radius:6px;display:inline-block;font-size:10px}
        .empty{padding:36px;text-align:center;color:var(--muted);font-size:11px}
        .timeline{position:relative;padding-left:22px}.timeline:before{content:"";position:absolute;left:6px;top:4px;bottom:4px;width:2px;background:var(--border)}
        .tl-item{position:relative;padding:0 0 18px}.tl-item:before{content:"";position:absolute;left:-21px;top:3px;width:10px;height:10px;border-radius:50%;background:var(--blue);border:2px solid var(--panel)}
        .tl-item.exc:before{background:var(--red)}
        .tl-item h4{font-size:11px;color:var(--text)}.tl-item p{font-size:10px;color:var(--muted);margin-top:4px;line-height:1.6}
        .kv{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 20px}.kv div span{display:block;font-size:9px;color:var(--muted);margin-bottom:4px;letter-spacing:.4px}.kv div b{font-size:11px;color:var(--text);font-weight:600}
        .map{height:360px;border-radius:12px;border:1px solid var(--border);z-index:1}
        .news-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
        .news-card{background:var(--panel);border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:var(--shadow);display:flex;flex-direction:column}
        .news-card img{width:100%;height:140px;object-fit:cover}.news-card .nb{padding:15px}.news-card h3{font-size:12px;line-height:1.5;color:var(--text)}.news-card small{display:block;margin-top:8px;font-size:9px;color:var(--muted)}
        .hint{font-size:10px;color:var(--muted);line-height:1.6}
        @media(max-width:1250px){.main{margin-left:215px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.grid-2{grid-template-columns:1fr}}
        @media(max-width:760px){.main{margin-left:68px;padding:20px 14px}.form-grid,.kv{grid-template-columns:1fr}.field.full{grid-column:auto}.page-head{align-items:flex-start;flex-direction:column}.stats{grid-template-columns:1fr}}
    </style>
    @include('partials.sidebar-style')
</head>
<body class="{{ auth()->user()?->peran === 'pelanggan' ? 'theme-customer' : '' }}">
@include('partials.sidebar')
<main class="main">
    <div class="topbar">
        <div class="breadcrumb">CargoTrace <span>/</span> @yield('crumb', ['administrator' => 'Administrator', 'operator_logistik' => 'Operator', 'pelanggan' => 'Customer'][auth()->user()->peran] ?? 'CargoTrace')</div>
        <div class="top-right">
            @if(auth()->user()?->peran === 'operator_logistik')
                @php $operatorUnreadCount = auth()->user()->unreadNotifications()->count(); @endphp
                <a href="{{ route('operator.dashboard') }}#operator-notifications" style="display:inline-flex;align-items:center;gap:6px;padding:8px 10px;border:1px solid var(--border);border-radius:10px;background:var(--panel);color:var(--text)">
                    <span aria-hidden="true">🔔</span><span>Notifikasi</span>
                    @if($operatorUnreadCount>0)<b style="background:var(--red);color:#fff;border-radius:20px;padding:2px 6px;font-size:9px">{{ $operatorUnreadCount }}</b>@endif
                </a>
            @endif
            @yield('top-right')
        </div>
    </div>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
    @if($errors->any() && !View::hasSection('own-errors'))<div class="alert err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
@stack('scripts')
@include('partials.global-language')
</body>
</html>
