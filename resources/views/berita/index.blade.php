@extends('layouts.app')
@section('title', 'Berita Logistik Global | CargoTrace')
@section('content')
<style>
.global-news-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px}
.global-news-kicker{font-size:9px;letter-spacing:1.8px;color:#7eafff;font-weight:800;margin-bottom:8px}
.global-news-banner{padding:18px 20px;border:1px solid var(--border);border-radius:15px;background:linear-gradient(120deg,rgba(49,105,185,.18),rgba(11,28,50,.3));margin-bottom:18px}
.global-news-banner strong{font-size:13px}.global-news-banner p{margin-top:6px;color:var(--muted);font-size:10px;line-height:1.6}
.global-news-card{min-height:180px;overflow:hidden}
.global-news-card>img{display:block;width:100%;height:190px;object-fit:cover;background:#10233e}.global-news-credit{display:block;padding:5px 12px;background:rgba(7,17,31,.72);color:#aebed2;font-size:8px;line-height:1.4}
.global-news-card .nb{padding:14px 15px}.global-news-card .nb{display:flex;flex-direction:column;flex:1}.global-news-card .nb h3{font-size:12px;line-height:1.6}.global-news-meta{margin-top:auto;padding-top:13px;display:flex;gap:8px;flex-wrap:wrap;align-items:center}.global-news-meta small{font-size:9px;color:var(--muted)}.global-news-source{padding:4px 7px;background:var(--chip);color:var(--chipt);border-radius:6px;font-size:8px;font-weight:700}
.global-news-empty{grid-column:1/-1;padding:35px;text-align:center;border:1px dashed var(--border);border-radius:14px;color:var(--muted);font-size:11px}
.global-news-searchbox{min-width:220px;padding:9px 12px;border-radius:8px;border:1px solid var(--border);background:rgba(255,255,255,.04);color:inherit;font-size:11px;outline:none}
.global-news-searchbox::placeholder{color:var(--muted)}
@media(max-width:650px){.global-news-head{align-items:flex-start}.global-news-head .search{width:100%}.global-news-head select{width:100%}.global-news-searchbox{width:100%;min-width:0}}
</style>
<header class="global-news-head">
    <div><div class="global-news-kicker">WORLDWIDE LOGISTICS INTELLIGENCE</div><h1>Berita Logistik Global</h1><p class="subtitle">Berita rantai pasok, pengiriman, kargo, pelabuhan, dan transportasi dari berbagai negara.</p></div>
    <form class="search" onsubmit="return false"><input type="search" id="newsQuery" class="global-news-searchbox" placeholder="Cari berita logistik…" aria-label="Cari berita" maxlength="80" autocomplete="off"><button type="button" class="btn secondary" id="searchNews">Cari</button><label for="newsLanguage" class="hint" style="align-self:center">Bahasa artikel:</label><select id="newsLanguage" aria-label="Pilih bahasa sumber berita"><option value="all">Semua bahasa · Seluruh dunia</option><option value="id">Bahasa Indonesia</option><option value="en">English</option><option value="zh">中文</option><option value="es">Español</option><option value="ar">العربية</option><option value="fr">Français</option></select><button type="button" class="btn secondary" id="refreshNews">↻ Perbarui</button></form>
    <p class="hint" style="width:100%;text-align:right">Filter ini memilih bahasa sumber artikel. Bahasa antarmuka diatur melalui pilihan Bahasa di sidebar.</p>
</header>
<section class="global-news-banner"><strong>🌍 Liputan lintas negara dan bahasa</strong><p>Feed utama menggunakan <a href="https://gnews.io/" target="_blank" rel="noopener noreferrer">GNews API</a> untuk mencari artikel dari media yang dipantau di berbagai negara dan bahasa. Data artikel berasal dari penerbit asli; CargoTrace hanya menampilkan judul, sumber, waktu, dan tautannya.</p></section>
<div id="newsStatus" class="hint" style="margin-bottom:14px" data-feed-url="{{ route('dashboard.berita') }}">Menyiapkan berita global…</div>
<div id="newsList" class="news-grid"></div>
<script>
(function () {
    function startNewsPage() {
        const select = document.getElementById('newsLanguage');
        const status = document.getElementById('newsStatus');
        const list = document.getElementById('newsList');
        const refresh = document.getElementById('refreshNews');
        const searchBtn = document.getElementById('searchNews');
        const queryInput = document.getElementById('newsQuery');

        if (!select || !status || !list || !refresh) return;

        const endpoint = status.dataset.feedUrl;
        let activeController = null;

        function dateLabel(value) {
            if (!value) return 'Tanggal tidak tersedia';
            const date = new Date(value);
            return Number.isNaN(date.getTime())
                ? String(value)
                : date.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
        }

        function currentQuery() {
            return queryInput ? queryInput.value.trim() : '';
        }

        try {
            select.value = localStorage.getItem('cargotrace_news_language') || 'all';
        } catch (e) {}

        async function loadNews() {
            if (activeController) activeController.abort();

            activeController = new AbortController();
            const controller = activeController;
            const timeoutId = window.setTimeout(function () {
                controller.abort();
            }, 12000);

            const keyword = currentQuery();

            status.textContent = keyword
                ? 'Mencari berita “' + keyword + '”…'
                : 'Menghubungi API berita global…';
            list.innerHTML = '<div class="global-news-empty">Mengambil berita dari API sumber berita…</div>';
            refresh.disabled = true;
            if (searchBtn) searchBtn.disabled = true;

            try {
                const response = await fetch(
                    endpoint + '?lang=' + encodeURIComponent(select.value) + '&q=' + encodeURIComponent(keyword),
                    {
                        method: 'GET',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                        cache: 'no-store',
                        signal: controller.signal
                    }
                );

                const data = await response.json().catch(function () { return {}; });
                if (!response.ok) {
                    throw new Error(data.message || 'Server berita gagal merespons (HTTP ' + response.status + ').');
                }

                const articles = Array.isArray(data.berita) ? data.berita : [];
                const shownKeyword = data.kata_kunci || keyword;
                status.textContent = 'Menampilkan ' + articles.length + ' artikel'
                    + (shownKeyword ? ' untuk “' + shownKeyword + '”' : '')
                    + ' · ' + (data.cakupan || data.nama_bahasa || 'Global');

                if (!articles.length) {
                    list.innerHTML = '';
                    const empty = document.createElement('div');
                    empty.className = 'global-news-empty';
                    empty.textContent = shownKeyword
                        ? 'Tidak ada artikel untuk “' + shownKeyword + '”. Coba kata kunci lain atau ubah bahasa artikel.'
                        : 'API belum mengirim artikel. Coba Perbarui beberapa saat lagi.';
                    list.appendChild(empty);
                    return;
                }

                list.innerHTML = '';
                articles.forEach(function (article) {
                    const card = document.createElement('a');
                    card.className = 'news-card global-news-card';
                    card.href = article.link || '#';
                    card.target = '_blank';
                    card.rel = 'noopener noreferrer';

                    if (article.gambar && /^https?:\/\//i.test(article.gambar)) {
                        const image = document.createElement('img');
                        image.loading = 'lazy';
                        image.alt = article.judul || 'Foto berita';
                        image.referrerPolicy = 'no-referrer';
                        image.src = article.gambar;
                        image.onerror = function () { image.remove(); };
                        card.appendChild(image);

                        const credit = document.createElement('small');
                        credit.className = 'global-news-credit';
                        credit.textContent = article.gambar_kredit || article.gambar_sumber || 'Foto asli dari penerbit';
                        card.appendChild(credit);
                    }

                    const body = document.createElement('div');
                    body.className = 'nb';

                    const heading = document.createElement('h3');
                    heading.textContent = article.judul || 'Artikel berita';
                    body.appendChild(heading);

                    const meta = document.createElement('div');
                    meta.className = 'global-news-meta';

                    const source = document.createElement('span');
                    source.className = 'global-news-source';
                    source.textContent = article.sumber || 'Media';
                    meta.appendChild(source);

                    const country = document.createElement('small');
                    country.textContent = article.negara ? ('🌐 ' + article.negara) : '🌐 Sumber global';
                    meta.appendChild(country);

                    const published = document.createElement('small');
                    published.textContent = dateLabel(article.tanggal);
                    meta.appendChild(published);

                    if (article.bahasa) {
                        const language = document.createElement('small');
                        language.textContent = article.bahasa;
                        meta.appendChild(language);
                    }

                    body.appendChild(meta);
                    card.appendChild(body);
                    list.appendChild(card);
                });
            } catch (error) {
                if (error && error.name === 'AbortError') {
                    status.textContent = 'Permintaan berita dihentikan setelah 12 detik.';
                    list.innerHTML = '<div class="global-news-empty">API berita terlalu lambat atau tidak dapat dijangkau. Coba lagi nanti. Halaman sudah berhenti menunggu.</div>';
                } else {
                    status.textContent = error.message || 'Berita global tidak dapat dimuat.';
                    list.innerHTML = '<div class="global-news-empty">Berita belum dapat diambil. Periksa koneksi internet dan coba Perbarui.</div>';
                }
            } finally {
                window.clearTimeout(timeoutId);
                if (activeController === controller) activeController = null;
                refresh.disabled = false;
                if (searchBtn) searchBtn.disabled = false;
            }
        }

        select.addEventListener('change', function () {
            try { localStorage.setItem('cargotrace_news_language', select.value); } catch (e) {}
            loadNews();
        });
        refresh.addEventListener('click', loadNews);
        if (searchBtn) searchBtn.addEventListener('click', loadNews);
        if (queryInput) {
            queryInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    loadNews();
                }
            });
        }
        loadNews();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startNewsPage, { once: true });
    } else {
        startNewsPage();
    }
})();
</script>
@endsection