<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiShipmentController;
use App\Http\Controllers\Api\ApiReferenceController;

Route::post('/register', [ApiAuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('api.token')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/carriers', [ApiReferenceController::class, 'carriers']);
    Route::post('/carriers', [ApiReferenceController::class, 'storeCarrier']);
    Route::get('/locations', [ApiReferenceController::class, 'locations']);
    Route::post('/locations', [ApiReferenceController::class, 'storeLocation']);
    Route::get('/geocode', [ApiReferenceController::class, 'geocode']);
    Route::get('/notifications', [ApiReferenceController::class, 'notifications']);
    Route::get('/audit-logs', [ApiReferenceController::class, 'auditLogs']);
    Route::get('/user', [ApiAuthController::class, 'user']);

    Route::get('/shipments', [ApiShipmentController::class, 'index']);
    Route::post('/shipments', [ApiShipmentController::class, 'store']);
    Route::get('/shipments/{shipment}', [ApiShipmentController::class, 'show']);
    Route::put('/shipments/{shipment}', [ApiShipmentController::class, 'update']);
    Route::patch('/shipments/{shipment}', [ApiShipmentController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ApiShipmentController::class, 'destroy']);

    Route::get('/shipments/{shipment}/items', [ApiShipmentController::class, 'items']);
    Route::post('/shipments/{shipment}/items', [ApiShipmentController::class, 'addItem']);
    Route::get('/shipments/{shipment}/tracking', [ApiShipmentController::class, 'tracking']);
    Route::post('/shipments/{shipment}/tracking', [ApiShipmentController::class, 'addTracking']);

    Route::get('/shipments/{shipment}/exceptions', [ApiShipmentController::class, 'exceptions']);
    Route::post('/shipments/{shipment}/exceptions', [ApiShipmentController::class, 'addException']);
    Route::patch('/exceptions/{exception}', [ApiShipmentController::class, 'updateException']);
});
