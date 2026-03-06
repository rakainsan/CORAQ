@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="text-3xl font-bold text-teal-800 mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Statistik Pengguna -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">Total Pemilik Industri</h2>
                    <p class="text-3xl font-bold text-teal-600">{{ $userCount }}</p>
                </div>
                <div class="bg-teal-100 p-4 rounded-full">
                    <i class="fas fa-users text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Statistik Sensor -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">Total Sensor</h2>
                    <p class="text-3xl font-bold text-teal-600">{{ $sensorCount }}</p>
                </div>
                <div class="bg-teal-100 p-4 rounded-full">
                    <i class="fas fa-microchip text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.users.create') }}"
                class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                <i class="fas fa-user-plus mr-2"></i> Tambah Akun
            </a>
            <a href="{{ route('admin.sensors.create') }}"
                class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Sensor
            </a>
        </div>
    </div>
@endsection
