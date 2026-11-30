<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\AdminPemesananController;
use App\Http\Controllers\AdminFakturController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\RutePengirimanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelacakanController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\GeocodingController;


// ==========================================
// LOGIN TERPISAH: ADMINISTRATOR, OPERATOR, CUSTOMER
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/administrator/login', fn () => app(AuthController::class)->showLoginForm('administrator'))
        ->name('administrator.login');

    Route::post('/administrator/login', [AuthController::class, 'loginAdministrator'])
        ->middleware('throttle:5,1')
        ->name('administrator.login.store');

    Route::get('/operator/login', fn () => app(AuthController::class)->showLoginForm('operator_logistik'))
        ->name('operator.login');

    Route::post('/operator/login', [AuthController::class, 'loginOperator'])
        ->middleware('throttle:5,1')
        ->name('operator.login.store');

    Route::get('/customer/login', fn () => app(AuthController::class)->showLoginForm('pelanggan'))
        ->name('customer.login');

    Route::post('/customer/login', [AuthController::class, 'loginCustomer'])
        ->middleware('throttle:5,1')
        ->name('customer.login.store');
});


// ==========================================
// CUSTOMER - HANYA DATA PENGIRIMAN MILIK SENDIRI
// ==========================================
Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        $c = \App\Http\Controllers\CustomerPengirimanController::class;

        Route::get('/dashboard', [$c, 'dashboard'])
            ->name('dashboard');

        Route::post('/notifikasi/dibaca', [$c, 'markNotificationsRead'])
            ->name('notifications.read');

        Route::get('/pengiriman', [$c, 'index'])
            ->name('pengiriman.index');

        Route::get('/pengiriman/{id}', [$c, 'show'])
            ->whereNumber('id')
            ->name('pengiriman.show');

        Route::get('/pelacakan', [$c, 'pelacakan'])
            ->name('pelacakan');

        Route::get('/riwayat', [$c, 'riwayat'])
            ->name('riwayat');

        Route::get('/kendala', [$c, 'kendala'])
            ->name('kendala');

        Route::get('/profil', [$c, 'profil'])
            ->name('profil');

        Route::put('/profil', [$c, 'updateProfil'])
            ->name('profil.update');
    });


