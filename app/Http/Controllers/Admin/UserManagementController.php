<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Menampilkan daftar akun pemilik industri
    public function index()
    {
        $users = User::where('role', 'pemilik_industri')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // Menampilkan form tambah akun
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan akun baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pemilik_industri'
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pemilik industri berhasil ditambahkan');
    }

    // Menampilkan form edit akun
    public function edit(User $user)
    {
        if ($user->role !== 'pemilik_industri') {
            abort(403);
        }

        return view('admin.users.edit', compact('user'));
    }

    // Mengupdate akun
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'pemilik_industri') {
            abort(403);
        }

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'username' => $validated['username'],
            
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pemilik industri berhasil diperbarui');
    }

    // Menghapus akun
    public function destroy(User $user)
    {
        if ($user->role !== 'pemilik_industri') {
            abort(403);
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pemilik industri berhasil dihapus');
    }
}