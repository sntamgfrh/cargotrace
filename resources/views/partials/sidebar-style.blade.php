{{-- Gaya sidebar tunggal: diambil dari Dashboard Administrator. Dipakai semua halaman & semua role. --}}
<style id="sidebar-shared-style">
.sidebar{position:fixed;top:0;left:0;bottom:0;width:245px;min-width:245px;max-width:245px;height:100vh;box-sizing:border-box;background:linear-gradient(180deg,#0c1729,#091322);border-right:1px solid #1c2b40;padding:25px 15px;display:flex;flex-direction:column;overflow-y:auto;overflow-x:hidden;z-index:10;font-family:Inter,sans-serif}
.sidebar *{box-sizing:border-box}
.sidebar::-webkit-scrollbar{width:5px}.sidebar::-webkit-scrollbar-track{background:transparent}.sidebar::-webkit-scrollbar-thumb{background:#344967;border-radius:10px}
.sidebar .brand{display:flex;align-items:center;gap:12px;padding:0 12px;margin:0 0 35px;flex-shrink:0}
.sidebar .brand-logo{width:39px;height:39px;border-radius:12px;background:linear-gradient(135deg,#78b8ff,#3166d8);display:flex;align-items:center;justify-content:center;font-size:21px;font-weight:800;color:#fff;box-shadow:0 5px 20px #4388ff30}
.sidebar .brand-name{font-size:18px;font-weight:800;letter-spacing:-.7px;color:#f3f6fc}
.sidebar .brand-name span{color:#76aaff}
.sidebar .brand-caption{color:#778aa4;font-size:9px;margin-top:4px;letter-spacing:0}
.sidebar .nav-label{font-size:9px;color:#70839d;font-weight:700;letter-spacing:1.5px;padding:0 13px;margin:15px 0 11px}
.sidebar .nav-menu{display:flex;flex-direction:column;gap:5px;flex-shrink:0}
.sidebar .nav-menu a{display:flex;align-items:center;gap:12px;color:#91a2ba;padding:12px 13px;border-radius:9px;font-size:11px;font-weight:500;transition:.2s;text-decoration:none;background:transparent;box-shadow:none}
.sidebar .nav-menu a:hover{background:#17263b;color:#fff}
.sidebar .nav-menu a.active{background:linear-gradient(90deg,#2859a5,#3477d9);color:#fff;box-shadow:0 5px 18px #3477d925}
.sidebar .nav-menu .nav-icon{width:24px;height:24px;min-width:24px;font-size:16px;display:inline-flex;align-items:center;justify-content:center;border:1px solid rgba(120,190,255,.35);border-radius:7px;background:linear-gradient(135deg,rgba(95,165,255,.24),rgba(30,105,220,.10),rgba(80,210,255,.16));box-shadow:0 2px 7px rgba(0,100,255,.12);backdrop-filter:blur(8px);transition:all .25s ease;text-align:center}
.sidebar .nav-menu .nav-icon svg{width:14px;height:14px;fill:none;stroke:#9ed8ff;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.sidebar .nav-menu a:hover .nav-icon,.sidebar .nav-menu a.active .nav-icon{border-color:rgba(100,195,255,.85);background:rgba(55,145,255,.3);box-shadow:0 0 8px rgba(40,145,255,.25)}
.sidebar .nav-menu a.active .nav-icon svg{stroke:#fff}
.sidebar .sidebar-bottom{margin-top:auto;flex-shrink:0}
.sidebar .support-card{padding:15px;background:linear-gradient(145deg,#172a43,#111d30);border:1px solid #2a3e59;border-radius:12px;margin-bottom:20px}
.sidebar .support-card h4{font-size:11px;margin:0 0 8px;color:#f3f6fc}
.sidebar .support-card p{color:#8fa2bb;font-size:10px;line-height:1.7;margin:0 0 12px}
.sidebar .support-card a{display:block;text-align:center;background:#253d5b;color:#d9e9ff;padding:9px;border-radius:7px;font-size:10px;font-weight:600;text-decoration:none}
.sidebar .profile{display:flex;align-items:center;gap:10px;border-top:1px solid #243249;padding:18px 7px 0}
.sidebar .avatar{width:35px;height:35px;border-radius:50%;background:linear-gradient(135deg,#d8e9ff,#6e96c5);display:flex;align-items:center;justify-content:center;color:#10223a;font-weight:800;font-size:11px;flex-shrink:0}
.sidebar .profile-name{font-size:10px;font-weight:700;color:#f3f6fc}
.sidebar .profile-role{color:#8092aa;font-size:9px;margin-top:4px}

/* Tema Customer: biru muda, ukuran/jarak/font/ikon sama persis */
.sidebar.theme-customer{background:linear-gradient(180deg,#ffffff,#eaf6ff);border-right:1px solid #cfe6f7;box-shadow:4px 0 24px rgba(14,116,184,.07)}
.sidebar.theme-customer::-webkit-scrollbar-thumb{background:#b7d8ee}
.sidebar.theme-customer .brand-logo{background:linear-gradient(135deg,#38bdf8,#0284c7);box-shadow:0 5px 20px #0284c730}
.sidebar.theme-customer .brand-name{color:#0b3a5b}.sidebar.theme-customer .brand-name span{color:#0284c7}
.sidebar.theme-customer .brand-caption{color:#5f87a3}
.sidebar.theme-customer .nav-label{color:#5f87a3}
.sidebar.theme-customer .nav-menu a{color:#3b6482}
.sidebar.theme-customer .nav-menu a:hover{background:#dff0fc;color:#0b3a5b}
.sidebar.theme-customer .nav-menu a.active{background:linear-gradient(90deg,#0284c7,#38a8e8);color:#fff;box-shadow:0 5px 18px #0284c730}
.sidebar.theme-customer .nav-menu .nav-icon{border-color:rgba(2,132,199,.28);background:linear-gradient(135deg,rgba(56,189,248,.20),rgba(2,132,199,.08));box-shadow:0 2px 7px rgba(2,132,199,.10)}
.sidebar.theme-customer .nav-menu .nav-icon svg{stroke:#0284c7}
.sidebar.theme-customer .nav-menu a:hover .nav-icon{background:rgba(2,132,199,.15);border-color:rgba(2,132,199,.55)}
.sidebar.theme-customer .nav-menu a.active .nav-icon{background:rgba(255,255,255,.25);border-color:rgba(255,255,255,.7)}
.sidebar.theme-customer .support-card{background:linear-gradient(145deg,#e3f3ff,#f4faff);border-color:#cfe6f7}
.sidebar.theme-customer .support-card h4{color:#0b3a5b}.sidebar.theme-customer .support-card p{color:#4f7592}
.sidebar.theme-customer .support-card a{background:#0284c7;color:#fff}
.sidebar.theme-customer .profile{border-top-color:#cfe6f7}
.sidebar.theme-customer .avatar{background:linear-gradient(135deg,#38bdf8,#0284c7);color:#fff}
.sidebar.theme-customer .profile-name{color:#0b3a5b}.sidebar.theme-customer .profile-role{color:#5f87a3}


.sidebar .ct-language-switch{padding:10px 11px 12px;margin:0 0 12px;border:1px solid rgba(105,151,205,.24);border-radius:12px;background:linear-gradient(145deg,rgba(23,42,67,.78),rgba(13,29,49,.88));box-shadow:inset 0 1px 0 rgba(255,255,255,.025),0 5px 16px rgba(0,0,0,.10)}
.sidebar .ct-language-switch label{display:block;margin:0 0 8px;color:#91a9c7;font-size:8px;font-weight:800;letter-spacing:1.1px;text-transform:uppercase}
.sidebar .ct-language-switch select{width:100%;min-width:0;padding:9px 10px;border:1px solid #304967;border-radius:9px;background:#0c1a2d;color:#e1efff;font:600 9px Inter,sans-serif;outline:none;cursor:pointer;box-shadow:inset 0 1px 3px rgba(0,0,0,.16)}
.sidebar .ct-language-switch select:focus{border-color:#71b7ff;box-shadow:0 0 0 2px rgba(71,153,255,.13)}
.sidebar.theme-customer .ct-language-switch{background:linear-gradient(145deg,#f0f8ff,#e7f3fc);border-color:#cfe6f7;box-shadow:0 5px 14px rgba(14,116,184,.06)}
.sidebar.theme-customer .ct-language-switch label{color:#5f87a3}
.sidebar.theme-customer .ct-language-switch select{background:#fff;border-color:#c5dfef;color:#0b3a5b}
@media(max-width:760px){.sidebar .ct-language-switch{padding:6px 4px;margin:0 0 8px;background:transparent;border:0}.sidebar .ct-language-switch label{display:none}.sidebar .ct-language-switch select{padding:7px 2px;font-size:7px;text-align:center}}

/* Konten selalu bergeser sebesar sidebar */
.sidebar ~ .main{margin-left:245px}
@media(max-width:1250px){.sidebar{width:215px;min-width:215px;max-width:215px}.sidebar ~ .main{margin-left:215px}}
@media(max-width:760px){
.sidebar{width:68px;min-width:68px;max-width:68px;padding:20px 8px}
.sidebar .brand{justify-content:center;padding:0}
.sidebar .brand-name,.sidebar .brand-caption,.sidebar .nav-label,.sidebar .nav-text,.sidebar .sidebar-bottom{display:none}
.sidebar .nav-menu a{justify-content:center;padding:13px 5px}
.sidebar ~ .main{margin-left:68px;width:calc(100% - 68px)}
}
</style>
