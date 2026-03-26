<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRIS PPTQ Nurul Iman')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Manrope:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&family=Open+Sans:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@3.0.2/dist/iconify-icon.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: "Inter", ui-sans-serif, system-ui, -apple-system, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased; background-color: #F3F5F6; }
        h1, h2, h3, h4, h5, h6 { font-family: "Outfit", ui-sans-serif, system-ui, sans-serif; font-weight: 700; letter-spacing: -0.01em; color: #161A1D; }
        .sidebar-gradient-active { background: linear-gradient(90deg, rgba(20, 184, 102, 0.1) 0%, rgba(20, 184, 102, 0) 100%); }
        .soft-shadow { box-shadow: 0 2px 15px -3px rgba(0,0,0,0.07), 0 4px 6px -2px rgba(0,0,0,0.05); }
        .card-shadow { box-shadow: 0px 2px 4px 0px rgba(0,0,0,0.07); }
        .sidebar-item { font-family: "Manrope", sans-serif; }
        .logo-text { font-family: "Poppins", sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        ::selection { background-color: rgba(16, 185, 129, 0.2); color: #065f46; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col lg:flex-row" x-data="{ mobileMenuOpen: false }">

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col lg:ml-64 min-w-0">
        {{-- Top Navbar --}}
        @include('layouts.partials.topnav')

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-4 lg:p-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700 flex items-center justify-between text-sm">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-500 hover:text-green-700 text-lg">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700 flex items-center justify-between text-sm">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-500 hover:text-red-700 text-lg">&times;</button>
                </div>
            @endif
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="bg-white border-t border-[#E4E0DD] px-6 py-4 flex items-center justify-between text-xs text-[#55616D]">
            <span>&copy; {{ date('Y') }} Nurul Iman HRIS. All rights reserved.</span>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-[#14B866]">Panduan Pengguna</a>
                <a href="#" class="hover:text-[#14B866]">Bantuan</a>
            </div>
        </footer>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
