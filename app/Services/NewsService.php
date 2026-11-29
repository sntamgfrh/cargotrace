<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsService
{
    public const BAHASA = [
        'id' => ['nama' => 'Bahasa Indonesia'],
        'en' => ['nama' => 'English'],
        'zh' => ['nama' => '中文'],
        'es' => ['nama' => 'Español'],
        'ar' => ['nama' => 'العربية'],
        'fr' => ['nama' => 'Français'],
    ];

    private const TOPIK_LOGISTIK = '(logistics OR shipping OR freight OR cargo OR "supply chain" OR port OR container)';

    public function fetch(string $kodeBahasa = 'all', string $kataKunci = ''): array
    {
        if ($kodeBahasa !== 'all' && !array_key_exists($kodeBahasa, self::BAHASA)) {
            $kodeBahasa = 'all';
        }

        $namaBahasa = $kodeBahasa === 'all'
            ? 'Semua bahasa / seluruh dunia'
            : self::BAHASA[$kodeBahasa]['nama'];

        // Bersihkan kata kunci pencarian: tanpa tanda kutip/kurung, spasi dirapikan, maks. 80 karakter.
        $kataKunci = trim((string) preg_replace('/["\'()\\\\]+/u', ' ', $kataKunci));
        $kataKunci = trim((string) preg_replace('/\s+/u', ' ', $kataKunci));
        $kataKunci = mb_substr($kataKunci, 0, 80);

        $cache = Cache::store('file');

        // Hasil pencarian punya cache sendiri agar kuota GNews hemat dan tidak tertukar dengan feed biasa.
        $key = $kataKunci === ''
            ? 'cargotrace_gnews_feed_v1_' . $kodeBahasa
            : 'cargotrace_gnews_search_v1_' . $kodeBahasa . '_' . md5(mb_strtolower($kataKunci));

        $cached = $cache->get($key);
        if (is_array($cached) && count($cached) > 0) {
            return $this->formatResponse($kodeBahasa, $namaBahasa, $cached, $kataKunci);
        }

        $stale = $cache->get($key . '_stale');

        // Hindari permintaan berulang saat pengguna mengganti filter atau menekan Perbarui.
        $allowed = $cache->add(
            'cargotrace_gnews_global_cooldown',
            true,
            now()->addSeconds(5)
        );

        if (!$allowed) {
            return $this->formatResponse($kodeBahasa, $namaBahasa, is_array($stale) ? $stale : [], $kataKunci);
        }

        $apiKey = (string) config('services.gnews.key', '');
        if ($apiKey === '') {
            Log::warning('GNews API Key belum diatur. Tambahkan GNEWS_API_KEY ke file .env.');
            return $this->formatResponse($kodeBahasa, $namaBahasa, is_array($stale) ? $stale : [], $kataKunci);
        }

        try {
            $params = [
                'q' => $kataKunci === ''
                    ? self::TOPIK_LOGISTIK
                    : self::TOPIK_LOGISTIK . ' AND "' . $kataKunci . '"',
                'max' => 10,
                'sortby' => 'publishedAt',
                'nullable' => 'description,image',
                'apikey' => $apiKey,
            ];

            if ($kodeBahasa !== 'all') {
                $params['lang'] = $kodeBahasa;
            }

            $response = Http::acceptJson()
                ->withHeaders(['User-Agent' => 'CargoTrace/1.0'])
                ->connectTimeout(3)
                ->timeout(8)
                ->get('https://gnews.io/api/v4/search', $params);

            if (!$response->successful()) {
                Log::warning('GNews API gagal mengirim berita.', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                return $this->useStale($kodeBahasa, $namaBahasa, $stale, $cache, $key, $kataKunci);
            }

            $payload = $response->json();
            if (!is_array($payload) || !isset($payload['articles']) || !is_array($payload['articles'])) {
                Log::warning('Respons GNews tidak berisi daftar artikel yang valid.');
                return $this->useStale($kodeBahasa, $namaBahasa, $stale, $cache, $key, $kataKunci);
            }

            $articles = [];
            foreach ($payload['articles'] as $article) {
                if (!is_array($article)) {
                    continue;
                }

                $url = trim((string) ($article['url'] ?? ''));
                $title = trim((string) ($article['title'] ?? ''));
                if ($title === '' || !$this->validHttpUrl($url)) {
                    continue;
                }

                $image = trim((string) ($article['image'] ?? ''));
                if (!$this->validHttpUrl($image)) {
                    $image = null;
                }

                $source = is_array($article['source'] ?? null) ? $article['source'] : [];

                $articles[] = [
                    'judul' => $title,
                    'deskripsi' => trim((string) ($article['description'] ?? '')),
                    'link' => $url,
                    // Hanya URL foto artikel yang dikirim GNews/penerbit; tidak membuat gambar pengganti.
                    'gambar' => $image,
                    'gambar_sumber' => $image ? 'Foto artikel dari penerbit' : '',
                    'gambar_kredit' => (string) ($source['name'] ?? ''),
                    'tanggal' => (string) ($article['publishedAt'] ?? ''),
                    'sumber' => (string) ($source['name'] ?? 'Sumber berita'),
                    'negara' => strtoupper((string) ($source['country'] ?? '')),
                    'bahasa' => strtoupper((string) ($article['lang'] ?? $kodeBahasa)),
                ];
            }

            $articles = collect($articles)->unique('link')->values()->all();

            if (count($articles) > 0) {
                $cache->put($key, $articles, now()->addMinutes(15));
                $cache->put($key . '_stale', $articles, now()->addDays(2));

                return $this->formatResponse($kodeBahasa, $namaBahasa, $articles, $kataKunci);
            }

            Log::notice('GNews berhasil merespons tetapi tidak menemukan artikel logistik.', [
                'language' => $kodeBahasa,
                'keyword' => $kataKunci,
                'total_articles' => $payload['totalArticles'] ?? 0,
            ]);
        } catch (\Throwable $error) {
            Log::warning('Permintaan GNews gagal.', ['error' => $error->getMessage()]);
        }

        return $this->useStale($kodeBahasa, $namaBahasa, $stale, $cache, $key, $kataKunci);
    }

    private function useStale(string $kodeBahasa, string $namaBahasa, mixed $stale, $cache, string $key, string $kataKunci = ''): array
    {
        if (is_array($stale) && count($stale) > 0) {
            $cache->put($key, $stale, now()->addMinutes(5));
            return $this->formatResponse($kodeBahasa, $namaBahasa, $stale, $kataKunci);
        }

        return $this->formatResponse($kodeBahasa, $namaBahasa, [], $kataKunci);
    }

    private function formatResponse(string $kodeBahasa, string $namaBahasa, array $berita, string $kataKunci = ''): array
    {
        return [
            'bahasa' => $kodeBahasa,
            'nama_bahasa' => $namaBahasa,
            'kata_kunci' => $kataKunci,
            'cakupan' => 'Berita logistik global · GNews API',
            'berita' => $berita,
        ];
    }

    private function validHttpUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }
}