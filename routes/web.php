<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SensorManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// =============================
// Route Autentikasi
// =============================
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.attempt');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/prediction', [PredictionController::class, 'index']);
    Route::post('/prediction', [PredictionController::class, 'predict'])->name('predict');
});

// Default redirect -> ke login page
Route::get('/', function () {
    return redirect()->route('login');
});

// =============================
// Route untuk Pemilik Industri
// =============================
Route::middleware(['auth', 'role:pemilik_industri'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');
    Route::get('/prediction', [PredictionController::class, 'index'])->name('prediction');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');

    // Print history
    Route::get('/history/sensor/print', [HistoryController::class, 'printSensorHistory'])
        ->name('history.sensor.print');
    Route::get('/history/prediction/print', [HistoryController::class, 'printPredictionHistory'])
        ->name('history.prediction.print');
});

// =============================
// Route untuk Admin
// =============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Manajemen Akun
    Route::resource('users', UserManagementController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy'
    ]);

    // Manajemen Sensor
    Route::resource('sensors', SensorManagementController::class)->names([
        'index' => 'admin.sensors.index',
        'create' => 'admin.sensors.create',
        'store' => 'admin.sensors.store',
        'edit' => 'admin.sensors.edit',
        'update' => 'admin.sensors.update',
        'destroy' => 'admin.sensors.destroy'
    ]);
});

// =============================
// API untuk data
// =============================
Route::middleware('auth')->group(function () {
    Route::get('/get-sensor-history', [HistoryController::class, 'getSensorHistory']);
    Route::get('/get-prediction-history', [HistoryController::class, 'getPredictionHistory']);
});

// =============================
// Route Settings (untuk semua user login)
// =============================
Route::middleware('auth')->controller(SettingsController::class)->group(function () {
    Route::get('/settings', 'index')->name('settings');
    Route::put('/settings/profile', 'updateProfile')->name('settings.profile.update');
    Route::put('/settings/password', 'updatePassword')->name('settings.password.update');
});
