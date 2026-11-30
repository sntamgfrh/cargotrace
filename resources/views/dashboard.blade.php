<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace | Dasbor Logistik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        :root {
            --bg:#080f1d;--sidebar:#0b1425;--panel:#111d30;
            --panel-light:#16243a;--border:#24334b;--text:#f3f6fc;
            --muted:#8b9bb2;--blue:#4388ff;--green:#2cc98b;
            --orange:#f5a623;--red:#f15b69;
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{background:var(--bg);color:var(--text);font-family:Inter,sans-serif;font-size:13px}
        a{text-decoration:none;color:inherit}
        button,input,select{font-family:inherit}
        button{cursor:pointer}
        .layout{min-height:100vh}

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
            box-sizing: border-box;
            background: linear-gradient(180deg,#0c1729,#091322);
            border-right: 1px solid #1c2b40;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 10;
        }

        /* SCROLLBAR SIDEBAR */
        .sidebar::-webkit-scrollbar {width: 5px}
        .sidebar::-webkit-scrollbar-track {background: transparent}
        .sidebar::-webkit-scrollbar-thumb {background: #344967;border-radius: 10px}

        /* BRAND */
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
        .brand-name {font-size: 18px;font-weight: 800;letter-spacing: -.7px}
        .brand-name span {color: #76aaff}
        .brand-caption {color: #778aa4;font-size: 9px;margin-top: 4px}

        /* NAVIGATION */
        .nav-label {
            font-size: 9px;
            color: #70839d;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin: 15px 0 11px;
        }
        .nav-menu {display: flex;flex-direction: column;gap: 5px;flex-shrink: 0}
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
        }
        .nav-menu a:hover {background: #17263b;color: white}
        .nav-menu a.active {
            background: linear-gradient(90deg,#2859a5,#3477d9);
            color: white;
            box-shadow: 0 5px 18px #3477d925;
        }
        .nav-icon {width: 20px;text-align: center;font-size: 16px}
        .nav-count {
            margin-left: auto;
            font-size: 9px;
            background: #253750;
            padding: 4px 7px;
            border-radius: 5px;
            color: #b9c9dc;
        }

        /* SIDEBAR BOTTOM */
        .sidebar-bottom {margin-top: auto;flex-shrink: 0}
        .support-card {
            padding: 15px;
            background: linear-gradient(145deg,#172a43,#111d30);
            border: 1px solid #2a3e59;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .support-card h4 {font-size: 11px;margin-bottom: 8px}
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

        /* PROFILE */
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
            border-radius: 50%;
            background: linear-gradient(135deg,#d8e9ff,#6e96c5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #10223a;
            font-weight: 800;
            font-size: 11px;
        }
        .profile-name {font-size: 10px;font-weight: 700}
        .profile-role {color: #8092aa;font-size: 9px;margin-top: 4px}

        /* MAIN */
        .main{margin-left:245px;padding:25px 30px;max-width:1800px}
        .topbar{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:25px}
        .greeting{font-size:16px;font-weight:700}
        .greeting span{color:#83b3ff}
        .subtitle{color:var(--muted);font-size:10px;margin-top:7px}
        .top-actions{display:flex;align-items:center;gap:10px}
        .search{display:flex;align-items:center;gap:9px;height:38px;width:235px;padding:0 12px;background:#111d30;border:1px solid #26364e;border-radius:9px}
        .search input{width:100%;border:0;outline:none;background:transparent;color:white;font-size:10px}
        .search input::placeholder{color:#71839c}
        .top-button{width:38px;height:38px;border:1px solid #26364e;border-radius:9px;background:#111d30;color:#b5c6dc;font-size:15px;position:relative}
        .online-dot{display:inline-block;width:6px;height:6px;background:var(--green);border-radius:50%;margin-right:5px}
        .page-heading{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}
        .page-heading h1{font-size:22px;font-weight:800;letter-spacing:-.7px}
        .page-heading p{color:var(--muted);font-size:10px;margin-top:7px}
        .primary-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:linear-gradient(135deg,#397ce7,#2860c5);color:white;border:0;padding:12px 16px;border-radius:9px;font-size:10px;font-weight:700;box-shadow:0 5px 18px #3477d925;transition:.2s}
        .primary-button:hover{transform:translateY(-2px);filter:brightness(1.1)}
        .secondary-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#17263b;border:1px solid #30435d;color:#d6e2f1;padding:11px 15px;border-radius:9px;font-size:10px;font-weight:600}

        /* HERO */
        .hero{position:relative;overflow:hidden;background:linear-gradient(115deg,#152b48,#10213a 55%,#0d1b2e);border:1px solid #263d5a;border-radius:16px;padding:25px 28px;display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:22px}
        .hero::before{content:"";position:absolute;width:300px;height:300px;border-radius:50%;border:1px solid #6fa7e51b;right:150px;top:-190px}
        .hero-content{position:relative;z-index:1}
        .hero-label{display:inline-flex;align-items:center;gap:7px;background:#2b4770;border:1px solid #3d5c86;padding:6px 10px;border-radius:30px;color:#b9d5ff;font-size:9px;font-weight:600;margin-bottom:13px}
        .hero h2{font-size:24px;font-weight:800;letter-spacing:-.7px;line-height:1.4}
        .hero p{color:#9eb1c9;font-size:10px;line-height:1.8;max-width:420px;margin-top:10px}
        .hero-actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:18px}
        .hero-visual{position:relative;z-index:1;width:220px;min-width:150px;text-align:center}
        .plane{font-size:65px;filter:drop-shadow(0 8px 15px #0004)}
        .plane-label{margin-top:8px;font-size:9px;color:#a8c0dd}
        .hero-stat{display:inline-block;margin-top:12px;background:#1c3554;border:1px solid #304a68;border-radius:8px;padding:8px 12px;color:#dceaff;font-size:9px}

        /* LIVE INFORMATION */
        .live-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin:22px 0}
        .live-card{background:linear-gradient(145deg,#121f33,#101a2b);border:1px solid #24354c;border-radius:14px;padding:19px;min-width:0}
        .live-card h3{font-size:12px;font-weight:800}
        .live-card .live-desc{color:#8193ab;font-size:9px;margin-top:6px}
        .clock-time{font-size:32px;font-weight:800;letter-spacing:1px;margin:22px 0 8px;color:#dceaff}
        .clock-date{font-size:11px;color:#9aadc5}
        .live-field{width:100%;background:#0d192a;border:1px solid #2a3b52;color:#e7edf7;border-radius:8px;padding:10px;font-size:10px;outline:none;margin-top:13px}
        .live-field::placeholder{color:#73859c}
        .live-button{background:#2866c8;border:0;color:white;padding:10px 13px;border-radius:8px;font-size:10px;font-weight:700;margin-top:9px}
        .weather-result{margin-top:16px;padding:14px;background:#17263b;border:1px solid #2a405d;border-radius:10px;display:none}
        .weather-city{font-size:12px;font-weight:700}
        .weather-temp{font-size:30px;font-weight:800;margin:10px 0}
        .weather-condition{font-size:10px;color:#a9bfd9}
        .weather-details{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:14px}
        .weather-detail{background:#102039;padding:10px;border-radius:8px}
        .weather-detail span{display:block;color:#8296b0;font-size:8px;margin-bottom:6px}
        .weather-detail strong{font-size:10px}
        .live-message{color:#8da2bc;font-size:9px;margin-top:10px;line-height:1.6}

        /* PANEL PENGIRIMAN DENGAN KENDALA */
        .settings-grid{display:block;margin:22px 0}
        .ct-exception-card{width:100%;min-height:340px;background:linear-gradient(145deg,#121f33,#101a2b);border:1px solid #24354c;border-radius:14px;padding:20px;min-width:0}
        .ct-exception-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
        .ct-exception-head h3{font-size:13px;font-weight:800;color:#f4f7fc}
        .ct-exception-head p{font-size:10px;color:#91a3ba;margin-top:5px}
        .ct-exception-count{background:#3b2630;color:#ffb3b3;border-radius:20px;padding:7px 12px;font-size:10px;font-weight:700}
        .ct-exception-list{display:flex;flex-direction:column;gap:0;max-height:440px;overflow:auto}
        .ct-exception-item{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:15px 4px;border-bottom:1px solid rgba(148,163,184,.15)}
        .ct-exception-main{display:flex;flex-direction:column;gap:5px;min-width:0;flex:1}
        .ct-exception-main strong{font-size:11px;color:#e7edf7}
        .ct-exception-main span{font-size:9px;color:#91a3ba;overflow-wrap:anywhere}
        .ct-exception-side{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0}
        .ct-exception-badge{font-size:9px;font-weight:700;padding:5px 8px;border-radius:20px;background:#382b1e;color:#ffc777}
        .ct-exception-empty{padding:35px 12px;text-align:center;color:#91a3ba;font-size:11px}

        /* SECTION AND STATS */
        .section-title{display:flex;align-items:center;justify-content:space-between;gap:15px;margin:25px 0 14px}
        .section-title h3{font-size:13px;font-weight:800}
        .section-title p{color:var(--muted);font-size:9px;margin-top:5px}
        .section-link{font-size:10px;color:#83b3ff;font-weight:600}
        .stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
        .stat-card{background:linear-gradient(145deg,#142239,#101b2d);border:1px solid #25364e;border-radius:13px;padding:17px;min-width:0;transition:.2s}
        .stat-card:hover{border-color:#45658c;transform:translateY(-2px)}
        .stat-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:17px}
        .stat-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px}
        .icon-blue{background:#1d3658;color:#79b0ff}
        .icon-green{background:#173c36;color:#51d5a0}
        .icon-orange{background:#403222;color:#ffc46c}
        .icon-red{background:#42272f;color:#ff8490}
        .stat-tag{color:#8c9eb6;font-size:9px}
        .stat-label{color:#95a6bd;font-size:10px}
        .stat-number{font-size:27px;font-weight:800;letter-spacing:-.8px;margin-top:8px}
        .stat-footer{color:#7e91aa;font-size:9px;margin-top:12px}
        .stat-footer strong{color:#9bc5ff}

        /* ANALYTICS */
        .analytics{display:grid;grid-template-columns:1.4fr 1fr;gap:15px}
        .panel{background:linear-gradient(145deg,#121f33,#101a2b);border:1px solid #24354c;border-radius:14px;padding:19px;min-width:0}
        .panel-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px}
        .panel-header h3{font-size:12px;font-weight:800}
        .panel-header p{color:#8193ab;font-size:9px;margin-top:6px}
        .select-label{background:#1b2a40;border:1px solid #2c4059;color:#b7c7dc;border-radius:7px;padding:7px 9px;font-size:9px}
        .chart-total{display:flex;align-items:center;gap:12px;margin-bottom:18px}
        .chart-total-number{font-size:23px;font-weight:800}
        .chart-total-label{color:#8799b1;font-size:9px;margin-top:4px}
        .chart-legend{display:flex;gap:15px;flex-wrap:wrap;margin-top:18px}
        .legend{display:flex;align-items:center;gap:6px;color:#8d9fb6;font-size:9px}
        .legend-dot{width:7px;height:7px;border-radius:50%}
        .distribution{display:flex;align-items:center;justify-content:center;gap:22px;padding:10px 0 18px}
        .donut{width:145px;height:145px;flex-shrink:0;border-radius:50%;background:conic-gradient(#4388ff 0deg,#4388ff 120deg,#2cc98b 120deg,#2cc98b 240deg,#f5a623 240deg,#f5a623 360deg);display:flex;align-items:center;justify-content:center;position:relative}
        .donut::after{content:"";position:absolute;width:102px;height:102px;border-radius:50%;background:#121f33}
        .donut-center{position:relative;z-index:1;text-align:center}
        .donut-number{font-size:21px;font-weight:800}
        .donut-label{color:#8396ae;font-size:8px;margin-top:4px}
        .distribution-legend{display:flex;flex-direction:column;gap:15px}
        .distribution-item{display:flex;align-items:center;gap:8px;font-size:9px;color:#91a3ba}
        .distribution-item strong{margin-left:auto;color:#e7edf7;font-size:10px}

        /* QUICK ACTIONS */
        .quick-actions{display:flex;flex-direction:column;gap:9px}
        .quick-action{display:flex;align-items:center;gap:11px;padding:12px;background:#17263b;border:1px solid #253950;border-radius:10px;transition:.2s}
        .quick-action:hover{background:#1c304b;border-color:#45658b}
        .quick-icon{width:35px;height:35px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:9px;background:#203b5e;color:#9ac5ff;font-size:16px}
        .quick-content{flex:1;min-width:0}
        .quick-content h4{font-size:10px;font-weight:700}
        .quick-content p{color:#8295ad;font-size:8px;margin-top:4px}
        .quick-arrow{color:#7187a2;font-size:15px}

        /* TABLE */
        .table-panel{background:#111d30;border:1px solid #25364e;border-radius:14px;overflow:hidden;margin-top:15px}
        .table-header{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:18px 20px;border-bottom:1px solid #25364e}
        .table-header h3{font-size:12px;font-weight:800}
        .table-header p{color:#8193ab;font-size:9px;margin-top:5px}
        .table-search{width:190px;padding:9px 11px;background:#0d1829;border:1px solid #2a3b52;color:white;border-radius:8px;font-size:9px;outline:none}
        .table-search::placeholder{color:#73859c}
        .table-wrap{overflow-x:auto}
        table{width:100%;min-width:690px;border-collapse:collapse}
        thead{background:#152238}
        th{text-align:left;padding:13px 18px;color:#8497af;font-size:8px;font-weight:700;white-space:nowrap}
        td{padding:15px 18px;border-top:1px solid #202f44;font-size:9px;white-space:nowrap}
        tbody tr{transition:.15s}
        tbody tr:hover{background:#17263a}
        .tracking{color:#9ac4ff;font-size:10px;font-weight:700}
        .person{color:#e6edf7;font-size:9px;font-weight:600}
        .location{color:#8294ab;font-size:8px;margin-top:4px}
        .route{display:flex;align-items:center;gap:7px;color:#c3d0e0;font-size:9px}
        .route-arrow{color:#61758e}
        .status{display:inline-flex;align-items:center;gap:5px;padding:6px 9px;border-radius:5px;font-size:8px;font-weight:700}
        .status::before{content:"";width:5px;height:5px;border-radius:50%;background:currentColor}
        .status-menunggu{background:#3a3021;color:#f6bd66}
        .status-perjalanan{background:#1c3456;color:#83b6ff}
        .status-selesai{background:#183a32;color:#53d5a0}
        .status-lain{background:#263347;color:#a5b4c8}
        .detail-link{color:#82b5ff;font-weight:700;font-size:9px}
        .empty{text-align:center;padding:45px 20px}
        .empty-icon{font-size:36px;margin-bottom:12px}
        .empty h4{font-size:12px;margin-bottom:7px}
        .empty p{color:#8193ab;font-size:9px;line-height:1.7;margin-bottom:16px}

        /* MAP */
        .tracking-panel{margin-top:15px;background:#111d30;border:1px solid #25364e;border-radius:14px;padding:19px}
        .map{height:220px;border-radius:11px;overflow:hidden;position:relative;background:radial-gradient(ellipse at 20% 30%,#1a3652 0%,transparent 35%),radial-gradient(ellipse at 70% 65%,#1b344f 0%,transparent 40%),#0d192a;border:1px solid #263950}
        .map-grid{position:absolute;inset:0;opacity:.25;background-image:linear-gradient(#38506a 1px,transparent 1px),linear-gradient(90deg,#38506a 1px,transparent 1px);background-size:32px 32px}
        .continent{position:absolute;background:#203a51;border:1px solid #294660;opacity:.8}
        .continent.one{width:110px;height:65px;left:12%;top:24%;border-radius:48% 35% 55% 30%;transform:rotate(-20deg)}
        .continent.two{width:75px;height:105px;left:34%;top:35%;border-radius:40% 55% 30% 50%;transform:rotate(15deg)}
        .continent.three{width:120px;height:75px;right:12%;top:27%;border-radius:55% 30% 45% 35%;transform:rotate(12deg)}
        .continent.four{width:50px;height:90px;right:27%;bottom:7%;border-radius:45%;transform:rotate(-25deg)}
        .route-line{position:absolute;width:58%;height:65px;top:45%;left:22%;border-top:2px dashed #65aaff;border-radius:50%;transform:rotate(-15deg);filter:drop-shadow(0 0 5px #4388ff)}
        .map-pin{position:absolute;width:12px;height:12px;border-radius:50%;background:#4388ff;border:3px solid #b8d6ff;box-shadow:0 0 15px #4388ff}
        .map-pin.start{left:22%;top:49%}
        .map-pin.end{right:18%;top:29%;background:#2cc98b;border-color:#b6f2d7;box-shadow:0 0 15px #2cc98b}
        .map-label{position:absolute;background:#15263b;border:1px solid #30455f;border-radius:6px;padding:6px 8px;font-size:8px;color:#d7e6f8}
        .map-label.start-label{left:13%;top:60%}
        .map-label.end-label{right:8%;top:40%}
        .map-note{color:#8295ad;font-size:8px;margin-top:11px;line-height:1.6}
        .footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:22px 2px 5px;color:#63758e;font-size:9px}
        .footer strong{color:#a5b7cc}

        @media(max-width:1250px){
            .sidebar{width:215px}.main{margin-left:215px;padding:22px}
            .stats{grid-template-columns:repeat(2,minmax(0,1fr))}
            .analytics{grid-template-columns:1fr}.distribution{justify-content:flex-start}
        }
        @media(max-width:760px){
            .sidebar{width:68px;padding:20px 8px}
            .brand{justify-content:center;padding:0}
            .brand-name,.brand-caption,.nav-label,.nav-text,.nav-count,.sidebar-bottom{display:none}
            .nav-menu a{justify-content:center;padding:13px 5px}
            .nav-icon{font-size:18px}
            .main{margin-left:68px;width:calc(100% - 68px);padding:17px 12px}
            .topbar{align-items:flex-start;flex-direction:column}
            .top-actions{width:100%}.search{flex:1;width:auto}
            .hero{padding:20px}.hero h2{font-size:20px}.hero-visual{display:none}
            .page-heading{align-items:flex-start;flex-direction:column}
            .stats{gap:9px}.stat-card{padding:13px}.stat-number{font-size:23px}
            .panel{padding:14px}.table-header{align-items:flex-start;flex-direction:column}
            .table-search{width:100%}.footer{flex-direction:column;align-items:flex-start}
            .live-grid{grid-template-columns:1fr}
            .settings-grid{grid-template-columns:1fr}
        }
        @media(max-width:420px){
            .stats{grid-template-columns:1fr}
            .hero-actions{flex-direction:column;align-items:stretch}
            .primary-button,.secondary-button{width:100%}
            .distribution{flex-direction:column}
            .weather-details{grid-template-columns:1fr 1fr}
        }

        /* GLASSMORPHISM SIDEBAR ICON - EXTRA SMALL */
        .nav-menu .nav-icon {
            width: 24px;
            height: 24px;
            min-width: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(120, 190, 255, 0.35);
            border-radius: 7px;
            background: linear-gradient(
                135deg,
                rgba(95, 165, 255, 0.24),
                rgba(30, 105, 220, 0.10),
                rgba(80, 210, 255, 0.16)
            );
            box-shadow: 0 2px 7px rgba(0, 100, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: all 0.25s ease;
        }
        .nav-menu .nav-icon svg {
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
            border-color: rgba(100, 195, 255, 0.85);
            background: rgba(55, 145, 255, 0.3);
            box-shadow: 0 0 8px rgba(40, 145, 255, 0.25);
        }
        .nav-menu a.active .nav-icon svg {stroke: #ffffff}

        /* NOTIFICATION DROPDOWN - mengikuti panel dan warna dashboard yang sudah ada */
        .notification-wrap{position:relative}
        .notification-badge{position:absolute;top:-5px;right:-5px;min-width:16px;height:16px;padding:0 4px;border-radius:20px;background:var(--red);color:#fff;font-size:8px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid var(--bg)}
        .notification-menu{display:none;position:absolute;top:47px;right:0;width:320px;max-width:calc(100vw - 35px);background:#111d30;border:1px solid #2a3d57;border-radius:12px;box-shadow:0 15px 35px #0006;z-index:30;overflow:hidden}
        .notification-menu.show{display:block}
        .notification-menu-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:13px 15px;border-bottom:1px solid #25364e;font-size:11px;font-weight:800}
        .notification-menu-head span{font-size:9px;color:#8da2bc;font-weight:500}
        .notification-read-all{border:0;background:transparent;color:#8fbdff;font:600 9px Inter,sans-serif;cursor:pointer;padding:4px 0}
        .notification-read-all:hover{color:#fff;text-decoration:underline}
        .notification-entry.is-read{opacity:.68}
        .notification-entry{padding:12px 15px;border-bottom:1px solid #202f44;display:flex;gap:10px;align-items:flex-start}
        .notification-entry:last-child{border-bottom:0}
        .notification-entry-icon{width:28px;height:28px;flex-shrink:0;border-radius:8px;background:#1d3658;color:#83b6ff;display:flex;align-items:center;justify-content:center;font-size:13px}
        .notification-entry-content{min-width:0;flex:1}
        .notification-entry-title{font-size:10px;font-weight:700;color:#e7edf7}
        .notification-entry-message{font-size:9px;color:#91a3ba;line-height:1.6;margin-top:4px;overflow-wrap:anywhere}
        .notification-entry-time{font-size:8px;color:#7187a2;margin-top:5px}
        .notification-empty{padding:20px 15px;text-align:center;color:#91a3ba;font-size:9px;line-height:1.7}
        .carrier-list{display:flex;flex-direction:column;gap:13px}
        .carrier-row{display:grid;grid-template-columns:minmax(100px,1fr) 2fr 35px;align-items:center;gap:10px}
        .carrier-name{font-size:9px;color:#a9bad0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .carrier-track{height:7px;background:#1b2a40;border-radius:10px;overflow:hidden}
        .carrier-fill{height:100%;background:linear-gradient(90deg,#3168ce,#6eb1ff);border-radius:10px}
        .carrier-total{font-size:9px;color:#e7edf7;text-align:right;font-weight:700}
        .rate-note{color:#8193ab;font-size:8px;margin-top:5px}
    </style>
    @include('partials.sidebar-style')
</head>

<body>
<div class="layout">

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div>
                <div class="greeting">Selamat Datang, <span>{{ auth()->user()->name ?? 'Pengguna' }}</span></div>
                <div class="subtitle">Berikut informasi aktivitas operasional logistik Anda hari ini.</div>
            </div>
            <div class="top-actions">
                <form action="{{ route('pengiriman.index') }}" method="GET" class="search">
                    <span>⌕</span>
                    <input type="text" name="search" placeholder="Cari pengiriman, nomor resi...">
                </form>
                <div class="notification-wrap">
                    <button class="top-button" type="button" id="notificationToggle"
                            aria-label="Notifikasi" aria-expanded="false" aria-controls="notificationMenu">
                        ♧
                        @if (($unreadNotifications ?? 0) > 0)
                            <span class="notification-badge">{{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}</span>
                        @endif
                    </button>
                    <div class="notification-menu" id="notificationMenu">
                        <div class="notification-menu-head">
                            <div>
                                <div>Notifikasi</div>
                                <span>{{ number_format($unreadNotifications ?? 0) }} belum dibaca</span>
                            </div>
                            @if (($unreadNotifications ?? 0) > 0)
                                <form method="POST" action="{{ route('admin.notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="notification-read-all">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        @forelse (($notifications ?? collect()) as $notification)
                            <div class="notification-entry {{ !empty($notification['read']) ? 'is-read' : '' }}">
                                <div class="notification-entry-icon">●</div>
                                <div class="notification-entry-content">
                                    <div class="notification-entry-title">{{ $notification['title'] }}</div>
                                    <div class="notification-entry-message">{{ $notification['message'] }}</div>
                                    <div class="notification-entry-time">{{ $notification['time'] }} · {{ !empty($notification['read']) ? 'Sudah dibaca' : 'Belum dibaca' }}</div>
                                    @if (!empty($notification['url']))
                                        <a href="{{ $notification['url'] }}" style="display:inline-block;margin-top:6px;color:#8fbdff;font-size:9px">Lihat detail</a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="notification-empty">Belum ada notifikasi tersimpan.</div>
                        @endforelse
                    </div>
                </div>
                <button class="top-button" type="button" aria-label="Menu lainnya">⋯</button>
            </div>
        </header>

        <section class="page-heading">
            <div>
                <h1>Ringkasan Logistik</h1>
                <p>Pantau aktivitas pengiriman dan kelola operasional Anda.</p>
            </div>
        </section>

        {{-- HERO --}}
        <section class="hero">
            <div class="hero-content">
                <div class="hero-label"><span class="online-dot"></span> RUANG KERJA CARGOTRACE</div>
                <h2>Logistik Anda.<br>Dalam Satu Tampilan.</h2>
                <p>Kelola pengiriman, pantau status paket, dan atur seluruh aktivitas logistik melalui satu dasbor terpusat.</p>
                <div class="hero-actions">
                    <a href="{{ route('pengiriman.index') }}" class="secondary-button">Lacak Pengiriman →</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="plane">✈</div>
                <div class="plane-label">PEMANTAUAN PENGIRIMAN GLOBAL</div>
                <div class="hero-stat">{{ number_format($totalPengiriman) }} Total Pengiriman</div>
            </div>
        </section>

        {{-- JAM DIGITAL DAN CUACA --}}
        <section class="live-grid">
            <div class="live-card">
                <h3>Jam Digital Global</h3>
                <p class="live-desc">Waktu dan tanggal berdasarkan zona waktu kota pilihan.</p>

                <select id="timezoneSelect" class="live-field">
                    <option value="Asia/Jakarta">Jakarta, Indonesia</option>
                    <option value="Asia/Makassar">Makassar, Indonesia</option>
                    <option value="Asia/Jayapura">Jayapura, Indonesia</option>
                    <option value="Asia/Singapore">Singapura</option>
                    <option value="Asia/Tokyo">Tokyo, Jepang</option>
                    <option value="Asia/Seoul">Seoul, Korea Selatan</option>
                    <option value="Asia/Dubai">Dubai, Uni Emirat Arab</option>
                    <option value="Europe/London">London, Inggris</option>
                    <option value="Europe/Paris">Paris, Prancis</option>
                    <option value="Europe/Berlin">Berlin, Jerman</option>
                    <option value="Africa/Cairo">Kairo, Mesir</option>
                    <option value="America/New_York">New York, Amerika Serikat</option>
                    <option value="America/Los_Angeles">Los Angeles, Amerika Serikat</option>
                    <option value="America/Sao_Paulo">Sao Paulo, Brasil</option>
                    <option value="Australia/Sydney">Sydney, Australia</option>
                </select>

                <div class="clock-time" id="digitalClock">00:00:00</div>
                <div class="clock-date" id="digitalDate">Memuat tanggal...</div>
                <p class="live-message" id="timezoneLabel">Zona waktu: Jakarta</p>
            </div>

            <div class="live-card">
                <h3>Informasi Cuaca Dunia</h3>
                <p class="live-desc">Cari kota atau negara mana pun untuk melihat kondisi cuaca terkini.</p>

                <input type="text" id="weatherSearch" class="live-field" placeholder="Contoh: Jakarta, Tokyo, London...">
                <button type="button" id="weatherButton" class="live-button">Cari Cuaca</button>

                <div id="weatherMessage" class="live-message">Masukkan nama kota untuk mencari informasi cuaca.</div>

                <div class="weather-result" id="weatherResult">
                    <div class="weather-city" id="weatherCity">-</div>
                    <div class="weather-temp" id="weatherTemp">-</div>
                    <div class="weather-condition" id="weatherCondition">-</div>
                    <div class="weather-details">
                        <div class="weather-detail"><span>Kelembapan</span><strong id="weatherHumidity">-</strong></div>
                        <div class="weather-detail"><span>Terasa seperti</span><strong id="weatherFeels">-</strong></div>
                        <div class="weather-detail"><span>Kecepatan angin</span><strong id="weatherWind">-</strong></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PENGIRIMAN DENGAN KENDALA: menggantikan pengaturan bahasa dan mata uang --}}
        <div class="section-title"><div><h3>Pengiriman dengan Kendala</h3><p>Daftar pengiriman yang membutuhkan perhatian dan tindak lanjut.</p></div></div>
        <section class="settings-grid"><div class="ct-exception-card">
            <div class="ct-exception-head"><div><h3>Pengiriman dengan Kendala</h3><p>{{ number_format($exceptionTerbuka) }} kendala masih terbuka atau sedang ditangani</p></div><span class="ct-exception-count">{{ number_format($totalException) }} Tercatat</span></div>
            <div class="ct-exception-list">
                @forelse($dashboardExceptions as $exception)
                    <div class="ct-exception-item"><div class="ct-exception-main"><strong>{{ $exception->nomor_resi ?? 'Nomor resi tidak tersedia' }}</strong><span>{{ \App\Support\Label::jenisKendala($exception->jenis) }} · {{ $exception->deskripsi }}</span><span>{{ $exception->detected_at ? \Illuminate\Support\Carbon::parse($exception->detected_at)->format('d M Y, H:i') : 'Waktu tidak tersedia' }}</span></div><div class="ct-exception-side"><span class="ct-exception-badge">{{ \App\Support\Label::tingkat(strtoupper($exception->severity ?? 'LOW')) }}</span><span class="hint">{{ \App\Support\Label::statusKendala(strtoupper($exception->status ?? 'OPEN')) }}</span></div></div>
                @empty <div class="ct-exception-empty">Belum ada pengiriman dengan kendala. Semua pengiriman akan ditampilkan di sini jika kendala dicatat.</div>
                @endforelse
            </div>
        </div></section>
        {{-- Elemen preferensi tersembunyi dipertahankan agar skrip lama tidak error. --}}
        <div hidden aria-hidden="true"><select id="systemLanguage"><option value="id">Bahasa Indonesia</option><option value="en">English</option><option value="zh">中文</option><option value="es">Español</option><option value="ar">العربية</option><option value="fr">Français</option></select><span id="languageStatus"></span><select id="systemCurrency"><option value="IDR">IDR</option><option value="USD">USD</option><option value="CNY">CNY</option><option value="JPY">JPY</option><option value="EUR">EUR</option><option value="GBP">GBP</option><option value="SGD">SGD</option><option value="MYR">MYR</option></select><span id="currencyStatus"></span></div>

        {{-- STATISTICS --}}
        <div class="section-title">
            <div><h3>Ringkasan Pengiriman</h3><p>Statistik pengiriman saat ini</p></div>
            <span class="section-link">Sepanjang Waktu</span>
        </div>

        <section class="stats">
            <a href="{{ route('pengiriman.index') }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-blue">📦</div><span class="stat-tag">Total</span></div>
                <div class="stat-label">Total Pengiriman</div>
                <div class="stat-number">{{ number_format($totalPengiriman) }}</div>
                <div class="stat-footer"><strong>●</strong> Seluruh pengiriman terdaftar</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'in_transit']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-blue">🚚</div><span class="stat-tag">Aktif</span></div>
                <div class="stat-label">Dalam Perjalanan</div>
                <div class="stat-number">{{ number_format($dalamPerjalanan) }}</div>
                <div class="stat-footer"><strong>●</strong> Pengiriman sedang berlangsung</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'delivered']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-green">✓</div><span class="stat-tag">Selesai</span></div>
                <div class="stat-label">Telah Diterima</div>
                <div class="stat-number">{{ number_format($selesai) }}</div>
                <div class="stat-footer"><strong>●</strong> Berhasil sampai tujuan</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'pending']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-orange">◷</div><span class="stat-tag">Menunggu</span></div>
                <div class="stat-label">Pengiriman Tertunda</div>
                <div class="stat-number">{{ number_format($menunggu) }}</div>
                <div class="stat-footer"><strong>●</strong> Menunggu proses pengiriman</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'delayed']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-red">!</div><span class="stat-tag">Perhatian</span></div>
                <div class="stat-label">Pengiriman Terlambat</div>
                <div class="stat-number">{{ number_format($terlambat) }}</div>
                <div class="stat-footer"><strong>●</strong> {{ number_format($delayRate, 1, ',', '.') }}% dari seluruh pengiriman</div>
            </a>
            <a href="{{ route('armada.index') }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-blue">🚛</div><span class="stat-tag">Terdaftar</span></div>
                <div class="stat-label">Total Armada</div>
                <div class="stat-number">{{ number_format($totalArmada) }}</div>
                <div class="stat-footer"><strong>●</strong> Armada terdaftar</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'on_time']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-green">✓</div><span class="stat-tag">Performa</span></div>
                <div class="stat-label">Tepat Waktu</div>
                <div class="stat-number">{{ number_format($persentaseTepatWaktu, 1, ',', '.') }}%</div>
                <div class="stat-footer"><strong>●</strong> {{ number_format($tepatWaktu) }} dari {{ number_format($totalSelesai) }} pengiriman selesai</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'open_exceptions']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-orange">⚑</div><span class="stat-tag">Kendala</span></div>
                <div class="stat-label">Kendala Terbuka</div>
                <div class="stat-number">{{ number_format($exceptionTerbuka) }}</div>
                <div class="stat-footer"><strong>●</strong> {{ number_format($exceptionRate, 1, ',', '.') }}% tingkat exception · {{ number_format($totalException) }} tercatat</div>
            </a>
            <a href="{{ route('pengiriman.index', ['filter' => 'threshold_exceeded']) }}" class="stat-card" style="display:block;text-decoration:none;color:inherit;">
                <div class="stat-head"><div class="stat-icon icon-red">!</div><span class="stat-tag">Threshold</span></div>
                <div class="stat-label">Ambang Delay Terlampaui</div>
                <div class="stat-number">{{ number_format($thresholdExceededCount) }}</div>
                <div class="stat-footer"><strong>●</strong> Melewati konfigurasi threshold per shipment</div>
            </a>
        </section>

        {{-- ANALYTICS --}}
        <div class="section-title">
            <div><h3>Analisis Pengiriman</h3><p>Ringkasan aktivitas dan distribusi status pengiriman.</p></div>
        </div>

        <section class="analytics">
            <div class="panel">
                <div class="panel-header">
                    <div><h3>Aktivitas Pengiriman</h3><p>Jumlah pengiriman berdasarkan 12 bulan berjalan</p></div>
                    <div class="select-label">12 Bulan</div>
                </div>

                <div class="chart-total">
                    <div>
                        <div class="chart-total-number">{{ number_format($totalPengiriman) }}</div>
                        <div class="chart-total-label">Total Pengiriman</div>
                    </div>
                </div>

                <div style="height:190px;position:relative;padding:8px 2px 0">
                    <canvas id="shipmentActivityChart" aria-label="Aktivitas pengiriman bulanan" role="img"></canvas>
                </div>

                <div class="chart-legend">
                    <div class="legend"><span class="legend-dot" style="background:#4388ff"></span>Jumlah pengiriman per bulan</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div><h3>Status Pengiriman</h3><p>Distribusi berdasarkan status saat ini</p></div>
                    <div class="select-label">Ringkasan</div>
                </div>

                <div class="distribution" style="align-items:center">
                    <div style="width:190px;height:190px;position:relative;flex:0 0 190px">
                        <canvas id="shipmentStatusChart" aria-label="Distribusi status pengiriman" role="img"></canvas>
                    </div>
                    <div class="distribution-legend">
                        <div class="distribution-item"><span class="legend-dot" style="background:#4388ff"></span>Menunggu<strong>{{ $menunggu }}</strong></div>
                        <div class="distribution-item"><span class="legend-dot" style="background:#2cc98b"></span>Dalam Perjalanan<strong>{{ $dalamPerjalanan }}</strong></div>
                        <div class="distribution-item"><span class="legend-dot" style="background:#f5a623"></span>Telah Diterima<strong>{{ $selesai }}</strong></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SHIPMENT BY CARRIER --}}
        <div class="section-title">
            <div><h3>Pengiriman Berdasarkan Perusahaan Pengiriman</h3><p>Distribusi jumlah shipment pada perusahaan pengiriman.</p></div>
        </div>
        <section class="panel">
            @if (($dataPerusahaan ?? collect())->isNotEmpty())
                @php $carrierMax = max(1, (int) $dataPerusahaan->max('total')); @endphp
                <div class="carrier-list">
                    @foreach ($dataPerusahaan as $carrier)
                        <div class="carrier-row">
                            <div class="carrier-name" title="{{ $carrier->nama_perusahaan }}">{{ $carrier->nama_perusahaan }}</div>
                            <div class="carrier-track"><div class="carrier-fill" style="width:{{ ((int) $carrier->total / $carrierMax) * 100 }}%"></div></div>
                            <div class="carrier-total">{{ number_format($carrier->total) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="notification-empty">Belum ada data carrier atau pengiriman yang terhubung dengan carrier.</div>
            @endif
        </section>

        {{-- QUICK ACTIONS --}}
        <div class="section-title">
            <div><h3>Akses Cepat</h3><p>Tugas pengelolaan pengiriman yang sering digunakan</p></div>
        </div>

        <section class="panel">
            <div class="quick-actions">
                <a href="{{ route('pengiriman.index') }}" class="quick-action">
                    <div class="quick-icon">⌕</div>
                    <div class="quick-content"><h4>Lacak Pengiriman</h4><p>Cari dan pantau data pengiriman</p></div>
                    <span class="quick-arrow">→</span>
                </a>
                <a href="{{ route('pengiriman.index') }}" class="quick-action">
                    <div class="quick-icon">▤</div>
                    <div class="quick-content"><h4>Kelola Pengiriman</h4><p>Lihat seluruh daftar pengiriman</p></div>
                    <span class="quick-arrow">→</span>
                </a>
            </div>
        </section>

        {{-- RECENT SHIPMENTS --}}
        <div class="section-title">
            <div><h3>Pengiriman Terbaru</h3><p>Data pengiriman yang terakhir didaftarkan</p></div>
            <a href="{{ route('pengiriman.index') }}" class="section-link">Lihat Semua →</a>
        </div>

        <section class="table-panel">
            <div class="table-header">
                <div><h3>Daftar Pengiriman</h3><p>Data pengiriman yang baru terdaftar</p></div>
                <input type="text" id="shipmentSearch" class="table-search" placeholder="Cari pengiriman...">
            </div>

            <div class="table-wrap">
                <table id="shipmentTable">
                    <thead>
                        <tr>
                            <th>NOMOR RESI</th><th>PENGIRIM</th><th>TUJUAN</th>
                            <th>BERAT</th><th>STATUS</th><th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengirimanTerbaru as $item)
                            @php
                                $statusClass = match ($item->status) {
                                    'menunggu', 'created', 'booked' => 'status-menunggu',
                                    'dalam_perjalanan', 'picked_up', 'in_transit' => 'status-perjalanan',
                                    'selesai', 'delivered' => 'status-selesai',
                                    default => 'status-lain',
                                };
                                $statusLabel = match ($item->status) {
                                    'menunggu' => 'Menunggu',
                                    'dalam_perjalanan' => 'Dalam Perjalanan',
                                    'selesai' => 'Selesai',
                                    default => \App\Support\Label::status($item->status),
                                };
                            @endphp
                            <tr>
                                <td><div class="tracking">{{ $item->nomor_resi }}</div></td>
                                <td>
                                    <div class="person">{{ $item->nama_pengirim }}</div>
                                    <div class="location">{{ $item->kota_asal }}</div>
                                </td>
                                <td>
                                    <div class="route">
                                        <span>{{ $item->kota_asal }}</span>
                                        <span class="route-arrow">→</span>
                                        <span>{{ $item->kota_tujuan }}</span>
                                    </div>
                                </td>
                                <td>{{ number_format((float)$item->berat,2,',','.') }} kg</td>
                                <td><span class="status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td><a href="{{ route('pengiriman.show',$item->id) }}" class="detail-link">Lihat →</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty">
                                        <div class="empty-icon">📦</div>
                                        <h4>Belum ada pengiriman</h4>
                                        <p>Data pengiriman akan ditampilkan di sini setelah pengiriman terdaftar melalui menu Pengiriman.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- LIVE TRACKING --}}
        <div class="section-title">
            <div><h3>Pelacakan Pengiriman</h3><p>Visualisasi rute pengiriman</p></div>
            <span class="section-link">Ringkasan Pelacakan</span>
        </div>

        <section class="tracking-panel">
            <div class="panel-header">
                <div><h3>Rute Pengiriman Global</h3><p>Ilustrasi visualisasi rute pengiriman</p></div>
                <div class="select-label">Pratinjau Rute</div>
            </div>
            @include('partials.map-explorer', [
                'mapId' => 'adminGlobalMap',
                'routeData' => $mapRoutes ?? [],
                'positionData' => $mapPositions ?? [],
            ])
        </section>
<footer class="footer">
            <div>© {{ date('Y') }} <strong>CargoTrace</strong> · Pemantauan Pengiriman Global</div>
            <div>Sistem Manajemen Logistik</div>
        </footer>
    </main>
</div>

<script>
// ==================================================
// PENGATURAN BAHASA
// ==================================================

const systemLanguage = document.getElementById('systemLanguage');
const languageStatus = document.getElementById('languageStatus');

const languageNames = {
    id: 'Bahasa Indonesia',
    en: 'English',
    zh: '中文 (Mandarin)',
    es: 'Español',
    ar: 'العربية',
    fr: 'Français'
};

const translations = {
    en: {
        'Notifikasi':'Notifications',
        'belum dibaca':'unread',
        'Belum ada notifikasi tersimpan.':'No notifications have been saved yet.',
        'Pengiriman Berdasarkan Perusahaan Pengiriman':'Shipments by Carrier',
        'Distribusi jumlah shipment pada perusahaan pengiriman.':'Shipment distribution by carrier.',
        'Belum ada data carrier atau pengiriman yang terhubung dengan carrier.':'No carrier data or shipments linked to a carrier yet.',
        'Selamat Datang,':'Welcome,',
        'PLATFORM LOGISTIK GLOBAL':'GLOBAL LOGISTICS PLATFORM',
        'RUANG KERJA':'WORKSPACE',
        'Pengiriman':'Shipments',
        'Pelacakan':'Tracking',
        'Manajemen Armada':'Fleet Management',
        'Gudang':'Warehouse',
        'Rute Pengiriman':'Shipping Routes',
        'Pemesanan':'Orders',
        'Faktur':'Invoices',
        'Laporan':'Reports',
        'Berita Logistik':'Logistics News',
        'Manajemen User':'User Management',
        'Butuh bantuan?':'Need help?',
        'Kelola pengiriman dan pantau aktivitas logistik Anda dengan CargoTrace.':'Manage shipments and monitor your logistics activities with CargoTrace.',
        'Buka Daftar Pengiriman →':'Open Shipment List →',
        'Manajer Operasional':'Operations Manager',
        'Selamat Pagi,':'Good Morning,',
        'Berikut informasi aktivitas operasional logistik Anda hari ini.':'Here is your logistics operational information for today.',
        'Cari pengiriman, nomor resi...':'Search shipments, tracking number...',
        'Ringkasan Logistik':'Logistics Overview',
        'Pantau aktivitas pengiriman dan kelola operasional Anda.':'Monitor shipments and manage your operations.',
        '＋ Buat Pengiriman':'＋ Create Shipment',
        'RUANG KERJA CARGOTRACE':'CARGOTRACE WORKSPACE',
        'Logistik Anda.':'Your Logistics.',
        'Dalam Satu Tampilan.':'In One View.',
        'Kelola pengiriman, pantau status paket, dan atur seluruh aktivitas logistik melalui satu dasbor terpusat.':'Manage shipments, monitor package status, and organize logistics activities through one centralized dashboard.',
        '＋ Pengiriman Baru':'＋ New Shipment',
        'Lacak Pengiriman →':'Track Shipment →',
        'PEMANTAUAN PENGIRIMAN GLOBAL':'GLOBAL SHIPMENT MONITORING',
        'Total Pengiriman':'Total Shipments',
        'Jam Digital Global':'Global Digital Clock',
        'Waktu dan tanggal berdasarkan zona waktu kota pilihan.':'Time and date based on the selected city time zone.',
        'Memuat tanggal...':'Loading date...',
        'Zona waktu:':'Time zone:',
        'Informasi Cuaca Dunia':'Global Weather Information',
        'Cari kota atau negara mana pun untuk melihat kondisi cuaca terkini.':'Search any city or country to see current weather conditions.',
        'Contoh: Jakarta, Tokyo, London...':'Example: Jakarta, Tokyo, London...',
        'Cari Cuaca':'Search Weather',
        'Masukkan nama kota untuk mencari informasi cuaca.':'Enter a city name to search for weather information.',
        'Kelembapan':'Humidity',
        'Terasa seperti':'Feels like',
        'Kecepatan angin':'Wind speed',
        'Pengaturan Sistem':'System Settings',
        'Atur bahasa tampilan dan mata uang yang digunakan.':'Set the display language and currency.',
        'Pengaturan Bahasa':'Language Settings',
        'Pilihan bahasa sistem CargoTrace':'CargoTrace system language options',
        'Pilih bahasa yang ingin digunakan pada sistem CargoTrace.':'Choose the language you want to use in CargoTrace.',
        'Bahasa Sistem':'System Language',
        'Bahasa yang dipilih disimpan sebagai preferensi sistem.':'The selected language is saved as a system preference.',
        'Bahasa aktif:':'Active language:',
        'Pengaturan Mata Uang':'Currency Settings',
        'Pilihan mata uang transaksi':'Transaction currency options',
        'Pilih mata uang yang ingin digunakan untuk menampilkan nilai transaksi logistik.':'Choose the currency used to display logistics transaction values.',
        'Mata Uang':'Currency',
        'Mata uang yang dipilih disimpan sebagai preferensi sistem.':'The selected currency is saved as a system preference.',
        'Mata uang aktif:':'Active currency:',
        'Rupiah Indonesia':'Indonesian Rupiah',
        'Dolar Amerika':'US Dollar',
        'Yuan Tiongkok':'Chinese Yuan',
        'Yen Jepang':'Japanese Yen',
        'Pound Sterling':'Pound Sterling',
        'Dolar Singapura':'Singapore Dollar',
        'Ringgit Malaysia':'Malaysian Ringgit',
        'Ringkasan Pengiriman':'Shipment Overview',
        'Statistik pengiriman saat ini':'Current shipment statistics',
        'Sepanjang Waktu':'All Time',
        'Total':'Total',
        'Aktif':'Active',
        'Selesai':'Completed',
        'Menunggu':'Pending',
        'Perhatian':'Attention',
        'Terdaftar':'Registered',
        'Performa':'Performance',
        'Total Armada':'Total Fleet',
        'Dalam Perjalanan':'In Transit',
        'Telah Diterima':'Delivered',
        'Pengiriman Tertunda':'Pending Shipments',
        'Pengiriman Terlambat':'Delayed Shipments',
        'Seluruh pengiriman terdaftar':'All registered shipments',
        'Pengiriman sedang berlangsung':'Shipments currently in progress',
        'Berhasil sampai tujuan':'Successfully delivered',
        'Menunggu proses pengiriman':'Waiting for shipment processing',
        'Melewati estimasi waktu tiba':'Past estimated arrival time',
        'Armada terdaftar':'Registered shipping companies',
        'Tepat Waktu':'On Time',
        'Kendala Terbuka':'Open Exceptions',
        'Analisis Pengiriman':'Shipment Analytics',
        'Ringkasan aktivitas dan distribusi status pengiriman.':'Overview of activities and shipment status distribution.',
        'Aktivitas Pengiriman':'Shipment Activity',
        'Jumlah pengiriman berdasarkan 12 bulan berjalan':'Number of shipments over the last 12 months',
        '12 Bulan':'12 Months',
        'Jumlah pengiriman per bulan':'Shipments per month',
        'Status Pengiriman':'Shipment Status',
        'Distribusi berdasarkan status saat ini':'Distribution by current status',
        'Ringkasan':'Overview',
        'Akses Cepat':'Quick Access',
        'Tugas pengelolaan pengiriman yang sering digunakan':'Frequently used shipment management tasks',
        'Buat Pengiriman':'Create Shipment',
        'Daftarkan pengiriman baru':'Register a new shipment',
        'Lacak Pengiriman':'Track Shipment',
        'Cari dan pantau data pengiriman':'Search and monitor shipment data',
        'Kelola Pengiriman':'Manage Shipments',
        'Lihat seluruh daftar pengiriman':'View all shipments',
        'Pengiriman Terbaru':'Recent Shipments',
        'Data pengiriman yang terakhir didaftarkan':'Recently registered shipment data',
        'Lihat Semua →':'View All →',
        'Daftar Pengiriman':'Shipment List',
        'Data pengiriman yang baru terdaftar':'Newly registered shipment data',
        'Cari pengiriman...':'Search shipments...',
        'NOMOR RESI':'TRACKING NUMBER',
        'PENGIRIM':'SENDER',
        'TUJUAN':'DESTINATION',
        'BERAT':'WEIGHT',
        'STATUS':'STATUS',
        'AKSI':'ACTION',
        'Lihat →':'View →',
        'Belum ada pengiriman':'No shipments yet',
        'Data pengiriman Anda akan ditampilkan di sini setelah Anda membuat pengiriman pertama.':'Your shipment data will appear here after you create your first shipment.',
        'Pelacakan Pengiriman':'Shipment Tracking',
        'Visualisasi rute pengiriman':'Shipment route visualization',
        'Rute Pengiriman Global':'Global Shipping Routes',
        'Ilustrasi visualisasi rute pengiriman':'Shipment route visualization illustration',
        'Pratinjau Rute':'Route Preview',
        'Asal':'Origin',
        'Tujuan':'Destination',
        'Ini merupakan tampilan ilustrasi rute. Peta ini tidak menampilkan data GPS langsung maupun rute pengiriman yang sebenarnya.':'This is an illustrative route view. This map does not display live GPS data or actual shipment routes.',
        'Pemantauan Pengiriman Global':'Global Shipment Monitoring',
        'Sistem Manajemen Logistik':'Logistics Management System'
    },

    zh: {
        'Notifikasi':'通知',
        'belum dibaca':'未读',
        'Belum ada notifikasi tersimpan.':'暂无已保存的通知。',
        'Pengiriman Berdasarkan Perusahaan Pengiriman':'按承运商统计货运',
        'Distribusi jumlah shipment pada perusahaan pengiriman.':'各运输公司的货运分布。',
        'Belum ada data carrier atau pengiriman yang terhubung dengan carrier.':'暂无承运商数据或关联货运。',
        'Selamat Datang,':'欢迎，',
        'RUANG KERJA':'工作区',
        'Pengiriman':'货运',
        'Pelacakan':'追踪',
        'Manajemen Armada':'车队管理',
        'Gudang':'仓库',
        'Rute Pengiriman':'运输路线',
        'Pemesanan':'订单',
        'Faktur':'发票',
        'Laporan':'报告',
        'Berita Logistik':'物流新闻',
        'Manajemen User':'用户管理',
        'Butuh bantuan?':'需要帮助吗？',
        'Manajer Operasional':'运营经理',
        'Selamat Pagi,':'早上好，',
        'Ringkasan Logistik':'物流概览',
        'Pantau aktivitas pengiriman dan kelola operasional Anda.':'监控运输活动并管理运营。',
        'Logistik Anda.':'您的物流。',
        'Dalam Satu Tampilan.':'一站式管理。',
        'Total Pengiriman':'货运总数',
        'Jam Digital Global':'全球数字时钟',
        'Waktu dan tanggal berdasarkan zona waktu kota pilihan.':'根据所选城市时区显示时间和日期。',
        'Informasi Cuaca Dunia':'全球天气信息',
        'Cari Cuaca':'搜索天气',
        'Kelembapan':'湿度',
        'Terasa seperti':'体感温度',
        'Kecepatan angin':'风速',
        'Pengaturan Sistem':'系统设置',
        'Pengaturan Bahasa':'语言设置',
        'Bahasa Sistem':'系统语言',
        'Pengaturan Mata Uang':'货币设置',
        'Mata Uang':'货币',
        'Ringkasan Pengiriman':'货运概览',
        'Dalam Perjalanan':'运输中',
        'Telah Diterima':'已送达',
        'Menunggu':'等待中',
        'Pengiriman Terlambat':'延迟货运',
        'Total Armada':'车队总数',
        'Tepat Waktu':'准时送达',
        'Analisis Pengiriman':'货运分析',
        'Aktivitas Pengiriman':'货运活动',
        'Status Pengiriman':'货运状态',
        'Akses Cepat':'快速访问',
        'Buat Pengiriman':'创建货运',
        'Lacak Pengiriman':'追踪货运',
        'Kelola Pengiriman':'管理货运',
        'Pengiriman Terbaru':'最新货运',
        'Daftar Pengiriman':'货运列表',
        'NOMOR RESI':'运单号码',
        'PENGIRIM':'发件人',
        'TUJUAN':'目的地',
        'BERAT':'重量',
        'STATUS':'状态',
        'AKSI':'操作',
        'Lihat →':'查看 →',
        'Belum ada pengiriman':'暂无货运记录',
        'Pelacakan Pengiriman':'货运追踪',
        'Rute Pengiriman Global':'全球运输路线',
        'Asal':'起点',
        'Tujuan':'目的地',
        'Sistem Manajemen Logistik':'物流管理系统',
        'Sepanjang Waktu':'所有时间',
        'Perhatian':'注意',
        'Terdaftar':'已登记',
        'Selesai':'已完成',
        'Aktif':'进行中',
        'Total':'总计',
        'Pengiriman Tertunda':'待处理货运',
        'Pengiriman sedang berlangsung':'货运正在进行',
        'Berhasil sampai tujuan':'已成功送达',
        'Menunggu proses pengiriman':'等待运输处理',
        'Analisis Pengiriman':'货运分析',
        'Ringkasan':'概览',
        'Pengiriman per bulan':'每月货运量',
        'Pengiriman':'货运',
        'Lihat Semua →':'查看全部 →',
        'Asal':'起点'
    },

    es: {
        'Notifikasi':'Notificaciones',
        'belum dibaca':'sin leer',
        'Belum ada notifikasi tersimpan.':'Aún no hay notificaciones guardadas.',
        'Pengiriman Berdasarkan Perusahaan Pengiriman':'Envíos por transportista',
        'Distribusi jumlah shipment pada perusahaan pengiriman.':'Distribución de envíos por transportista.',
        'Belum ada data carrier atau pengiriman yang terhubung dengan carrier.':'No hay transportistas ni envíos vinculados.',
        'Selamat Datang,':'Bienvenido,',
        'RUANG KERJA':'ESPACIO DE TRABAJO',
        'Pengiriman':'Envíos',
        'Pelacakan':'Seguimiento',
        'Manajemen Armada':'Gestión de Flota',
        'Gudang':'Almacén',
        'Rute Pengiriman':'Rutas de Envío',
        'Pemesanan':'Pedidos',
        'Faktur':'Facturas',
        'Laporan':'Informes',
        'Berita Logistik':'Noticias Logísticas',
        'Manajemen User':'Gestión de Usuarios',
        'Butuh bantuan?':'¿Necesitas ayuda?',
        'Manajer Operasional':'Gerente de Operaciones',
        'Selamat Pagi,':'Buenos días,',
        'Ringkasan Logistik':'Resumen Logístico',
        'Total Pengiriman':'Total de Envíos',
        'Jam Digital Global':'Reloj Digital Mundial',
        'Informasi Cuaca Dunia':'Información Meteorológica Mundial',
        'Cari Cuaca':'Buscar Clima',
        'Kelembapan':'Humedad',
        'Terasa seperti':'Sensación térmica',
        'Kecepatan angin':'Velocidad del viento',
        'Pengaturan Sistem':'Configuración del Sistema',
        'Pengaturan Bahasa':'Configuración de Idioma',
        'Bahasa Sistem':'Idioma del Sistema',
        'Pengaturan Mata Uang':'Configuración de Moneda',
        'Mata Uang':'Moneda',
        'Ringkasan Pengiriman':'Resumen de Envíos',
        'Dalam Perjalanan':'En Tránsito',
        'Telah Diterima':'Entregado',
        'Menunggu':'Pendiente',
        'Pengiriman Terlambat':'Envíos Retrasados',
        'Total Armada':'Flota Total',
        'Tepat Waktu':'A Tiempo',
        'Analisis Pengiriman':'Análisis de Envíos',
        'Aktivitas Pengiriman':'Actividad de Envíos',
        'Status Pengiriman':'Estado del Envío',
        'Akses Cepat':'Acceso Rápido',
        'Buat Pengiriman':'Crear Envío',
        'Lacak Pengiriman':'Rastrear Envío',
        'Kelola Pengiriman':'Gestionar Envíos',
        'Pengiriman Terbaru':'Envíos Recientes',
        'Daftar Pengiriman':'Lista de Envíos',
        'NOMOR RESI':'NÚMERO DE SEGUIMIENTO',
        'PENGIRIM':'REMITENTE',
        'TUJUAN':'DESTINO',
        'BERAT':'PESO',
        'STATUS':'ESTADO',
        'AKSI':'ACCIÓN',
        'Lihat →':'Ver →',
        'Belum ada pengiriman':'Todavía no hay envíos',
        'Pelacakan Pengiriman':'Seguimiento de Envíos',
        'Rute Pengiriman Global':'Rutas Globales de Envío',
        'Asal':'Origen',
        'Sistem Manajemen Logistik':'Sistema de Gestión Logística',
        'Sepanjang Waktu':'Todo el Tiempo',
        'Perhatian':'Atención',
        'Terdaftar':'Registrado',
        'Selesai':'Completado',
        'Aktif':'Activo',
        'Total':'Total',
        'Ringkasan':'Resumen',
        'Lihat Semua →':'Ver Todo →'
    },

    ar: {
        'Notifikasi':'الإشعارات',
        'belum dibaca':'غير مقروء',
        'Belum ada notifikasi tersimpan.':'لا توجد إشعارات محفوظة بعد.',
        'Pengiriman Berdasarkan Perusahaan Pengiriman':'الشحنات حسب شركة النقل',
        'Distribusi jumlah shipment pada perusahaan pengiriman.':'توزيع الشحنات حسب شركة النقل.',
        'Belum ada data carrier atau pengiriman yang terhubung dengan carrier.':'لا توجد بيانات ناقل أو شحنات مرتبطة به.',
        'Selamat Datang,':'مرحبًا،',
        'RUANG KERJA':'مساحة العمل',
        'Pengiriman':'الشحنات',
        'Pelacakan':'التتبع',
        'Manajemen Armada':'إدارة الأسطول',
        'Gudang':'المستودع',
        'Rute Pengiriman':'مسارات الشحن',
        'Pemesanan':'الطلبات',
        'Faktur':'الفواتير',
        'Laporan':'التقارير',
        'Berita Logistik':'أخبار الخدمات اللوجستية',
        'Manajemen User':'إدارة المستخدمين',
        'Butuh bantuan?':'هل تحتاج إلى مساعدة؟',
        'Manajer Operasional':'مدير العمليات',
        'Selamat Pagi,':'صباح الخير،',
        'Ringkasan Logistik':'ملخص الخدمات اللوجستية',
        'Total Pengiriman':'إجمالي الشحنات',
        'Jam Digital Global':'الساعة الرقمية العالمية',
        'Informasi Cuaca Dunia':'معلومات الطقس العالمية',
        'Cari Cuaca':'ابحث عن الطقس',
        'Kelembapan':'الرطوبة',
        'Terasa seperti':'درجة الحرارة المحسوسة',
        'Kecepatan angin':'سرعة الرياح',
        'Pengaturan Sistem':'إعدادات النظام',
        'Pengaturan Bahasa':'إعدادات اللغة',
        'Bahasa Sistem':'لغة النظام',
        'Pengaturan Mata Uang':'إعدادات العملة',
        'Mata Uang':'العملة',
        'Ringkasan Pengiriman':'ملخص الشحنات',
        'Dalam Perjalanan':'قيد النقل',
        'Telah Diterima':'تم التسليم',
        'Menunggu':'قيد الانتظار',
        'Pengiriman Terlambat':'الشحنات المتأخرة',
        'Total Armada':'إجمالي الأسطول',
        'Tepat Waktu':'في الوقت المحدد',
        'Analisis Pengiriman':'تحليل الشحنات',
        'Aktivitas Pengiriman':'نشاط الشحنات',
        'Status Pengiriman':'حالة الشحنات',
        'Akses Cepat':'الوصول السريع',
        'Buat Pengiriman':'إنشاء شحنة',
        'Lacak Pengiriman':'تتبع الشحنة',
        'Kelola Pengiriman':'إدارة الشحنات',
        'Pengiriman Terbaru':'أحدث الشحنات',
        'Daftar Pengiriman':'قائمة الشحنات',
        'NOMOR RESI':'رقم التتبع',
        'PENGIRIM':'المرسل',
        'TUJUAN':'الوجهة',
        'BERAT':'الوزن',
        'STATUS':'الحالة',
        'AKSI':'الإجراء',
        'Lihat →':'عرض →',
        'Belum ada pengiriman':'لا توجد شحنات بعد',
        'Pelacakan Pengiriman':'تتبع الشحنات',
        'Rute Pengiriman Global':'مسارات الشحن العالمية',
        'Asal':'المصدر',
        'Sistem Manajemen Logistik':'نظام إدارة الخدمات اللوجستية',
        'Sepanjang Waktu':'طوال الوقت',
        'Perhatian':'تنبيه',
        'Terdaftar':'مسجل',
        'Selesai':'مكتمل',
        'Aktif':'نشط',
        'Total':'الإجمالي',
        'Ringkasan':'ملخص',
        'Lihat Semua →':'عرض الكل →'
    },

    fr: {
        'Notifikasi':'Notifications',
        'belum dibaca':'non lues',
        'Belum ada notifikasi tersimpan.':'Aucune notification enregistrée.',
        'Pengiriman Berdasarkan Perusahaan Pengiriman':'Expéditions par transporteur',
        'Distribusi jumlah shipment pada perusahaan pengiriman.':'Répartition des expéditions par transporteur.',
        'Belum ada data carrier atau pengiriman yang terhubung dengan carrier.':'Aucune donnée de transporteur ou expédition associée.',
        'Selamat Datang,':'Bienvenue,',
        'RUANG KERJA':'ESPACE DE TRAVAIL',
        'Pengiriman':'Expéditions',
        'Pelacakan':'Suivi',
        'Manajemen Armada':'Gestion de Flotte',
        'Gudang':'Entrepôt',
        'Rute Pengiriman':'Itinéraires',
        'Pemesanan':'Commandes',
        'Faktur':'Factures',
        'Laporan':'Rapports',
        'Berita Logistik':'Actualités Logistiques',
        'Manajemen User':'Gestion des Utilisateurs',
        'Butuh bantuan?':'Besoin d’aide ?',
        'Manajer Operasional':'Responsable des Opérations',
        'Selamat Pagi,':'Bonjour,',
        'Ringkasan Logistik':'Résumé Logistique',
        'Total Pengiriman':'Total des Expéditions',
        'Jam Digital Global':'Horloge Numérique Mondiale',
        'Informasi Cuaca Dunia':'Informations Météorologiques Mondiales',
        'Cari Cuaca':'Rechercher la Météo',
        'Kelembapan':'Humidité',
        'Terasa seperti':'Ressenti',
        'Kecepatan angin':'Vitesse du Vent',
        'Pengaturan Sistem':'Paramètres du Système',
        'Pengaturan Bahasa':'Paramètres de Langue',
        'Bahasa Sistem':'Langue du Système',
        'Pengaturan Mata Uang':'Paramètres de Devise',
        'Mata Uang':'Devise',
        'Ringkasan Pengiriman':'Résumé des Expéditions',
        'Dalam Perjalanan':'En Transit',
        'Telah Diterima':'Livré',
        'Menunggu':'En Attente',
        'Pengiriman Terlambat':'Expéditions Retardées',
        'Total Armada':'Flotte Totale',
        'Tepat Waktu':'À Temps',
        'Analisis Pengiriman':'Analyse des Expéditions',
        'Aktivitas Pengiriman':'Activité des Expéditions',
        'Status Pengiriman':'Statut des Expéditions',
        'Akses Cepat':'Accès Rapide',
        'Buat Pengiriman':'Créer une Expédition',
        'Lacak Pengiriman':'Suivre une Expédition',
        'Kelola Pengiriman':'Gérer les Expéditions',
        'Pengiriman Terbaru':'Expéditions Récentes',
        'Daftar Pengiriman':'Liste des Expéditions',
        'NOMOR RESI':'NUMÉRO DE SUIVI',
        'PENGIRIM':'EXPÉDITEUR',
        'TUJUAN':'DESTINATION',
        'BERAT':'POIDS',
        'STATUS':'STATUT',
        'AKSI':'ACTION',
        'Lihat →':'Voir →',
        'Belum ada pengiriman':'Aucune expédition pour le moment',
        'Pelacakan Pengiriman':'Suivi des Expéditions',
        'Rute Pengiriman Global':'Itinéraires Mondiaux',
        'Asal':'Origine',
        'Sistem Manajemen Logistik':'Système de Gestion Logistique',
        'Sepanjang Waktu':'Depuis Toujours',
        'Perhatian':'Attention',
        'Terdaftar':'Enregistré',
        'Selesai':'Terminé',
        'Aktif':'Actif',
        'Total':'Total',
        'Ringkasan':'Résumé',
        'Lihat Semua →':'Voir Tout →'
    }
};


// Simpan teks asli sekali agar pergantian bahasa bisa diulang
const originalTextNodes = [];

const walker = document.createTreeWalker(
    document.body,
    NodeFilter.SHOW_TEXT,
    {
        acceptNode(node) {
            const parent = node.parentElement;

            if (
                !node.nodeValue.trim() ||
                !parent ||
                ['SCRIPT', 'STYLE', 'OPTION'].includes(parent.tagName)
            ) {
                return NodeFilter.FILTER_REJECT;
            }

            return NodeFilter.FILTER_ACCEPT;
        }
    }
);

while (walker.nextNode()) {
    originalTextNodes.push({
        node: walker.currentNode,
        original: walker.currentNode.nodeValue
    });
}

function translateDashboard(language) {
    const dictionary = translations[language] || {};

    originalTextNodes.forEach(item => {
        const original = item.original;
        const trimmed = original.trim();

        const translated = dictionary[trimmed];

        if (translated) {
            const leading = original.match(/^\s*/)[0];
            const trailing = original.match(/\s*$/)[0];

            item.node.nodeValue = leading + translated + trailing;
        } else {
            item.node.nodeValue = original;
        }
    });

    document.documentElement.lang = language;

    // Tidak mengubah arah/layout halaman ketika bahasa diganti.
    document.documentElement.dir = 'ltr';

    const statusLabels = {
        id: 'Bahasa aktif: ',
        en: 'Active language: ',
        zh: '当前语言：',
        es: 'Idioma activo: ',
        ar: 'اللغة النشطة: ',
        fr: 'Langue active : '
    };

    languageStatus.textContent =
        (statusLabels[language] || statusLabels.id) +
        languageNames[language];

    const placeholders = {
        id: {
            weather: 'Contoh: Jakarta, Tokyo, London...',
            shipment: 'Cari pengiriman...'
        },
        en: {
            weather: 'Example: Jakarta, Tokyo, London...',
            shipment: 'Search shipments...'
        },
        zh: {
            weather: '例如：雅加达、东京、伦敦...',
            shipment: '搜索货运...'
        },
        es: {
            weather: 'Ejemplo: Yakarta, Tokio, Londres...',
            shipment: 'Buscar envíos...'
        },
        ar: {
            weather: 'مثال: جاكرتا، طوكيو، لندن...',
            shipment: 'البحث عن الشحنات...'
        },
        fr: {
            weather: 'Exemple : Jakarta, Tokyo, Londres...',
            shipment: 'Rechercher des expéditions...'
        }
    };

    const placeholder = placeholders[language] || placeholders.id;

    document.getElementById('weatherSearch').placeholder = placeholder.weather;
    document.getElementById('shipmentSearch').placeholder = placeholder.shipment;
}

let savedLanguage = 'id';

try {
    savedLanguage = localStorage.getItem('cargotrace_language') || 'id';
} catch (error) {
    savedLanguage = 'id';
}

if (!languageNames[savedLanguage]) {
    savedLanguage = 'id';
}

systemLanguage.value = savedLanguage;
translateDashboard(savedLanguage);

systemLanguage.addEventListener('change', function () {
    const language = this.value;

    try {
        localStorage.setItem('cargotrace_language', language);
    } catch (error) {
        console.error('Preferensi bahasa gagal disimpan:', error);
    }

    translateDashboard(language);
});


// ==================================================
// JAM DIGITAL
// Bahasa tampilan tanggal tetap Indonesia.
// Jam hanya berubah jika zona waktu diganti.
// ==================================================

const timezoneSelect = document.getElementById('timezoneSelect');
const digitalClock = document.getElementById('digitalClock');
const digitalDate = document.getElementById('digitalDate');
const timezoneLabel = document.getElementById('timezoneLabel');

function updateClock() {
    const timezone = timezoneSelect.value;
    const now = new Date();

    digitalClock.textContent = new Intl.DateTimeFormat('id-ID', {
        timeZone: timezone,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    }).format(now);

    digitalDate.textContent = new Intl.DateTimeFormat('id-ID', {
        timeZone: timezone,
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(now);

    timezoneLabel.textContent =
        'Zona waktu: ' + timezone.replaceAll('_', ' ');
}

timezoneSelect.addEventListener('change', updateClock);
updateClock();
setInterval(updateClock, 1000);


// ==================================================
// PENCARIAN CUACA
// ==================================================

const weatherSearch = document.getElementById('weatherSearch');
const weatherButton = document.getElementById('weatherButton');
const weatherMessage = document.getElementById('weatherMessage');
const weatherResult = document.getElementById('weatherResult');

function weatherDescription(code) {
    const descriptions = {
        0: 'Cerah',
        1: 'Cerah berawan',
        2: 'Berawan sebagian',
        3: 'Mendung',
        45: 'Berkabut',
        48: 'Kabut tebal',
        51: 'Gerimis ringan',
        53: 'Gerimis sedang',
        55: 'Gerimis lebat',
        61: 'Hujan ringan',
        63: 'Hujan sedang',
        65: 'Hujan lebat',
        71: 'Salju ringan',
        73: 'Salju sedang',
        75: 'Salju lebat',
        80: 'Hujan lokal',
        81: 'Hujan lokal sedang',
        82: 'Hujan lokal lebat',
        95: 'Badai petir',
        96: 'Badai petir dengan hujan es',
        99: 'Badai petir kuat'
    };

    return descriptions[code] || 'Kondisi cuaca tidak diketahui';
}

async function searchWeather() {
    const city = weatherSearch.value.trim();

    if (!city) {
        weatherMessage.textContent = 'Masukkan nama kota terlebih dahulu.';
        weatherResult.style.display = 'none';
        return;
    }

    weatherButton.disabled = true;
    weatherButton.textContent = 'Mencari...';
    weatherMessage.textContent = 'Sedang mencari lokasi dan mengambil data cuaca...';
    weatherResult.style.display = 'none';

    try {
        const geoUrl =
            'https://geocoding-api.open-meteo.com/v1/search?name=' +
            encodeURIComponent(city) +
            '&count=1&language=id&format=json';

        const geoResponse = await fetch(geoUrl);

        if (!geoResponse.ok) {
            throw new Error('Gagal menghubungi layanan pencarian lokasi.');
        }

        const geoData = await geoResponse.json();

        if (!geoData.results || geoData.results.length === 0) {
            throw new Error('Kota tidak ditemukan. Periksa kembali nama kota.');
        }

        const place = geoData.results[0];

        const weatherUrl =
            'https://api.open-meteo.com/v1/forecast?latitude=' +
            place.latitude +
            '&longitude=' +
            place.longitude +
            '&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m&timezone=auto';

        const weatherResponse = await fetch(weatherUrl);

        if (!weatherResponse.ok) {
            throw new Error('Data cuaca tidak dapat diambil.');
        }

        const weatherData = await weatherResponse.json();
        const current = weatherData.current;

        document.getElementById('weatherCity').textContent =
            place.name + (place.country ? ', ' + place.country : '');

        document.getElementById('weatherTemp').textContent =
            Math.round(current.temperature_2m) + '°C';

        document.getElementById('weatherCondition').textContent =
            weatherDescription(current.weather_code);

        document.getElementById('weatherHumidity').textContent =
            current.relative_humidity_2m + '%';

        document.getElementById('weatherFeels').textContent =
            Math.round(current.apparent_temperature) + '°C';

        document.getElementById('weatherWind').textContent =
            current.wind_speed_10m + ' km/jam';

        weatherResult.style.display = 'block';
        weatherMessage.textContent =
            'Pembaruan data: ' + new Date().toLocaleTimeString('id-ID');

    } catch (error) {
        weatherMessage.textContent = error.message;
    } finally {
        weatherButton.disabled = false;
        weatherButton.textContent = 'Cari Cuaca';
    }
}

weatherButton.addEventListener('click', searchWeather);

weatherSearch.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        searchWeather();
    }
});


// ==================================================
// PENGATURAN MATA UANG
// ==================================================

const systemCurrency = document.getElementById('systemCurrency');
const currencyStatus = document.getElementById('currencyStatus');

const currencyNames = {
    IDR: 'Rupiah Indonesia',
    USD: 'Dolar Amerika',
    CNY: 'Yuan Tiongkok',
    JPY: 'Yen Jepang',
    EUR: 'Euro',
    GBP: 'Pound Sterling',
    SGD: 'Dolar Singapura',
    MYR: 'Ringgit Malaysia'
};

const currencyLabels = {
    id: 'Mata uang aktif: ',
    en: 'Active currency: ',
    zh: '当前货币：',
    es: 'Moneda activa: ',
    ar: 'العملة النشطة: ',
    fr: 'Devise active : '
};

let savedCurrency = 'IDR';

try {
    savedCurrency = localStorage.getItem('cargotrace_currency') || 'IDR';
} catch (error) {
    savedCurrency = 'IDR';
}

if (!currencyNames[savedCurrency]) {
    savedCurrency = 'IDR';
}

systemCurrency.value = savedCurrency;

function updateCurrencyStatus() {
    const language = systemLanguage.value;

    currencyStatus.textContent =
        (currencyLabels[language] || currencyLabels.id) +
        savedCurrency +
        ' - ' +
        currencyNames[savedCurrency];
}

updateCurrencyStatus();

systemCurrency.addEventListener('change', function () {
    savedCurrency = this.value;

    try {
        localStorage.setItem('cargotrace_currency', savedCurrency);
    } catch (error) {
        console.error('Preferensi mata uang gagal disimpan:', error);
    }

    updateCurrencyStatus();
});

systemLanguage.addEventListener('change', updateCurrencyStatus);


// ==================================================
// PENCARIAN TABEL PENGIRIMAN
// ==================================================

const searchInput = document.getElementById('shipmentSearch');
const shipmentTable = document.getElementById('shipmentTable');

if (searchInput && shipmentTable) {
    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = shipmentTable.querySelectorAll('tbody tr');

        rows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();
            row.style.display = rowText.includes(keyword) ? '' : 'none';
        });
    });
}


// ==================================================
// NOTIFIKASI DASHBOARD
// ==================================================
const notificationToggle = document.getElementById('notificationToggle');
const notificationMenu = document.getElementById('notificationMenu');

if (notificationToggle && notificationMenu) {
    notificationToggle.addEventListener('click', function (event) {
        event.stopPropagation();
        const isOpen = notificationMenu.classList.toggle('show');
        notificationToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (!notificationMenu.contains(event.target) && !notificationToggle.contains(event.target)) {
            notificationMenu.classList.remove('show');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(() => {
    if (typeof Chart === 'undefined') return;

    const activityCanvas = document.getElementById('shipmentActivityChart');
    if (activityCanvas) {
        const activity = @json($dataAktivitas);
        new Chart(activityCanvas, {
            type: 'bar',
            data: {
                labels: activity.map(item => item.bulan),
                datasets: [{ label: 'Jumlah Shipment', data: activity.map(item => Number(item.total || 0)), borderRadius: 6, backgroundColor: '#4388ff' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { color: '#8799b1' } }, y: { beginAtZero: true, ticks: { precision: 0, color: '#8799b1' }, grid: { color: '#24344a' } } } }
        });
    }

    const statusCanvas = document.getElementById('shipmentStatusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: { labels: ['Menunggu', 'Dalam Perjalanan', 'Telah Diterima'], datasets: [{ data: [{{ (int) $menunggu }}, {{ (int) $dalamPerjalanan }}, {{ (int) $selesai }}], backgroundColor: ['#4388ff', '#2cc98b', '#f5a623'], borderWidth: 0 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false } } }
        });
    }
})();
</script>

<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      style="display: none;">
    @csrf
</form>
@include('partials.global-language')
</body>
</html>
