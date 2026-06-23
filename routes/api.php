<?php

use App\Http\Controllers\Api\DeviceWeightController;
use App\Http\Controllers\Api\GrowthMeasurementApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| IoT Device API Routes
|--------------------------------------------------------------------------
|
| These routes are intended for IoT devices such as the ESP8266 + HX711
| weight scale. The DeviceApiKeyMiddleware provides additional security.
|
*/

// Device measurement endpoint (accepts weight, height, MUAC from IoT devices)
Route::match(['get', 'post'], '/device/weight', [DeviceWeightController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Child Measurement History API Routes
|--------------------------------------------------------------------------
|
| Endpoints for retrieving growth measurement history for a specific child.
| These are used by the measurement history page.
|
*/

// Get the latest device weight for a specific child (from ESP8266 scale)
Route::get('/device/latest-weight', [\App\Http\Controllers\Api\LatestWeightController::class, 'latest']);

// Get all growth measurements for a specific child
Route::get('/children/{child}/measurements', [GrowthMeasurementApiController::class, 'childMeasurements']);
