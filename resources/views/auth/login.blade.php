<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login' }} | CORAQ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .auth-bg {
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 50%, #99f6e4 100%);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="auth-bg min-h-screen flex items-center">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row justify-center items-center gap-12">
            <!-- Left Side - Branding -->
            <div class="text-center lg:text-left max-w-md">
                <div class="flex items-center justify-center lg:justify-start mb-6">
                    <img src="CoraqLogo.png" class="mx-auto mb-10" style="max-width: 360px">
                </div>
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">Sistem Monitoring Industri</h2>
                <p class="text-gray-600 mb-6">
                    Platform canggih untuk memantau dan menganalisis data industri secara real-time.
                </p>
                <div class="hidden lg:block">
                    <img src="https://illustrations.popsy.co/teal/digital-nomad.svg" alt="Industrial Illustration"
                        class="w-full max-w-xs">
                </div>
            </div>

            <!-- Right Side - Login Card -->
            <div class="bg-white rounded-xl card-shadow p-8 w-full max-w-md">
                <h3 class="text-2xl font-bold text-gray-800 mb-1">Masuk ke Akun</h3>
                <p class="text-gray-500 mb-6">Gunakan kredensial Anda untuk mengakses dashboard</p>

                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <div class="font-bold mb-1">Terjadi kesalahan!</div>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="username" name="username" required autofocus
                                class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" required
                                class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"
                                placeholder="Masukkan password">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" id="remember" name="remember"
                                class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
                        </div>

                        <!-- FIX: Lupa password ke WhatsApp -->
                        <a href="https://wa.me/6285122006232?text=Halo%20Admin%20CORAQ,%20saya%20lupa%20password%20akun%20saya."
                           target="_blank"
                           class="text-sm font-medium text-teal-600 hover:text-teal-500">
                           Lupa password?
                        </a>
                    </div>

                    <button type="submit"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white py-2.5 px-4 rounded-lg font-medium focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition duration-200">
                        <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500">
                        Belum punya akun?
                        <!-- FIX: Hubungi admin ke WhatsApp -->
                        <a href="https://wa.me/6285122006232?text=Halo%20Admin%20CORAQ,%20saya%20ingin%20meminta%20akses%20akun."
                           target="_blank"
                           class="font-medium text-teal-600 hover:text-teal-500">
                           Hubungi admin
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>