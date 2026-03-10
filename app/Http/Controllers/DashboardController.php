<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data sensor terbaru KHUSUS DARI BAK 4 (Output terakhir)
        $latestSensors = SensorReading::with('sensor')
            ->join('sensors', 'sensor_readings.sensor_id', '=', 'sensors.id')
            ->where('sensors.bak', 4)
            ->select(
                'sensor_readings.value',
                'sensor_readings.created_at',
                'sensors.nama',
                'sensors.type'
            )
            ->orderBy('sensor_readings.created_at', 'desc')
            ->get()
            ->unique('type');

        // Ambil sensor berdasarkan tipe
        $ph = $latestSensors->firstWhere('type', 'pH');
        $turbidity = $latestSensors->firstWhere('type', 'turbidity');
        $temperature = $latestSensors->firstWhere('type', 'temperature');

        // 🔥 Ambil waktu update terakhir
        $lastUpdate = null;
        if ($latestSensors->isNotEmpty()) {
            $lastUpdate = $latestSensors->max('created_at');
        }

        // Default status (Asumsi semua Normal)
        $status = "Normal";
        $color = "green";
        $recommendation = "Sistem penyaringan berjalan optimal. Kualitas buangan air (output) terpantau stabil. Lanjutkan pengawasan rutin.";

        // Hitung Kategori Berdasarkan Logika Tiers
        // ===========================================
        $isDanger = false;
        $isWarning = false;

        // 1. Cek Kategori BAHAYA (DANGER)
        if (
            ($ph && ($ph->value < 6 || $ph->value > 9)) || // pH di luar 6-9
            ($turbidity && $turbidity->value > 9) || // keruh ekstrem
            ($temperature && $temperature->value >= 50) // sangat panas
        ) {
            $isDanger = true;
        }
        // 2. Cek Kategori PERINGATAN (WARNING)
        elseif (
            ($ph && ($ph->value < 6.5 || $ph->value > 8.5)) || // pH mendekati batas
            ($turbidity && $turbidity->value > 5 && $turbidity->value <= 9) || // agak keruh
            ($temperature && $temperature->value > 31 && $temperature->value < 50) // suhu hangat/panas
        ) {
            $isWarning = true;
        }

        // Terapkan Status & Rekomendasi
        if ($isDanger) {
            $status = "Bahaya";
            $color = "red";
            $recommendation = "BAHAYA PENCEMARAN! Segera hentikan pembuangan output. Periksa fungsi injeksi kimia netralisir di Bak 3 dan filtrasi.";
        } 
        elseif ($isWarning) {
            $status = "Waspada";
            $color = "yellow";
            $recommendation = "Peringatan! Terdeteksi parameter mendekati ambang batas aman. Segera lakukan pengecekan fisik kejernihan atau suhu di Bak 4.";
        }

        return view('dashboard', compact(
            'latestSensors',
            'ph',
            'turbidity',
            'temperature',
            'status',
            'color',
            'recommendation',
            'lastUpdate'
        ));
    }
}