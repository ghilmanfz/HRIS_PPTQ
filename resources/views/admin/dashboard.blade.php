@extends('layouts.admin')
@section('title', 'Dashboard Admin - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-4 lg:p-10 space-y-8 max-w-[1200px] mx-auto w-full">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#161A1D]" style="font-family:'Outfit',sans-serif;">Dashboard Monitoring</h1>
            <p class="text-[#55616D] mt-1" style="font-family:'Manrope',sans-serif;">Selamat datang kembali, Pimpinan. Berikut ringkasan operasional pondok hari ini.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-4 py-2 bg-white border border-[#DCE0E5] rounded-xl text-sm font-semibold text-[#161A1D]">
                <iconify-icon icon="lucide:calendar" width="16"></iconify-icon>
                <span>{{ now()->translatedFormat('F Y') }}</span>
            </div>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#14B866] text-white rounded-xl text-sm font-semibold hover:bg-[#12a35a] shadow-sm transition-colors">
                <iconify-icon icon="lucide:printer" width="16"></iconify-icon>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Card 1: Kehadiran Hari Ini --}}
        <div class="bg-white p-6 rounded-2xl soft-shadow flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <span class="text-sm font-medium text-[#55616D]" style="font-family:'Manrope',sans-serif;">Kehadiran Hari Ini</span>
                <div class="w-12 h-12 bg-[#14B866]/10 rounded-xl flex items-center justify-center">
                    <iconify-icon icon="lucide:user-check" class="text-[#14B866]" width="22"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-[#161A1D]">{{ $attendanceRate }}%</h2>
                <p class="text-[12px] text-[#55616D] mt-1" style="font-family:'Manrope',sans-serif;">{{ $todayPresent }} dari {{ $totalEmployees }} pegawai hadir</p>
            </div>
            <div class="flex items-center gap-1 mt-2">
                <iconify-icon icon="lucide:trending-up" class="text-[#14B866]" width="14"></iconify-icon>
                <span class="text-[12px] font-semibold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Hari ini</span>
            </div>
        </div>
        {{-- Card 2: Total Pegawai Aktif --}}
        <div class="bg-white p-6 rounded-2xl soft-shadow flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <span class="text-sm font-medium text-[#55616D]" style="font-family:'Manrope',sans-serif;">Total Pegawai Aktif</span>
                <div class="w-12 h-12 bg-[#14B866]/10 rounded-xl flex items-center justify-center">
                    <iconify-icon icon="lucide:users" class="text-[#14B866]" width="22"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-[#161A1D]">{{ $activeEmployees }}</h2>
                <p class="text-[12px] text-[#55616D] mt-1" style="font-family:'Manrope',sans-serif;">Ustadz, Ustadzah & Staf</p>
            </div>
            <div class="flex items-center gap-1 mt-2">
                <span class="text-[12px] font-semibold text-[#55616D]" style="font-family:'Manrope',sans-serif;">Stabil vs bulan lalu</span>
            </div>
        </div>
        {{-- Card 3: Pengajuan Izin --}}
        <div class="bg-white p-6 rounded-2xl soft-shadow flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <span class="text-sm font-medium text-[#55616D]" style="font-family:'Manrope',sans-serif;">Pengajuan Izin</span>
                <div class="w-12 h-12 bg-[#14B866]/10 rounded-xl flex items-center justify-center">
                    <iconify-icon icon="lucide:file-clock" class="text-[#14B866]" width="22"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-[#161A1D]">{{ $pendingLeaves }}</h2>
                <p class="text-[12px] text-[#55616D] mt-1" style="font-family:'Manrope',sans-serif;">Menunggu Persetujuan</p>
            </div>
            <div class="flex items-center gap-1 mt-2">
                <iconify-icon icon="lucide:clock" class="text-[#D4AC0D]" width="14"></iconify-icon>
                <span class="text-[12px] font-semibold text-[#D4AC0D]" style="font-family:'Manrope',sans-serif;">Perlu ditinjau</span>
            </div>
        </div>
        {{-- Card 4: Rasio Beban Kerja --}}
        <div class="bg-white p-6 rounded-2xl soft-shadow flex flex-col justify-between h-44">
            <div class="flex justify-between items-start">
                <span class="text-sm font-medium text-[#55616D]" style="font-family:'Manrope',sans-serif;">Rasio Beban Kerja</span>
                <div class="w-12 h-12 bg-[#14B866]/10 rounded-xl flex items-center justify-center">
                    <iconify-icon icon="lucide:bar-chart-2" class="text-[#14B866]" width="22"></iconify-icon>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-[#161A1D]">{{ number_format($avgWorkload, 1) }}</h2>
                <p class="text-[12px] text-[#55616D] mt-1" style="font-family:'Manrope',sans-serif;">Jam/Minggu per Guru</p>
            </div>
            <div class="flex items-center gap-1 mt-2">
                <iconify-icon icon="lucide:trending-up" class="text-[#14B866]" width="14"></iconify-icon>
                <span class="text-[12px] font-semibold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Per minggu, per pengajar</span>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Weekly Attendance Bar Chart --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl soft-shadow">
            <div class="mb-6">
                <h3 class="text-2xl font-semibold text-[#161A1D]" style="font-family:'Outfit',sans-serif;">Tren Kehadiran Mingguan</h3>
                <p class="text-sm text-[#55616D]" style="font-family:'Manrope',sans-serif;">Perbandingan status kehadiran selama 7 hari terakhir</p>
            </div>
            <div class="h-[260px]"><canvas id="weeklyAttendanceChart"></canvas></div>
            <div class="mt-5 flex flex-wrap justify-center gap-6">
                <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-[#14B866]"></div><span class="text-sm text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Hadir</span></div>
                <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-[#F49D25]"></div><span class="text-sm text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Izin/Sakit</span></div>
                <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-[#DD3C3C]"></div><span class="text-sm text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Tanpa Keterangan</span></div>
            </div>
        </div>
        {{-- Donut Chart --}}
        <div class="bg-white p-6 rounded-2xl soft-shadow">
            <div class="mb-6">
                <h3 class="text-2xl font-semibold text-[#161A1D]" style="font-family:'Outfit',sans-serif;">Distribusi Beban Tugas</h3>
                <p class="text-sm text-[#55616D]" style="font-family:'Manrope',sans-serif;">Proporsi penugasan guru pondok</p>
            </div>
            <div class="relative h-[220px] flex items-center justify-center">
                <canvas id="taskDistributionChart"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                @php
                    $piColors = ['#E76E50','#2A9D90','#274754','#E8C468','#14B866'];
                    $taskDistribution = $unitDistribution->map(fn($u) => ['label'=>$u->unit_kerja,'value'=>$u->count])->values();
                @endphp
                @foreach($taskDistribution as $i => $item)
                <div class="flex items-center gap-2">
                    <div class="w-3.5 h-3.5 rounded-sm shrink-0" style="background:{{ $piColors[$i % count($piColors)] }}"></div>
                    <span class="text-[11px] text-[#55616D] flex-1" style="font-family:'Manrope',sans-serif;">{{ $item['label'] }}</span>
                    <span class="text-[11px] font-bold text-[#161A1D]">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bottom Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Announcements --}}
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden flex flex-col">
            <div class="bg-[#F1FDF7] p-6 border-b border-[#DCE0E5] flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-[#161A1D]" style="font-family:'Outfit',sans-serif;">Pengumuman Terbaru</h3>
                    <p class="text-sm text-[#55616D]" style="font-family:'Manrope',sans-serif;">Informasi internal untuk civitas pondok</p>
                </div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-[#14B866] hover:underline" style="font-family:'Manrope',sans-serif;">Lihat Semua</a>
            </div>
            <div class="p-2 flex-1">
                @forelse($latestAnnouncements as $ann)
                <div class="p-4 hover:bg-gray-50 rounded-xl flex items-center justify-between cursor-pointer group transition-colors">
                    <div class="space-y-1 flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-[#F3F5F6] rounded-full text-[10px] font-bold text-[#1C2126]" style="font-family:'Manrope',sans-serif;">{{ ucfirst($ann->category) }}</span>
                            <span class="text-[11px] text-[#55616D]" style="font-family:'Manrope',sans-serif;">{{ $ann->published_at?->format('d M Y') }}</span>
                        </div>
                        <h4 class="text-sm font-semibold text-[#161A1D] truncate">{{ $ann->title }}</h4>
                    </div>
                    <iconify-icon icon="lucide:chevron-right" class="text-[#55616D] opacity-50 group-hover:opacity-100 shrink-0 ml-3" width="16"></iconify-icon>
                </div>
                @empty
                <div class="p-8 text-center text-[#55616D] text-sm">Belum ada pengumuman.</div>
                @endforelse
            </div>
        </div>

        {{-- Quick Access --}}
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden flex flex-col">
            <div class="bg-[#FEFBF0] p-6 border-b border-[#DCE0E5]">
                <h3 class="text-lg font-semibold text-[#161A1D]" style="font-family:'Outfit',sans-serif;">Akses Cepat</h3>
                <p class="text-sm text-[#55616D]" style="font-family:'Manrope',sans-serif;">Aksi rutin pimpinan yang sering digunakan</p>
            </div>
            <div class="p-6 flex-1 flex flex-col gap-6">
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('employees.create') }}" class="p-4 border border-[#DCE0E5] rounded-xl hover:border-[#14B866] hover:bg-green-50/30 transition-all group">
                        <div class="w-9 h-9 bg-[#14B866]/10 rounded-lg flex items-center justify-center mb-3"><iconify-icon icon="lucide:user-plus" class="text-[#14B866]" width="18"></iconify-icon></div>
                        <h4 class="text-sm font-bold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Tambah Pegawai</h4>
                        <p class="text-[11px] text-[#55616D]" style="font-family:'Manrope',sans-serif;">Input data ustadz baru</p>
                    </a>
                    <a href="{{ route('attendance.index') }}" class="p-4 border border-[#DCE0E5] rounded-xl hover:border-[#14B866] hover:bg-green-50/30 transition-all group">
                        <div class="w-9 h-9 bg-[#14B866]/10 rounded-lg flex items-center justify-center mb-3"><iconify-icon icon="lucide:clipboard-check" class="text-[#14B866]" width="18"></iconify-icon></div>
                        <h4 class="text-sm font-bold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Input Absensi</h4>
                        <p class="text-[11px] text-[#55616D]" style="font-family:'Manrope',sans-serif;">Manual presensi harian</p>
                    </a>
                    <a href="{{ route('schedules.index') }}" class="p-4 border border-[#DCE0E5] rounded-xl hover:border-[#14B866] hover:bg-green-50/30 transition-all group">
                        <div class="w-9 h-9 bg-[#14B866]/10 rounded-lg flex items-center justify-center mb-3"><iconify-icon icon="lucide:calendar-days" class="text-[#14B866]" width="18"></iconify-icon></div>
                        <h4 class="text-sm font-bold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Atur Jadwal</h4>
                        <p class="text-[11px] text-[#55616D]" style="font-family:'Manrope',sans-serif;">Distribusi beban KBM</p>
                    </a>
                    <a href="{{ route('reports.index') }}" class="p-4 border border-[#DCE0E5] rounded-xl hover:border-[#14B866] hover:bg-green-50/30 transition-all group">
                        <div class="w-9 h-9 bg-[#14B866]/10 rounded-lg flex items-center justify-center mb-3"><iconify-icon icon="lucide:download" class="text-[#14B866]" width="18"></iconify-icon></div>
                        <h4 class="text-sm font-bold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Unduh Laporan</h4>
                        <p class="text-[11px] text-[#55616D]" style="font-family:'Manrope',sans-serif;">Laporan kehadiran PDF</p>
                    </a>
                </div>
                {{-- Suggestion Box --}}
                <div class="p-4 border border-[#DCE0E5] rounded-xl bg-white flex gap-3">
                    <div class="mt-0.5 shrink-0"><iconify-icon icon="lucide:info" class="text-[#55616D]" width="18"></iconify-icon></div>
                    <div>
                        <h4 class="text-[12px] font-bold text-[#161A1D]" style="font-family:'Manrope',sans-serif;">Saran Sistem</h4>
                        <p class="text-[11px] text-[#161A1D] leading-relaxed mt-1" style="font-family:'Manrope',sans-serif;">
                            Terdapat <strong>{{ $pendingLeaves }}</strong> pengajuan izin yang menunggu persetujuan. Segera tinjau untuk kelancaran operasional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="pt-8 pb-4 border-t border-[#DCE0E5] flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-sm text-[#55616D]" style="font-family:'Manrope',sans-serif;">© {{ date('Y') }} Nurul Iman HRIS. All rights reserved.</p>
        <div class="flex items-center gap-6">
            <a href="#" class="text-sm text-[#55616D] hover:text-[#14B866]" style="font-family:'Manrope',sans-serif;">Panduan Pengguna</a>
            <a href="#" class="text-sm text-[#55616D] hover:text-[#14B866]" style="font-family:'Manrope',sans-serif;">Bantuan</a>
        </div>
    </footer>
</div>

@push('scripts')
<script>
const weeklyData = @json($weeklyAttendance);
const unitData = @json($unitDistribution);
const taskData = unitData.map(u => ({ label: u.unit_kerja, value: u.count }));

// Weekly Attendance - 3 dataset sesuai desain
new Chart(document.getElementById('weeklyAttendanceChart'), {
    type: 'bar',
    data: {
        labels: weeklyData.map(d => d.day),
        datasets: [
            {label:'Hadir', data: weeklyData.map(d => d.hadir), backgroundColor:'#14B866', borderRadius:4, borderSkipped:false, barPercentage:0.6},
            {label:'Izin/Sakit', data: weeklyData.map(d => d.izin), backgroundColor:'#F49D25', borderRadius:4, borderSkipped:false, barPercentage:0.6},
            {label:'Tanpa Keterangan', data: weeklyData.map(d => d.alpa), backgroundColor:'#DD3C3C', borderRadius:4, borderSkipped:false, barPercentage:0.6}
        ]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{display:false}, stacked:false},
            y:{grid:{color:'#F3F5F6'}, ticks:{stepSize:5}, beginAtZero:true}
        }
    }
});

// Task Distribution Donut
const piColors = ['#E76E50','#2A9D90','#274754','#E8C468','#14B866'];
new Chart(document.getElementById('taskDistributionChart'), {
    type: 'doughnut',
    data: {
        labels: taskData.map(d=>d.label),
        datasets:[{data: taskData.map(d=>d.value), backgroundColor: piColors.slice(0,taskData.length), borderWidth:3, borderColor:'#fff'}]
    },
    options: { responsive:true, maintainAspectRatio:false, cutout:'65%', plugins:{legend:{display:false}}}
});
</script>
@endpush
@endsection
