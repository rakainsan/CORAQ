<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sensor;

class AdminController extends Controller
{
    // Menampilkan dashboard admin
    public function index()
    {
        $userCount = User::where('role', 'pemilik_industri')->count();
        $sensorCount = Sensor::count();

        return view('admin.dashboard', compact('userCount', 'sensorCount'));
    }
}