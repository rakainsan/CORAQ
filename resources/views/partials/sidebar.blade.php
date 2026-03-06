<div class="h-screen bg-white w-16 md:w-64 flex flex-col px-2 md:px-6 py-6 shadow-md sticky top-0">
    <!-- Logo -->
    <img src="{{ asset('CoraqLogo.png') }}" class="mx-auto mb-10" style="max-width: 130px;">

    <nav class="flex flex-col gap-3 flex-1 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
            class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] font-semibold hover:bg-[#B2DFDB] transition {{ request()->is('dashboard') || request()->is('admin-dashboard') ? 'bg-[#E0F2F1]' : '' }}">
            <i class="fas fa-tachometer-alt w-6 text-center text-lg md:text-xl"></i>
            <span class="hidden md:inline text-sm md:text-base">Dashboard</span>
        </a>

        @if (auth()->user()->isPemilikIndustri())
            <!-- Prediction -->
            <a href="{{ route('prediction') }}"
                class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('prediction') ? 'bg-[#E0F2F1]' : '' }}">
                <i class="fas fa-chart-line w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline text-sm md:text-base">Prediksi</span>
            </a>

            <!-- Monitoring -->
            <a href="{{ route('monitoring') }}"
                class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('monitoring') ? 'bg-[#E0F2F1]' : '' }}">
                <i class="fas fa-eye w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline text-sm md:text-base">Monitoring</span>
            </a>

            <!-- History -->
            <a href="{{ route('history') }}"
                class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('history') ? 'bg-[#E0F2F1]' : '' }}">
                <i class="fas fa-history w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline text-sm md:text-base">History</span>
            </a>
        @endif

        @if (auth()->user()->isAdmin())
            <!-- Manajemen Akun -->
            <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('admin/users*') ? 'bg-[#E0F2F1]' : '' }}">
                <i class="fas fa-users-cog w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline text-sm md:text-base">Manajemen Akun</span>
            </a>

            <!-- Manajemen Sensor -->
            <a href="{{ route('admin.sensors.index') }}"
                class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('admin/sensors*') ? 'bg-[#E0F2F1]' : '' }}">
                <i class="fas fa-microchip w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline text-sm md:text-base">Manajemen Sensor</span>
            </a>
        @endif

        <!-- Settings -->
        <a href="{{ route('settings') }}"
            class="flex items-center gap-2 md:gap-3 px-2 md:px-4 py-2 rounded-lg text-[#317A8D] hover:bg-[#E0F2F1] transition {{ request()->is('settings') ? 'bg-[#E0F2F1]' : '' }}">
            <i class="fas fa-cog w-6 text-center text-lg md:text-xl"></i>
            <span class="hidden md:inline text-sm md:text-base">Settings</span>
        </a>
    </nav>

    <div class="mt-auto pt-4 border-t border-gray-200">
        <!-- User Info -->
        <div class="flex items-center gap-3 mb-4 px-2">
            <div class="flex-shrink-0">
                @if (Auth::user()->picture)
                    <img src="{{ asset(Auth::user()->picture) }}"
                        class="w-10 h-10 rounded-full object-cover border-2 
                                {{ auth()->user()->isAdmin() ? 'border-purple-300' : 'border-orange-300' }}">
                @else
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center 
                               {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-600' : 'bg-orange-100 text-orange-600' }}">
                        <span class="text-sm md:text-base font-medium">{{ substr(Auth::user()->username, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            <div class="min-w-0">
                <p class="text-xs md:text-sm font-medium text-gray-900 truncate">{{ Auth::user()->username }}</p>
                <div class="flex items-center gap-1 mt-1">
                    <span
                        class="text-xs md:text-sm px-2 py-1 rounded-full 
                               {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-800 font-bold' : 'bg-orange-100 text-orange-800 font-bold' }}">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Pemilik Industri' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-2 md:px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 transition text-sm md:text-base">
                <i class="fas fa-sign-out-alt w-6 text-center text-lg md:text-xl"></i>
                <span class="hidden md:inline">Logout</span>
            </button>
        </form>
    </div>
</div>
