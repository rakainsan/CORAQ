<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use Illuminate\Http\Request;

class SensorReadingController extends Controller
{
    public function index()
    {
        return SensorReading::with('sensor')
                ->latest()
                ->take(100)
                ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sensor_id' => 'required|exists:sensors,id',
            'value' => 'required|numeric'
        ]);

        // Deteksi status otomatis
        $sensor = \App\Models\Sensor::find($request->sensor_id);
        $status = 'normal';

        if ($request->value >= $sensor->danger_threshold) {
            $status = 'danger';
        } elseif ($request->value >= $sensor->warning_threshold) {
            $status = 'warning';
        }

        return SensorReading::create([
            'sensor_id' => $request->sensor_id,
            'value' => $request->value,
            'status' => $status
        ]);
    }
}
