@extends('layouts.admin')
@section('title', 'Payroll & Penggajian - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto" x-data="{ tab: 'periods', showPeriodModal: false, showSettingsModal: false }">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
        <iconify-icon icon="lucide:check-circle" width="18"></iconify-icon>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
        <iconify-icon icon="lucide:alert-circle" width="18"></iconify-icon>{{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Payroll & Penggajian</h1>
            <p class="text-[#55616D] text-sm mt-1">Kelola periode gaji, proses slip gaji, dan pengaturan komponen payroll.</p>
        </div>
        <div class="flex gap-2">
        @if(auth()->user()->hasPermission('payroll','create'))
            <button @click="showSettingsModal=true" class="flex items-center gap-2 px-4 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50 transition-colors">
                <iconify-icon icon="lucide:settings" width="16"></iconify-icon> Pengaturan
            </button>
            <button @click="showPeriodModal=true" class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">
                <iconify-icon icon="lucide:plus" width="16"></iconify-icon> Buat Periode Baru
            </button>
        @endif
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $totalPeriods  = $periods->count();
            $draftCount    = $periods->where('status', 'draft')->count();
            $prosesCount   = $periods->where('status', 'proses')->count();
            $selesaiCount  = $periods->where('status', 'selesai')->count();
        @endphp
        @foreach([
            ['Total Periode', $totalPeriods,  'lucide:calendar-range', '#3B82F6', '#EFF6FF'],
            ['Draft',         $draftCount,    'lucide:file-text',      '#D4AC0D', '#FEFCE8'],
            ['Diproses',      $prosesCount,   'lucide:loader',         '#8B5CF6', '#F5F3FF'],
            ['Selesai',       $selesaiCount,  'lucide:check-circle-2', '#14B866', '#F0FDF4'],
        ] as $s)
        <div class="bg-white rounded-2xl p-5 soft-shadow">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:{{ $s[4] }}">
                <iconify-icon icon="{{ $s[2] }}" style="color:{{ $s[3] }}" width="20"></iconify-icon>
            </div>
            <p class="text-2xl font-extrabold text-[#151A1E]">{{ $s[1] }}</p>
            <p class="text-sm text-[#55616D]">{{ $s[0] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Periods Table --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center justify-between">
            <h2 class="font-semibold text-[#151A1E]">Daftar Periode Penggajian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F3F5F6]/50 border-b border-[#DCE0E5]">
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Rentang Tanggal</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Tgl Pembayaran</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Jumlah Slip</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6]">
                    @forelse($periods as $period)
                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-[#151A1E]">{{ $period->label }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#55616D]">
                            {{ $period->period_start?->format('d M') ?? '-' }} s/d {{ $period->period_end?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-[#55616D]">
                            {{ $period->payment_date?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold text-[#151A1E]">{{ $period->entries_count ?? $period->entries()->count() }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $badge = match($period->status) {
                                    'draft'   => 'bg-yellow-50 text-yellow-700',
                                    'proses'  => 'bg-purple-50 text-purple-700',
                                    'selesai' => 'bg-green-50 text-green-700',
                                    default   => 'bg-gray-50 text-gray-500',
                                };
                                $label = match($period->status) {
                                    'draft'   => 'Draft',
                                    'proses'  => 'Diproses',
                                    'selesai' => 'Selesai',
                                    default   => $period->status,
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('payroll.periods.show', $period) }}" class="p-2 text-[#55616D] hover:text-[#151A1E] hover:bg-gray-100 rounded-lg transition-colors" title="Detail">
                                    <iconify-icon icon="lucide:eye" width="16"></iconify-icon>
                                </a>
                                @if(!$period->isSelesai())
                                    @if(auth()->user()->hasPermission('payroll','create'))
                                    <form method="POST" action="{{ route('payroll.periods.process', $period) }}" onsubmit="return confirm('Proses semua slip gaji untuk periode ini?')">
                                        @csrf
                                        <button type="submit" class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="Proses">
                                            <iconify-icon icon="lucide:play" width="16"></iconify-icon>
                                        </button>
                                    </form>
                                    @endif
                                    @if($period->isProses())
                                    @if(auth()->user()->hasPermission('payroll','update'))
                                    <form method="POST" action="{{ route('payroll.periods.finalize', $period) }}" onsubmit="return confirm('Selesaikan periode ini? Semua slip akan berstatus Final.')">
                                        @csrf
                                        <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Selesaikan">
                                            <iconify-icon icon="lucide:check-circle" width="16"></iconify-icon>
                                        </button>
                                    </form>
                                    @endif
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#55616D]">
                            <iconify-icon icon="lucide:calendar-off" width="40" class="mx-auto mb-2 text-gray-300"></iconify-icon>
                            <p class="text-sm">Belum ada periode penggajian. Buat periode baru untuk memulai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Payroll Settings Preview --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-[#151A1E]">Pengaturan Komponen Payroll</h2>
                <p class="text-xs text-[#55616D] mt-0.5">Rate dan potongan yang berlaku untuk semua periode.</p>
            </div>
            @if(auth()->user()->hasPermission('payroll','update'))
            <button @click="showSettingsModal=true" class="text-xs text-[#14B866] font-semibold hover:underline">Edit Pengaturan</button>
            @endif
        </div>
        <div class="p-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($settings as $setting)
            <div class="bg-[#F9FAFB] rounded-xl p-4 border border-[#F0F0F0]">
                <p class="text-xs text-[#55616D] mb-1">{{ $setting->label }}</p>
                <p class="text-base font-bold text-[#151A1E]">
                    @if($setting->type === 'number')
                        Rp {{ number_format($setting->value, 0, ',', '.') }}
                    @elseif($setting->type === 'percent')
                        {{ $setting->value }}%
                    @else
                        {{ $setting->value }}
                    @endif
                </p>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Modal: Buat Periode Baru --}}
<div x-show="showPeriodModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div @click.outside="showPeriodModal=false" class="bg-white rounded-2xl soft-shadow w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#DCE0E5]">
            <h3 class="font-bold text-[#151A1E]">Buat Periode Penggajian Baru</h3>
            <button @click="showPeriodModal=false"><iconify-icon icon="lucide:x" width="20" class="text-[#55616D]"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('payroll.periods.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#55616D] mb-1">Bulan</label>
                    <select name="month" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $num => $name)
                        <option value="{{ $num }}" {{ (int)date('n') === $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#55616D] mb-1">Tahun</label>
                    <input type="number" name="year" value="{{ date('Y') }}" min="2020" max="2099" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#55616D] mb-1">Awal Periode</label>
                    <input type="date" name="period_start" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#55616D] mb-1">Akhir Periode</label>
                    <input type="date" name="period_end" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Tanggal Pembayaran</label>
                <input type="date" name="payment_date" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showPeriodModal=false" class="flex-1 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">Buat Periode</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Settings --}}
<div x-show="showSettingsModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div @click.outside="showSettingsModal=false" class="bg-white rounded-2xl soft-shadow w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#DCE0E5] sticky top-0 bg-white">
            <h3 class="font-bold text-[#151A1E]">Edit Pengaturan Payroll</h3>
            <button @click="showSettingsModal=false"><iconify-icon icon="lucide:x" width="20" class="text-[#55616D]"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('payroll.settings.update') }}" class="p-6 space-y-4">
            @csrf @method('PUT')
            @foreach($settings as $i => $setting)
            <div>
                <input type="hidden" name="settings[{{ $i }}][key]" value="{{ $setting->key }}">
                <label class="block text-xs font-semibold text-[#55616D] mb-1">{{ $setting->label }}
                    @if($setting->description)
                    <span class="font-normal text-gray-400">({{ $setting->description }})</span>
                    @endif
                </label>
                <input type="{{ $setting->type === 'number' || $setting->type === 'percent' ? 'number' : 'text' }}"
                       name="settings[{{ $i }}][value]"
                       value="{{ $setting->value }}"
                       step="{{ $setting->type === 'percent' ? '0.01' : '1000' }}"
                       class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            @endforeach
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showSettingsModal=false" class="flex-1 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
