@extends('layouts.admin')
@section('title', 'Detail Pegawai - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('employees.index') }}" class="p-2 rounded-xl border border-[#DCE0E5] text-[#55616D] hover:bg-[#F3F5F6] transition-colors">
                <iconify-icon icon="lucide:arrow-left" width="18"></iconify-icon>
            </a>
            <div>
                <nav class="flex items-center gap-2 text-xs text-[#55616D] mb-0.5">
                    <a href="{{ route('employees.index') }}" class="hover:text-[#14B866]">Data Pegawai</a>
                    <iconify-icon icon="lucide:chevron-right" width="12"></iconify-icon>
                    <span class="text-[#151A1E] font-medium">Detail</span>
                </nav>
                <h1 class="text-xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Detail Pegawai</h1>
            </div>
        </div>
        <a href="{{ route('employees.edit', $employee) }}" class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors shadow-[0px_4px_12px_0px_#14B86633]">
            <iconify-icon icon="lucide:pencil" width="15"></iconify-icon>Edit Pegawai
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
            <div class="h-24 bg-gradient-to-br from-[#14B866] to-[#0d8f4e]"></div>
            <div class="px-6 pb-6 text-center -mt-10">
                <div class="w-20 h-20 rounded-full mx-auto flex items-center justify-center font-bold text-2xl bg-white border-4 border-white shadow-lg text-[#14B866]" style="font-family:'Outfit',sans-serif;">
                    {{ strtoupper(substr($employee->full_name, 0, 2)) }}
                </div>
                <h3 class="text-base font-bold text-[#151A1E] mt-3" style="font-family:'Outfit',sans-serif;">{{ $employee->full_name }}</h3>
                <p class="text-sm text-[#55616D]">{{ $employee->position ?? '-' }}</p>
                <span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-bold bg-[#E8F5ED] text-[#14B866]">
                    {{ $employee->role_type_label ?? ucfirst($employee->role_type) }}
                </span>
                <div class="mt-4 pt-4 border-t border-[#F3F5F6] flex items-center justify-center gap-2">
                    @php
                        $statusColor = $employee->status === 'aktif' ? '#14B866' : ($employee->status === 'cuti' ? '#D4AC0D' : '#DD3C3C');
                        $statusBg = $employee->status === 'aktif' ? '#E8F5ED' : ($employee->status === 'cuti' ? '#FEFCE8' : '#FFF5F5');
                    @endphp
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold" style="background:{{ $statusBg }};color:{{ $statusColor }}">
                        <span class="w-2 h-2 rounded-full" style="background:{{ $statusColor }}"></span>
                        {{ ucfirst($employee->status) }}
                    </span>
                </div>
                {{-- Quick stats --}}
                <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                    <div class="p-3 bg-[#F3F5F6] rounded-xl">
                        <p class="text-lg font-extrabold text-[#14B866]">{{ $employee->weekly_teaching_hours ?? 0 }}</p>
                        <p class="text-[10px] text-[#55616D] leading-tight">Jam/<br>Minggu</p>
                    </div>
                    <div class="p-3 bg-[#F3F5F6] rounded-xl">
                        <p class="text-lg font-extrabold text-[#14B866]">{{ $employee->leave_balance }}</p>
                        <p class="text-[10px] text-[#55616D] leading-tight">Saldo<br>Cuti</p>
                    </div>
                    <div class="p-3 bg-[#F3F5F6] rounded-xl">
                        <p class="text-lg font-extrabold text-[#14B866]">{{ $employee->attendances->count() }}</p>
                        <p class="text-[10px] text-[#55616D] leading-tight">Total<br>Hadir</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info Grid --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Informasi Pegawai --}}
            <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center"><iconify-icon icon="lucide:user" class="text-[#14B866]" width="16"></iconify-icon></div>
                    <h3 class="text-sm font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Informasi Pegawai</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">NIK</p>
                        <p class="font-semibold text-[#151A1E] font-mono">{{ $employee->nik ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">Jenis Kelamin</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">Unit Kerja</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->unit_kerja ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">Tanggal Bergabung</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->join_date?->translatedFormat('d F Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">Email</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">No. Telepon</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->user->phone ?? '-' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#55616D] font-semibold uppercase tracking-wider mb-1">Alamat</p>
                        <p class="font-semibold text-[#151A1E]">{{ $employee->address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Jadwal Mengajar --}}
            @php $schedules = $employee->schedules()->with(['subject','classRoom'])->get(); @endphp
            @if($schedules->count())
            <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#EEF2FF] flex items-center justify-center"><iconify-icon icon="lucide:calendar" class="text-[#4F46E5]" width="16"></iconify-icon></div>
                    <h3 class="text-sm font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Jadwal Mengajar</h3>
                </div>
                <div class="p-4 space-y-2">
                    @foreach($schedules as $s)
                    <div class="flex items-center justify-between p-3 bg-[#F9FAFB] rounded-xl border border-[#F3F5F6]">
                        <div>
                            <p class="text-sm font-semibold text-[#151A1E]">{{ $s->subject->name ?? '-' }}</p>
                            <p class="text-xs text-[#55616D]">{{ $s->classRoom->name ?? '-' }} &bull; {{ ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Ahad'][$s->day_of_week ?? 0] }}</p>
                        </div>
                        <span class="text-sm font-bold text-[#14B866]">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
