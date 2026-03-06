<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login', [
            'title' => 'Login - Industrial Monitoring'
        ]);
    }

    public function login(Request $request)
    {
        $key = $request->input('username') . '|' . $request->ip();
        $maxAttempts = 3;
        $decaySeconds = 60; // 10 menit

        // Cek apakah user terkunci
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $minutes = floor($seconds / 60);
            $seconds = $seconds % 60;

            return back()->withErrors([
                'username' => "Terlalu banyak percobaan login. Coba lagi dalam {$minutes} menit {$seconds} detik."
            ])->withInput($request->only('username'));
        }

        // Validasi input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            RateLimiter::clear($key); // reset limiter jika berhasil login

            // Redirect sesuai role
            $role = auth()->user()->role;

            return match ($role) {
                'admin' => redirect()->route('admin.dashboard'),
                'pemilik_industri' => redirect()->route('dashboard'),
                default => redirect()->route('login')
                    ->withErrors(['username' => 'Role tidak dikenali.']),
            };
        }

        // Gagal login → hit limiter
        RateLimiter::hit($key, $decaySeconds);

        return back()->withErrors([
            'username' => 'Username atau password salah.'
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}