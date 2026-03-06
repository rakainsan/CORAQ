<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sensor;

class MonitoringController extends Controller
{
    public function index()
    {
        // Ambil sensor Bak 1 + 2 pembacaan terakhir
        $bak1Sensors = Sensor::with([
            'readings' => function ($query) {
                $query->latest()->take(2); // 2 data terakhir
            }
        ])->where('bak', 1)->get();

        // Ambil sensor Bak 4 + 2 pembacaan terakhir
        $bak4Sensors = Sensor::with([
            'readings' => function ($query) {
                $query->latest()->take(2);
            }
        ])->where('bak', 4)->get();

        // Kirim ke view monitoring.blade.php
        return view('monitoring', compact('bak1Sensors', 'bak4Sensors'));
    }
}