<style>
/* Widget Google Translate disembunyikan; pemilih bahasa CargoTrace tetap menjadi kontrol utama. */
#google_translate_element{position:fixed!important;left:-10000px!important;top:-10000px!important;width:1px!important;height:1px!important;overflow:hidden!important;opacity:0!important;pointer-events:none!important}
.goog-te-banner-frame,.skiptranslate iframe{display:none!important}
body{top:0!important}
.goog-tooltip,.goog-tooltip:hover{display:none!important}
.goog-text-highlight{background:transparent!important;box-shadow:none!important}
</style>
<div id="google_translate_element" aria-hidden="true"></div>
<script>
(function () {
    const languageSelect = document.getElementById('globalLanguage');
    const dashboardSelect = document.getElementById('systemLanguage');
    const supported = ['id', 'en', 'zh', 'es', 'ar', 'fr'];
    const googleCodes = { id: '', en: 'en', zh: 'zh-CN', es: 'es', ar: 'ar', fr: 'fr' };
    let activeLanguage = 'id';

    function readSavedLanguage() {
        try {
            const saved = localStorage.getItem('cargotrace_language');
            return supported.includes(saved) ? saved : 'id';
        } catch (error) { return 'id'; }
    }

    function applyGoogleLanguage(language) {
        const combo = document.querySelector('.goog-te-combo');
        if (!combo) return false;
        const code = googleCodes[language] ?? '';
        combo.value = code;
        combo.dispatchEvent(new Event('change', { bubbles: true }));
        return true;
    }

    function setLanguage(language) {
        activeLanguage = supported.includes(language) ? language : 'id';
        try { localStorage.setItem('cargotrace_language', activeLanguage); } catch (error) { /* storage optional */ }
        document.documentElement.lang = activeLanguage === 'zh' ? 'zh-CN' : activeLanguage;
        document.documentElement.dir = activeLanguage === 'ar' ? 'rtl' : 'ltr';
        if (languageSelect && languageSelect.value !== activeLanguage) languageSelect.value = activeLanguage;
        if (dashboardSelect && dashboardSelect.value !== activeLanguage) dashboardSelect.value = activeLanguage;
        // Google Translate menerjemahkan seluruh halaman, bukan hanya teks dashboard.
        applyGoogleLanguage(activeLanguage);
    }

    window.googleTranslateElementInit = function () {
        if (!window.google || !google.translate) return;
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'en,zh-CN,es,ar,fr',
            autoDisplay: false,
            multilanguagePage: true
        }, 'google_translate_element');
        // Widget membuat dropdown secara asinkron; terapkan bahasa yang tersimpan setelah siap.
        let attempts = 0;
        const retry = function () {
            attempts++;
            if (applyGoogleLanguage(activeLanguage) || attempts >= 30) return;
            window.setTimeout(retry, 250);
        };
        retry();
    };

    activeLanguage = readSavedLanguage();
    if (languageSelect) {
        languageSelect.value = activeLanguage;
        languageSelect.addEventListener('change', function () { setLanguage(languageSelect.value); });
    }
    if (dashboardSelect) {
        dashboardSelect.value = activeLanguage;
        dashboardSelect.addEventListener('change', function () { setLanguage(dashboardSelect.value); });
    }
    setLanguage(activeLanguage);

    // Muat penerjemah global satu kali di setiap halaman yang memakai layouts.app.
    if (!document.querySelector('script[data-cargotrace-google-translate]')) {
        const script = document.createElement('script');
        script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        script.async = true;
        script.setAttribute('data-cargotrace-google-translate', '1');
        document.head.appendChild(script);
    }
})();
</script>
