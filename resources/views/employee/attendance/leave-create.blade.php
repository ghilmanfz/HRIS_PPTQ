@extends('layouts.admin')
@section('title', 'Pengajuan Izin & Cuti - HRIS PPTQ Nurul Iman')

@section('content')
@php $employee = auth()->user()->employee; @endphp
<div class="max-w-[1200px] mx-auto space-y-6">

            {{-- Info Saldo --}}
            <div class="grid md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-2xl border border-[#E4E0DD]/50 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#E8F5ED] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:calendar-days" class="text-[#18A576]" width="22"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-xs text-[#685E55]" style="font-family:'Roboto',sans-serif;">Saldo Cuti Tahunan</p>
                        <p class="text-2xl font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">{{ $leaveBalance ?? 0 }} <span class="text-sm font-medium text-[#685E55]">Hari</span></p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E4E0DD]/50 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#FFF8EC] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:clock" class="text-[#FAB938]" width="22"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-xs text-[#685E55]">Batas Pengajuan</p>
                        <p class="text-sm font-semibold text-[#1D1A16]">Min. 3 hari sebelum</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E4E0DD]/50 p-5 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#FFF0F0] flex items-center justify-center shrink-0">
                        <iconify-icon icon="lucide:file-text" class="text-[#DD3C3C]" width="22"></iconify-icon>
                    </div>
                    <div>
                        <p class="text-xs text-[#685E55]">Sakit > 2 hari</p>
                        <p class="text-sm font-semibold text-[#1D1A16]">Wajib surat dokter</p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl border border-[#E4E0DD]/50 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-[#E4E0DD] flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center">
                            <iconify-icon icon="lucide:clipboard-list" class="text-[#18A576]" width="16"></iconify-icon>
                        </div>
                        <h2 class="text-base font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Formulir Pengajuan</h2>
                    </div>

                    <form method="POST" action="{{ route('my-attendance.leave-store') }}" class="p-6 space-y-5">
                        @csrf

                        @if($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                        @endif

                        @if(session('success'))
                        <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">{{ session('success') }}</div>
                        @endif

                        {{-- Jenis --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#1D1A16] mb-3" style="font-family:'Roboto',sans-serif;">Jenis Pengajuan <span class="text-[#DD3C3C]">*</span></label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="izin" {{ old('type','izin') === 'izin' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="flex flex-col items-center gap-2 p-4 border-2 border-[#E4E0DD] rounded-xl text-center transition-all peer-checked:border-[#18A576] peer-checked:bg-[#F2FDF9]">
                                        <div class="w-10 h-10 rounded-full bg-[#E8F5ED] flex items-center justify-center"><iconify-icon icon="lucide:user-check" class="text-[#18A576]" width="18"></iconify-icon></div>
                                        <span class="text-sm font-semibold text-[#1D1A16]">Izin</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="sakit" {{ old('type') === 'sakit' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="flex flex-col items-center gap-2 p-4 border-2 border-[#E4E0DD] rounded-xl text-center transition-all peer-checked:border-[#FAB938] peer-checked:bg-[#FFF8EC]">
                                        <div class="w-10 h-10 rounded-full bg-[#FFF8EC] flex items-center justify-center"><iconify-icon icon="lucide:thermometer" class="text-[#FAB938]" width="18"></iconify-icon></div>
                                        <span class="text-sm font-semibold text-[#1D1A16]">Sakit</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="cuti" {{ old('type') === 'cuti' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="flex flex-col items-center gap-2 p-4 border-2 border-[#E4E0DD] rounded-xl text-center transition-all peer-checked:border-[#4F46E5] peer-checked:bg-[#EEF2FF]">
                                        <div class="w-10 h-10 rounded-full bg-[#EEF2FF] flex items-center justify-center"><iconify-icon icon="lucide:sun" class="text-[#4F46E5]" width="18"></iconify-icon></div>
                                        <span class="text-sm font-semibold text-[#1D1A16]">Cuti</span>
                                    </div>
                                </label>
                            </div>
                            @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Tanggal --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-[#1D1A16] mb-2" style="font-family:'Roboto',sans-serif;">Tanggal Mulai <span class="text-[#DD3C3C]">*</span></label>
                                <input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required
                                       class="w-full px-3 py-2.5 border border-[#E4E0DD] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/20 bg-white @error('start_date') border-red-400 @enderror">
                                @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-[#1D1A16] mb-2" style="font-family:'Roboto',sans-serif;">Tanggal Selesai <span class="text-[#DD3C3C]">*</span></label>
                                <input type="date" name="end_date" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required
                                       class="w-full px-3 py-2.5 border border-[#E4E0DD] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/20 bg-white @error('end_date') border-red-400 @enderror">
                                @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        {{-- Alasan --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#1D1A16] mb-2" style="font-family:'Roboto',sans-serif;">Alasan / Keterangan <span class="text-[#DD3C3C]">*</span></label>
                            <textarea name="reason" rows="4" required placeholder="Jelaskan alasan pengajuan Anda..."
                                      class="w-full px-3 py-2.5 border border-[#E4E0DD] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/20 bg-white resize-none @error('reason') border-red-400 @enderror">{{ old('reason') }}</textarea>
                            @error('reason')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="p-4 bg-[#FFFAF0] border border-[#FAB938]/30 rounded-xl flex gap-3 text-sm text-[#4B3202]">
                            <iconify-icon icon="lucide:info" class="text-[#FAB938] shrink-0 mt-0.5" width="16"></iconify-icon>
                            <p style="font-family:'Roboto',sans-serif;">Pengajuan akan diproses oleh tim HRD. Anda akan diberitahu ketika status pengajuan berubah. Untuk cuti, pastikan sudah mendapatkan persetujuan atasan langsung terlebih dahulu.</p>
                        </div>

                        {{-- Action --}}
                        <div class="flex gap-3 pt-2">
                            <a href="{{ route('my-attendance.index') }}" class="flex-1 py-3 border border-[#E4E0DD] text-[#685E55] rounded-xl text-sm font-semibold text-center hover:bg-[#F6F5F4] transition-colors" style="font-family:'Roboto',sans-serif;">
                                Batal
                            </a>
                            <button type="submit" class="flex-1 py-3 bg-[#18A576] text-white rounded-xl text-sm font-bold shadow-sm hover:bg-[#148c64] transition-colors" style="font-family:'Roboto',sans-serif;">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
