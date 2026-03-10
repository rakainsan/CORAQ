<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\SensorDataController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Api\ProductionLogController;
use App\Http\Controllers\PredictionController; // <-- ini yang kamu pilih

Route::prefix('v1')->group(function () {

    // =================== SENSOR DATA ===================
    // Ambil data terakhir + 10 data terakhir per sensor (untuk chart)
    Route::get('sensor-data', [SensorDataController::class, 'getLatestReadings']);

    // Simpan data sensor baru
    Route::post('sensor-data', [SensorDataController::class, 'storeReading']);

    // Data tren grafik (Harian, Mingguan, Bulanan)
    Route::get('sensor-trend', [SensorDataController::class, 'getTrendData']);

    // Data historis sensor
    Route::get('sensor-history', [HistoryController::class, 'getSensorHistory']);



    // =================== PREDICTION (ML API) ===================
    // Kirim data ke ML untuk memproses prediksi
    

    // Ambil semua riwayat prediksi
    Route::get('prediction-history', [PredictionController::class, 'history']);

    // Ambil prediksi terbaru atau summary prediksi
    

    Route::match(['GET', 'POST'], 'predict', [PredictionController::class, 'getPredictions']);

    // =================== PRODUCTION LOG ===================
    Route::get('production-logs', [ProductionLogController::class, 'index']);
    Route::get('production-stats', [ProductionLogController::class, 'stats']);
});


// =================== FALLBACK ===================
Route::fallback(function () {
    return response()->json([
        'message' => 'Endpoint not found'
    ], 404);
});
