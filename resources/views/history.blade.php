<!DOCTYPE html>
@extends('layouts.app')

@section('title', 'History Data')

@section('content')
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-6 overflow-auto">
            <h1 class="page-heading">
                <span class="accent-orange">Riwayat</span>
                <span class="accent-teal">Data Sensor</span>
            </h1>

            <!-- History Data Sensor Section -->
            <div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
                <!-- Header with icon -->
                <div class="flex items-center mb-4">
                    <svg class="w-5 h-5 text-teal-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    <h2 class="text-xl md:text-2xl font-semibold text-teal-700">History Data Sensor</h2>
                </div>

                <!-- Show Entries and Search -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
                    <!-- Show Entries -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-700">Show</span>
                        <select id="sensorPerPage" class="border rounded px-3 py-2 text-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="text-sm text-gray-700">entries</span>
                    </div>

                    <!-- Search -->
                    <div class="relative w-full md:w-64">
                        <input type="text" id="sensorSearch" placeholder="Search..."
                            class="border rounded px-3 py-2 pl-10 w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200" id="sensorHistoryTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No.</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Sensor</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Waktu</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nilai</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Section -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mt-4 gap-4">
                    <!-- Date Filter -->
                    <div class="flex flex-col md:flex-row gap-2 md:gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                            <input type="date" id="sensorStartDate" class="border rounded px-3 py-2 w-full md:w-40">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                            <input type="date" id="sensorEndDate" class="border rounded px-3 py-2 w-full md:w-40">
                        </div>
                        <div class="flex items-end">
                            <button id="applySensorFilter"
                                class="bg-teal-600 text-white px-4 py-2 rounded-md hover:bg-teal-700 transition-colors">
                                Apply Filter
                            </button>
                        </div>
                    </div>

                    <!-- Pagination and Info -->
                    <div class="flex flex-col items-center md:items-end gap-2">
                        <div class="text-sm text-gray-700" id="sensorInfo"></div>
                        <div class="flex space-x-1" id="sensorPagination"></div>
                    </div>
                </div>

                <!-- Print Button -->
                <div class="flex justify-end mt-4">
                    <button id="btnPrintSensor"
    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
    <i class="fas fa-print mr-2"></i> CETAK LAPORAN DATA SENSOR
</button>
                </div>
            </div>

            <!-- History Prediksi Section -->
            <!-- History Prediksi Section -->
            <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                <!-- Header with icon -->
                <div class="flex items-center mb-4">
                    <svg class="w-5 h-5 text-teal-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    <h2 class="text-xl md:text-2xl font-semibold text-teal-700">History Data Produksi</h2>
                </div>

                <!-- Show Entries and Search -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
                    <!-- Show Entries -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-700">Show</span>
                        <select id="predictionPerPage" class="border rounded px-3 py-2 text-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="text-sm text-gray-700">entries</span>
                    </div>

                    <!-- Search -->
                    <div class="relative w-full md:w-64">
                        <input type="text" id="predictionSearch" placeholder="Search..."
                            class="border rounded px-3 py-2 pl-10 w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200" id="predictionHistoryTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No.</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Volume (L)</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status Anomali</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Section -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mt-4 gap-4">
                    <!-- Date Filter -->
                    <div class="flex flex-col md:flex-row gap-2 md:gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                            <input type="date" id="predictionStartDate"
                                class="border rounded px-3 py-2 w-full md:w-40">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                            <input type="date" id="predictionEndDate" class="border rounded px-3 py-2 w-full md:w-40">
                        </div>
                        <div class="flex items-end">
                            <button id="applyPredictionFilter"
                                class="bg-teal-600 text-white px-4 py-2 rounded-md hover:bg-teal-700 transition-colors">
                                Apply Filter
                            </button>
                            <div id="filterDebug" class="text-xs text-gray-500 mt-2 hidden">
                                Debug: start_date=<span id="debugStart"></span>, end_date=<span id="debugEnd"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination and Info -->
                    <div class="flex flex-col items-center md:items-end gap-2">
                        <div class="text-sm text-gray-700" id="predictionInfo"></div>
                        <div class="flex space-x-1" id="predictionPagination"></div>
                    </div>
                </div>

                <!-- Print Button -->
                <div class="flex justify-end mt-4">
                    <button id="btnPrintPrediction"
    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
    <i class="fas fa-print mr-2"></i> CETAK LAPORAN HASIL PRODUKSI
