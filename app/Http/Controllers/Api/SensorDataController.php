<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sensor;
use App\Models\SensorReading;

class SensorDataController extends Controller
{
    /**
     * Ambil data sensor terakhir + 10 data terakhir untuk chart
     */
    public function getLatestReadings()
    {
        // Ambil semua sensor
        $sensors = Sensor::all();

        $data = $sensors->map(function($sensor){
            // Ambil 10 data terakhir
            $readings = SensorReading::where('sensor_id', $sensor->id)
                ->latest()
                ->take(10)
                ->get(['value', 'created_at']) // ambil value + waktu
                ->map(function($r){
                    return [
                        'value' => $r->value,
                        'created_at' => $r->created_at->toDateTimeString(),
                    ];
                });

            return [
                'id' => $sensor->id,
                'bak' => $sensor->bak,
                'type' => $sensor->type,
                'name' => $sensor->nama,
                'readings' => $readings,
                'latest' => $readings[0] ?? null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Endpoint untuk menyimpan data baru
     */
    public function storeReading(Request $request)
    {
        $request->validate([
            'sensor_id' => 'required|exists:sensors,id',
            'value' => 'required|numeric',
        ]);

        $reading = SensorReading::create([
            'sensor_id' => $request->sensor_id,
            'value' => $request->value
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $reading
        ]);
    }
}
