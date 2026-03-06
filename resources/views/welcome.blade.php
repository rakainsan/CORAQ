<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Monitoring</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/@fortawesome/fontawesome-free/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: "Poppins", sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-slate-700">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="h-screen bg-white w-64 flex flex-col px-6 py-6 shadow-md">
            <h1 class="text-2xl font-bold text-[#317A8D] mb-10 text-center">Dhanial</h1>

            <nav class="flex flex-col gap-3">
                <!-- Dashboard -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#317A8D]  font-semibold hover:bg-[#B2DFDB] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10l9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V10z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V9h6v12" />
                    </svg>
                    Dashboard
                </a>

                <!-- Prediksi -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M3 8h18M3 14h18" />
                    </svg>
                    Prediksi
                </a>

                <!-- Monitoring -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#317A8D] bg-[#E0F2F1] font-semibold hover:bg-[#B2DFDB] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 20h9M12 4h9M3 4h.01M3 20h.01M3 10h.01M3 14h.01" />
                    </svg>
                    Monitoring
                </a>

                <!-- History -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                    </svg>
                    History
                </a>

                <!-- Logout -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 6v1" />
                    </svg>
                    Logout
                </a>
            </nav>

            <!-- Footer -->
            <div class="mt-auto flex items-center text-orange-600 gap-2 text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5.121 17.804A6.985 6.985 0 0 1 4 12c0-3.866 3.134-7 7-7s7 3.134 7 7c0 1.657-.57 3.176-1.521 4.404M15 19h.01" />
                </svg>
                Pemilik Industri
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h2 class="text-3xl font-bold text-center text-teal-700 mb-8">MONITORING</h2>

            <!-- Card Container -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- PH Card -->
                <!-- pH Card -->
                <div class="bg-white shadow-md p-5 rounded-xl relative hover:shadow-xl transition">
                    <div class="text-center">
                        <p class="text-7xl font-bold text-teal-600 leading-tight">
                            6<span class="text-xl align-top">v</span>
                        </p>
                        <p class="text-sm text-teal-700 mt-1 font-semibold">
                            Nilai pH limbah cair (rentang 6-9)
                        </p>
                    </div>
                    <div class="bg-orange-100 text-orange-600 text-center mt-4 py-6 rounded-md">
                        <p>pH Value Chart</p>
                    </div>
                    <div
                        class="absolute top-4 right-4 text-teal-600 hover:underline cursor-pointer text-sm flex items-center gap-1">
                        <i class="fas fa-eye"></i> View More
                    </div>
                    <div class="mt-4 text-right text-teal-600 hover:underline text-sm cursor-pointer">
                        View Less
                    </div>
                </div>

                <!-- Turbidity Card -->
                <div class="bg-white shadow-md p-5 rounded-xl hover:shadow-xl transition relative">
                    <div
                        class="absolute top-4 right-4 text-teal-600 hover:underline cursor-pointer text-sm flex items-center gap-1">
                        <i class="fas fa-eye"></i> View More
                    </div>
                    <div class="text-center mt-6">
                        <p class="text-7xl font-bold text-teal-600 leading-tight">
                            6<span class="text-xl align-top">v</span>
                        </p>
                        <p class="font-bold text-teal-800">TURBIDITY</p>
                    </div>
                </div>

                <!-- Temperature Card -->
                <div class="bg-white shadow-md p-5 rounded-xl hover:shadow-xl transition relative">
                    <div
                        class="absolute top-4 right-4 text-teal-600 hover:underline cursor-pointer text-sm flex items-center gap-1">
                        <i class="fas fa-eye"></i> View More
                    </div>
                    <div class="text-center mt-6">
                        <p class="text-7xl font-bold text-teal-600 leading-tight">
                            6<span class="text-xl align-top">v</span>
                        </p>
                        <p class="font-bold text-teal-800">TEMPERATUR</p>
                    </div>
                </div>

            </div>

            <!-- Chart -->
            <div class="mt-10 bg-white shadow-md p-6 rounded-xl">
                <canvas id="myChart" class="w-full h-64"></canvas>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById("myChart");
        new Chart(ctx, {
            type: "line",
            data: {
                labels: [
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                ],
                datasets: [{
                    label: "pH Value",
                    data: [6.5, 6.8, 6.9, 7.0, 6.7, 6.5, 6.6, 6.8, 7.1, 7.2, 6.9, 6.6],
                    borderColor: "#f97316", // orange-500
                    backgroundColor: "rgba(251, 146, 60, 0.2)", // orange-400 with opacity
                    tension: 0.4,
                    fill: true,
                }, ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ` ${context.parsed.y}`;
                            },
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        suggestedMin: 6,
                        suggestedMax: 9,
                    },
                },
            },
        });
    </script>
</body>

</html>
