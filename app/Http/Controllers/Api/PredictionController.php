<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductionLog;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function predict(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|string',
            'day_in_a_week' => 'required|integer|between:1,7',
            'n_fabric' => 'required|integer|min:1'
        ]);

        // Prediksi sederhana berdasarkan rata-rata historis
        $prediction = $this->simplePredict($validated);

        return response()->json([
            'prediction' => $prediction,
            'accuracy' => 0.85 // Nilai dummy akurasi
        ]);
    }

    private function simplePredict($data)
    {
        $avg = ProductionLog::where('month', $data['month'])
            ->where('day_in_a_week', $data['day_in_a_week'])
            ->avg('total_wide');

        // Faktor koreksi berdasarkan jumlah fabric
        $fabricFactor = $data['n_fabric'] / 100; // Normalisasi ke 100 fabric

        return $avg ? round($avg * $fabricFactor) : 8000;
    }

    public function history()
    {
        $predictions = ProductionLog::select('production_date', 'total_wide as actual', 'month', 'day_in_a_week')
            ->latest()
            ->take(30)
            ->get()
            ->map(function ($item) {
                $item->predicted = $this->simplePredict([
                    'month' => $item->month,
                    'day_in_a_week' => $item->day_in_a_week,
                    'n_fabric' => 100 // Default
                ]);
                return $item;
            });

        return response()->json($predictions);
    }
}