</button>

                </div>
            </div>
        </main>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Object global untuk menyimpan semua fungsi dan variabel
            window.historyApp = {
                // Variabel state
                currentSensorPage: 1,
                currentPredictionPage: 1,
                sensorPerPage: 10,
                predictionPerPage: 10,
                sensorStartDate: '',
                sensorEndDate: '',
                sensorSearch: '',
                predictionSearch: '',
                predictionStartDate: '',
                predictionEndDate: '',

                // Fungsi format tanggal
                formatDate: function(dateString) {
                    if (!dateString) return '-';
                    const options = {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    };
                    return new Date(dateString).toLocaleString('id-ID', options);
                },

                // Fungsi untuk mengambil data sensor
                fetchSensorData: function(page = 1) {
                    this.currentSensorPage = page;
                    $.ajax({
                        url: '/get-sensor-history',
                        type: 'GET',
                        data: {
                            page: page,
                            per_page: this.sensorPerPage,
                            start_date: this.sensorStartDate,
                            end_date: this.sensorEndDate,
                            search: this.sensorSearch // Kirim parameter search
                            // search: $('#sensorSearch').val()
                        },
                        success: function(response) {
                            historyApp.renderSensorTable(response.data);
                            historyApp.renderSensorPagination(response);
                        },
                        error: function(xhr) {
                            console.error('Error fetching sensor data:', xhr.responseText);
                            $('#sensorHistoryTable tbody').html(
                                '<tr><td colspan="5" class="px-4 py-4 text-center text-sm text-red-500">Error loading data. Please try again.</td></tr>'
                            );
                        }
                    });
                },

                // Fungsi untuk mengambil data prediksi
                fetchPredictionData: function(page = 1) {
                    this.currentPredictionPage = page;

                    // Format tanggal ke YYYY-MM-DD
                    const formatDate = (dateString) => {
                        if (!dateString) return null;
                        const parts = dateString.split('-');
                        if (parts.length === 3) {
                            return `${parts[0]}-${parts[1]}-${parts[2]}`;
                        }
                        return dateString;
                    };

                    const params = {
                        page: page,
                        per_page: this.predictionPerPage,
                        start_date: formatDate(this.predictionStartDate),
                        end_date: formatDate(this.predictionEndDate),
                        search: this.predictionSearch
                    };

                    console.log('Fetching prediction data with params:', params); // Debugging

                    $.ajax({
                        url: '/get-prediction-history',
                        type: 'GET',
                        data: params,
                        success: function(response) {
                            historyApp.renderPredictionTable(response.data);
                            historyApp.renderPredictionPagination(response);
                        },
                        error: function(xhr) {
                            console.error('Error fetching prediction data:', xhr.responseText);
                            $('#predictionHistoryTable tbody').html(
                                '<tr><td colspan="4" class="px-4 py-4 text-center text-sm text-red-500">Error loading data</td></tr>'
                            );
                        }
                    });
                },

                // Fungsi untuk render tabel sensor
                renderSensorTable: function(data) {
                    const $tbody = $('#sensorHistoryTable tbody');
                    $tbody.empty();

                    if (!data || data.length === 0) {
                        $tbody.append(
                            '<tr><td colspan="5" class="px-4 py-4 text-center text-sm text-gray-500">No data available</td></tr>'
                        );
                        return;
                    }

                    data.forEach((item, index) => {
                        const badgeClass = {
                                'normal': 'bg-green-100 text-green-800',
                                'warning': 'bg-yellow-100 text-yellow-800',
                                'danger': 'bg-red-100 text-red-800'
                            } [item.status ? item.status.toLowerCase() : ''] ||
                            'bg-gray-100 text-gray-800';

                        const row = `
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">${(this.currentSensorPage - 1) * this.sensorPerPage + index + 1}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${item.sensor_name || '-'}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">${this.formatDate(item.created_at)}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${item.value || '0'} ${item.unit || ''}</td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 rounded-full text-xs ${badgeClass}">${item.status ? item.status.toUpperCase() : 'UNKNOWN'}</span>
                        </td>
                    </tr>
                `;
                        $tbody.append(row);
                    });
                },

                // Fungsi untuk render tabel prediksi
                // renderPredictionTable: function(data) {
                //     const $tbody = $('#predictionHistoryTable tbody');
                //     $tbody.empty();

                //     if (!data || data.length === 0) {
                //         $tbody.append(
                //             '<tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No data available</td></tr>'
                //         );
                //         return;
                //     }

                //     data.forEach((item, index) => {
                //         const badgeClass = {
                //                 'normal': 'bg-green-100 text-green-800',
                //                 'warning': 'bg-yellow-100 text-yellow-800',
                //                 'danger': 'bg-red-100 text-red-800'
                //             } [item.status_anomali ? item.status_anomali.toLowerCase() : ''] ||
                //             'bg-gray-100 text-gray-800';

                //         const row = `
            //     <tr>
            //         <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">${(this.currentPredictionPage - 1) * this.predictionPerPage + index + 1}</td>
            //         <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${this.formatDate(item.waktu)}</td>
            //         <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${item.volume ? parseFloat(item.volume).toFixed(2) : '0.00'}</td>
            //         <td class="px-4 py-4 whitespace-nowrap">
            //             <span class="px-2 py-1 rounded-full text-xs ${badgeClass}">${item.status_anomali ? item.status_anomali.toUpperCase() : 'UNKNOWN'}</span>
            //         </td>
            //     </tr>
            // `;
                //         $tbody.append(row);
                //     });
                // },

                renderPredictionTable: function(data) {
                    const $tbody = $('#predictionHistoryTable tbody');
                    $tbody.empty();

                    if (!data || data.length === 0) {
                        $tbody.append(
                            '<tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">No data available</td></tr>'
                        );
                        return;
                    }

                    data.forEach((item, index) => {
                        const badgeClass = {
                                'normal': 'bg-green-100 text-green-800',
                                'warning': 'bg-yellow-100 text-yellow-800',
                                'danger': 'bg-red-100 text-red-800'
                            } [item.status_anomali ? item.status_anomali.toLowerCase() : ''] ||
                            'bg-gray-100 text-gray-800';

                        const row = `
            <tr>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">${(this.currentPredictionPage - 1) * this.predictionPerPage + index + 1}</td>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${this.formatDate(item.waktu)}</td>
                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${item.volume ? item.volume.toLocaleString() : '0'}</td>
                <td class="px-4 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 rounded-full text-xs ${badgeClass}">${item.status_anomali ? item.status_anomali.toUpperCase() : 'NORMAL'}</span>
                </td>
            </tr>
        `;
                        $tbody.append(row);
                    });
                },
                // Fungsi untuk render pagination sensor (dengan batasan maksimal 5 halaman)
                renderSensorPagination: function(response) {
                    const $pagination = $('#sensorPagination');
                    $pagination.empty();

                    // Info
                    const start = (response.current_page - 1) * response.per_page + 1;
                    const end = Math.min(response.current_page * response.per_page, response.total);
                    $('#sensorInfo').text(`Showing ${start} to ${end} of ${response.total} entries`);

                    // Previous button
                    const prevDisabled = response.current_page === 1 ? 'disabled' : '';
                    $pagination.append(`
                <button ${prevDisabled} 
                    class="px-3 py-1 rounded bg-gray-100 text-gray-700 ${prevDisabled ? 'cursor-not-allowed opacity-50' : 'hover:bg-gray-200'}" 
                    data-page="${response.current_page - 1}">
                    Previous
                </button>
            `);

                    // Page numbers (maksimal 5 halaman)
                    const totalPages = response.last_page;
                    const currentPage = response.current_page;
                    const maxVisiblePages = 5;
                    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

                    if (endPage - startPage + 1 < maxVisiblePages) {
                        startPage = Math.max(1, endPage - maxVisiblePages + 1);
                    }

                    // First page
                    if (startPage > 1) {
                        $pagination.append(`
                    <button class="px-3 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200" 
                        data-page="1">
                        1
                    </button>
                `);
                        if (startPage > 2) {
                            $pagination.append('<span class="px-3 py-1">...</span>');
                        }
                    }

                    // Visible pages
                    for (let i = startPage; i <= endPage; i++) {
                        const active = i === currentPage ? 'bg-teal-600 text-white' :
                            'bg-gray-100 text-gray-700 hover:bg-gray-200';
                        $pagination.append(`
                    <button class="px-3 py-1 rounded ${active}" 
                        data-page="${i}">
                        ${i}
                    </button>
                `);
                    }

                    // Last page
                    if (endPage < totalPages) {
                        if (endPage < totalPages - 1) {
                            $pagination.append('<span class="px-3 py-1">...</span>');
                        }
                        $pagination.append(`
                    <button class="px-3 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200" 
                        data-page="${totalPages}">
                        ${totalPages}
                    </button>
                `);
                    }

                    // Next button
                    const nextDisabled = response.current_page === response.last_page ? 'disabled' : '';
                    $pagination.append(`
                <button ${nextDisabled} 
                    class="px-3 py-1 rounded bg-gray-100 text-gray-700 ${nextDisabled ? 'cursor-not-allowed opacity-50' : 'hover:bg-gray-200'}" 
                    data-page="${response.current_page + 1}">
                    Next
                </button>
            `);
                },

                // Fungsi untuk render pagination prediksi (dengan batasan maksimal 5 halaman)
                renderPredictionPagination: function(response) {
                    const $pagination = $('#predictionPagination');
                    $pagination.empty();

                    // Info
                    const start = (response.current_page - 1) * response.per_page + 1;
                    const end = Math.min(response.current_page * response.per_page, response.total);
                    $('#predictionInfo').text(`Showing ${start} to ${end} of ${response.total} entries`);

                    // Previous button
                    const prevDisabled = response.current_page === 1 ? 'disabled' : '';
                    $pagination.append(`
                <button ${prevDisabled} 
                    class="px-3 py-1 rounded bg-gray-100 text-gray-700 ${prevDisabled ? 'cursor-not-allowed opacity-50' : 'hover:bg-gray-200'}" 
                    data-page="${response.current_page - 1}">
                    Previous
                </button>
            `);

                    // Page numbers (maksimal 5 halaman)
                    const totalPages = response.last_page;
                    const currentPage = response.current_page;
                    const maxVisiblePages = 5;
                    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

                    if (endPage - startPage + 1 < maxVisiblePages) {
                        startPage = Math.max(1, endPage - maxVisiblePages + 1);
                    }

                    // First page
                    if (startPage > 1) {
                        $pagination.append(`
                    <button class="px-3 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200" 
                        data-page="1">
                        1
                    </button>
                `);
                        if (startPage > 2) {
                            $pagination.append('<span class="px-3 py-1">...</span>');
                        }
                    }

                    // Visible pages
                    for (let i = startPage; i <= endPage; i++) {
                        const active = i === currentPage ? 'bg-teal-600 text-white' :
                            'bg-gray-100 text-gray-700 hover:bg-gray-200';
                        $pagination.append(`
                    <button class="px-3 py-1 rounded ${active}" 
                        data-page="${i}">
                        ${i}
                    </button>
                `);
                    }

                    // Last page
                    if (endPage < totalPages) {
                        if (endPage < totalPages - 1) {
                            $pagination.append('<span class="px-3 py-1">...</span>');
                        }
                        $pagination.append(`
                    <button class="px-3 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200" 
                        data-page="${totalPages}">
                        ${totalPages}
                    </button>
                `);
                    }

                    // Next button
                    const nextDisabled = response.current_page === response.last_page ? 'disabled' : '';
                    $pagination.append(`
                <button ${nextDisabled} 
                    class="px-3 py-1 rounded bg-gray-100 text-gray-700 ${nextDisabled ? 'cursor-not-allowed opacity-50' : 'hover:bg-gray-200'}" 
                    data-page="${response.current_page + 1}">
                    Next
                </button>
            `);
                }
            };

            // Event delegation untuk pagination
            $(document).on('click', '#sensorPagination button[data-page]', function() {
                const page = $(this).data('page');
                historyApp.fetchSensorData(page);
            });

            $(document).on('click', '#predictionPagination button[data-page]', function() {
                const page = $(this).data('page');
                historyApp.fetchPredictionData(page);
            });

            // Event listeners untuk filter dan pagination
            $('#sensorPerPage').change(function() {
                historyApp.sensorPerPage = $(this).val();
                historyApp.fetchSensorData(1);
            });

            $('#predictionPerPage').change(function() {
                historyApp.predictionPerPage = $(this).val();
                historyApp.fetchPredictionData(1);
            });

            $('#applySensorFilter').click(function() {
                historyApp.sensorStartDate = $('#sensorStartDate').val();
                historyApp.sensorEndDate = $('#sensorEndDate').val();
                historyApp.fetchSensorData(1);
            });

            $('#applyPredictionFilter').click(function() {
                const startDate = $('#predictionStartDate').val();
                const endDate = $('#predictionEndDate').val();

                console.log('Applying filter with dates:', startDate, endDate);

                historyApp.predictionStartDate = startDate;
                historyApp.predictionEndDate = endDate;
                historyApp.fetchPredictionData(1);
            });


            let sensorSearchTimeout;
            $('#sensorSearch').on('input', function() {
                clearTimeout(sensorSearchTimeout);
                sensorSearchTimeout = setTimeout(() => {
                    historyApp.sensorSearch = $(this).val();
                    historyApp.fetchSensorData(1);
                }, 300); // Waktu debounce 300ms
            });

            let predictionSearchTimeout;
            $('#predictionSearch').on('input', function() {
                clearTimeout(predictionSearchTimeout);
                predictionSearchTimeout = setTimeout(() => {
                    historyApp.predictionSearch = $(this).val();
                    historyApp.fetchPredictionData(1);
                }, 300);
            });

            // Inisialisasi data dengan default date range (last 7 days)
            // const endDate = new Date();
            // const startDate = new Date();
            // startDate.setDate(endDate.getDate() - 7);

            // $('#sensorStartDate').val(startDate.toISOString().split('T')[0]);
            // $('#sensorEndDate').val(endDate.toISOString().split('T')[0]);
            // $('#predictionStartDate').val(startDate.toISOString().split('T')[0]);
            // $('#predictionEndDate').val(endDate.toISOString().split('T')[0]);

            // Load initial data
            historyApp.fetchSensorData();
            historyApp.fetchPredictionData();
        });
            // Event listener untuk tombol print sensor
