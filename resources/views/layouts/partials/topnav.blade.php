{{-- Top Navigation Bar --}}
<header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-[#E4E0DD] h-16 flex items-center justify-between px-4 lg:px-10 flex-shrink-0">
    <div class="flex items-center gap-4 flex-1">
        {{-- Mobile Menu Toggle --}}
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 text-gray-600">
            <iconify-icon icon="lucide:menu" width="24"></iconify-icon>
        </button>
        {{-- Search --}}
        <div class="relative max-w-xs w-full hidden md:block">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <iconify-icon icon="lucide:search" class="text-gray-400" width="16"></iconify-icon>
            </div>
            <input type="text" placeholder="Cari data..." class="w-full pl-10 pr-4 py-2 bg-white border border-[#E4E0DD] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 font-[Roboto]">
        </div>
    </div>

    <div class="flex items-center gap-6">
        {{-- Notifications --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-gray-600">
                <iconify-icon icon="lucide:bell" width="20"></iconify-icon>
                <span class="absolute top-0.5 right-0.5 w-4 h-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center font-bold">3</span>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak
                 class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-200 z-50 py-2">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-800">Notifikasi</p>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50">
                        <p class="text-sm text-gray-700">Pengajuan cuti baru dari <strong>Lukman Hakim</strong></p>
                        <p class="text-xs text-gray-400 mt-1">5 menit yang lalu</p>
                    </a>
                </div>
            </div>
        </div>

        {{-- User Profile --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-3 hover:bg-gray-50 rounded-xl px-2 py-1.5">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-[#161A1D]" style="font-family: 'Manrope', sans-serif;">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-[#55616D]" style="font-family: 'Manrope', sans-serif;">{{ auth()->user()->roles->first()?->name ?? 'User' }}</p>
                </div>
                <div class="w-9 h-9 bg-[#E8F5ED] rounded-full flex items-center justify-center overflow-hidden border-2 border-[#14B866]/20">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" class="w-full h-full object-cover" alt="Avatar">
                    @else
                        <span class="text-[#14B866] text-sm font-bold" style="font-family: 'Manrope', sans-serif;">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    @endif
                </div>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak
                 class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 z-50 py-2">
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    <iconify-icon icon="lucide:user" width="16"></iconify-icon> Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 w-full text-left">
                        <iconify-icon icon="lucide:log-out" width="16"></iconify-icon> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
