<style>
.ct-news-preview-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:11px}
.ct-news-preview-card{display:flex;flex-direction:column;overflow:hidden;padding:0;border:1px solid var(--border);border-radius:11px;background:var(--panel2);min-height:190px;transition:transform .18s,border-color .18s}
.ct-news-preview-card img{display:block;width:100%;height:112px;object-fit:cover;background:#10233e}
.ct-news-preview-card .ct-news-preview-copy{padding:11px 13px}
.ct-news-preview-card strong{display:block;font-size:10px;line-height:1.55;color:var(--text);font-weight:700}
.ct-news-preview-card small{display:block;font-size:8px;color:var(--muted);margin-top:8px}
.ct-news-preview-card:hover{transform:translateY(-2px);border-color:var(--blue)}
@media(max-width:900px){.ct-news-preview-grid{grid-template-columns:1fr}}
</style>
<section class="panel" id="ctGlobalNewsPreview">
    <div class="panel-head"><div><h2>🌍 Berita Logistik Seluruh Dunia</h2><p>Informasi rantai pasok, pengiriman, pelabuhan, dan transportasi dari berbagai negara</p></div><a class="btn secondary sm" href="{{ route('berita.index') }}">Lihat semua berita →</a></div>
    <div class="panel-body"><div class="ct-news-preview-grid" id="ctGlobalNewsItems"><div class="hint">Memuat berita global…</div></div><p class="hint" id="ctGlobalNewsStatus" style="margin-top:12px">Sumber: GDELT · tautan menuju penerbit asli</p></div>
</section>
<script>
(function(){
    const list=document.getElementById('ctGlobalNewsItems');
    const status=document.getElementById('ctGlobalNewsStatus');
    if(!list||list.dataset.loaded==='1')return;
    list.dataset.loaded='1';
    fetch(@json(route('dashboard.berita'))+'?lang=all',{headers:{'Accept':'application/json'}})
    .then(function(response){if(!response.ok)throw new Error('Feed berita tidak tersedia.');return response.json();})
    .then(function(data){
        const items=Array.isArray(data.berita)?data.berita.slice(0,3):[];
        list.innerHTML='';
        if(!items.length){list.textContent='Belum ada berita global yang tersedia.';return;}
        const photos=[
            'https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1578575437130-527287d4a7d0?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=900&q=80'
        ];
        items.forEach(function(item,index){
            const link=document.createElement('a');link.className='ct-news-preview-card';link.href=item.link;link.target='_blank';link.rel='noopener noreferrer';
            const image=document.createElement('img');image.loading='lazy';image.alt='Foto berita logistik';image.referrerPolicy='no-referrer';
            image.src=(item.gambar&&/^https?:\/\//i.test(item.gambar))?item.gambar:photos[index%photos.length];
            image.onerror=function(){if(image.dataset.fallback==='1')return;image.dataset.fallback='1';image.src=photos[index%photos.length];};
            const copy=document.createElement('div');copy.className='ct-news-preview-copy';
            const heading=document.createElement('strong');heading.textContent=item.judul||'Berita logistik';
            const meta=document.createElement('small');meta.textContent=(item.sumber||'Media')+(item.negara?' · '+item.negara:'');
            copy.append(heading,meta);link.append(image,copy);list.appendChild(link);
        });
        if(status)status.textContent='Feed global · '+items.length+' berita terbaru ditampilkan · '+(data.cakupan||'berbagai sumber media dunia');
    })
    .catch(function(){list.textContent='Berita global tidak dapat dimuat sekarang. Buka halaman Berita untuk mencoba kembali.';});
})();
</script>
