<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data sensor terbaru per tipe
        $latestSensors = SensorReading::with('sensor')
            ->join('sensors', 'sensor_readings.sensor_id', '=', 'sensors.id')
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

        // 🔥 Ambil waktu update terakhir dari seluruh sensor
        $lastUpdate = SensorReading::max('created_at');

        // Default status
        $status = "Aman";
        $color = "green";

        // Cek kondisi bahaya
        if (
            ($ph && ($ph->value < 7 || $ph->value > 9)) ||
            ($turbidity && $turbidity->value > 9) ||
            ($temperature && $temperature->value > 50)
        ) {
            $status = "Bahaya";
            $color = "red";
        }

        return view('dashboard', compact(
            'ph',
            'turbidity',
            'temperature',
            'status',
            'color',
            'lastUpdate'
        ));
    }
}