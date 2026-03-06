<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings', [
            'user' => Auth::user()
        ]);
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
        ];

        if ($request->hasFile('picture')) {
            // Delete old picture if exists
            if ($user->picture && file_exists(public_path($user->picture))) {
                unlink(public_path($user->picture));
            }

            $image = $request->file('picture');
            $filename = $user->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $path = 'profile_pictures/' . $filename;

            // Save to public/profile_pictures
            $image->move(public_path('profile_pictures'), $filename);

            $data['picture'] = '/profile_pictures/' . $filename;
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => [
                'required',
                'confirmed',
                Password::min(8)

            ],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}