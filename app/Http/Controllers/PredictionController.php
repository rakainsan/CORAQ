<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\HasilPrediksi;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    /**
     * Tampilkan halaman prediksi.
     */
    public function index()
    {
        return view('prediction');
    }

    /**
     * Endpoint utama: menerima input dari frontend,
     * memanggil API ML lokal, lalu mengembalikan hasilnya.
     */
    public function getPredictions(Request $request)
    {
        // Default saat halaman baru dibuka (tanpa parameter)
        if (!$request->has('event_lag1') && !$request->has('events')) {
            return response()->json([
                "daily_predictions" => [],
                "chart_data" => [
                    "labels" => [],
                    "volumes" => []
                ],
                "anomalies" => [],
                "single_prediction" => null
            ]);
        }

        $mlApiUrl = env('ML_API_URL', 'http://localhost:5000');

        // Ambil parameter dari request
        $eventLag1    = floatval($request->input('event_lag1', 0));
        $eventLag2    = floatval($request->input('event_lag2', 0));
        $eventLag3    = floatval($request->input('event_lag3', 0));
        $jumlahKain   = floatval($request->input('jumlah_kain', 0));
        $panjangKain  = floatval($request->input('panjang_kain_m', 0));
        $days         = intval($request->input('days', 7));
        $days         = max(1, min($days, 7)); // clamp 1-7

        // Events array: urutan lama → baru (lag3, lag2, lag1)
        $events = [$eventLag3, $eventLag2, $eventLag1];

        // =============================================
        // 1) SINGLE PREDICTION (/predict)
        // =============================================
        $singleResult = null;
        try {
            $predictResponse = Http::timeout(15)->post("{$mlApiUrl}/predict", [
                'events'         => $events,
                'jumlah_kain'    => $jumlahKain,
                'panjang_kain_m' => $panjangKain,
            ]);

            if ($predictResponse->successful()) {
                $json = $predictResponse->json();

                $svrForecast = $json['svr']['forecast'] ?? 0;
                $isAnomaly   = $json['ocsvm']['is_anomaly'] ?? false;
                $ocsvmScore  = $json['ocsvm']['score'] ?? 0;
                $volumeLiter = round($svrForecast * 292, 2);
                $status      = $isAnomaly ? 'danger' : 'normal';

                // Simpan ke database jika login
                if (Auth::check()) {
                    HasilPrediksi::updateOrCreate(
                        [
                            'user_id' => Auth::id(),
                            'waktu'   => Carbon::now(),
                        ],
                        [
                            'volume'         => $volumeLiter,
                            'status_anomali' => $status,
                        ]
                    );
                }

                $singleResult = [
                    'svr_forecast'   => round($svrForecast, 4),
                    'volume_liter'   => $volumeLiter,
                    'is_anomaly'     => $isAnomaly,
                    'ocsvm_score'    => round($ocsvmScore, 6),
                    'status'         => $status,
                    'telegram_sent'  => $json['telegram_sent'] ?? false,
                ];
            }
        } catch (\Exception $e) {
            \Log::error("ML API /predict error: " . $e->getMessage());
        }

        // =============================================
        // 2) ROLLING FORECAST (/predict/rolling)
        // =============================================
        $daily    = [];
        $anomalies = [];

        try {
            $rollingResponse = Http::timeout(15)->post("{$mlApiUrl}/predict/rolling", [
                'events' => $events,
                'days'   => $days,
            ]);

            if ($rollingResponse->successful()) {
                $rollingJson = $rollingResponse->json();
                $forecasts   = $rollingJson['forecasts'] ?? [];

                $today = Carbon::now();

                foreach ($forecasts as $fc) {
                    $forecastDate = $today->copy()->addDays($fc['day']);
                    $volumeLiter  = $fc['forecast_liter'] ?? 0;
                    $dayOfWeek    = $forecastDate->dayOfWeekIso; // 1=Senin, 7=Minggu

                    $daily[] = [
                        'day'            => $fc['day'],
                        'day_in_a_week'  => $dayOfWeek,
                        'date'           => $forecastDate->toDateString(),
                        'sensor_count'   => $volumeLiter,
                        'forecast_event' => $fc['forecast_event'] ?? 0,
                        'upper_liter'    => $fc['upper_liter'] ?? 0,
                        'lower_liter'    => $fc['lower_liter'] ?? 0,
                        'is_anomaly'     => false,
                    ];

                    // Simpan ke database jika login
                    if (Auth::check()) {
                        HasilPrediksi::updateOrCreate(
                            [
                                'user_id' => Auth::id(),
                                'waktu'   => $forecastDate,
                            ],
                            [
                                'volume'         => $volumeLiter,
                                'status_anomali' => 'normal',
                            ]
                        );
                    }
                }

                // Deteksi anomali dari data rolling
                $anomalies = $this->detectAnomalies($daily);
            }
        } catch (\Exception $e) {
            \Log::error("ML API /predict/rolling error: " . $e->getMessage());
        }

        // =============================================
        // 3) FORMAT RESPONSE UNTUK FRONTEND
        // =============================================
        return response()->json([
            'single_prediction'  => $singleResult,
            'daily_predictions'  => $daily,
            'chart_data'         => $this->formatChartData($daily),
            'anomalies'          => $anomalies,
        ]);
    }

    /**
     * Format data chart untuk Chart.js di frontend.
     */
    private function formatChartData($daily)
    {
        return [
            'labels'  => array_map(fn($d) => Carbon::parse($d['date'])->format('d M'), $daily),
            'volumes' => array_map(fn($d) => $d['sensor_count'], $daily),
        ];
    }

    /**
     * Deteksi anomali berdasarkan standar deviasi volume.
     */
    private function detectAnomalies($daily)
    {
        if (empty($daily)) return [];

        $volumes = array_column($daily, 'sensor_count');
        $mean = array_sum($volumes) / count($volumes);
        if ($mean == 0) return [];

        $stdDev = sqrt(array_sum(array_map(fn($x) => pow($x - $mean, 2), $volumes)) / count($volumes));

        $anomalies = [];
        foreach ($daily as $item) {
            $volume    = floatval($item['sensor_count']);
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
                    'date'          => $item['date'],
                ];
            }
        }

        return $anomalies;
    }
}