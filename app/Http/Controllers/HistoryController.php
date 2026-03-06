<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use App\Models\HasilPrediksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoryController extends Controller
{
    public function index()
    {
        return view('history');
    }

    private function determineStatus($sensorType, $value)
{
    switch ($sensorType) {

        case 'turbidity':
            // 0–5 = jernih (normal)
            if ($value <= 5) return 'normal';

            // 6–9 = normal (tapi kategori menengah → warning)
            if ($value <= 9) return 'warning';

            // ≥ 9 = keruh (bahaya)
            return 'danger';


        case 'ph':
            // 0–6 = asam → tidak normal → danger
            if ($value < 7) return 'danger';

            // 7–9 = normal
            if ($value <= 9) return 'normal';

            // > 9 = basa → tidak normal → danger
            return 'danger';


        case 'temperature':
            // 23–31 = normal
            if ($value >= 23 && $value <= 31) return 'normal';

            // 30–50 = sedang (warning)
            if ($value > 31 && $value < 50) return 'warning';

            // ≥ 50 = panas (danger)
            if ($value >= 50) return 'danger';

            // selain range di atas (misal <23) → warning
            return 'warning';


        default:
            return 'normal';
        }
    }

    // =========================================
    // SENSOR HISTORY (TETAP SEPERTI SEBELUMNYA)
    // =========================================
    public function getSensorHistory(Request $request)
    {
        $query = SensorReading::with('sensor')
            ->select(
                'sensor_readings.id',
                'sensor_readings.value',
                'sensor_readings.is_anomaly',
                'sensor_readings.created_at',
                'sensors.nama as sensor_name',
                'sensors.bak',
                'sensors.type'
            )
            ->join('sensors', 'sensor_readings.sensor_id', '=', 'sensors.id');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('sensor_readings.created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ])->orderBy('sensor_readings.created_at', 'asc');
        } else {
            $query->orderBy('sensor_readings.created_at', 'desc');
        }

        if ($request->search) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('sensors.nama', 'like', $searchTerm)
                    ->orWhere('sensors.type', 'like', $searchTerm)
                    ->orWhere('sensor_readings.value', 'like', $searchTerm);
            });
        }

        $perPage = $request->per_page ?? 10;
        $data = $query->paginate($perPage);

        $data->getCollection()->transform(function ($item) {
            $item->status = $this->determineStatus($item->type, $item->value);
            return $item;
        });

        return response()->json([
            'data' => $data->items(),
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
            'total' => $data->total(),
            'per_page' => $data->perPage()
        ]);
    }

    public function printSensorHistory(Request $request)
    {
        $query = SensorReading::with('sensor')
            ->select(
                'sensor_readings.id',
                'sensor_readings.value',
                'sensor_readings.is_anomaly',
                'sensor_readings.created_at',
                'sensors.nama as sensor_name',
                'sensors.bak',
                'sensors.type'
            )
            ->join('sensors', 'sensor_readings.sensor_id', '=', 'sensors.id');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('sensor_readings.created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ])->orderBy('sensor_readings.created_at', 'asc');
        } else {
            $query->orderBy('sensor_readings.created_at', 'desc');
        }

        $data = $query->limit(600)->get();

        $data->transform(function ($item) {
            $item->status = $this->determineStatus($item->type, $item->value);
            return $item;
        });

        $pdf = Pdf::loadView('prints.sensor-history', [
            'data' => $data,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date
        ]);

        return $pdf->download('laporan-data-sensor-' . now()->format('YmdHis') . '.pdf');
    }

// =========================================
// 🔥 HISTORY HASIL PREDIKSI DARI DATABASE
// =========================================
public function getPredictionHistory(Request $request)
{
    $query = HasilPrediksi::query();

    // FILTER TANGGAL
    if ($request->start_date && $request->end_date) {
        $query->whereBetween('waktu', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ])->orderBy('waktu', 'asc');
    } else {
        $query->orderBy('waktu', 'desc');
    }

    // 🔍 SEARCH
    if ($request->search) {
        $search = '%' . $request->search . '%';

        $query->where(function ($q) use ($search) {
            $q->where('volume', 'like', $search)
              ->orWhere('status_anomali', 'like', $search)
              ->orWhere('waktu', 'like', $search);
        });
    }

    // PAGINATION
    $perPage = $request->per_page ?? 10;
    $data = $query->paginate($perPage);

    return response()->json([
        'data' => $data->items(),
        'current_page' => $data->currentPage(),
        'last_page' => $data->lastPage(),
        'total' => $data->total(),
        'per_page' => $data->perPage()
    ]);
}

public function printPredictionHistory(Request $request)
{
    // 🔥 AMBIL DATA DARI DATABASE
    $query = HasilPrediksi::query();

    if ($request->start_date && $request->end_date) {
        $query->whereBetween('waktu', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ])->orderBy('waktu', 'asc');
    } else {
        $query->orderBy('waktu', 'desc');
    }

    // 🔥 AMBIL DATA
    $data = $query->limit(600)->get();

    $pdf = Pdf::loadView('prints.prediction-history', [
        'data' => $data,
        'startDate' => $request->start_date,
        'endDate' => $request->end_date
    ]);

    return $pdf->download('laporan-hasil-prediksi-' . now()->format('YmdHis') . '.pdf');
}

// =========================
// GENERATE DUMMY PRODUKSI REALTIME DENGAN INTERVAL RANDOM
// =========================
private function generateDummyProductionRandomInterval(Carbon $startDate, Carbon $endDate)
{
    $dummy = [];
    $current = $startDate->copy();
    $now = Carbon::now();
    $id = 1;

    while ($current->lte($endDate) && $current->lte($now)) {
        $hour = (int) $current->format('H');

        // Hanya jam 08:00 sampai 16:00
        if ($hour >= 8 && $hour <= 16) {
            // Pastikan hari ini tetap masuk, tapi tidak melebihi jam sekarang
            if ($current->isToday() && $current->gt($now)) {
                // skip jam yang belum terjadi, jangan break
                $current->addMinutes(5);
                continue;
            }

            $volume = rand(50, 80);

            $dummy[] = (object)[
                'id' => $id++,
                'waktu' => $current->toDateTimeString(),
                'volume' => $volume,
                'status_anomali' => $this->classifyPrediction($volume),
                'day_in_a_week' => $current->dayOfWeekIso
            ];
        }

        // Tambah interval acak 30–60 menit
        $randomMinutes = rand(30, 60);
        $current->addMinutes($randomMinutes);

        // Jika jam >16, loncat ke besok jam 08
        if ((int)$current->format('H') > 16) {
            $current->addDay()->setHour(8)->setMinute(0)->setSecond(0);
        }
    }

    // Urutkan descending default
    usort($dummy, fn($a, $b) => strtotime($b->waktu) - strtotime($a->waktu));

    return $dummy;
}

private function classifyPrediction($value)
{
    return $value > 80 ? 'danger' : 'normal';
}


}