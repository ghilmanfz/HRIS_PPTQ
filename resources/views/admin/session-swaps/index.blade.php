@extends('layouts.admin')
@section('title', 'Tukar Jam Mengajar - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto" x-data="{ tab: 'pending', showModal: false }">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
        <iconify-icon icon="lucide:check-circle" width="18"></iconify-icon>{{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tukar Jam Mengajar</h1>
            <p class="text-[#55616D] text-sm mt-1">Kelola request tukar jam dan persetujuan antar pengajar.</p>
        </div>
        @if(auth()->user()->hasPermission('tukar_jam','create'))
        <button @click="showModal=true" class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">
            <iconify-icon icon="lucide:plus" width="16"></iconify-icon> Catat Tukar Jam
        </button>
        @endif
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $all       = $swaps->getCollection();
            $pending   = $all->where('status','menunggu')->count();
            $approved  = $all->where('status','disetujui')->count();
            $rejected  = $all->where('status','ditolak')->count();
            $completed = $all->where('status','selesai')->count();
        @endphp
        @foreach([
            ['Menunggu',  $pending,   'lucide:clock',       '#D4AC0D','#FEFCE8'],
            ['Disetujui', $approved,  'lucide:check-circle','#14B866','#F0FDF4'],
            ['Ditolak',   $rejected,  'lucide:x-circle',    '#DD3C3C','#FFF5F5'],
            ['Selesai',   $completed, 'lucide:archive',     '#6B7280','#F9FAFB'],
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

    {{-- Table --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center justify-between">
            <h2 class="font-semibold text-[#151A1E]">Semua Request Tukar Jam</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#F3F5F6]/50 border-b border-[#DCE0E5]">
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Kode</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Pemohon</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Pengganti</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Jadwal / Jam</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Tgl Tukar</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Status</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6]">
                    @forelse($swaps as $swap)
                    <tr class="hover:bg-[#F9FAFB] transition-colors" x-data="{ showNote: false }">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs text-[#55616D]">{{ $swap->swap_code }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-[#151A1E]">{{ $swap->requester->full_name ?? '-' }}</p>
                            <p class="text-xs text-[#55616D]">{{ ucfirst($swap->requester_type ?? '') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-[#151A1E]">{{ $swap->substitute->full_name ?? '-' }}</p>
                            <p class="text-xs text-[#55616D]">{{ ucfirst($swap->substitute_type ?? '') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-[#151A1E]">{{ $swap->schedule->subject->name ?? 'Jadwal dihapus' }}</p>
                            <p class="text-xs text-[#55616D]">{{ number_format($swap->session_hours, 1) }} jam · {{ ucfirst($swap->schedule->day_of_week ?? '') }}</p>
                        </td>
                        <td class="px-6 py-4 text-center text-[#55616D]">{{ $swap->swap_date?->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $st = match($swap->status) {
                                    'menunggu'  => ['bg-yellow-50 text-yellow-700', 'Menunggu'],
                                    'disetujui' => ['bg-green-50 text-green-700',  'Disetujui'],
                                    'ditolak'   => ['bg-red-50 text-red-700',      'Ditolak'],
                                    'selesai'   => ['bg-gray-100 text-gray-600',   'Selesai'],
                                    default     => ['bg-gray-50 text-gray-500', $swap->status],
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $st[0] }}">{{ $st[1] }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($swap->isPending())
                                @if(auth()->user()->hasPermission('tukar_jam','update'))
                                <div class="flex items-center justify-center gap-1" x-data="{ note: '' }">
                                    <form method="POST" action="{{ route('session-swaps.approve', $swap) }}">
                                        @csrf
                                        <input type="hidden" name="admin_note" :value="note">
                                        <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Setujui">
                                            <iconify-icon icon="lucide:check" width="16"></iconify-icon>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('session-swaps.reject', $swap) }}">
                                        @csrf
                                        <input type="hidden" name="admin_note" :value="note">
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Tolak">
                                            <iconify-icon icon="lucide:x" width="16"></iconify-icon>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            @else
                                <span class="text-xs text-[#55616D]">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#55616D]">
                            <iconify-icon icon="lucide:arrow-left-right" width="40" class="mx-auto mb-2 text-gray-300"></iconify-icon>
                            <p class="text-sm">Belum ada request tukar jam.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($swaps->hasPages())
        <div class="px-6 py-4 border-t border-[#DCE0E5]">{{ $swaps->links() }}</div>
        @endif
    </div>

</div>

{{-- Modal: Catat Tukar Jam (Admin) --}}
<div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div @click.outside="showModal=false" class="bg-white rounded-2xl soft-shadow w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#DCE0E5]">
            <h3 class="font-bold text-[#151A1E]">Catat Tukar Jam Mengajar</h3>
            <button @click="showModal=false"><iconify-icon icon="lucide:x" width="20" class="text-[#55616D]"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('session-swaps.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Pemohon (yang digantikan)</label>
                <select name="requester_id" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">-- Pilih pengajar --</option>
                    @foreach(\App\Models\Employee::whereIn('role_type',['ustadz','ustadzah'])->where('status','aktif')->get() as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Pengganti</label>
                <select name="substitute_id" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">-- Pilih pengganti --</option>
                    @foreach(\App\Models\Employee::whereIn('role_type',['ustadz','ustadzah'])->where('status','aktif')->get() as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Jadwal yang Ditukar</label>
                <select name="schedule_id" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">-- Pilih jadwal --</option>
                    @foreach(\App\Models\ScheduleSession::with(['employee','subject'])->where('is_active',true)->get() as $sched)
                    <option value="{{ $sched->id }}">{{ $sched->employee->full_name ?? '-' }} — {{ $sched->subject->name ?? '-' }} ({{ ucfirst($sched->day_of_week) }}, {{ substr($sched->start_time,0,5) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Tanggal Tukar</label>
                <input type="date" name="swap_date" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Catatan (opsional)</label>
                <textarea name="reason" rows="2" class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20" placeholder="Alasan tukar jam..."></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showModal=false" class="flex-1 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
