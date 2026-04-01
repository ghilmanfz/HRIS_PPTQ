@php
    $user = auth()->user();
    $allMenuItems = [
        ['route' => 'dashboard',            'label' => 'Dashboard',           'icon' => 'lucide:layout-dashboard',  'module' => 'dashboard',         'action' => 'read', 'hide_if' => null],
        ['route' => 'dashboard.admin',      'label' => 'Dashboard Admin',     'icon' => 'lucide:shield-half',       'module' => 'dashboard_admin',   'action' => 'read', 'hide_if' => null],
        ['route' => 'employees.index',      'label' => 'Data Pegawai',        'icon' => 'lucide:users',             'module' => 'manajemen_pegawai', 'action' => 'read', 'hide_if' => null],
        ['route' => 'schedules.index',      'label' => 'Jadwal Mengajar',     'icon' => 'lucide:calendar',          'module' => 'jadwal_tugas',      'action' => 'create', 'hide_if' => null],
        ['route' => 'my-schedule',          'label' => 'Jadwal Saya',         'icon' => 'lucide:calendar-days',     'module' => 'jadwal_tugas',      'action' => 'read', 'hide_if' => null, 'require_no_action' => ['jadwal_tugas' => 'create']],
        ['route' => 'attendance.index',     'label' => 'Kehadiran & Izin',    'icon' => 'lucide:clipboard-check',   'module' => 'presensi_kehadiran','action' => 'create', 'hide_if' => null],
        ['route' => 'my-attendance.index',  'label' => 'Kehadiran & Izin',    'icon' => 'lucide:clipboard-list',    'module' => 'presensi_kehadiran','action' => 'read',   'hide_if' => null, 'require_no_action' => ['presensi_kehadiran' => 'create']],
        ['route' => 'session-swaps.index',  'label' => 'Tukar Jam',           'icon' => 'lucide:arrow-left-right',  'module' => 'tukar_jam',         'action' => 'update', 'hide_if' => null],
        ['route' => 'my-swaps.index',       'label' => 'Tukar Jam Saya',      'icon' => 'lucide:repeat',            'module' => 'tukar_jam',         'action' => 'read',   'hide_if' => null, 'require_no_action' => ['tukar_jam' => 'update']],
        ['route' => 'payroll.index',        'label' => 'Payroll',             'icon' => 'lucide:banknote',          'module' => 'payroll',           'action' => 'create', 'hide_if' => null],
        ['route' => 'my-payroll.index',     'label' => 'Slip Gaji Saya',      'icon' => 'lucide:receipt',           'module' => 'payroll',           'action' => 'read',   'hide_if' => null, 'require_no_action' => ['payroll' => 'create']],
        ['route' => 'reports.index',        'label' => 'Laporan',             'icon' => 'lucide:bar-chart-3',       'module' => 'laporan_strategis', 'action' => 'read', 'hide_if' => null],
        ['route' => 'announcements.index',  'label' => 'Atur Pengumuman',     'icon' => 'lucide:megaphone',         'module' => 'pengumuman',        'action' => 'read', 'hide_if' => null],
    ];
    $settingsMenuItems = [
        ['route' => 'users.index',              'label' => 'Manajemen User',   'icon' => 'lucide:user-cog',     'module' => 'manajemen_user',    'action' => 'read', 'hide_if' => null],
        ['route' => 'roles.index',              'label' => 'Manajemen Roles',  'icon' => 'lucide:shield-check', 'module' => 'manajemen_role',    'action' => 'read', 'hide_if' => null],
        ['route' => 'attendance-locations.index','label' => 'Lokasi Absen',    'icon' => 'lucide:map-pin',      'module' => 'presensi_kehadiran','action' => 'create', 'hide_if' => null],
    ];
    $bottomMenuItems = [
        ['route' => 'profile', 'label' => 'Profil Saya', 'icon' => 'lucide:user-circle', 'module' => null, 'action' => 'read', 'hide_if' => null],
    ];
    $filterMenu = function($items) use ($user) {
        return array_filter($items, function($item) use ($user) {
            if ($item['module'] === null) return true;
            $action = $item['action'] ?? 'read';
            if ($action === 'read') {
                if (!$user->canAccessModule($item['module'])) return false;
            } else {
                if (!$user->hasPermission($item['module'], $action)) return false;
            }
            if (!empty($item['hide_if']) && $user->canAccessModule($item['hide_if'])) return false;
            if (!empty($item['require_no_action'])) {
                foreach ($item['require_no_action'] as $mod => $act) {
                    if ($user->hasPermission($mod, $act)) return false;
                }
            }
            return true;
        });
    };
    $menuItems        = $filterMenu($allMenuItems);
    $settingsItems    = $filterMenu($settingsMenuItems);
    $hasSettingsItems = count($settingsItems) > 0;
    $isActiveRoute = function($route) {
        try { return request()->routeIs($route . '*') || request()->routeIs($route); }
        catch (\Exception $e) { return false; }
    };
