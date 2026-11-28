<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeocodingController extends Controller
{
    /**
     * Pencarian lokasi:
     * 1. Geoapify (utama)
     * 2. Photon (cadangan)
     * 3. Open-Meteo (cadangan terakhir)
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:180'],
        ]);

        $query = trim($validated['q']);

        // 1. Geoapify sebagai layanan utama.
        $apiKey = config('services.geoapify.key');

        if (!empty($apiKey)) {
            try {
                $cacheKey = 'cargotrace.geocoding.geoapify.'
                    . hash('sha256', mb_strtolower($query));

                $features = Cache::remember(
                    $cacheKey,
                    now()->addHours(12),
                    function () use ($query, $apiKey) {
                        $response = Http::acceptJson()
                            ->connectTimeout(5)
                            ->timeout(12)
                            ->retry(1, 300)
                            ->get(
                                'https://api.geoapify.com/v1/geocode/search',
                                [
                                    'text' => $query,
                                    'limit' => 5,
                                    'lang' => 'id',
                                    'apiKey' => $apiKey,
                                ]
                            );

                        $response->throw();

                        $payload = $response->json();

                        $features = $payload['features'] ?? [];

                        if (!is_array($features)) {
                            return [];
                        }

                        $features = array_slice($features, 0, 5);

                        foreach ($features as &$feature) {
                            if (isset($feature['properties'])) {
                                $feature['properties']['source'] = 'Geoapify';
                            }
                        }

                        unset($feature);

                        return $features;
                    }
                );

                if (!empty($features)) {
                    return response()->json([
                        'features' => $features,
                        'provider' => 'Geoapify',
                        'message' => 'Hasil pencarian berasal dari Geoapify.',
                    ]);
                }
            } catch (Throwable $exception) {
                Log::warning('Geoapify geocoding search failed.', [
                    'query' => $query,
                    'error' => $exception->getMessage(),
                ]);
            }
        } else {
            Log::warning('Geoapify API key belum diatur.');
        }

        // 2. Photon sebagai layanan cadangan.
        try {
            $cacheKey = 'cargotrace.geocoding.photon.'
                . hash('sha256', mb_strtolower($query));

            $features = Cache::remember(
                $cacheKey,
                now()->addHours(12),
                function () use ($query) {
                    $response = Http::acceptJson()
                        ->withUserAgent('CargoTrace/1.0 (location search)')
                        ->connectTimeout(5)
                        ->timeout(12)
                        ->retry(1, 300)
                        ->get('https://photon.komoot.io/api/', [
                            'q' => $query,
                            'limit' => 5,
                            'lang' => 'id',
                        ]);

                    $response->throw();

                    $payload = $response->json();

                    return is_array($payload['features'] ?? null)
                        ? array_slice($payload['features'], 0, 5)
                        : [];
                }
            );

            if (!empty($features)) {
                return response()->json([
                    'features' => $features,
                    'provider' => 'Photon',
                    'message' => 'Geoapify tidak memberikan hasil. Pencarian menggunakan Photon.',
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Photon geocoding search failed.', [
                'query' => $query,
                'error' => $exception->getMessage(),
            ]);
        }

        // 3. Open-Meteo sebagai cadangan terakhir.
        try {
            $fallbackFeatures = $this->searchOpenMeteo($query);

            if (!empty($fallbackFeatures)) {
                return response()->json([
                    'features' => $fallbackFeatures,
                    'provider' => 'Open-Meteo',
                    'message' => 'Hasil cadangan berasal dari pencarian kota atau wilayah Open-Meteo. Pastikan titik lokasi sesuai.',
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Open-Meteo geocoding fallback failed.', [
                'query' => $query,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'features' => [],
            'provider' => 'unavailable',
            'message' => 'Layanan geocoding tidak dapat dihubungi atau lokasi tidak ditemukan. Coba nama lokasi lain atau isi koordinat secara manual.',
        ], 502);
    }

    /**
     * Mencari nama alamat berdasarkan koordinat.
     * 1. Geoapify
     * 2. Photon sebagai cadangan
     */
    public function reverse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $latitude = (float) $validated['lat'];
        $longitude = (float) $validated['lon'];

        $cacheKey = 'cargotrace.geocoding.reverse.geoapify.'
            . md5(
                number_format($latitude, 5, '.', '')
                . '|'
                . number_format($longitude, 5, '.', '')
            );

        $apiKey = config('services.geoapify.key');

        // 1. Geoapify reverse geocoding.
        if (!empty($apiKey)) {
            try {
                $features = Cache::remember(
                    $cacheKey,
                    now()->addDays(7),
                    function () use ($latitude, $longitude, $apiKey) {
                        $response = Http::acceptJson()
                            ->connectTimeout(5)
                            ->timeout(12)
                            ->retry(1, 300)
                            ->get(
                                'https://api.geoapify.com/v1/geocode/reverse',
                                [
                                    'lat' => $latitude,
                                    'lon' => $longitude,
                                    'lang' => 'id',
                                    'apiKey' => $apiKey,
                                ]
                            );

                        $response->throw();

                        $payload = $response->json();

                        $features = $payload['features'] ?? [];

                        if (!is_array($features)) {
                            return [];
                        }

                        $features = array_slice($features, 0, 1);

                        foreach ($features as &$feature) {
                            if (isset($feature['properties'])) {
                                $feature['properties']['source'] = 'Geoapify';
                            }
                        }

                        unset($feature);

                        return $features;
                    }
                );

                if (!empty($features)) {
                    return response()->json([
                        'features' => $features,
                        'provider' => 'Geoapify',
                    ]);
                }
            } catch (Throwable $exception) {
                Log::warning('Geoapify reverse geocoding failed.', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        // 2. Photon sebagai layanan cadangan.
        try {
            $photonCacheKey = 'cargotrace.geocoding.reverse.photon.'
                . md5(
                    number_format($latitude, 5, '.', '')
                    . '|'
                    . number_format($longitude, 5, '.', '')
                );

            $features = Cache::remember(
                $photonCacheKey,
                now()->addDays(7),
                function () use ($latitude, $longitude) {
                    $response = Http::acceptJson()
                        ->withUserAgent('CargoTrace/1.0 (reverse location lookup)')
                        ->connectTimeout(5)
                        ->timeout(12)
                        ->retry(1, 300)
                        ->get('https://photon.komoot.io/reverse', [
                            'lat' => $latitude,
                            'lon' => $longitude,
                            'lang' => 'id',
                        ]);

                    $response->throw();

                    $payload = $response->json();

                    return is_array($payload['features'] ?? null)
                        ? array_slice($payload['features'], 0, 1)
                        : [];
                }
            );

            if (!empty($features)) {
                return response()->json([
                    'features' => $features,
                    'provider' => 'Photon',
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Photon reverse geocoding failed.', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'features' => [],
            'provider' => 'unavailable',
            'message' => 'Koordinat sudah diperbarui, tetapi nama alamat belum dapat dimuat. Kamu tetap bisa mengisi alamat secara manual.',
        ], 502);
    }

    /**
     * Cadangan pencarian kota dan wilayah menggunakan Open-Meteo.
     * Format hasil disesuaikan dengan GeoJSON yang digunakan Leaflet.
     */
    private function searchOpenMeteo(string $query): array
    {
        $cleaned = preg_replace(
            '/\b(pelabuhan|port|harbour|harbor|bandara|airport|terminal|gudang|warehouse)\b/iu',
            '',
            $query
        );

        $parts = array_values(array_filter(
            array_map('trim', explode(',', (string) $cleaned))
        ));

        $terms = array_values(array_unique(array_filter([
            trim((string) $cleaned),
            $parts[0] ?? null,
            $parts[1] ?? null,
        ])));

        $allFeatures = [];
        $seen = [];

        foreach (array_slice($terms, 0, 3) as $term) {
            if (mb_strlen($term) < 2) {
                continue;
            }

            $key = 'cargotrace.geocoding.openmeteo.'
                . hash('sha256', mb_strtolower($term));

            $results = Cache::remember(
                $key,
                now()->addDays(2),
                function () use ($term) {
                    $response = Http::acceptJson()
                        ->withUserAgent('CargoTrace/1.0 (city geocoding fallback)')
                        ->connectTimeout(5)
                        ->timeout(10)
                        ->retry(1, 300)
                        ->get(
                            'https://geocoding-api.open-meteo.com/v1/search',
                            [
                                'name' => $term,
                                'count' => 5,
                                'language' => 'id',
                                'format' => 'json',
                            ]
                        );

                    $response->throw();

                    $payload = $response->json();

                    return is_array($payload['results'] ?? null)
                        ? array_slice($payload['results'], 0, 5)
                        : [];
                }
            );

            foreach ($results as $result) {
                if (!isset($result['latitude'], $result['longitude'])) {
                    continue;
                }

                $coordinateKey = $result['latitude']
                    . '|'
                    . $result['longitude'];

                if (isset($seen[$coordinateKey])) {
                    continue;
                }

                $seen[$coordinateKey] = true;

                $name = $result['name'] ?? 'Lokasi';

                $allFeatures[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'name' => $name,
                        'city' => $name,
                        'state' => $result['admin1'] ?? null,
                        'country' => $result['country'] ?? null,
                        'countrycode' => $result['country_code'] ?? null,
                        'source' => 'Open-Meteo/GeoNames',
                    ],
                    'geometry' => [
                        'type' => 'Point',
                        'coordinates' => [
                            (float) $result['longitude'],
                            (float) $result['latitude'],
                        ],
                    ],
                ];
            }

            if (count($allFeatures) >= 5) {
                break;
            }
        }

        return array_slice($allFeatures, 0, 5);
    }
}
