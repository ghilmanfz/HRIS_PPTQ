@extends('layouts.admin')
@section('title', 'Tukar Jam Saya - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1200px] mx-auto" x-data="{ showModal: false }">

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
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tukar Jam Saya</h1>
            <p class="text-[#55616D] text-sm mt-1">Ajukan dan pantau request tukar jam mengajar Anda.</p>
        </div>
        @if(auth()->user()->hasPermission('tukar_jam','create'))
        <button @click="showModal=true" class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">
            <iconify-icon icon="lucide:plus" width="16"></iconify-icon> Ajukan Tukar Jam
        </button>
        @endif
    </div>

    {{-- My Swaps --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-[#DCE0E5]">
            <h2 class="font-semibold text-[#151A1E]">Riwayat Request Tukar Jam</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#F3F5F6]/50 border-b border-[#DCE0E5]">
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Kode</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Peran Saya</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Pihak Lain</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Jadwal</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Tgl Tukar</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Status</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6]">
                    @forelse($mySwaps as $swap)
                    @php $isRequester = $swap->requester_id === $employee->id; @endphp
                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs text-[#55616D]">{{ $swap->swap_code }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $isRequester ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }}">
                                {{ $isRequester ? 'Pemohon' : 'Pengganti' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-[#151A1E]">{{ $isRequester ? ($swap->substitute->full_name ?? '-') : ($swap->requester->full_name ?? '-') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-[#151A1E]">{{ $swap->schedule->subject->name ?? 'Jadwal dihapus' }}</p>
                            <p class="text-xs text-[#55616D]">{{ number_format($swap->session_hours, 1) }} jam</p>
                        </td>
                        <td class="px-6 py-4 text-center text-[#55616D]">{{ $swap->swap_date?->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            @php $st = match($swap->status) {
                                'menunggu'  => ['bg-yellow-50 text-yellow-700','Menunggu'],
                                'disetujui' => ['bg-green-50 text-green-700','Disetujui'],
                                'ditolak'   => ['bg-red-50 text-red-700','Ditolak'],
                                'selesai'   => ['bg-gray-100 text-gray-600','Selesai'],
                                default     => ['bg-gray-50 text-gray-500',$swap->status],
                            }; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $st[0] }}">{{ $st[1] }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($swap->isPending() && $isRequester)
                            <form method="POST" action="{{ route('my-swaps.cancel', $swap) }}" onsubmit="return confirm('Batalkan request ini?')">
                                @csrf
                                <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition-colors text-xs font-medium" title="Batalkan">
                                    <iconify-icon icon="lucide:x-circle" width="16"></iconify-icon>
                                </button>
                            </form>
                            @else
                                <span class="text-xs text-[#55616D]">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#55616D]">
                            <iconify-icon icon="lucide:repeat" width="40" class="mx-auto mb-2 text-gray-300"></iconify-icon>
                            <p class="text-sm">Belum ada request tukar jam. Klik "Ajukan Tukar Jam" untuk mulai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mySwaps->hasPages())
        <div class="px-6 py-4 border-t border-[#DCE0E5]">{{ $mySwaps->links() }}</div>
        @endif
    </div>

</div>

{{-- Modal: Ajukan Tukar Jam --}}
<div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div @click.outside="showModal=false" class="bg-white rounded-2xl soft-shadow w-full max-w-md">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#DCE0E5]">
            <h3 class="font-bold text-[#151A1E]">Ajukan Tukar Jam</h3>
            <button @click="showModal=false"><iconify-icon icon="lucide:x" width="20" class="text-[#55616D]"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('my-swaps.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Jadwal yang Ingin Ditukar</label>
                <select name="schedule_id" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">-- Pilih jadwal Anda --</option>
                    @foreach($mySchedules as $sched)
                    <option value="{{ $sched->id }}">
                        {{ $sched->subject->name ?? '-' }} — {{ ucfirst($sched->day_of_week) }}, {{ substr($sched->start_time, 0, 5) }}–{{ substr($sched->end_time, 0, 5) }}
                        @if($sched->classRoom) ({{ $sched->classRoom->name }}) @endif
                    </option>
                    @endforeach
                </select>
                @if($mySchedules->isEmpty())
                <p class="text-xs text-red-500 mt-1">Anda tidak memiliki jadwal aktif yang dapat ditukar.</p>
                @endif
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Pengganti</label>
                <select name="substitute_id" required class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                    <option value="">-- Pilih pengajar pengganti --</option>
                    @foreach($otherTeachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Tanggal Tukar</label>
                <input type="date" name="swap_date" required min="{{ date('Y-m-d') }}"
                       class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#55616D] mb-1">Alasan Tukar Jam <span class="text-red-400">*</span></label>
                <textarea name="reason" rows="3" required maxlength="500"
                          class="w-full border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20"
                          placeholder="Jelaskan alasan tukar jam..."></textarea>
            </div>
            <div class="bg-yellow-50 border border-yellow-100 rounded-xl px-4 py-3 text-xs text-yellow-700">
                <iconify-icon icon="lucide:info" width="14" class="inline mr-1"></iconify-icon>
                Request akan diteruskan ke Pengurus Akademik untuk disetujui sebelum berlaku.
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showModal=false" class="flex-1 py-2.5 border border-[#DCE0E5] rounded-xl text-[#55616D] text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" {{ $mySchedules->isEmpty() ? 'disabled' : '' }} class="flex-1 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors disabled:opacity-50">
                    Kirim Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