@endphp

{{-- Desktop Sidebar --}}
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#F9FAFB] border-r border-[#DCE0E5] transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
    <div class="p-4 flex items-center gap-3 border-b border-[#DCE0E5] h-16">
        <div class="w-8 h-8 bg-[#17823B] rounded-full flex items-center justify-center flex-shrink-0">
            <iconify-icon icon="lucide:book-open" class="text-white" width="18"></iconify-icon>
        </div>
        <span class="logo-text text-[16px] font-bold text-[#17823B] leading-tight">HRIS PPTQ Nurul Iman</span>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-1 no-scrollbar">
        @foreach($menuItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-3 rounded-xl sidebar-item font-medium text-sm {{ $isActiveRoute($item['route']) ? 'sidebar-gradient-active text-[#14B866] font-semibold' : 'text-[#55616D] hover:bg-gray-100' }}">
            <iconify-icon icon="{{ $item['icon'] }}" width="20" class="{{ $isActiveRoute($item['route']) ? 'text-[#14B866]' : 'text-[#55616D]' }}"></iconify-icon>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
        @if($hasSettingsItems)
        <div class="pt-4 pb-2"><span class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Settings</span></div>
        @foreach($settingsItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-3 rounded-xl sidebar-item font-medium text-sm {{ $isActiveRoute($item['route']) ? 'sidebar-gradient-active text-[#14B866] font-semibold' : 'text-[#55616D] hover:bg-gray-100' }}">
            <iconify-icon icon="{{ $item['icon'] }}" width="20" class="{{ $isActiveRoute($item['route']) ? 'text-[#14B866]' : 'text-[#55616D]' }}"></iconify-icon>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
        @endif
    </nav>
    <div class="p-4 border-t border-[#DCE0E5] space-y-1">
        @foreach($bottomMenuItems as $item)
        <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#55616D] hover:bg-gray-100 sidebar-item font-medium text-sm">
            <iconify-icon icon="{{ $item['icon'] }}" width="20" class="text-[#55616D]"></iconify-icon>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-2.5 w-full text-[#DD3C3C] font-semibold hover:bg-red-50 rounded-xl transition-colors sidebar-item text-sm">
                <iconify-icon icon="lucide:log-out" width="20" class="text-[#DD3C3C]"></iconify-icon>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- Mobile Sidebar Overlay --}}
<div x-show="mobileMenuOpen" x-cloak @click="mobileMenuOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

{{-- Mobile Sidebar --}}
<aside x-show="mobileMenuOpen" x-cloak
       x-transition:enter="transform transition ease-in-out duration-300"
       x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
       x-transition:leave="transform transition ease-in-out duration-300"
       x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-[#F9FAFB] border-r border-[#DCE0E5] shadow-xl lg:hidden flex flex-col">
    <div class="p-4 flex items-center gap-3 border-b border-[#DCE0E5] h-16">
        <div class="w-8 h-8 bg-[#17823B] rounded-full flex items-center justify-center">
            <iconify-icon icon="lucide:book-open" class="text-white" width="18"></iconify-icon>
        </div>
        <span class="logo-text text-[16px] font-bold text-[#17823B]">HRIS PPTQ</span>
        <button @click="mobileMenuOpen = false" class="ml-auto text-gray-400"><iconify-icon icon="lucide:x" width="20"></iconify-icon></button>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-1 no-scrollbar">
        @foreach($menuItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-3 rounded-xl sidebar-item font-medium text-sm {{ $isActiveRoute($item['route']) ? 'sidebar-gradient-active text-[#14B866] font-semibold' : 'text-[#55616D] hover:bg-gray-100' }}">
            <iconify-icon icon="{{ $item['icon'] }}" width="20"></iconify-icon>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
        @if($hasSettingsItems)
        <div class="pt-3 pb-1"><span class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Settings</span></div>
        @foreach($settingsItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-3 rounded-xl sidebar-item font-medium text-sm {{ $isActiveRoute($item['route']) ? 'sidebar-gradient-active text-[#14B866] font-semibold' : 'text-[#55616D] hover:bg-gray-100' }}">
            <iconify-icon icon="{{ $item['icon'] }}" width="20"></iconify-icon>
            <span>{{ $item['label'] }}</span>
        </a>
        @endforeach
        @endif
    </nav>
    <div class="p-4 border-t border-[#DCE0E5]">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-4 py-2.5 w-full text-[#DD3C3C] font-semibold hover:bg-red-50 rounded-xl sidebar-item text-sm">
                <iconify-icon icon="lucide:log-out" width="20"></iconify-icon>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>


