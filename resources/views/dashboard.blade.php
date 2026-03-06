@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="flex flex-col bg-white shadow-md sticky top-0
                  w-16 md:w-64 h-screen transition-all duration-300">
        @include('partials.sidebar')
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8 overflow-auto">

        <!-- Welcome Section -->
        <div class="mb-6 md:mb-10">
            <h1 class="text-3xl md:text-6xl font-bold">
                <span class="text-orange-600">Selamat Datang</span><br>
                <span class="text-teal-600">di CORAQ</span>
            </h1>

            <div class="bg-white p-4 md:p-6 rounded-lg shadow-md mt-4">
                <p class="text-teal-700 text-base md:text-lg leading-relaxed">
                    CORAQ (Continuous Observation, Remote Analysis, and Quantification) merupakan sistem pemantauan limbah berbasis IoT 
                    yang dirancang untuk melakukan pemantauan berkelanjutan, analisis jarak jauh berbasis Machine Learning, 
                    serta prediksi volume limbah secara otomatis.
                </p>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t-2 border-gray-300 my-6 md:my-8"></div>

        <!-- Waste Status Section -->
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-teal-700 mb-4 md:mb-6">
                Status Limbah
            </h2>

            <!-- Status Card -->
            <div class="bg-white p-4 md:p-6 rounded-lg shadow-md border-l-8 border-{{ $color }}-500 relative w-full">

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">

                    <div>
                        <!-- STATUS -->
                        <h3 class="text-4xl md:text-7xl font-bold text-orange-600 mb-2">
                            {{ $status }}
                        </h3>

                        <p class="text-gray-600">
                            Status limbah berdasarkan data sensor terbaru
                        </p>
                    </div>

                    <a href="{{ route('monitoring') }}"
                        class="mt-4 md:mt-0 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md text-sm transition">
                        Lihat Monitoring
                    </a>

                </div>

                <!-- SENSOR DATA -->
                <div class="mt-6 pt-4 border-t border-gray-200">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-gray-700">

                        <!-- PH -->
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-500">pH Air</p>
                            <p class="text-xl font-semibold">
                                {{ $ph->value ?? '-' }}
                            </p>
                        </div>

                        <!-- TURBIDITY -->
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-500">Turbidity</p>
                            <p class="text-xl font-semibold">
                                {{ $turbidity->value ?? '-' }}
                            </p>
                        </div>

                        <!-- TEMPERATURE -->
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-500">Temperature</p>
                            <p class="text-xl font-semibold">
                                {{ $temperature->value ?? '-' }} °C
                            </p>
                        </div>

                    </div>

                </div>

                <!-- LAST UPDATE -->
<div class="mt-4 pt-4 border-t border-gray-200">
    <div class="flex items-center text-sm text-gray-500">
        <i class="fas fa-clock mr-2"></i>
        <span>
            Terakhir diperbarui: 
            {{ $lastUpdate ? \Carbon\Carbon::parse($lastUpdate)->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}
        </span>
    </div>
</div>

            </div>

        </div>

    </main>
</div>
@endsection