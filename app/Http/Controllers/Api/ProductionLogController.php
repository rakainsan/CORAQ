<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductionLog;
use App\Models\SensorParameterLog;
use Illuminate\Http\Request;

class ProductionLogController extends Controller
{
    // ProductionLogController.php
    public function index(Request $request)
    {
        $query = ProductionLog::query();

        // Filter berdasarkan days (untuk monitoring)
        if ($request->has('days')) {
            $query->where('production_date', '>=', now()->subDays($request->days))
                ->orderBy('production_date');
        }

        // Filter berdasarkan bulan/tahun (untuk prediksi)
        if ($request->has('month')) {
            $query->whereMonth('production_date', $request->month);
        }
        if ($request->has('year')) {
            $query->whereYear('production_date', $request->year);
        }

        // Ambil data sensor jika diperlukan (untuk monitoring)
        $withSensors = $request->get('with_sensors', false);

        $logs = $query->get();

        if ($withSensors) {
            $days = $request->get('days', 30);
            $phValues = SensorParameterLog::getHistoricalData('pH', $days);
            $turbidityValues = SensorParameterLog::getHistoricalData('Turbidity', $days);
            $temperatureValues = SensorParameterLog::getHistoricalData('Temperature', $days);

            return response()->json(
                $logs->map(function ($log, $index) use ($phValues, $turbidityValues, $temperatureValues) {
                    return [
                        'production_date' => $log->production_date,
                        'total_wide' => $log->total_wide,
                        'ph_value' => $phValues[$index] ?? null,
                        'turbidity_value' => $turbidityValues[$index] ?? null,
                        'temperature_value' => $temperatureValues[$index] ?? null
                    ];
                })
            );
        }

        return response()->json([
            'data' => $logs,
            'message' => 'Data berhasil diambil'
        ]);
    }

    public function stats()
    {
        $monthlyAvg = ProductionLog::selectRaw('month, AVG(total_wide) as avg_wide')
            ->groupBy('month')
            ->get();

        $dailyAvg = ProductionLog::selectRaw('day_in_a_week, AVG(total_wide) as avg_wide')
            ->groupBy('day_in_a_week')
            ->get();

        return response()->json([
            'monthly' => $monthlyAvg,
            'daily' => $dailyAvg
        ]);
    }
}