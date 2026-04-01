@extends('layouts.admin')
@section('title', 'Slip Gaji Saya - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1000px] mx-auto">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Slip Gaji Saya</h1>
        <p class="text-[#55616D] text-sm mt-1">Riwayat slip gaji dan detail komponen penghasilan Anda.</p>
    </div>

    @if($latestEntry)
    {{-- Latest Slip Card --}}
    <div class="bg-gradient-to-br from-[#17823B] to-[#14B866] rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/5 rounded-full"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm font-medium">Gaji Terakhir — {{ $period?->label }}</p>
                    <p class="text-3xl font-extrabold mt-1">Rp {{ number_format($latestEntry->net_income, 0, ',', '.') }}</p>
                    <p class="text-white/70 text-sm mt-1">Neto setelah potongan</p>
                </div>
                <div class="text-right">
                    @php $statusMap = ['draft'=>'bg-yellow-400/20 text-yellow-200','final'=>'bg-blue-300/20 text-blue-100','paid'=>'bg-white/20 text-white']; @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusMap[$latestEntry->status] ?? 'bg-white/10 text-white/80' }}">{{ ucfirst($latestEntry->status) }}</span>
                    <p class="text-white/60 text-xs mt-2">Dibayar: {{ $period?->payment_date?->format('d M Y') ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-3 gap-4 border-t border-white/20 pt-4">
                <div>
                    <p class="text-white/60 text-xs">Penghasilan Kotor</p>
                    <p class="text-white font-bold text-sm">Rp {{ number_format($latestEntry->gross_income, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-white/60 text-xs">Total Potongan</p>
                    <p class="text-white font-bold text-sm">Rp {{ number_format($latestEntry->total_deduction, 0, ',', '.') }}</p>
                </div>
                <div class="text-right">
                    <a href="{{ route('my-payroll.show', $latestEntry) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-lg text-white text-xs font-semibold transition-colors">
                        <iconify-icon icon="lucide:file-text" width="13"></iconify-icon> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl soft-shadow p-12 text-center">
        <iconify-icon icon="lucide:receipt" width="48" class="text-gray-300 mx-auto mb-3"></iconify-icon>
        <p class="text-[#55616D] text-sm">Belum ada slip gaji yang tersedia. Hubungi bagian HRD jika ada pertanyaan.</p>
    </div>
    @endif

    {{-- History --}}
    @if($entries->count() > 1)
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-[#DCE0E5]">
            <h2 class="font-semibold text-[#151A1E]">Riwayat Slip Gaji</h2>
        </div>
        <div class="divide-y divide-[#F3F5F6]">
            @foreach($entries as $entry)
            <a href="{{ route('my-payroll.show', $entry) }}" class="flex items-center justify-between px-6 py-4 hover:bg-[#F9FAFB] transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F0FDF4] flex items-center justify-center">
                        <iconify-icon icon="lucide:receipt" width="18" class="text-[#14B866]"></iconify-icon>
                    </div>
                    <div>
                        <p class="font-medium text-[#151A1E] text-sm">{{ $entry->period->label ?? '-' }}</p>
                        <p class="text-xs text-[#55616D]">{{ ucfirst($entry->employment_type_snapshot) }} · {{ $entry->period->payment_date?->format('d M Y') ?? '-' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-[#14B866]">Rp {{ number_format($entry->net_income, 0, ',', '.') }}</p>
                    <p class="text-xs text-[#55616D]">Neto</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
