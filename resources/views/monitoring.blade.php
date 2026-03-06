@extends('layouts.app')

@section('title', 'Monitoring Limbah')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 42px;
        padding-top: 8px;
    }

    .card-value {
        transition: color 0.3s ease;
    }

    .sensor-card {
        border-left: 6px solid #14b8a6;
        background: #fff;
        padding: 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    /* Grid untuk sensor cards */
    .sensor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        justify-content: center;
    }
</style>
@endsection

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar')

    <main class="flex-1 p-8 overflow-auto">
        <h1 class="text-4xl font-bold text-teal-600 mb-10 text-center">Monitoring Sensor CORAQ</h1>

        <section class="mb-12">
            <h2 class="text-2xl font-bold text-orange-600 mb-6">Bak 1</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($bak1Sensors as $sensor)
                    <div class="sensor-card">
                        <h3 class="text-xl font-bold mb-2">{{ $sensor->nama }}</h3>
                        <p class="text-gray-700 mb-2">Tipe: {{ ucfirst($sensor->type) }}</p>
                        <p class="font-semibold text-2xl text-teal-600">
                            <span id="sensor-{{ $sensor->id }}">
                                @if ($sensor->readings->isNotEmpty())
                                    {{ $sensor->readings->first()->value }}
                                @else
                                    <i class="fas fa-spinner fa-spin"></i>
                                @endif
                            </span>
                        </p>
                        <div class="mt-4 h-32">
                            <canvas id="chart-sensor-{{ $sensor->id }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-12">
            <h2 class="text-2xl font-bold text-orange-600 mb-6">Bak 4</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($bak4Sensors as $sensor)
                    <div class="sensor-card">
                        <h3 class="text-xl font-bold mb-2">{{ $sensor->nama }}</h3>
                        <p class="text-gray-700 mb-2">Tipe: {{ ucfirst($sensor->type) }}</p>
                        <p class="font-semibold text-2xl text-teal-600">
                            <span id="sensor-{{ $sensor->id }}">
                                @if ($sensor->readings->isNotEmpty())
                                    {{ $sensor->readings->first()->value }}
                                @else
                                    <i class="fas fa-spinner fa-spin"></i>
                                @endif
                            </span>
                        </p>
                        <div class="mt-4 h-32">
                            <canvas id="chart-sensor-{{ $sensor->id }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ width: '100%' });
});

const chartColors = ['#f97316', '#10b981', '#3b82f6', '#8b5cf6'];
let sensorCharts = {};
let allSensors = [];
let mainChart = null;

// ==================== INIT ====================
document.addEventListener('DOMContentLoaded', () => {
    initMiniCharts();
    //initMainChart();
    fetchAndUpdate();
    setInterval(fetchAndUpdate, 5000);

    document.getElementById('chartRange').addEventListener('change', updateMainChart);
});

// ==================== INIT MINI CHARTS ====================
function initMiniCharts() {
    allSensors = @json(array_merge($bak1Sensors->toArray(), $bak4Sensors->toArray()));

    allSensors.forEach(sensor => {
        const ctx = document.getElementById(`chart-sensor-${sensor.id}`);
        if(!ctx) return;

        let readings = (sensor.readings || []).slice(-10);
        let values = readings.map(r => r.value ?? r);

       let labels = readings.map(r => {
    let date = new Date(r.created_at);
    return date.toLocaleTimeString();
});

        sensorCharts[sensor.id] = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: sensor.nama,
                    data: values,
                    borderColor: chartColors[Math.floor(Math.random() * chartColors.length)],
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: false } },
                plugins: { legend: { display: false } }
            }
        });
    });
}

// ==================== FETCH LIVE DATA ====================
function fetchAndUpdate() {
    fetch('/api/v1/sensor-data')
        .then(res => res.json())
        .then(res => {
            if (res.status !== 'success') return;

            allSensors = res.data;

            // Loop setiap sensor
            allSensors.forEach(sensor => {
                // Update nilai terakhir di card sensor
                const elValue = document.getElementById(`sensor-${sensor.id}`);
                if (elValue) elValue.textContent = sensor.latest?.value ?? '';

                // Update mini chart
                const chart = sensorCharts[sensor.id];
                if (chart) {
                    let readings = (sensor.readings || []).slice(-10);

                    // Ambil value untuk chart
                    let values = readings.map(r => r.value ?? r);

                    // Ambil waktu asli untuk label chart
                    let labels = readings.map(r => {
                        let date = new Date(r.created_at);
                        return date.toLocaleTimeString(); // atau bisa pakai {hour:'2-digit',minute:'2-digit'} untuk jam:menit
                    });

                    // Update chart
                    chart.data.labels = labels;
                    chart.data.datasets[0].data = values;
                    chart.update();
                }
            });

            // Update main chart (Trend Harian)
            updateMainChart();
        })
        .catch(err => console.error(err));
}
// ==================== MAIN CHART ====================
function initMainChart() {
    const ctx = document.getElementById('mainChart');
    mainChart = new Chart(ctx, {
        type: 'line',
        data: { labels: [], datasets: [] },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: false } }
        }
    });
}

function updateMainChart() {
    if (!mainChart) return;
    if (!allSensors || allSensors.length === 0) return;

    const days = 7;
    const labels = Array.from({ length: days }, (_, i) => `Hari-${i + 1}`);

    const datasets = allSensors.map((sensor, index) => {
        const data = [];

        for (let i = 0; i < days; i++) {
            let value = 0;
            switch (sensor.type) {
                case 'ntu':
                    value = Math.floor(Math.random() * 15);
                    break;
                case 'ph':
                    value = Math.floor(Math.random() * 15);
                    break;
                case 'temperature':
                    value = 23 + Math.floor(Math.random() * 37);
                    break;
                default:
                    value = Math.floor(Math.random() * 20);
            }
            data.push(value);
        }

        return {
            label: sensor.nama || `Sensor ${index + 1}`,
            data: data,
            borderColor: chartColors[index % chartColors.length],
            backgroundColor: 'rgba(0,0,0,0)',
            borderWidth: 2,
            tension: 0.3,
            fill: false
        };
    });

    mainChart.data.labels = labels;
    mainChart.data.datasets = datasets;
    mainChart.update();
}
</script>
@endsection
