<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BeritaController extends Controller
{
    public function index()
    {
        return view('berita.index');
    }

    public function feed(Request $request, NewsService $news)
    {
        try {
            return response()->json($news->fetch(
                (string) $request->query('lang', 'all'),
                (string) $request->query('q', '')
            ));
        } catch (\Throwable $exception) {
            Log::warning('Gagal mengambil berita global CargoTrace', ['error' => $exception->getMessage()]);

            return response()->json([
                'message' => 'Tidak dapat mengambil berita global saat ini. Coba lagi nanti.',
                'detail' => config('app.debug') ? $exception->getMessage() : null,
            ], 503);
        }
    }
}