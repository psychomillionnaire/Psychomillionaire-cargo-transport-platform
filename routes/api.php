<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ShipmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [RegisteredUserController::class, 'register']);
Route::post('/login', [RegisteredUserController::class, 'login']);

// Route Management
Route::get('/routes', [RouteController::class, 'index']);
Route::get('/routes/china-tanzania', [RouteController::class, 'chinaToTanzania']);
Route::get('/routes/{id}', [RouteController::class, 'show']);
Route::post('/routes', [RouteController::class, 'store']);
Route::put('/routes/{id}', [RouteController::class, 'update']);
Route::delete('/routes/{id}', [RouteController::class, 'destroy']);

// Pricing Management
Route::get('/pricing', [PricingController::class, 'index']);
Route::post('/pricing/calculate', [PricingController::class, 'calculatePrice']);
Route::post('/pricing', [PricingController::class, 'store']);

// Shipment Management
Route::post('/shipments', [ShipmentController::class, 'create']);
Route::get('/shipments/track/{trackingNumber}', [ShipmentController::class, 'track']);
Route::get('/shipments/user/{userId}', [ShipmentController::class, 'getUserShipments']);
Route::put('/shipments/{id}/status', [ShipmentController::class, 'updateStatus']);
