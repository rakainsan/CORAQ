<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PredictionController extends Controller
{
    protected $mlApi;

    public function __construct()
    {
        $this->mlApi = env('ML_API_URL', 'http://202.155.90.7:5000');
    }

public function predict(Request $request)
{
    $request->validate([
        'event_lag1'     => 'required|numeric',
        'event_lag2'     => 'required|numeric',
        'event_lag3'     => 'required|numeric',
        'jumlah_kain'    => 'nullable|numeric',
        'panjang_kain_m' => 'nullable|numeric',
    ]);

    $events = [
        (float) $request->event_lag3,
        (float) $request->event_lag2,
        (float) $request->event_lag1,
    ];

    $mlApi = env('ML_API_URL', 'http://202.155.90.7:5000');

    $singleRes = \Illuminate\Support\Facades\Http::timeout(30)
        ->post("{$mlApi}/predict", [
            'events'         => $events,
            'jumlah_kain'    => (float) ($request->jumlah_kain ?? 0),
            'panjang_kain_m' => (float) ($request->panjang_kain_m ?? 0),
            'source'         => 'Laravel CORAK',
        ]);

    $rollingRes = \Illuminate\Support\Facades\Http::timeout(30)
        ->post("{$mlApi}/predict/rolling", [
            'events' => $events,
            'days'   => 7,
        ]);

    if ($singleRes->failed() || $rollingRes->failed()) {
        return response()->json(['message' => 'Gagal menghubungi ML API.'], 502);
    }

    $single  = $singleRes->json();
    $rolling = $rollingRes->json();

    // Pure proxy — tidak ada transformasi sama sekali
    return response()->json([
        'svr'           => $single['svr']           ?? null,
        'ocsvm'         => $single['ocsvm']         ?? null,
        'rekomendasi'   => $single['rekomendasi']   ?? null,
        'telegram_sent' => $single['telegram_sent'] ?? false,
        'forecasts'     => $rolling['forecasts']    ?? [],
    ]);
}
}