$('#btnPrintSensor').click(function() {
    const startDate = $('#sensorStartDate').val();
    const endDate = $('#sensorEndDate').val();

    // Ambil tombol, tampilkan loader
    const $button = $(this);
    const originalText = $button.html();
    $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Sedang proses...');

    const url = `/history/sensor/print?start_date=${startDate}&end_date=${endDate}`;

    fetch(url)
        .then(res => res.blob())
        .then(blob => {
            const blobUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = blobUrl;
            a.download = `laporan-sensor-${new Date().toISOString().slice(0,19).replace(/[:T]/g,'')}.pdf`;
            document.body.appendChild(a);
            a.click();
            a.remove();

            // Reset tombol
            $button.prop('disabled', false).html(originalText);
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat download laporan.');
            $button.prop('disabled', false).html(originalText);
        });
});

// Event listener untuk tombol print prediksi
$('#btnPrintPrediction').click(function() {
    const startDate = $('#predictionStartDate').val();
    const endDate = $('#predictionEndDate').val();

    // Ambil tombol, tampilkan loader
    const $button = $(this);
    const originalText = $button.html();
    $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Sedang proses...');

    const url = `/history/prediction/print?start_date=${startDate}&end_date=${endDate}`;

    fetch(url)
        .then(res => res.blob())
        .then(blob => {
            const blobUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = blobUrl;
            a.download = `laporan-prediksi-${new Date().toISOString().slice(0,19).replace(/[:T]/g,'')}.pdf`;
            document.body.appendChild(a);
            a.click();
            a.remove();

            // Reset tombol
            $button.prop('disabled', false).html(originalText);
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat download laporan.');
            $button.prop('disabled', false).html(originalText);
        });
});


       function printSensorReport() {
    const startDate = $('#sensorStartDate').val();
    const endDate = $('#sensorEndDate').val();
    const url = `/history/sensor/print?start_date=${startDate}&end_date=${endDate}`;

    // Tampilkan loader sementara
    const $button = $('#btnPrintSensor');
    $button.prop('disabled', true).text('Sedang proses...');

    fetch(url)
        .then(res => res.blob())
        .then(blob => {
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = `laporan-data-sensor-${new Date().toISOString().replace(/[:.]/g,'')}.pdf`;
            link.click();
        })
        .catch(err => {
            alert('Gagal mengunduh PDF.');
            console.error(err);
        })
        .finally(() => {
            $button.prop('disabled', false).html('<i class="fas fa-print mr-2"></i> CETAK LAPORAN DATA SENSOR');
        });
}

function printPredictionReport() {
    const startDate = $('#predictionStartDate').val();
    const endDate = $('#predictionEndDate').val();
    const url = `/history/prediction/print?start_date=${startDate}&end_date=${endDate}`;

    // Tampilkan loader sementara
    const $button = $('#btnPrintPrediction');
    $button.prop('disabled', true).text('Sedang proses...');

    fetch(url)
        .then(res => res.blob())
        .then(blob => {
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = `laporan-hasil-produksi-${new Date().toISOString().replace(/[:.]/g,'')}.pdf`;
            link.click();
        })
        .catch(err => {
            alert('Gagal mengunduh PDF.');
            console.error(err);
        })
        .finally(() => {
            $button.prop('disabled', false).html('<i class="fas fa-print mr-2"></i> CETAK LAPORAN HASIL PRODUKSI');
        });
}

    </script>
@endsection
