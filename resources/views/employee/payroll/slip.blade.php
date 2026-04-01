@extends('layouts.admin')
@section('title', 'Detail Slip Gaji - ' . ($period->label ?? '') . ' - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 max-w-[800px] mx-auto space-y-6">

    {{-- Back --}}
    <a href="{{ route('my-payroll.index') }}" class="text-sm text-[#55616D] hover:text-[#14B866] flex items-center gap-1">
        <iconify-icon icon="lucide:arrow-left" width="14"></iconify-icon> Kembali ke Slip Gaji Saya
    </a>

    {{-- Slip Container --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden" id="slip-print">
        {{-- Header Slip --}}
        <div class="bg-[#17823B] px-8 py-6 text-white">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/60 text-xs font-medium uppercase tracking-wider">Slip Gaji</p>
                    <h2 class="text-xl font-bold mt-0.5">{{ $period->label }}</h2>
                    <p class="text-white/70 text-sm mt-1">
                        Periode: {{ $period->period_start?->format('d M Y') }} s/d {{ $period->period_end?->format('d M Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-white/60 text-xs">PPTQ Nurul Iman</p>
                    <p class="text-white font-bold text-sm">{{ $period->payment_date?->format('d M Y') ?? '-' }}</p>
                    <p class="text-white/60 text-xs">Tanggal Pembayaran</p>
                </div>
            </div>
        </div>

        {{-- Employee Info --}}
        <div class="px-8 py-5 border-b border-[#F0F0F0] bg-[#F9FAFB]">
            <div class="grid grid-cols-2 gap-x-8 gap-y-2 text-sm">
                <div><span class="text-[#55616D]">Nama</span><p class="font-semibold text-[#151A1E]">{{ $employee->full_name }}</p></div>
                <div><span class="text-[#55616D]">NIK</span><p class="font-semibold text-[#151A1E]">{{ $employee->nik }}</p></div>
                <div><span class="text-[#55616D]">Jabatan</span><p class="font-semibold text-[#151A1E]">{{ $employee->position }}</p></div>
                <div><span class="text-[#55616D]">Tipe Kepegawaian</span><p class="font-semibold text-[#151A1E]">{{ $employee->employment_type_label }}</p></div>
                <div><span class="text-[#55616D]">Unit Kerja</span><p class="font-semibold text-[#151A1E]">{{ $employee->unit_kerja }}</p></div>
                <div><span class="text-[#55616D]">Masa Kerja</span><p class="font-semibold text-[#151A1E]">{{ $employee->years_of_service }} tahun</p></div>
            </div>
        </div>

        {{-- Slip Body --}}
        <div class="px-8 py-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Penghasilan --}}
            <div>
                <h3 class="text-sm font-bold text-[#151A1E] mb-3 uppercase tracking-wider flex items-center gap-2">
                    <iconify-icon icon="lucide:trending-up" width="16" class="text-[#14B866]"></iconify-icon> Penghasilan
                </h3>
                <div class="space-y-2 text-sm">
                    @if($entry->employment_type_snapshot === 'tetap')
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Gaji Pokok</span>
                        <span class="font-medium text-[#151A1E]">Rp {{ number_format($entry->base_salary, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($entry->employment_type_snapshot === 'honorer')
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Jam Mengajar</span>
                        <span class="font-medium">{{ number_format($entry->teaching_hours, 1) }} jam</span>
                    </div>
                    @if($entry->swap_hours_added > 0)
                    <div class="flex justify-between text-green-600">
                        <span>+ Jam Tukar (tambah)</span>
                        <span>{{ number_format($entry->swap_hours_added, 1) }} jam</span>
                    </div>
                    @endif
                    @if($entry->swap_hours_deducted > 0)
                    <div class="flex justify-between text-red-500">
                        <span>− Jam Tukar (kurang)</span>
                        <span>{{ number_format($entry->swap_hours_deducted, 1) }} jam</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Rate/Jam</span>
                        <span class="font-medium">Rp {{ number_format($entry->hourly_rate_snapshot, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-dashed border-gray-200 pt-2">
                        <span class="text-[#55616D]">Honor Mengajar</span>
                        <span class="font-semibold text-[#151A1E]">Rp {{ number_format($entry->teaching_pay, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($entry->employment_type_snapshot === 'harian')
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Hari Kerja</span>
                        <span class="font-medium">{{ $entry->working_days }} hari</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Rate/Hari</span>
                        <span class="font-medium">Rp {{ number_format($entry->daily_rate_snapshot, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-dashed border-gray-200 pt-2">
                        <span class="text-[#55616D]">Gaji Harian</span>
                        <span class="font-semibold text-[#151A1E]">Rp {{ number_format($entry->daily_pay, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Tunjangan Transport</span>
                        <span class="font-medium text-[#151A1E]">Rp {{ number_format($entry->transport_allowance, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Tunjangan Makan</span>
                        <span class="font-medium text-[#151A1E]">Rp {{ number_format($entry->meal_allowance, 0, ',', '.') }}</span>
                    </div>
                    @if($entry->tahfidz_bonus > 0)
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Bonus Tahfidz</span>
                        <span class="font-medium text-[#151A1E]">Rp {{ number_format($entry->tahfidz_bonus, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($entry->other_income > 0)
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Lain-lain{{ $entry->other_income_note ? ' ('.$entry->other_income_note.')' : '' }}</span>
                        <span class="font-medium text-[#151A1E]">Rp {{ number_format($entry->other_income, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between bg-[#F0FDF4] rounded-lg px-3 py-2 mt-2 font-bold">
                        <span class="text-[#14B866]">Total Bruto</span>
                        <span class="text-[#14B866]">Rp {{ number_format($entry->gross_income, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Potongan --}}
            <div>
                <h3 class="text-sm font-bold text-[#151A1E] mb-3 uppercase tracking-wider flex items-center gap-2">
                    <iconify-icon icon="lucide:minus-circle" width="16" class="text-red-500"></iconify-icon> Potongan
                </h3>
                <div class="space-y-2 text-sm">
                    @foreach([
                        ['Infaq Pondok',         $entry->infaq],
                        ['BPJS Kesehatan',        $entry->bpjs_health],
                        ['BPJS Ketenagakerjaan',  $entry->bpjs_employment],
                        ['PPh 21',                $entry->pph21],
                        ['Iuran Koperasi',        $entry->koperasi],
                    ] as [$label, $amount])
                    @if($amount > 0)
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">{{ $label }}</span>
                        <span class="font-medium text-red-600">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @endforeach
                    @if($entry->other_deduction > 0)
                    <div class="flex justify-between">
                        <span class="text-[#55616D]">Lain-lain{{ $entry->other_deduction_note ? ' ('.$entry->other_deduction_note.')' : '' }}</span>
                        <span class="font-medium text-red-600">Rp {{ number_format($entry->other_deduction, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between bg-red-50 rounded-lg px-3 py-2 mt-2 font-bold">
                        <span class="text-red-600">Total Potongan</span>
                        <span class="text-red-600">Rp {{ number_format($entry->total_deduction, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Net Income Footer --}}
        <div class="mx-8 mb-6 bg-[#17823B] rounded-2xl px-6 py-5 flex items-center justify-between text-white">
            <div>
                <p class="text-white/70 text-sm">Gaji Bersih Diterima</p>
                <p class="text-2xl font-extrabold">Rp {{ number_format($entry->net_income, 0, ',', '.') }}</p>
            </div>
            <div class="text-right">
                @php $statusMap = ['draft'=>'bg-yellow-400/20 text-yellow-200','final'=>'bg-blue-300/20 text-blue-100','paid'=>'bg-white/20 text-white']; @endphp
                <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $statusMap[$entry->status] ?? 'bg-white/10 text-white' }}">{{ ucfirst($entry->status) }}</span>
                @if($entry->notes)
                <p class="text-white/60 text-xs mt-1">{{ $entry->notes }}</p>
                @endif
            </div>
        </div>

        {{-- Print footer --}}
        <div class="px-8 pb-6 text-center text-xs text-[#55616D] border-t border-[#F0F0F0] pt-4">
            Slip gaji ini diterbitkan secara digital oleh sistem HRIS PPTQ Nurul Iman. Dicetak: {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    {{-- Print Button --}}
    <div class="flex justify-end">
        <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50">
            <iconify-icon icon="lucide:printer" width="16"></iconify-icon> Cetak Slip
        </button>
    </div>

</div>
@endsection
