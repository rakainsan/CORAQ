@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">
            <h1 class="text-6xl font-bold mb-10">
                <span class="text-orange-600">Pengaturan</span><br>
                <span class="text-teal-600">Akun</span>
            </h1>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Profile Update Section -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-3xl font-bold text-teal-700 mb-6">Profil</h2>

                    <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-col sm:flex-row gap-6 items-start">
                            <!-- Profile Picture -->
                            <div class="flex flex-col items-center">
                                @if (Auth::user()->picture)
                                    <img src="{{ asset(Auth::user()->picture) }}" alt="Profile Picture"
                                        class="w-32 h-32 rounded-full object-cover mb-4">
                                @else
                                    <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                @endif
                                <input type="file" id="picture" name="picture" class="hidden">
                                <button type="button" onclick="document.getElementById('picture').click()"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm transition">
                                    Ganti Foto
                                </button>
                                @error('picture')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Profile Info -->
                            <div class="flex-1 space-y-4 w-full">
                                <div>
                                    <label for="username"
                                        class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                    <input type="text" id="username" name="username"
                                        value="{{ old('username', Auth::user()->username) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                                    @error('username')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', Auth::user()->email) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                                    @error('email')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div> -->

                                <div class="pt-2">
                                    <button type="submit"
                                        class="px-6 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 transition">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Password Update Section -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-3xl font-bold text-teal-700 mb-6">Password</h2>

                    <form method="POST" action="{{ route('settings.password.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Password
                                    Saat Ini</label>
                                <input type="password" id="current_password" name="current_password"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                                @error('current_password')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">Password
                                    Baru</label>
                                <input type="password" id="new_password" name="new_password"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                                @error('new_password')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                            </div>

                            <div class="pt-2">
                                <button type="submit"
                                    class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                                    Ubah Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Preview image when selected
        document.getElementById('picture').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();

                reader.onload = function(event) {
                    const imgElement = document.querySelector('img[alt="Profile Picture"]');
                    if (imgElement) {
                        imgElement.src = event.target.result;
                    } else {
                        const placeholder = document.querySelector('.bg-gray-200');
                        if (placeholder) {
                            placeholder.innerHTML =
                                `<img src="${event.target.result}" alt="Profile Picture" class="w-32 h-32 rounded-full object-cover">`;
                        }
                    }
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
