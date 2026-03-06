<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

/* 🔥 TAMBAHAN */
use App\Models\HasilPrediksi;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    public function index()
    {
        return view('prediction');
    }

public function getPredictions(Request $request)
{
    if (!$request->has('date') && !$request->has('start_date') && !$request->has('sensor_count')) {
    // Default saat halaman baru dibuka
    return response()->json([
        "daily_predictions" => [],
        "chart_data" => [
            "labels" => [],
            "volumes" => []
        ],
        "anomalies" => []
    ]);
}

    // MODE MANUAL
if (($request->has('date') || $request->has('start_date')) && $request->has('sensor_count')) {

    // Ambil tanggal dari field yang tersedia
    $start = $request->has('date')
        ? Carbon::parse($request->input('date'))
        : Carbon::parse($request->input('start_date'));

    $sensor = floatval($request->input('sensor_count'));

    $payload = [
        "start_date"   => $start->toDateString(),
        "sensor_count" => $sensor,
        "days"         => $request->input('days', 30)
    ];

    $response = Http::timeout(35)->post(
        'https://coraqapi.up.railway.app/predict',
        $payload
    );

    if ($response->failed()) {
        return response()->json([
            'message' => 'Gagal memuat prediksi dari model',
            'error'   => $response->body()
        ], 500);
    }

    $json = $response->json();
    $raw = $json["predictions"] ?? [];

    $daily = array_map(function ($p) {

        $date = Carbon::parse($p["date"]);
        $volume = floatval($p["predicted_volume_liters"]);
        $status = $p["is_anomaly"] ? 'danger' : 'normal';

        /* 🔥 TAMBAHAN - SIMPAN KE DATABASE */
    HasilPrediksi::updateOrCreate(
    [
        'user_id' => Auth::id(),
        'waktu' => $date
    ],
    [
        'volume' => $volume,
        'status_anomali' => $status
    ]
);

        return [
            "day_in_a_week" => $date->dayOfWeekIso,
            "sensor_count"  => $volume,
            "is_anomaly"    => $p["is_anomaly"],
            "date"          => $date->toDateString()
        ];
    }, $raw);

    usort($daily, fn($a, $b) => strcmp($a['date'], $b['date']));

    return response()->json([
        "daily_predictions" => $daily,
        "chart_data" => [
            "labels"  => array_map(fn ($d) => Carbon::parse($d['date'])->format('d M'), $daily),
            "volumes" => array_map(fn ($d) => $d['sensor_count'], $daily),
        ],
        "anomalies" => $this->detectAnomalies($daily, null, null)
    ]);
}


    // MODE BULANAN — tetap seperti sebelumnya
    // -----------------------------------------
    $month = (int) $request->input('month', date('m'));
    $year  = (int) $request->input('year', date('Y'));

    $mlData = $this->fetchMlData($month, $year);

    $daily = $this->formatDailyPredictions($mlData, $month, $year);
    usort($daily, fn ($a, $b) => strcmp($a['date'], $b['date']));

    return response()->json([
        'daily_predictions' => $daily,
        'chart_data'        => $this->formatChartData($daily),
        'anomalies'         => $this->detectAnomalies($daily, $month, $year)
    ]);
}



    private function fetchMlData($month, $year)
    {
        try {

            $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
            $results = [];

            for ($day = 1; $day <= $daysInMonth; $day++) {

                $dateString = Carbon::create($year, $month, $day)->format('Y-m-d');

                $payload = [
                    "sensor_count" => 80,
                    "date"         => $dateString
                ];

                $response = Http::timeout(10)->post(
                    'https://coraqapi.up.railway.app/predict',
                    $payload
                );

                if ($response->successful()) {
                    $json = $response->json();

                    if (isset($json['predictions'][0])) {

                        $p = $json['predictions'][0];

                        $date = Carbon::parse($p['date']);
                        $volume = floatval($p['predicted_volume_liters']);
                        $status = $p['is_anomaly'] ? 'danger' : 'normal';

                        /* 🔥 TAMBAHAN - SIMPAN KE DATABASE */
                        $exist = HasilPrediksi::where('waktu', $date)->first();

                        if (!$exist) {
                            HasilPrediksi::create([
                                'user_id' => Auth::id(),
                                'waktu' => $date,
                                'volume' => $volume,
                                'status_anomali' => $status
                            ]);
                        }

                        $results[] = [
                            'date' => $p['date'],
                            'predicted_volume_liters' => $volume,
                            'is_anomaly' => $p['is_anomaly'],
                        ];
                    }
                }
            }

            return $results;

        } catch (\Exception $e) {
            \Log::error("ML API ERROR: " . $e->getMessage());
            return [];
        }
    }

    private function formatDailyPredictions($mlData, $month, $year)
    {
        $daily = [];

        foreach ($mlData as $item) {

            $date = Carbon::parse($item['date']);

            if ($date->year != $year || $date->month != $month) continue;

            $daily[] = [
                'day_in_a_week' => $date->dayOfWeekIso,
                'sensor_count'  => $item['predicted_volume_liters'],
                'is_anomaly'    => $item['is_anomaly'],
                'date'          => $item['date']
            ];
        }

        return $daily;
    }

    private function formatChartData($daily)
    {
        return [
            'labels'  => array_map(fn ($d) => Carbon::parse($d['date'])->format('d M'), $daily),
            'volumes' => array_map(fn ($d) => $d['sensor_count'], $daily),
        ];
    }

    private function detectAnomalies($daily, $month, $year)
    {
        if (empty($daily)) return [];

        $volumes = array_column($daily, 'sensor_count');
        $mean = array_sum($volumes) / count($volumes);
        if ($mean == 0) return [];

        $stdDev = sqrt(array_sum(array_map(fn($x) => pow($x - $mean, 2), $volumes)) / count($volumes));

        $anomalies = [];
        foreach ($daily as $item) {
            $volume = floatval($item['sensor_count']);
            $deviation = abs($volume - $mean);

            if ($deviation > 1.5 * $stdDev) {

                $severity =
                    $deviation > 2.5 * $stdDev ? 'high' :
                    ($deviation > 2.0 * $stdDev ? 'medium' : 'low');

                $anomalies[] = [
                    'day_in_a_week' => $item['day_in_a_week'],
                    'sensor_count'  => $volume,
                    'deviation'     => round(($deviation / $mean) * 100, 1),
                    'severity'      => $severity,
                    'date'          => $item['date']
                ];
            }
        }

        return $anomalies;
    }
}