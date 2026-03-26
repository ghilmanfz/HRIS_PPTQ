@extends('layouts.admin')
@section('title', 'Laporan SDM - HRIS PPTQ Nurul Iman')

@section('content')
@php
    $currentMonth = request('month', now()->month);
    $currentYear  = request('year', now()->year);
    $periodLabel  = \Carbon\Carbon::create($currentYear, $currentMonth, 1)->translatedFormat('F Y');

    // Top performer
    $topPerformer = collect($employeeStats)->sortByDesc('percentage')->first();
@endphp

<div class="p-6 lg:p-10 space-y-7 max-w-[1400px] mx-auto">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-[#151A1E] tracking-tight" style="font-family:'Outfit',sans-serif;">
                Laporan Kehadiran &amp; Beban Kerja
            </h1>
            <p class="text-[#55616D] text-sm mt-1">Analisis performa SDM dan distribusi tugas PPTQ Nurul Iman secara periodik.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('reports.index', array_merge(request()->all(), ['export'=>'csv'])) }}"
               class="flex items-center gap-2 px-4 py-2.5 border border-[#DCE0E5] rounded-xl text-sm font-medium text-[#55616D] hover:bg-[#F3F5F6] bg-white transition-colors soft-shadow">
                <iconify-icon icon="lucide:file-down" width="15"></iconify-icon>Export CSV
            </a>
            <a href="{{ route('reports.index', array_merge(request()->all(), ['export'=>'pdf'])) }}"
               class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors shadow-[0px_4px_12px_0px_#14B86633]">
                <iconify-icon icon="lucide:download" width="15"></iconify-icon>Download PDF
            </a>
        </div>
    </div>

    {{-- ── Filter ── --}}
    <form method="GET" action="{{ route('reports.index') }}"
          class="bg-[#F9FAFB] border border-[#DCE0E5] rounded-2xl p-5 soft-shadow">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-end">
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-[#151A1E] mb-1.5">
                    <iconify-icon icon="lucide:calendar" class="text-[#14B866]" width="15"></iconify-icon>Periode Laporan
                </label>
                <input type="month" name="month" value="{{ $currentYear.'-'.str_pad($currentMonth,2,'0',STR_PAD_LEFT) }}"
                       class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-[#151A1E] mb-1.5">
                    <iconify-icon icon="lucide:users" class="text-[#14B866]" width="15"></iconify-icon>Unit Kerja
                </label>
                <select name="unit" class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">Semua Unit</option>
                    <option value="ustadz"   {{ request('unit')==='ustadz'   ? 'selected':'' }}>Ustadz / Pengajar</option>
                    <option value="ustadzah" {{ request('unit')==='ustadzah' ? 'selected':'' }}>Ustadzah</option>
                    <option value="staf"     {{ request('unit')==='staf'     ? 'selected':'' }}>Staf Administrasi</option>
                </select>
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-[#151A1E] mb-1.5">
                    <iconify-icon icon="lucide:search" class="text-[#14B866]" width="15"></iconify-icon>Cari Pegawai
                </label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama ustadz/ustadzah..."
                       class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors">
                    <iconify-icon icon="lucide:filter" width="14"></iconify-icon>Terapkan
                </button>
                <a href="{{ route('reports.index') }}"
                   class="px-4 py-2.5 border border-[#DCE0E5] rounded-xl text-sm font-medium text-[#55616D] hover:bg-[#F3F5F6] bg-white transition-colors">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- ── Summary Cards (3 kolom seperti referensi) ── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Rata-rata Kehadiran --}}
        <div class="bg-white rounded-2xl p-6 soft-shadow flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-[#55616D]">Rata-rata Kehadiran</p>
                <p class="text-3xl font-extrabold text-[#151A1E] mt-1" style="font-family:'Outfit',sans-serif;">
                    {{ $summary['avg_attendance'] ?? 0 }}%
                </p>
                <p class="text-xs font-medium text-[#55616D] mt-2">Periode {{ $periodLabel }}</p>
            </div>
            <div class="w-12 h-12 bg-[#F0FDF4] rounded-2xl flex items-center justify-center shrink-0">
                <iconify-icon icon="lucide:trending-up" class="text-[#14B866]" width="24"></iconify-icon>
            </div>
        </div>

        {{-- Rata-rata Beban Kerja --}}
        <div class="bg-white rounded-2xl p-6 soft-shadow flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-[#55616D]">Rata-rata Beban Kerja</p>
                <p class="text-3xl font-extrabold text-[#151A1E] mt-1" style="font-family:'Outfit',sans-serif;">
                    {{ $summary['avg_workload'] ?? 0 }} Jam
                </p>
                <p class="text-xs font-medium text-[#14B866] mt-2">Per minggu / pegawai</p>
            </div>
            <div class="w-12 h-12 bg-[#EFF6FF] rounded-2xl flex items-center justify-center shrink-0">
                <iconify-icon icon="lucide:briefcase" class="text-[#3B82F6]" width="24"></iconify-icon>
            </div>
        </div>

        {{-- Pegawai Teladan --}}
        <div class="bg-white rounded-2xl p-6 soft-shadow flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-[#55616D]">Pegawai Teladan</p>
                <p class="text-2xl font-extrabold text-[#151A1E] mt-1 leading-tight" style="font-family:'Outfit',sans-serif;">
                    {{ $topPerformer ? \Illuminate\Support\Str::limit($topPerformer['name'], 20) : '-' }}
                </p>
                <p class="text-xs font-medium text-[#D4AC0D] mt-2">
                    Kehadiran {{ $topPerformer['percentage'] ?? 0 }}%
                    {{ ($topPerformer['percentage'] ?? 0) >= 95 ? '(Sempurna)' : '' }}
                </p>
            </div>
            <div class="w-12 h-12 bg-[#FEFCE8] rounded-2xl flex items-center justify-center shrink-0">
                <iconify-icon icon="lucide:circle-check" class="text-[#D4AC0D]" width="24"></iconify-icon>
            </div>
        </div>
    </div>

    {{-- ── Charts ── --}}
    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Tren Bulanan --}}
        <div class="bg-white rounded-2xl p-6 soft-shadow">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-base font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tren Kehadiran Bulanan</h3>
                <span class="px-2.5 py-0.5 bg-[#F0FDF4] text-[#14B866] text-[10px] font-bold rounded-full">6 Bulan Terakhir</span>
            </div>
            <p class="text-xs text-[#55616D] mb-5">Persentase kehadiran seluruh unit dalam 6 bulan terakhir</p>
            <div class="h-[260px]"><canvas id="monthlyTrendChart"></canvas></div>
        </div>

        {{-- Distribusi Beban Kerja per Unit (Bar horizontal) --}}
        <div class="bg-white rounded-2xl p-6 soft-shadow">
            <h3 class="text-base font-bold text-[#151A1E] mb-1" style="font-family:'Outfit',sans-serif;">Distribusi Beban Kerja per Unit</h3>
            <p class="text-xs text-[#55616D] mb-5">Total akumulasi jam kerja berdasarkan kategori unit</p>
            <div class="h-[260px]"><canvas id="workloadDistChart"></canvas></div>
        </div>
    </div>

    {{-- ── Detail Table ── --}}
    <div class="bg-white rounded-2xl table-container-shadow overflow-hidden" x-data="{ tab: 'kehadiran' }">
        <div class="px-6 py-5 border-b border-[#DCE0E5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Detail Laporan Pegawai</h3>
                <p class="text-xs text-[#55616D] mt-0.5">Data performa individu berdasarkan filter yang diterapkan.</p>
            </div>
            <div class="inline-flex p-1 bg-[#F3F5F6] rounded-xl gap-1">
                <button @click="tab='kehadiran'"
                    :class="tab==='kehadiran' ? 'bg-white shadow text-[#151A1E]' : 'text-[#55616D] hover:bg-white/60'"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">Kehadiran</button>
                <button @click="tab='beban'"
                    :class="tab==='beban' ? 'bg-white shadow text-[#151A1E]' : 'text-[#55616D] hover:bg-white/60'"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all">Beban Kerja</button>
            </div>
        </div>

        {{-- Tab Kehadiran --}}
        <div x-show="tab==='kehadiran'">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Nama Pegawai</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Unit Kerja</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Hadir</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Izin/Sakit</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Kehadiran (%)</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Predikat Performa</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F5F6]">
                        @forelse($employeeStats as $idx => $emp)
                        @php
                            $pct = $emp['percentage'] ?? 0;
                            $badge = $pct >= 90 ? ['bg-[#F0FDF4] text-[#14B866]','Sangat Baik']
                                   : ($pct >= 75 ? ['bg-blue-50 text-blue-600','Baik']
                                   : ($pct >= 60 ? ['bg-yellow-50 text-yellow-600','Cukup']
                                   : ['bg-red-50 text-[#DD3C3C]','Kurang']));
                            $unitLabel = match($emp['role_type'] ?? '') {
                                'Ustadz'           => 'Tahfidz',
                                'Ustadzah'         => 'Madrasah',
                                'Staf Administrasi'=> 'Administrasi',
                                default            => $emp['role_type'] ?? '-',
                            };
                            $unitColor = match($emp['role_type'] ?? '') {
                                'Ustadz'           => 'bg-blue-50 text-blue-700',
                                'Ustadzah'         => 'bg-purple-50 text-purple-700',
                                'Staf Administrasi'=> 'bg-orange-50 text-orange-700',
                                default            => 'bg-[#F3F5F6] text-[#55616D]',
                            };
                        @endphp
                        <tr class="hover:bg-[#F9FAFB] transition-colors">
                            <td class="px-6 py-4 text-sm text-[#55616D]">{{ $idx + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#14B866] font-bold text-xs">
                                        {{ strtoupper(substr($emp['name'], 0, 2)) }}
                                    </div>
                                    <p class="text-sm font-semibold text-[#151A1E]">{{ $emp['name'] }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $unitColor }}">{{ $unitLabel }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-[#151A1E]">{{ $emp['hadir'] ?? 0 }} hari</td>
                            <td class="px-6 py-4 text-sm text-[#55616D]">{{ ($emp['izin'] ?? 0) + ($emp['sakit'] ?? 0) }} hari</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-[#F3F5F6] rounded-full overflow-hidden max-w-[80px]">
                                        <div class="h-full bg-[#14B866] rounded-full" style="width:{{ $pct }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-[#151A1E]">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <iconify-icon icon="lucide:file-text" class="text-[#14B866] cursor-pointer hover:text-[#13a85b]" width="18"></iconify-icon>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="px-6 py-12 text-center text-[#55616D] text-sm">Tidak ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tab Beban Kerja --}}
        <div x-show="tab==='beban'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Nama Pegawai</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Unit Kerja</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Beban Kerja</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Status Beban</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F5F6]">
                        @forelse($employeeStats as $idx => $emp)
                        @php
                            $hours = $emp['workload'] ?? 0;
                            $bebanBadge = $hours > 24 ? ['bg-red-50 text-[#DD3C3C]','Overload']
                                        : ($hours >= 16  ? ['bg-[#F0FDF4] text-[#14B866]','Normal']
                                        : ['bg-yellow-50 text-yellow-600','Di Bawah Target']);
                        @endphp
                        <tr class="hover:bg-[#F9FAFB] transition-colors">
                            <td class="px-6 py-4 text-sm text-[#55616D]">{{ $idx + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#14B866] font-bold text-xs">{{ strtoupper(substr($emp['name'], 0, 2)) }}</div>
                                    <p class="text-sm font-semibold text-[#151A1E]">{{ $emp['name'] }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#55616D]">{{ $emp['role_type'] ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-[#F3F5F6] rounded-full overflow-hidden max-w-[100px]">
                                        <div class="h-full rounded-full {{ $hours > 24 ? 'bg-[#DD3C3C]' : 'bg-[#14B866]' }}"
                                             style="width:{{ min(100, ($hours/30)*100) }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-[#151A1E]">{{ $hours }} Jam/Minggu</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $bebanBadge[0] }}">{{ $bebanBadge[1] }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-[#55616D] text-sm">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#DCE0E5] bg-[#F3F5F6]/20 flex items-center justify-between">
            <p class="text-xs text-[#55616D]">Menampilkan {{ count($employeeStats) }} pegawai &bull; Periode {{ $periodLabel }}</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Tren Kehadiran Bulanan — Line chart
const monthlyData = @json($monthlyTrend);
new Chart(document.getElementById('monthlyTrendChart'), {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.label),
        datasets: [{
            label: 'Kehadiran (%)',
            data: monthlyData.map(d => d.value),
            borderColor: '#14B866',
            backgroundColor: 'rgba(20,184,102,0.08)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#14B866',
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { min: 60, max: 100, grid: { color: '#F3F5F6' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});

// Distribusi Beban Kerja per Unit — Horizontal bar
const statusData = @json($statusDist);
new Chart(document.getElementById('workloadDistChart'), {
    type: 'bar',
    data: {
        labels: ['Madrasah', 'Tahfidz', 'Administrasi', 'Kebersihan'],
        datasets: [{
            label: 'Jam Kerja',
            data: [
                statusData['hadir']  ?? 0,
                statusData['izin']   ?? 0,
                statusData['sakit']  ?? 0,
                statusData['alpa']   ?? 0,
            ],
            backgroundColor: '#14B866',
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: '#F3F5F6' }, ticks: { font: { size: 11 } } },
            y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush
@endsection