// ==========================================
// OPERATOR - HALAMAN SENDIRI
// ==========================================
Route::middleware(['auth', 'role:operator_logistik'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {

        $o = \App\Http\Controllers\OperatorController::class;

        Route::get('/dashboard', [$o, 'dashboard'])
            ->name('dashboard');

        Route::post('/notifikasi/dibaca', [$o, 'markNotificationsRead'])
            ->name('notifications.read');

        Route::get('/pengiriman', [$o, 'pengirimanIndex'])
            ->name('pengiriman.index');

        Route::get('/pengiriman/tambah', [$o, 'pengirimanCreate'])
            ->name('pengiriman.create');

        Route::post('/pengiriman', [PengirimanController::class, 'store'])
            ->name('pengiriman.store');

        Route::get('/pengiriman/{pengiriman}', [$o, 'pengirimanShow'])
            ->whereNumber('pengiriman')
            ->name('pengiriman.show');

        Route::get('/pelacakan', [$o, 'pelacakan'])
            ->name('pelacakan');

        Route::get('/kendala', [$o, 'kendalaIndex'])
            ->name('kendala.index');

        Route::get('/peta', [$o, 'peta'])
            ->name('peta');
    });


// ==========================================
// DASHBOARD ADMINISTRATOR
// ==========================================
Route::get('/', fn () => redirect()->route('login'));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:administrator'])
    ->name('dashboard');

Route::post('/admin/notifikasi/dibaca', [DashboardController::class, 'markNotificationsRead'])
    ->middleware(['auth', 'role:administrator'])
    ->name('admin.notifications.read');


// ==========================================
// PELACAKAN ADMINISTRATOR
// ==========================================
Route::get('/pelacakan', [PelacakanController::class, 'index'])
    ->middleware(['auth', 'role:administrator'])
    ->name('pelacakan.index');


// ==========================================
// DATA LOKASI - ADMINISTRATOR
// ==========================================

Route::resource('carriers', CarrierController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:administrator']);


// ==========================================
// GEOCODING - PENCARIAN DAN DETEKSI LOKASI
// ==========================================
Route::middleware(['auth', 'role:administrator'])
    ->prefix('geocoding')
    ->name('geocoding.')
    ->group(function () {

        Route::get('/search', [GeocodingController::class, 'search'])
            ->name('search');

        Route::get('/reverse', [GeocodingController::class, 'reverse'])
            ->name('reverse');
    });


Route::resource('gudang', LokasiController::class)
    ->parameters(['gudang' => 'lokasi'])
    ->except(['show'])
    ->middleware(['auth', 'role:administrator']);


// ==========================================
// RUTE PENGIRIMAN - ADMINISTRATOR
// ==========================================
Route::resource('rute-pengiriman', RutePengirimanController::class)
    ->parameters(['rute-pengiriman' => 'rute_pengiriman'])
    ->except(['show'])
    ->middleware(['auth', 'role:administrator']);


// ==========================================
// BERITA LOGISTIK GLOBAL (GDELT DOC API)
// ==========================================
Route::get('/dashboard/berita', [BeritaController::class, 'feed'])
    ->middleware('auth')
    ->name('dashboard.berita');

Route::get('/berita', [BeritaController::class, 'index'])
    ->middleware('auth')
    ->name('berita.index');


// ==========================================
// LOGOUT
// ==========================================
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// PENGIRIMAN ADMINISTRATOR
// ==========================================
Route::middleware(['auth', 'role:administrator'])->group(function () {

    Route::get('/pengiriman', [PengirimanController::class, 'index'])
        ->name('pengiriman.index');

    Route::get('/pengiriman/tambah', [PengirimanController::class, 'create'])
        ->name('pengiriman.create');

    Route::post('/pengiriman', [PengirimanController::class, 'store'])
        ->name('pengiriman.store');

    Route::get('/pengiriman/{pengiriman}', [PengirimanController::class, 'show'])
        ->name('pengiriman.show');

    // Menghapus pengiriman - khusus administrator
    Route::delete('/pengiriman/{pengiriman}', [PengirimanController::class, 'destroy'])
        ->whereNumber('pengiriman')
        ->name('pengiriman.destroy');
});


// ==========================================
// AKSI BERSAMA ADMINISTRATOR DAN OPERATOR
// ==========================================
Route::middleware(['auth', 'role:administrator,operator_logistik'])->group(function () {

    Route::patch('/pengiriman/{pengiriman}', [
        \App\Http\Controllers\ShipmentOperationsController::class,
        'update'
    ])->whereNumber('pengiriman')
        ->name('pengiriman.update');

    Route::post('/pengiriman/{pengiriman}/tracking', [
        \App\Http\Controllers\ShipmentOperationsController::class,
        'storeTracking'
    ])->name('pengiriman.tracking.store');

    Route::post('/pengiriman/{pengiriman}/exceptions', [
        \App\Http\Controllers\ShipmentOperationsController::class,
        'storeException'
    ])->name('pengiriman.exceptions.store');

    Route::patch('/exceptions/{exception}', [
        \App\Http\Controllers\ShipmentOperationsController::class,
        'updateException'
    ])->name('exceptions.update');

    // Armada: admin dan operator boleh melihat daftar dan menugaskan armada
    Route::get('/armada', [ArmadaController::class, 'index'])
        ->name('armada.index');

    Route::post('/armada/penugasan', [ArmadaController::class, 'storePenugasan'])
        ->name('armada.penugasan.store');
});


// ==========================================
// ADMINISTRATOR SAJA: MASTER DATA DAN LAPORAN
// ==========================================
Route::middleware(['auth', 'role:administrator'])->group(function () {

    // Tambah, ubah, dan hapus armada hanya untuk administrator
    Route::resource('armada', ArmadaController::class)
        ->except(['show', 'index']);

    Route::resource('users', UserController::class)
        ->except(['show']);

    Route::get('/admin/pemesanan', [AdminPemesananController::class, 'index'])
        ->name('admin.pemesanan.index');

    Route::get('/admin/pemesanan/{pengiriman}', [AdminPemesananController::class, 'show'])
        ->name('admin.pemesanan.show');

    Route::get('/admin/faktur', [AdminFakturController::class, 'index'])
        ->name('admin.faktur.index');

    Route::get('/admin/faktur/{pengiriman}', [AdminFakturController::class, 'show'])
        ->name('admin.faktur.show');

    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan.index');
});
