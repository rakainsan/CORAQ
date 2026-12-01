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
        <h1 class="page-heading">
            <span class="accent-orange">Monitoring</span>
            <span class="accent-teal">Sensor CORAQ</span>
        </h1>

        <section class="mb-12">
            <h2 class="text-2xl font-bold text-teal-600 mb-6">Bak 1</h2>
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
                        <div class="mt-4 h-64 relative">
                            <canvas id="chart-sensor-{{ $sensor->id }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-12">
            <h2 class="text-2xl font-bold text-teal-600 mb-6">Bak 4</h2>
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
                        <div class="mt-4 h-64 relative">
                            <canvas id="chart-sensor-{{ $sensor->id }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="mb-12">
            <div class="bg-white shadow-md p-6 rounded-xl">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-teal-600">Grafik Tren Sensor</h2>
                    <div class="flex flex-col sm:flex-row gap-2 mt-2 md:mt-0">
                        <select id="chartFilter" class="border rounded-md px-4 py-2 font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-gray-50 border-gray-300">
                            <option value="weekly">7 Hari Terakhir</option>
                            <option value="monthly">30 Hari Terakhir</option>
                            <option value="yearly">1 Tahun Terakhir</option>
                            <option value="custom">Rentang Kustom</option>
                        </select>
                        
                        <div id="customDateContainer" class="hidden flex flex-col sm:flex-row gap-2 items-center">
                            <input type="date" id="customStartDate" class="border rounded-md px-3 py-1 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <span class="text-sm text-gray-500">-</span>
                            <input type="date" id="customEndDate" class="border rounded-md px-3 py-1 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <button id="applyCustomDate" class="bg-teal-600 hover:bg-teal-700 text-white px-3 py-1 rounded-md text-sm">Terapkan</button>
                        </div>
                    </div>
                </div>
                <div class="w-full relative" style="height: 450px;">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>
        </section>
    </main>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@2.1.0/dist/chartjs-plugin-annotation.min.js"></script>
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
    initMainChart();
    fetchAndUpdate();
    fetchTrendData(); // initial fetch untuk chart tren
    
    // Auto-refresh data mini chart & nilai realtime tiap 5 detik
    setInterval(fetchAndUpdate, 5000);

    // Refresh chart tren kalau filter diganti
    document.getElementById('chartFilter').addEventListener('change', function(e) {
        if (e.target.value === 'custom') {
            document.getElementById('customDateContainer').classList.remove('hidden');
        } else {
            document.getElementById('customDateContainer').classList.add('hidden');
            fetchTrendData();
        }
    });

    document.getElementById('applyCustomDate').addEventListener('click', fetchTrendData);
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

        // Tentukan Limit Threshold Berdasarkan Tipe Sensor
        let chartAnnotations = {};
        const sType = sensor.type ? sensor.type.toLowerCase() : '';

        if (sType === 'ph') {
            chartAnnotations.minLine = {
                type: 'line', yMin: 6, yMax: 6,
                borderColor: 'rgb(234, 179, 8)', borderWidth: 2, borderDash: [5, 5],
                label: { display: true, content: 'Batas Aman Min (6)', position: 'end', backgroundColor: 'rgba(234, 179, 8, 0.8)', font: { size: 10 } }
            };
            chartAnnotations.maxLine = {
                type: 'line', yMin: 9, yMax: 9,
                borderColor: 'rgb(220, 38, 38)', borderWidth: 2, borderDash: [5, 5],
                label: { display: true, content: 'Batas Bahaya (9)', position: 'end', backgroundColor: 'rgba(220, 38, 38, 0.8)', font: { size: 10 } }
            };
        } 
        else if (sType === 'temperature' || sType === 'suhu') {
            chartAnnotations.maxLine = {
                type: 'line', yMin: 31, yMax: 31,
                borderColor: 'rgb(220, 38, 38)', borderWidth: 2, borderDash: [5, 5],
                label: { display: true, content: 'Batas Panas (31°C)', position: 'end', backgroundColor: 'rgba(220, 38, 38, 0.8)', font: { size: 10 } }
            };
        } 
        else if (sType === 'turbidity' || sType === 'ntu' || sType === 'kekeruhan') {
            chartAnnotations.maxLine = {
                type: 'line', yMin: 5, yMax: 5,
                borderColor: 'rgb(220, 38, 38)', borderWidth: 2, borderDash: [5, 5],
                label: { display: true, content: 'Batas Keruh (5 NTU)', position: 'end', backgroundColor: 'rgba(220, 38, 38, 0.8)', font: { size: 10 } }
            };
        }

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
                scales: { 
                    y: { 
                        beginAtZero: false,
                        // Pastikan skala grafik selalu bisa menampilkan garis batas
                        suggestedMin: (sType === 'ph') ? 5 : 0, 
                        suggestedMax: (sType === 'ph') ? 10 : (sType === 'turbidity' || sType === 'ntu') ? 8 : (sType === 'temperature') ? 35 : undefined
                    } 
                },
                plugins: { 
                    legend: { display: false },
                    annotation: {
                        annotations: chartAnnotations
                    }
                }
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
// ==================== MAIN TREND CHART ====================
function initMainChart() {
    const ctx = document.getElementById('mainChart');
    if (!ctx) return;
    mainChart = new Chart(ctx, {
        type: 'line',
        data: { labels: [], datasets: [] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: { 
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                }
            },
            scales: { 
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'Nilai Rata-rata' }
                },
                x: {
                    title: { display: true, text: 'Waktu' }
                }
            }
        }
    });
}

function fetchTrendData() {
    if (!mainChart) return;
    
    const filter = document.getElementById('chartFilter').value;
    let url = `/api/v1/sensor-trend?filter=${filter}`;

    // Append custom dates if filter is custom
    if (filter === 'custom') {
        const start = document.getElementById('customStartDate').value;
        const end = document.getElementById('customEndDate').value;
        
        if (!start || !end) {
            alert('Mohon pilih tanggal awal dan akhir.');
            return;
        }
        
        if (new Date(start) > new Date(end)) {
            alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
            return;
        }

        url += `&start_date=${start}&end_date=${end}`;
    }
    
    fetch(url)
        .then(res => res.json())
        .then(res => {
            if (res.status !== 'success') return;
            
            // Format datasets untuk chart js
            const datasets = res.datasets.map((sensor, index) => {
                return {
                    label: sensor.label,
                    data: sensor.data,
                    borderColor: chartColors[index % chartColors.length],
                    backgroundColor: chartColors[index % chartColors.length] + '20',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    spanGaps: true // Penting jika ada data kosong (null) agar garis tersambung
                };
            });

            mainChart.data.labels = res.labels;
            mainChart.data.datasets = datasets;
            mainChart.update();
        })
        .catch(err => console.error('Error fetching trend data:', err));
}
</script>
@endsection
