@extends('layouts.admin')
@section('title', 'Dashboard Monitoring - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-4 lg:p-8 space-y-8 max-w-[1300px] mx-auto w-full">

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1D1A16]" style="font-family:Poppins,sans-serif;">Dashboard Monitoring</h1>
            <p class="text-[#685E55] text-sm mt-1">Selamat datang kembali, {{ $user->name }}. Berikut ringkasan operasional pondok hari ini.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-4 py-2 bg-white border border-[#E4E0DD] rounded-xl text-sm font-semibold text-[#1D1A16]">
                <iconify-icon icon="lucide:calendar" width="16"></iconify-icon>
                <span>{{ now()->translatedFormat('F Y') }}</span>
            </div>
            @if(auth()->user()->canAccessModule('laporan_strategis'))
            <a href="{{ route('reports.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#158f66] shadow-sm transition-colors">
                <iconify-icon icon="lucide:printer" width="16"></iconify-icon>
                <span>Cetak Laporan</span>
            </a>
            @endif
        </div>
    </div>

    {{-- ===== 4 STAT CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        {{-- Kehadiran Hari Ini --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6 flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-[#685E55]">Kehadiran Hari Ini</p>
                    <p class="text-[10px] text-[#685E55]/70 mt-0.5">{{ $adminStats['todayPresent'] }} dari {{ $adminStats['totalEmployees'] }} Guru Hadir</p>
                </div>
                <div class="w-11 h-11 bg-[#18A576]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="lucide:user-check" class="text-[#18A576]" width="20"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#1D1A16]">{{ $adminStats['attendanceRate'] }}%</h2>
                <div class="flex items-center gap-1 mt-1">
                    @if($adminStats['attendanceRate'] >= 75)
                    <iconify-icon icon="lucide:trending-up" class="text-[#18A576]" width="14"></iconify-icon>
                    <span class="text-xs font-semibold text-[#18A576]">Kehadiran Baik</span>
                    @else
                    <iconify-icon icon="lucide:trending-down" class="text-[#DD3C3C]" width="14"></iconify-icon>
                    <span class="text-xs font-semibold text-[#DD3C3C]">Perlu Perhatian</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Total Pegawai Aktif --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6 flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-[#685E55]">Total Pegawai Aktif</p>
                    <p class="text-[10px] text-[#685E55]/70 mt-0.5">Ustadz, Ustadzah & Staf</p>
                </div>
                <div class="w-11 h-11 bg-[#18A576]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="lucide:users" class="text-[#18A576]" width="20"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#1D1A16]">{{ $adminStats['activeEmployees'] }}</h2>
                <div class="flex items-center gap-1 mt-1">
                    <iconify-icon icon="lucide:minus" class="text-[#685E55]" width="14"></iconify-icon>
                    <span class="text-xs font-semibold text-[#685E55]">Stabil vs bulan lalu</span>
                </div>
            </div>
        </div>

        {{-- Pengajuan Izin --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6 flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-[#685E55]">Pengajuan Izin</p>
                    <p class="text-[10px] text-[#685E55]/70 mt-0.5">Menunggu persetujuan</p>
                </div>
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="lucide:clock" class="text-amber-500" width="20"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#1D1A16]">{{ $adminStats['pendingLeaves'] }}</h2>
                @if($adminStats['pendingLeaves'] > 0 && auth()->user()->canAccessModule('presensi_kehadiran'))
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-1 mt-1 text-xs font-semibold text-amber-600 hover:underline">
                    <iconify-icon icon="lucide:arrow-right" width="12"></iconify-icon>
                    Tinjau sekarang
                </a>
                @else
                <div class="flex items-center gap-1 mt-1">
                    <iconify-icon icon="lucide:check" class="text-[#18A576]" width="14"></iconify-icon>
                    <span class="text-xs font-semibold text-[#685E55]">Tidak ada antrian</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Total Pegawai --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6 flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-[#685E55]">Total Pegawai</p>
                    <p class="text-[10px] text-[#685E55]/70 mt-0.5">Seluruh yang terdaftar</p>
                </div>
                <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="lucide:building-2" class="text-blue-500" width="20"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#1D1A16]">{{ $adminStats['totalEmployees'] }}</h2>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-xs text-[#685E55]">Aktif: <strong class="text-[#18A576]">{{ $adminStats['activeEmployees'] }}</strong></span>
                </div>
            </div>
        </div>

    </div>

    {{-- ===== CHARTS ROW ===== --}}
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Tren Kehadiran Mingguan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-[#1D1A16]">Tren Kehadiran Mingguan</h3>
                    <p class="text-xs text-[#685E55] mt-0.5">Data 7 hari terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-[10px] text-[#685E55]">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#18A576] inline-block"></span>Hadir</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#F49D25] inline-block"></span>Izin/Sakit</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#DD3C3C] inline-block"></span>Tanpa Ket.</span>
                </div>
            </div>

            {{-- Bar chart using pure CSS --}}
            @php
                $maxVal = 1;
                foreach($adminStats['weeklyAttendance'] as $w) {
                    $total = $w['hadir'] + $w['izin'] + $w['alpa'];
                    if ($total > $maxVal) $maxVal = $total;
                }
            @endphp
            <div class="flex items-end gap-2 h-40">
                @foreach($adminStats['weeklyAttendance'] as $w)
                @php
                    $total      = $w['hadir'] + $w['izin'] + $w['alpa'];
                    $hadirH     = $maxVal > 0 ? round(($w['hadir'] / $maxVal) * 140) : 0;
                    $izinH      = $maxVal > 0 ? round(($w['izin']  / $maxVal) * 140) : 0;
                    $alpaH      = $maxVal > 0 ? round(($w['alpa']  / $maxVal) * 140) : 0;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-1.5">
                    <div class="w-full flex flex-col-reverse gap-px rounded-lg overflow-hidden" style="height:140px">
                        <div class="bg-[#18A576] rounded-b-lg transition-all" style="height:{{ $hadirH }}px; min-height:{{ $w['hadir']>0?4:0 }}px;"></div>
                        <div class="bg-[#F49D25] transition-all" style="height:{{ $izinH }}px; min-height:{{ $w['izin']>0?4:0 }}px;"></div>
                        <div class="bg-[#DD3C3C] rounded-t-lg transition-all" style="height:{{ $alpaH }}px; min-height:{{ $w['alpa']>0?4:0 }}px;"></div>
                    </div>
                    <span class="text-[10px] text-[#685E55] font-semibold">{{ $w['day'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Distribusi Beban Tugas --}}
        @php
            $distColors = ['#18A576', '#F49D25', '#3B82F6', '#DD3C3C'];
            $distLabels = ['Mengajar Klasikal', 'Tahfidz/Setoran', 'Pengasuhan', 'Administrasi'];
            $distUnits  = collect($adminStats['unitDistribution'])->take(4);
            $totalDist  = $distUnits->sum('count') ?: 1;
            $circumference2 = 2 * M_PI * 40;
            $offset2 = 0;
            $segments = [];
            foreach ($distUnits as $i => $unit) {
                $pct2 = $unit->count / $totalDist;
                $dash = $pct2 * $circumference2;
                $gap  = $circumference2 - $dash;
                $segments[] = ['dash' => $dash, 'gap' => $gap, 'offset' => $offset2, 'color' => $distColors[$i % 4], 'label' => $unit->unit_kerja ?? $distLabels[$i], 'count' => $unit->count];
                $offset2 += $dash;
            }
        @endphp
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6">
            <h3 class="text-base font-bold text-[#1D1A16] mb-4">Distribusi Beban Tugas</h3>

            @if($distUnits->count())
            <div class="flex justify-center mb-4">
                <div class="relative w-32 h-32">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#F0F0EF" stroke-width="12"/>
                        @foreach($segments as $seg)
                        <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $seg['color'] }}" stroke-width="12"
                                stroke-dasharray="{{ number_format($seg['dash'],2) }} {{ number_format($seg['gap'],2) }}"
                                stroke-dashoffset="{{ number_format(-$seg['offset'],2) }}"/>
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-base font-bold text-[#1D1A16]">{{ $adminStats['activeEmployees'] }}</span>
                        <span class="text-[9px] text-[#685E55]">pegawai</span>
                    </div>
                </div>
            </div>
            <div class="space-y-2 mt-2">
                @foreach($segments as $seg)
                @php $pctLabel = $totalDist > 0 ? round(($seg['count'] / $totalDist) * 100) : 0; @endphp
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $seg['color'] }}"></span>
                    <span class="text-xs text-[#685E55] flex-1 truncate">{{ $seg['label'] }}</span>
                    <span class="text-xs font-bold text-[#1D1A16]">{{ $pctLabel }}%</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-[#685E55] text-center py-8">Belum ada data distribusi.</p>
            @endif
        </div>

    </div>

    {{-- ===== BOTTOM ROW: Pengumuman + Akses Cepat ===== --}}
    <div class="grid lg:grid-cols-2 gap-6">

        {{-- Pengumuman Terbaru --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 overflow-hidden">
            <div class="bg-[#F1FDF7] px-6 py-4 flex items-center justify-between border-b border-[#18A576]/10">
                <h3 class="text-sm font-bold text-[#1D1A16]">Pengumuman Terbaru</h3>
                @if(auth()->user()->canAccessModule('pengumuman'))
                <a href="{{ route('announcements.index') }}" class="text-xs text-[#18A576] font-semibold hover:underline flex items-center gap-1">
                    Kelola Semua <iconify-icon icon="lucide:arrow-right" width="12"></iconify-icon>
                </a>
                @endif
            </div>
            <div class="divide-y divide-[#F6F5F4]">
                @forelse($adminStats['latestAnnouncements'] as $ann)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-[#F6F5F4] transition-colors cursor-pointer">
                    <div class="flex-1 min-w-0 pr-4">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold px-2 py-0.5 bg-[#18A576]/10 text-[#18A576] rounded-full uppercase">{{ $ann->category ?? 'Umum' }}</span>
                            <span class="text-[10px] text-[#685E55]">{{ $ann->published_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm font-semibold text-[#1D1A16] truncate">{{ $ann->title }}</p>
                    </div>
                    <iconify-icon icon="lucide:chevron-right" class="text-[#685E55] flex-shrink-0" width="16"></iconify-icon>
                </div>
                @empty
                <div class="px-6 py-10 text-center text-[#685E55] text-sm">
                    Belum ada pengumuman.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 overflow-hidden">
            <div class="bg-[#FEFBF0] px-6 py-4 flex items-center justify-between border-b border-[#FAB938]/20">
                <h3 class="text-sm font-bold text-[#1D1A16]">Akses Cepat</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-5">

                    @if(auth()->user()->canAccessModule('manajemen_pegawai'))
                    <a href="{{ route('employees.create') }}"
                       class="flex items-start gap-3 p-4 bg-[#F6F5F4] hover:bg-[#F0EDE9] rounded-xl transition-colors">
                        <div class="w-9 h-9 bg-[#18A576]/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <iconify-icon icon="lucide:user-plus" class="text-[#18A576]" width="18"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1D1A16]">Tambah Pegawai</p>
                            <p class="text-[10px] text-[#685E55] mt-0.5">Input data baru</p>
                        </div>
                    </a>
                    @endif

                    @if(auth()->user()->canAccessModule('presensi_kehadiran'))
                    <a href="{{ route('attendance.index') }}"
                       class="flex items-start gap-3 p-4 bg-[#F6F5F4] hover:bg-[#F0EDE9] rounded-xl transition-colors">
                        <div class="w-9 h-9 bg-[#3B82F6]/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <iconify-icon icon="lucide:clipboard-check" class="text-[#3B82F6]" width="18"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1D1A16]">Input Absensi</p>
                            <p class="text-[10px] text-[#685E55] mt-0.5">Rekap kehadiran</p>
                        </div>
                    </a>
                    @endif

                    @if(auth()->user()->canAccessModule('jadwal_tugas'))
                    <a href="{{ route('schedules.index') }}"
                       class="flex items-start gap-3 p-4 bg-[#F6F5F4] hover:bg-[#F0EDE9] rounded-xl transition-colors">
                        <div class="w-9 h-9 bg-[#F49D25]/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <iconify-icon icon="lucide:calendar-cog" class="text-[#F49D25]" width="18"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1D1A16]">Atur Jadwal</p>
                            <p class="text-[10px] text-[#685E55] mt-0.5">Kelola jadwal tugas</p>
                        </div>
                    </a>
                    @endif

                    @if(auth()->user()->canAccessModule('laporan_strategis'))
                    <a href="{{ route('reports.index') }}"
                       class="flex items-start gap-3 p-4 bg-[#F6F5F4] hover:bg-[#F0EDE9] rounded-xl transition-colors">
                        <div class="w-9 h-9 bg-[#DD3C3C]/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <iconify-icon icon="lucide:download" class="text-[#DD3C3C]" width="18"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1D1A16]">Unduh Laporan</p>
                            <p class="text-[10px] text-[#685E55] mt-0.5">Export PDF / Excel</p>
                        </div>
                    </a>
                    @endif

                </div>

                {{-- Saran Sistem --}}
                <div class="bg-[#F6F9FF] border border-[#3B82F6]/20 rounded-xl p-4 flex items-start gap-3">
                    <div class="w-7 h-7 bg-[#3B82F6]/15 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <iconify-icon icon="lucide:info" class="text-[#3B82F6]" width="14"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-[#1D1A16] mb-1">Saran Sistem</p>
                        @if($adminStats['pendingLeaves'] > 3)
                        <p class="text-[11px] text-[#685E55] leading-relaxed">
                            Terdapat <strong>{{ $adminStats['pendingLeaves'] }}</strong> pengajuan izin yang menunggu persetujuan. Segera tinjau agar tidak menumpuk.
                        </p>
                        @elseif($adminStats['attendanceRate'] < 75)
                        <p class="text-[11px] text-[#685E55] leading-relaxed">
                            Tingkat kehadiran hari ini <strong>{{ $adminStats['attendanceRate'] }}%</strong> berada di bawah target 75%. Pertimbangkan untuk mengirim notifikasi kepada pegawai.
                        </p>
                        @else
                        <p class="text-[11px] text-[#685E55] leading-relaxed">
                            Semua berjalan lancar. Tingkat kehadiran <strong>{{ $adminStats['attendanceRate'] }}%</strong> dan tidak ada pengajuan izin yang mendesak.
                        </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
