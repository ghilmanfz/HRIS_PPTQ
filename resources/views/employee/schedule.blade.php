@extends('layouts.admin')
@section('title', 'Jadwal Mengajar - HRIS PPTQ Nurul Iman')

@section('content')
@php $employee = auth()->user()->employee; @endphp
<div class="max-w-[1200px] mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Jadwal Mengajar Saya</h1>
            <div class="flex items-center gap-2 mt-1 text-[#685E55]">
                <iconify-icon icon="lucide:calendar" width="14"></iconify-icon>
                <span class="text-sm">Semester {{ $semester }} – {{ $academic_year }}</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center bg-white border border-[#E4E0DD] rounded-xl p-1 shadow-sm">
                <a href="{{ route('my-schedule', ['week' => $weekOffset - 1]) }}" class="p-1.5 hover:bg-gray-50 rounded-lg">
                    <iconify-icon icon="lucide:chevron-left" width="14"></iconify-icon>
                </a>
                <span class="px-4 text-sm font-medium text-[#1D1A16] min-w-[150px] text-center">{{ $weekLabel }}</span>
                <a href="{{ route('my-schedule', ['week' => $weekOffset + 1]) }}" class="p-1.5 hover:bg-gray-50 rounded-lg">
                    <iconify-icon icon="lucide:chevron-right" width="14"></iconify-icon>
                </a>
            </div>
            @if(!$isCurrentWeek)
            <a href="{{ route('my-schedule') }}" class="flex items-center gap-2 bg-white border border-[#E4E0DD] text-[#685E55] px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50">
                <iconify-icon icon="lucide:rotate-ccw" width="14"></iconify-icon>Minggu Ini
            </a>
            @endif
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6" x-data="{ activeSession: null }">

        {{-- Left: Filters --}}
        <aside class="w-full lg:w-56 shrink-0 space-y-4">
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm p-4">
                <div class="flex items-center gap-2 mb-4">
                    <iconify-icon icon="lucide:filter" class="text-[#685E55]" width="15"></iconify-icon>
                    <h3 class="text-sm font-semibold text-[#1D1A16]">Filter Jadwal</h3>
                </div>

                <div class="mb-5">
                    <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-3">Mata Pelajaran</p>
                    <div class="space-y-2">
                        @forelse($subjects as $subj)
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-[#18A576]">
                            <span class="text-sm text-[#1D1A16]">{{ $subj->name }}</span>
                        </label>
                        @empty
                        <p class="text-xs text-[#685E55] italic">Belum ada mata pelajaran</p>
                        @endforelse
                    </div>
                </div>

                {{-- Stats --}}
                <div class="border-t border-[#E4E0DD] pt-4 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-[#685E55]">Total Sesi</span>
                        <span class="font-bold text-[#1D1A16]">{{ $totalSessions }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-[#685E55]">Jam/Minggu</span>
                        <span class="font-bold text-[#1D1A16]">{{ $totalHours }} jam</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-[#685E55]">Mata Pelajaran</span>
                        <span class="font-bold text-[#1D1A16]">{{ $uniqueSubjects }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-[#685E55]">Kelas</span>
                        <span class="font-bold text-[#1D1A16]">{{ $uniqueClasses }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#F2FDF9] p-4 rounded-xl border border-[#18A576]/20">
                <div class="flex items-center gap-2 mb-2">
                    <iconify-icon icon="lucide:info" class="text-[#18A576]" width="14"></iconify-icon>
                    <span class="text-xs font-bold text-[#18A576]">Informasi</span>
                </div>
                <p class="text-xs text-[#0A4330]/80 leading-relaxed">Gunakan tombol <strong>"Tukar"</strong> pada setiap sesi untuk mengajukan permintaan pengganti ke admin kurikulum.</p>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 min-w-0 space-y-4">

            {{-- Schedule Grid --}}
            <div class="bg-white rounded-2xl border border-[#DCE0E5] shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <div class="min-w-[700px]">

                        {{-- Day Headers --}}
                        <div class="grid bg-[#F3F5F6]/60 border-b border-[#DCE0E5]" style="grid-template-columns:72px repeat(7,1fr)">
                            <div class="h-16 flex items-center justify-center border-r border-[#DCE0E5]">
                                <iconify-icon icon="lucide:clock" class="text-[#55616D]" width="16"></iconify-icon>
                            </div>
                            @foreach($weekDates as $date)
                            <div class="h-16 flex flex-col items-center justify-center border-r border-[#DCE0E5] last:border-r-0 {{ $date['is_today'] ? 'bg-[#F0FDF7]' : '' }}">
                                <span class="text-[10px] font-bold text-[#685E55] uppercase tracking-widest mb-1">{{ $date['day_short'] }}</span>
                                @if($date['is_today'])
                                <div class="w-7 h-7 bg-[#18A576] rounded-full flex items-center justify-center text-white font-bold text-sm">{{ $date['day_num'] }}</div>
                                @else
                                <span class="text-base font-bold text-[#1D1A16]">{{ $date['day_num'] }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>

                        {{-- Time Rows --}}
                        @php $hours = ['07:00','08:00','09:00','10:00','11:00','12:00','13:00','14:00']; @endphp
                        <div class="divide-y divide-[#DCE0E5]">
                            @foreach($hours as $hour)
                            <div class="grid" style="grid-template-columns:72px repeat(7,1fr)">
                                <div class="h-20 flex items-start justify-center pt-3 border-r border-[#DCE0E5] bg-[#F3F5F6]/20">
                                    <span class="text-xs font-medium text-[#685E55]">{{ $hour }}</span>
                                </div>
                                @foreach($weekDates as $date)
                                @php $session = $schedulesByDate[$date['date_str']][$hour] ?? null; @endphp
                                <div class="p-1.5 border-r border-[#DCE0E5] last:border-r-0 {{ $date['is_today'] ? 'bg-[#F0FDF7]/40' : '' }}">
                                    @if($session)
                                    @php
                                        $colors = ['blue','green','purple','orange','red','teal','pink'];
                                        $colorIdx = crc32($session['subject']) % count($colors);
                                        $colorMap = [
                                            'blue'   => ['bg' => '#EFF6FF', 'border' => '#BFDBFE', 'text' => '#1E40AF', 'sub' => '#3B82F6'],
                                            'green'  => ['bg' => '#F0FDF4', 'border' => '#BBF7D0', 'text' => '#14532D', 'sub' => '#22C55E'],
                                            'purple' => ['bg' => '#FAF5FF', 'border' => '#E9D5FF', 'text' => '#581C87', 'sub' => '#A855F7'],
                                            'orange' => ['bg' => '#FFF7ED', 'border' => '#FED7AA', 'text' => '#7C2D12', 'sub' => '#F97316'],
                                            'red'    => ['bg' => '#FFF1F2', 'border' => '#FECDD3', 'text' => '#881337', 'sub' => '#F43F5E'],
                                            'teal'   => ['bg' => '#F0FDFA', 'border' => '#99F6E4', 'text' => '#134E4A', 'sub' => '#14B8A6'],
                                            'pink'   => ['bg' => '#FDF2F8', 'border' => '#F9A8D4', 'text' => '#831843', 'sub' => '#EC4899'],
                                        ];
                                        $c = $colorMap[$colors[$colorIdx]];
                                    @endphp
                                    <button
                                        @click="activeSession = activeSession && activeSession.subject === '{{ addslashes($session['subject']) }}' && activeSession.dateStr === '{{ $date['date_str'] }}' ? null : { subject: '{{ addslashes($session['subject']) }}', teacher: '{{ addslashes($session['teacher']) }}', classroom: '{{ addslashes($session['classroom']) }}', start: '{{ $session['start'] }}', end: '{{ $session['end'] ?? '' }}', dateStr: '{{ $date['date_str'] }}', dateLabel: '{{ $date['date_obj']->translatedFormat('l, d F Y') }}' }"
                                        class="w-full h-full text-left rounded-xl p-1.5 border transition-all hover:shadow-sm"
                                        style="background:{{ $c['bg'] }};border-color:{{ $c['border'] }}">
                                        <p class="text-[10px] font-bold leading-tight" style="color:{{ $c['text'] }}">{{ Str::limit($session['subject'], 18) }}</p>
                                        <p class="text-[9px] mt-0.5 opacity-70" style="color:{{ $c['text'] }}">{{ $session['start'] }}{{ $session['end'] ? '–'.$session['end'] : '' }}</p>
                                        <div class="flex items-center justify-between mt-1">
                                            <span class="text-[9px] font-semibold px-1 py-0.5 rounded-md bg-white/60" style="color:{{ $c['sub'] }}">{{ Str::limit($session['classroom'], 8) }}</span>
                                            <span class="text-[9px] font-bold text-amber-600 bg-white/60 px-1 rounded-md">Tukar</span>
                                        </div>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>

            {{-- Detail Panel --}}
            <div x-show="activeSession" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="bg-white rounded-2xl border border-[#DCE0E5] shadow-sm p-5" style="display:none">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-1">Detail Sesi</p>
                        <h3 class="text-lg font-bold text-[#1D1A16]" x-text="activeSession?.subject"></h3>
                    </div>
                    <button @click="activeSession = null" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                        <iconify-icon icon="lucide:x" width="18" class="text-[#685E55]"></iconify-icon>
                    </button>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
                    <div class="bg-[#F6F5F4] rounded-xl p-3">
                        <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Tanggal</p>
                        <p class="text-sm font-semibold text-[#1D1A16]" x-text="activeSession?.dateLabel"></p>
                    </div>
                    <div class="bg-[#F6F5F4] rounded-xl p-3">
                        <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Waktu</p>
                        <p class="text-sm font-semibold text-[#1D1A16]" x-text="activeSession ? activeSession.start + (activeSession.end ? ' – ' + activeSession.end : '') + ' WIB' : ''"></p>
                    </div>
                    <div class="bg-[#F6F5F4] rounded-xl p-3">
                        <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Ruangan / Kelas</p>
                        <p class="text-sm font-semibold text-[#1D1A16]" x-text="activeSession?.classroom"></p>
                    </div>
                    <div class="bg-[#F6F5F4] rounded-xl p-3">
                        <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Pengajar</p>
                        <p class="text-sm font-semibold text-[#1D1A16]" x-text="activeSession?.teacher"></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button @click="activeSession = null" class="flex items-center gap-2 border border-[#E4E0DD] text-[#685E55] px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                        <iconify-icon icon="lucide:x" width="14"></iconify-icon>Tutup
                    </button>
                    <button class="flex items-center gap-2 bg-amber-500 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-amber-600 transition-colors">
                        <iconify-icon icon="lucide:repeat-2" width="14"></iconify-icon>Minta Tukar Sesi
                    </button>
                    <button class="flex items-center gap-2 bg-[#18A576] text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-[#148e65] transition-colors">
                        <iconify-icon icon="lucide:clipboard-list" width="14"></iconify-icon>Absensi Santri
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

