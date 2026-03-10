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

    /**
     * Endpoint untuk mendapatkan data rata-rata sensor
     * berdasarkan interval: weekly (7 hari), monthly (30 hari), yearly (12 bulan)
     */
    public function getTrendData(Request $request)
    {
        $filter = $request->query('filter', 'weekly');
        $sensors = Sensor::all();
        
        $datasets = [];
        $labels = [];
        $now = \Carbon\Carbon::now();

        if ($filter === 'weekly') {
            // 7 HARI TERAKHIR: Group per hari
            for ($i = 6; $i >= 0; $i--) {
                $labels[] = $now->copy()->subDays($i)->format('d M');
            }

            foreach ($sensors as $sensor) {
                $dataPoints = array_fill(0, 7, null);
                
                $readings = SensorReading::where('sensor_id', $sensor->id)
                    ->where('created_at', '>=', $now->copy()->subDays(6)->startOfDay())
                    ->selectRaw('DATE(created_at) as date, AVG(value) as avg_value')
                    ->groupBy('date')
                    ->get()
                    ->keyBy('date');

                for ($i = 0; $i < 7; $i++) {
                    $dateStr = $now->copy()->subDays(6 - $i)->toDateString();
                    if (isset($readings[$dateStr])) {
                        $dataPoints[$i] = round($readings[$dateStr]->avg_value, 2);
                    }
                }
                
                $datasets[] = [
                    'label' => $sensor->nama . ' (Bak ' . $sensor->bak . ')',
                    'data' => $dataPoints,
                    'type' => $sensor->type,
                ];
            }
        }
        elseif ($filter === 'monthly') {
            // 30 HARI TERAKHIR: Group per minggu (4 minggu, tiap minggu = 7 hari)
            // Minggu 4 = Hari ini sampai 6 hari lalu (total 7 hari)
            // Minggu 3 = 7-13 hari lalu, dst.
            for ($i = 3; $i >= 0; $i--) {
                $startOfWeek = $now->copy()->subDays(($i * 7) + 6)->format('d M');
                $endOfWeek = $now->copy()->subDays($i * 7)->format('d M');
                $labels[] = "$startOfWeek - $endOfWeek";
            }

            foreach ($sensors as $sensor) {
                $dataPoints = array_fill(0, 4, null);
                
                for ($i = 0; $i < 4; $i++) {
                    $weekOffset = 3 - $i;
                    $startQuery = $now->copy()->subDays(($weekOffset * 7) + 6)->startOfDay();
                    $endQuery = $now->copy()->subDays($weekOffset * 7)->endOfDay();
                    
                    $avg = SensorReading::where('sensor_id', $sensor->id)
                        ->whereBetween('created_at', [$startQuery, $endQuery])
                        ->avg('value');
                        
                    if ($avg !== null) {
                        $dataPoints[$i] = round($avg, 2);
                    }
                }

                $datasets[] = [
                    'label' => $sensor->nama . ' (Bak ' . $sensor->bak . ')',
                    'data' => $dataPoints,
                    'type' => $sensor->type,
                ];
            }
        }
        elseif ($filter === 'yearly') {
            // 1 TAHUN TERAKHIR: Group per bulan (12 bulan ke belakang)
            for ($i = 11; $i >= 0; $i--) {
                $labels[] = $now->copy()->subMonths($i)->format('M y');
            }

            foreach ($sensors as $sensor) {
                $dataPoints = array_fill(0, 12, null);
                
                $readings = SensorReading::where('sensor_id', $sensor->id)
                    ->where('created_at', '>=', $now->copy()->subMonths(11)->startOfMonth())
                    ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_str, AVG(value) as avg_value')
                    ->groupBy('month_str')
                    ->get()
                    ->keyBy('month_str');

                for ($i = 0; $i < 12; $i++) {
                    $monthTokenStr = $now->copy()->subMonths(11 - $i)->format('Y-m');
                    if (isset($readings[$monthTokenStr])) {
                        $dataPoints[$i] = round($readings[$monthTokenStr]->avg_value, 2);
                    }
                }

                $datasets[] = [
                    'label' => $sensor->nama . ' (Bak ' . $sensor->bak . ')',
                    'data' => $dataPoints,
                    'type' => $sensor->type,
                ];
            }
        }
        elseif ($filter === 'custom') {
            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');
            
            if ($startDate && $endDate) {
                $start = \Carbon\Carbon::parse($startDate)->startOfDay();
                $end = \Carbon\Carbon::parse($endDate)->endOfDay();
                $diffDays = $start->diffInDays($end);
                
                // Group per hari antara startDate dan endDate
                for ($i = 0; $i <= $diffDays; $i++) {
                    $labels[] = $start->copy()->addDays($i)->format('d M y');
                }

                foreach ($sensors as $sensor) {
                    $dataPoints = array_fill(0, $diffDays + 1, null);
                    
                    $readings = SensorReading::where('sensor_id', $sensor->id)
                        ->whereBetween('created_at', [$start, $end])
                        ->selectRaw('DATE(created_at) as date, AVG(value) as avg_value')
                        ->groupBy('date')
                        ->get()
                        ->keyBy('date');

                    for ($i = 0; $i <= $diffDays; $i++) {
                        $dateStr = $start->copy()->addDays($i)->toDateString();
                        if (isset($readings[$dateStr])) {
                            $dataPoints[$i] = round($readings[$dateStr]->avg_value, 2);
                        }
                    }

                    $datasets[] = [
                        'label' => $sensor->nama . ' (Bak ' . $sensor->bak . ')',
                        'data' => $dataPoints,
                        'type' => $sensor->type,
                    ];
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'filter' => $filter,
            'labels' => $labels,
            'datasets' => $datasets
        ]);
    }
}
