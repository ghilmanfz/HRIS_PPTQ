@extends('layouts.admin')
@section('title', 'Kehadiran & Izin - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Kehadiran & Izin</h1>
        <p class="text-[#55616D] text-sm mt-1">Rekap kehadiran dan pengajuan izin pegawai hari ini.</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach([['Hadir',$stats['hadir'] ?? 0,'lucide:user-check','#14B866','#F0FDF4'],['Izin',$stats['izin'] ?? 0,'lucide:file-text','#3B82F6','#EFF6FF'],['Alpa',$stats['alpa'] ?? 0,'lucide:user-x','#DD3C3C','#FFF5F5'],['Belum Absen',$stats['belum'] ?? 0,'lucide:clock','#D4AC0D','#FEFCE8']] as $s)
        <div class="bg-white rounded-2xl p-5 soft-shadow">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:{{ $s[4] }}"><iconify-icon icon="{{ $s[2] }}" style="color:{{ $s[3] }}" width="20"></iconify-icon></div>
            <p class="text-2xl font-extrabold text-[#151A1E]">{{ $s[1] }}</p>
            <p class="text-sm text-[#55616D]">{{ $s[0] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Tabs --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden" x-data="{ tab: 'rekap' }">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#DCE0E5]">
            <div class="inline-flex p-1 bg-[#F3F5F6] rounded-xl gap-1">
                <button @click="tab='rekap'" :class="tab==='rekap' ? 'bg-white shadow text-[#151A1E]' : 'text-[#55616D] hover:bg-white/50'" class="px-4 py-2 rounded-lg text-sm font-medium transition-all">Rekap Harian</button>
                <button @click="tab='izin'" :class="tab==='izin' ? 'bg-white shadow text-[#151A1E]' : 'text-[#55616D] hover:bg-white/50'" class="px-4 py-2 rounded-lg text-sm font-medium transition-all">Pengajuan Izin</button>
            </div>
            <div class="relative">
                <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#55616D]" width="15"></iconify-icon>
                <input type="text" placeholder="Cari pegawai..." class="pl-9 pr-4 py-2 border border-[#DCE0E5] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
        </div>

        {{-- Rekap Harian Tab --}}
        <div x-show="tab==='rekap'">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead><tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Pegawai</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Waktu Datang</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Tindakan Cepat</th>
                    </tr></thead>
                    <tbody class="divide-y divide-[#F3F5F6]">
                        @forelse($attendances as $att)
                        <tr class="hover:bg-[#F9FAFB] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#17823B] font-bold text-xs">{{ strtoupper(substr($att->employee->full_name ?? 'U',0,2)) }}</div>
                                    <div><p class="text-sm font-semibold text-[#151A1E]">{{ $att->employee->full_name ?? '-' }}</p><p class="text-xs text-[#55616D]">{{ $att->employee->position ?? '-' }}</p></div>
                                </div>
                            </td>
                            <td class="px-6 py-4"><span class="text-sm text-[#55616D]">{{ $att->check_in ? date('H:i', strtotime($att->check_in)) : '-' }}</span></td>
                            <td class="px-6 py-4">
                                @php $statusMap = ['hadir'=>['bg-[#F0FDF4] text-[#14B866]','Hadir'],'izin'=>['bg-blue-50 text-blue-600','Izin'],'alpa'=>['bg-red-50 text-[#DD3C3C]','Alpa']]; $s = $statusMap[$att->status] ?? ['bg-gray-50 text-gray-500',ucfirst($att->status)]; @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $s[0] }}">{{ $s[1] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <form method="POST" action="{{ route('attendance.index') }}">@csrf <input type="hidden" name="employee_id" value="{{ $att->employee_id }}"><input type="hidden" name="status" value="hadir"><button type="submit" class="px-3 py-1.5 bg-[#F0FDF4] text-[#14B866] border border-[#14B866]/20 rounded-lg text-xs font-bold hover:bg-[#14B866] hover:text-white transition-colors">Hadir</button></form>
                                    <form method="POST" action="{{ route('attendance.index') }}">@csrf <input type="hidden" name="employee_id" value="{{ $att->employee_id }}"><input type="hidden" name="status" value="izin"><button type="submit" class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-colors">Izin</button></form>
                                    <form method="POST" action="{{ route('attendance.index') }}">@csrf <input type="hidden" name="employee_id" value="{{ $att->employee_id }}"><input type="hidden" name="status" value="alpa"><button type="submit" class="px-3 py-1.5 bg-red-50 text-[#DD3C3C] border border-red-200 rounded-lg text-xs font-bold hover:bg-[#DD3C3C] hover:text-white transition-colors">Alpa</button></form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-[#55616D] text-sm">Belum ada data kehadiran hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pengajuan Izin Tab --}}
        <div x-show="tab==='izin'" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead><tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Pegawai</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Alasan</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Aksi</th>
                    </tr></thead>
                    <tbody class="divide-y divide-[#F3F5F6]">
                        @forelse($leaves ?? [] as $leave)
                        <tr class="hover:bg-[#F9FAFB] transition-colors">
                            <td class="px-6 py-4"><p class="text-sm font-semibold text-[#151A1E]">{{ $leave->employee->full_name ?? '-' }}</p></td>
                            <td class="px-6 py-4"><span class="px-2.5 py-1 bg-[#EEF2FF] text-[#4F46E5] text-xs font-semibold rounded-full">{{ ucfirst($leave->type) }}</span></td>
                            <td class="px-6 py-4"><span class="text-sm text-[#55616D]">{{ $leave->start_date }} s/d {{ $leave->end_date }}</span></td>
                            <td class="px-6 py-4"><span class="text-sm text-[#55616D]">{{ Str::limit($leave->reason, 30) }}</span></td>
                            <td class="px-6 py-4">
                                @php $lMap = ['pending'=>'bg-yellow-50 text-yellow-600','approved'=>'bg-green-50 text-[#14B866]','rejected'=>'bg-red-50 text-[#DD3C3C]']; @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $lMap[$leave->status] ?? 'bg-gray-50 text-gray-500' }}">{{ ucfirst($leave->status) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @if($leave->status === 'pending')
                                    <form method="POST" action="{{ route('attendance.index') }}">@csrf <input type="hidden" name="leave_id" value="{{ $leave->id }}"><input type="hidden" name="action" value="approve"><button class="px-3 py-1 bg-[#14B866] text-white rounded-lg text-xs font-bold">Setujui</button></form>
                                    <form method="POST" action="{{ route('attendance.index') }}">@csrf <input type="hidden" name="leave_id" value="{{ $leave->id }}"><input type="hidden" name="action" value="reject"><button class="px-3 py-1 bg-[#DD3C3C] text-white rounded-lg text-xs font-bold">Tolak</button></form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-[#55616D] text-sm">Tidak ada pengajuan izin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Info Box --}}
    <div class="p-5 bg-[#FFFBEB] border border-[#F7D56E]/40 rounded-2xl flex items-start gap-4">
        <div class="w-10 h-10 bg-[#F7D56E]/20 rounded-full flex items-center justify-center shrink-0"><iconify-icon icon="lucide:info" class="text-[#D4AC0D]" width="20"></iconify-icon></div>
        <div><h4 class="text-sm font-bold text-[#92610A] mb-1">Informasi Sistem</h4><p class="text-sm text-[#92610A]/80 leading-relaxed">Rekap kehadiran ditutup setiap pukul 23:59 WIB. Pastikan semua data sudah diperbarui sebelum batas waktu tersebut. Pengajuan izin yang belum disetujui lebih dari 3 hari akan otomatis ditolak.</p></div>
    </div>
</div>
@endsection
