@extends('layouts.app')

@section('title', 'Prediksi Limbah')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 42px;
        padding-top: 8px;
    }

    .weekday-card {
        transition: all 0.3s ease;
    }

    .weekday-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .anomaly-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .anomaly-high { background-color: #ef4444; }
    .anomaly-medium { background-color: #f59e0b; }
    .anomaly-low { background-color: #10b981; }

    .card-value { transition: color 0.3s ease; }

    .result-card {
        transition: all 0.3s ease;
        border-left: 4px solid #14b8a6;
    }
    .result-card.danger {
        border-left-color: #ef4444;
    }
</style>
@endsection

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar')

    <main class="flex-1 p-6 overflow-auto">
        <h2 class="text-3xl font-bold text-center text-teal-700 mb-8">WATERWASTE PREDICTION</h2>

        <!-- FORM INPUT -->
        <div class="bg-white p-4 rounded-lg shadow-md mb-6">
            <h3 class="font-semibold mb-3">Request Prediksi (ML Lokal)</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <!-- Event Lag 1 -->
                <div>
                    <label class="text-sm font-medium">Event Lag 1 (kemarin):</label>
                    <input type="number" step="0.01" id="eventLag1"
                           class="border rounded-md w-full px-3 py-2 mt-1"
                           placeholder="contoh: 12.5" value="12.5">
                </div>

                <!-- Event Lag 2 -->
                <div>
                    <label class="text-sm font-medium">Event Lag 2 (2 hari lalu):</label>
                    <input type="number" step="0.01" id="eventLag2"
                           class="border rounded-md w-full px-3 py-2 mt-1"
                           placeholder="contoh: 13.0" value="13.0">
                </div>

                <!-- Event Lag 3 -->
                <div>
                    <label class="text-sm font-medium">Event Lag 3 (3 hari lalu):</label>
                    <input type="number" step="0.01" id="eventLag3"
                           class="border rounded-md w-full px-3 py-2 mt-1"
                           placeholder="contoh: 11.8" value="11.8">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Jumlah Kain -->
                <div>
                    <label class="text-sm font-medium">Jumlah Kain (lembar):</label>
                    <input type="number" id="jumlahKain"
                           class="border rounded-md w-full px-3 py-2 mt-1"
                           placeholder="contoh: 120" value="0">
                </div>

                <!-- Panjang Kain -->
                <div>
                    <label class="text-sm font-medium">Panjang Kain (meter):</label>
                    <input type="number" step="0.1" id="panjangKain"
                           class="border rounded-md w-full px-3 py-2 mt-1"
                           placeholder="contoh: 2.7" value="0">
                </div>

                <!-- Jumlah Hari Prediksi -->
                <div>
                    <label class="text-sm font-medium">Hari Prediksi (maks 7):</label>
                    <div class="flex items-center gap-2 mt-1">
                        <input type="number" id="forecastDays" min="1" max="7"
                               class="border rounded-md w-full px-3 py-2"
                               value="7">
                        <button id="submitManual"
                                class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-md whitespace-nowrap">
                            Prediksi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL PREDIKSI TUNGGAL (SVR + OCSVM) -->
        <div id="singleResultContainer" class="hidden mb-6">
            <div id="singleResultCard" class="result-card bg-white p-5 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold mb-3">Hasil Prediksi Model ML</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">SVR Forecast (event)</p>
                        <p id="resSvrForecast" class="text-xl font-bold text-teal-600">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Estimasi Volume</p>
                        <p id="resVolume" class="text-xl font-bold text-teal-600">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Status OCSVM</p>
                        <p id="resStatus" class="text-xl font-bold">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">OCSVM Score</p>
                        <p id="resScore" class="text-xl font-bold text-gray-700">-</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD PREDIKSI PER HARI -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-6">
                @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $index => $day)
                    <div class="weekday-card bg-white border rounded-lg p-4 text-center hover:shadow-md">
                        <p class="text-sm text-gray-600 mb-1">{{ $day }}</p>
                        <p id="day-{{ $index + 1 }}-value" class="text-2xl font-bold text-teal-600 mb-2">
                            <i class="fas fa-spinner fa-spin"></i>
                        </p>
                        <p class="text-xs text-gray-500">liter</p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-md p-6 rounded-xl mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">TREND ROLLING FORECAST</h3>
                </div>
                <canvas id="predictionChart" class="w-full h-96"></canvas>
            </div>
        </div>

        <!-- DETEKSI ANOMALI -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4">DETEKSI ANOMALI</h3>
            <div id="anomaliesContainer" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <p class="text-gray-500">Masukkan data lalu klik Prediksi untuk memulai.</p>
            </div>
        </div>

        <!-- POPUP LOADING -->
        <div id="loadingPopup" class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center hidden z-50">
            <div class="bg-white px-6 py-4 rounded-lg shadow-lg text-center">
                <i class="fas fa-spinner fa-spin text-4xl text-teal-600 mb-3"></i>
                <p class="font-semibold">Memproses prediksi...</p>
            </div>
        </div>

        <!-- POPUP NOTIFIKASI -->
        <div id="messagePopup" class="fixed inset-0 flex justify-center items-center hidden z-50">
            <div id="messageBox" class="bg-white px-6 py-4 rounded-lg shadow-lg text-center border">
                <p id="messageText" class="font-semibold mb-2"></p>
                <button onclick="hideMessagePopup()" class="mt-2 bg-teal-600 text-white px-4 py-1 rounded-md">
                    OK
                </button>
            </div>
        </div>

    </main>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {

    // -------------------- INIT CHART --------------------
    let predictionChart = null;

    function initPredictionChart() {
        const ctx = document.getElementById('predictionChart');
        predictionChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Volume Limbah (liter)',
                        data: [],
                        borderColor: '#0d9488',
                        backgroundColor: '#0d948820',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => value.toLocaleString('id-ID') + ' L'
                        }
                    }
                }
            }
        });
    }

    initPredictionChart();

    // -------------------- SUBMIT PREDIKSI --------------------
    $('#submitManual').click(async function () {
        const lag1 = $('#eventLag1').val();
        const lag2 = $('#eventLag2').val();
        const lag3 = $('#eventLag3').val();

        if (!lag1 || !lag2 || !lag3) {
            showMessagePopup("Mohon isi ketiga nilai Event Lag.", false);
            return;
        }

        showLoading();

        try {
            const response = await fetch("/api/v1/predict", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    event_lag1: Number(lag1),
                    event_lag2: Number(lag2),
                    event_lag3: Number(lag3),
                    jumlah_kain: Number($('#jumlahKain').val() || 0),
                    panjang_kain_m: Number($('#panjangKain').val() || 0),
                    days: Number($('#forecastDays').val() || 7)
                })
            });

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

            const data = await response.json();

            // Update single prediction result
            if (data.single_prediction) updateSingleResult(data.single_prediction);

            // Update daily predictions (card per hari)
            if (data.daily_predictions) updateDailyPredictions(data.daily_predictions);

            // Update chart
            if (data.chart_data) updatePredictionChart(data.chart_data);

            // Update anomalies
            if (data.anomalies) updateAnomalies(data.anomalies);

            hideLoading();
            showMessagePopup("Prediksi berhasil dimuat!", true);

        } catch (error) {
            hideLoading();
            showMessagePopup("Gagal memuat prediksi. Pastikan API ML lokal berjalan di port 5000.", false);
            console.error("Error:", error);
        }
    });

    // -------------------- UPDATE FUNCTIONS --------------------

    function updateSingleResult(result) {
        $('#singleResultContainer').removeClass('hidden');
        $('#resSvrForecast').text(result.svr_forecast);
        $('#resVolume').text(result.volume_liter.toLocaleString('id-ID') + ' L');

        const isAnomaly = result.is_anomaly;
        $('#resStatus')
            .text(isAnomaly ? 'ANOMALI ⚠️' : 'NORMAL ✅')
            .removeClass('text-red-600 text-green-600')
            .addClass(isAnomaly ? 'text-red-600' : 'text-green-600');

        $('#resScore').text(result.ocsvm_score);

        // Toggle card border
        $('#singleResultCard')
            .toggleClass('danger', isAnomaly);
    }

    function updateDailyPredictions(daily) {
        // Reset semua card ke 0
        for (let i = 1; i <= 7; i++) {
            $(`#day-${i}-value`).text('0');
        }
        daily.forEach(item => {
            const el = $(`#day-${item.day_in_a_week}-value`);
            const current = parseFloat(el.text()) || 0;
            el.text((current + parseFloat(item.sensor_count)).toFixed(1));
        });
    }

    function updatePredictionChart(chart) {
        if (!predictionChart) return;
        predictionChart.data.labels = chart.labels || [];
        predictionChart.data.datasets[0].data = chart.volumes || [];
        predictionChart.update();
    }

    function updateAnomalies(anomalies) {
        const container = $('#anomaliesContainer');
        container.empty();

        if (!anomalies || anomalies.length === 0) {
            container.html('<p class="text-gray-500">Tidak ada anomali terdeteksi</p>');
            return;
        }

        anomalies.slice(0, 3).forEach(item => {
            let indicator =
                item.severity === 'high' ? 'anomaly-high' :
                item.severity === 'medium' ? 'anomaly-medium' :
                'anomaly-low';

            container.append(`
                <div class="border rounded-lg p-4">
                    <h4 class="font-medium">${item.date}</h4>
                    <p class="text-sm text-gray-600">
                        <span class="anomaly-indicator ${indicator}"></span>
                        Volume: ${item.sensor_count} liter
                    </p>
                    <p class="text-xs text-gray-500">
                        Deviasi ${item.deviation}% — Level: ${item.severity}
                    </p>
                </div>
            `);
        });
    }

    // ---------------- GLOBAL POPUPS ----------------
    function showLoading() { $('#loadingPopup').removeClass('hidden'); }
    function hideLoading() { $('#loadingPopup').addClass('hidden'); }

    function showMessagePopup(text, success = true) {
        $('#messageText').text(text);
        $('#messageBox').toggleClass('border-green-500', success);
        $('#messageBox').toggleClass('border-red-500', !success);
        $('#messagePopup').removeClass('hidden');
    }
    window.hideMessagePopup = function() { $('#messagePopup').addClass('hidden'); }

});
</script>
@endsection