<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\SensorDataController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Api\ProductionLogController;
use App\Http\Controllers\Api\PredictionController;  

Route::prefix('v1')->group(function () {

    // =================== SENSOR DATA ===================
    Route::get('sensor-data', [SensorDataController::class, 'getLatestReadings']);
    Route::post('sensor-data', [SensorDataController::class, 'storeReading']);
    Route::get('sensor-trend', [SensorDataController::class, 'getTrendData']);
    Route::get('sensor-history', [HistoryController::class, 'getSensorHistory']);

    // =================== PREDICTION (ML API) ===================
    Route::post('predict', [PredictionController::class, 'predict']); 
    Route::get('prediction-history', [PredictionController::class, 'history']);

    // =================== PRODUCTION LOG ===================
    Route::get('production-logs', [ProductionLogController::class, 'index']);
    Route::get('production-stats', [ProductionLogController::class, 'stats']);
});

// =================== FALLBACK ===================
Route::fallback(function () {
    return response()->json(['message' => 'Endpoint not found'], 404);
});