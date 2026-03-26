@extends('layouts.admin')
@section('title', 'Dashboard - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-4 lg:p-8 space-y-8 max-w-[1300px] mx-auto w-full">

    {{-- ===== WELCOME HEADER ===== --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">
                Assalamu'alaikum, {{ $user->name }}
            </h2>
            <p class="text-[#685E55] text-sm mt-1">Semoga hari ini penuh berkah dalam berkhidmah di PPTQ Nurul Iman.</p>
        </div>
        <div class="flex items-center gap-3">
            @if(auth()->user()->canAccessModule('izin_cuti'))
            <a href="{{ route('my-attendance.leave-create') }}"
               class="flex items-center gap-2 px-4 py-2 bg-[#18A576] text-white rounded-xl text-sm font-semibold shadow-sm hover:bg-[#158f66] transition-colors">
                <iconify-icon icon="lucide:plus" width="16"></iconify-icon>
                Ajukan Izin/Cuti
            </a>
            @endif
        </div>
    </div>

    {{-- ===== MAIN GRID ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- ===== LEFT COLUMN ===== --}}
        <div class="lg:col-span-8 space-y-8">

            {{-- Pengumuman Pimpinan --}}
            @if($announcements->count())
            <section>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <iconify-icon icon="lucide:bell" class="text-[#18A576]" width="20"></iconify-icon>
                        <h3 class="text-base font-bold text-[#1D1A16]">Pengumuman Pimpinan</h3>
                    </div>
                </div>
                <div class="flex gap-4 overflow-x-auto pb-2 -mx-1 px-1" style="-ms-overflow-style:none;scrollbar-width:none;">
                    @foreach($announcements as $ann)
                    @php
                        $borderColor = $ann->priority === 'penting' ? '#DD3C3C' : ($ann->priority === 'info' ? '#FAB938' : '#E4E0DD');
                        $badgeBg    = $ann->priority === 'penting' ? '#DD3C3C' : ($ann->priority === 'info' ? '#FAB938' : '#F6F5F4');
                        $badgeText  = in_array($ann->priority, ['penting','info']) ? '#FFFFFF' : '#25211D';
                        $badgeLabel = strtoupper($ann->priority ?? 'UMUM');
                    @endphp
                    <div class="min-w-[300px] flex-shrink-0 bg-white rounded-xl shadow-sm border border-[#F0EDE9] border-l-4 p-5"
                         style="border-left-color:{{ $borderColor }}">
                        <div class="flex justify-between items-start mb-3">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase"
                                  style="background:{{ $badgeBg }};color:{{ $badgeText }}">{{ $badgeLabel }}</span>
                            <span class="text-[10px] text-[#685E55]">{{ $ann->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h4 class="font-semibold text-sm mb-2 text-[#1D1A16] leading-snug">{{ $ann->title }}</h4>
                        <p class="text-xs text-[#685E55] leading-relaxed mb-3 line-clamp-2">{{ Str::limit(strip_tags($ann->content), 90) }}</p>
                        <span class="text-[#18A576] text-xs font-medium">{{ $ann->category ? ucfirst($ann->category) : 'Umum' }}</span>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- Tugas & Jadwal Hari Ini --}}
            @if($employee)
            <section>
                <div class="flex items-center gap-3 mb-4">
                    <h3 class="text-base font-bold text-[#1D1A16]">Tugas & Jadwal Hari Ini</h3>
                    <span class="bg-[#F6F5F4] text-[#25211D] text-xs px-3 py-0.5 rounded-full font-medium">
                        {{ $todaySchedules->count() }} Kegiatan
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($todaySchedules as $sch)
                    @php
                        $now   = \Carbon\Carbon::now();
                        $start = $sch->start_time ? \Carbon\Carbon::parse($sch->start_time) : null;
                        $end   = $sch->end_time   ? \Carbon\Carbon::parse($sch->end_time)   : null;
                        $isActive = $start && $end && $now->between($start, $end);
                        $isDone   = $end && $now->gt($end);
                    @endphp

                    @if($isActive)
                    <div class="bg-[#F2FDF9] border border-[#18A576]/30 rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-9 h-9 bg-[#18A576]/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <iconify-icon icon="lucide:book-open" class="text-[#18A576]" width="18"></iconify-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-[#1D1A16]">{{ $sch->subject?->name ?? '-' }}</h4>
                                <div class="flex items-center gap-3 mt-1 text-xs text-[#685E55]">
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:clock" width="11"></iconify-icon>
                                        {{ $sch->start_time ? date('H:i', strtotime($sch->start_time)) : '' }}
                                        @if($sch->end_time) – {{ date('H:i', strtotime($sch->end_time)) }}@endif
                                    </span>
                                    @if($sch->classRoom)
                                    <span class="text-[#685E55]/40">•</span>
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:map-pin" width="11"></iconify-icon>
                                        {{ $sch->classRoom->name }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="bg-[#18A576]/20 text-[#18A576] text-xs font-bold px-3 py-1 rounded-full flex-shrink-0 whitespace-nowrap">Sedang Berlangsung</span>
                    </div>

                    @elseif($isDone)
                    <div class="bg-white border border-[#E4E0DD] rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <iconify-icon icon="lucide:check-circle-2" class="text-[#18A576] flex-shrink-0" width="22"></iconify-icon>
                            <div>
                                <h4 class="text-sm font-semibold text-[#1D1A16]">{{ $sch->subject?->name ?? '-' }}</h4>
                                <div class="flex items-center gap-3 mt-1 text-xs text-[#685E55]">
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:clock" width="11"></iconify-icon>
                                        {{ $sch->start_time ? date('H:i', strtotime($sch->start_time)) : '' }}
                                        @if($sch->end_time) – {{ date('H:i', strtotime($sch->end_time)) }}@endif
                                    </span>
                                    @if($sch->classRoom)
                                    <span class="text-[#685E55]/40">•</span>
                                    <span>{{ $sch->classRoom->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="border border-[#E4E0DD] text-[#1D1A16] text-xs font-semibold px-3 py-1 rounded-full flex-shrink-0">Selesai</span>
                    </div>

                    @else
                    <div class="bg-white border border-[#E4E0DD] rounded-xl p-4 flex items-center justify-between hover:border-[#18A576]/40 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-9 h-9 bg-[#F6F5F4] rounded-full flex items-center justify-center flex-shrink-0">
                                <iconify-icon icon="lucide:book-open" class="text-[#685E55]" width="18"></iconify-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-[#1D1A16]">{{ $sch->subject?->name ?? '-' }}</h4>
                                <div class="flex items-center gap-3 mt-1 text-xs text-[#685E55]">
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:clock" width="11"></iconify-icon>
                                        {{ $sch->start_time ? date('H:i', strtotime($sch->start_time)) : '' }}
                                        @if($sch->end_time) – {{ date('H:i', strtotime($sch->end_time)) }}@endif
                                    </span>
                                    @if($sch->classRoom)
                                    <span class="text-[#685E55]/40">•</span>
                                    <span>{{ $sch->classRoom->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <iconify-icon icon="lucide:chevron-right" class="text-[#685E55]" width="16"></iconify-icon>
                    </div>
                    @endif

                    @empty
                    <div class="bg-white border border-[#E4E0DD] rounded-xl p-8 text-center text-[#685E55] text-sm">
                        Tidak ada jadwal hari ini.
                    </div>
                    @endforelse
                </div>

                @if($todaySchedules->count() > 0 && auth()->user()->canAccessModule('jadwal_tugas'))
                <a href="{{ route('my-schedule') }}"
                   class="mt-4 w-full py-3.5 border-2 border-dashed border-[#E4E0DD] rounded-xl flex items-center justify-center gap-2 text-sm font-medium text-[#685E55] hover:bg-gray-50 transition-colors">
                    <iconify-icon icon="lucide:calendar" width="16"></iconify-icon>
                    Lihat Seluruh Jadwal Pekan Ini
                </a>
                @endif
            </section>
            @endif

            {{-- Quote Islami --}}
            <div class="bg-[#F2FDF9] border border-[#18A576]/10 rounded-2xl p-6">
                <iconify-icon icon="lucide:quote" class="text-[#18A576] opacity-40" width="28"></iconify-icon>
                <p class="text-[#18A576] text-base font-medium italic leading-relaxed mt-2">
                    "Sebaik-baik kalian adalah orang yang belajar Al-Qur'an dan mengajarkannya."
                </p>
                <p class="text-[#18A576]/60 text-xs font-bold mt-2">— HR. Bukhari</p>
            </div>

        </div>

        {{-- ===== RIGHT COLUMN ===== --}}
        <div class="lg:col-span-4 space-y-6">

            @if($employee)
            {{-- Presensi Card --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-[#E4E0DD]/60">
                <div class="bg-[#18A576] p-5 text-white">
                    <div class="flex items-center gap-2 mb-3">
                        <iconify-icon icon="lucide:clock" width="14" class="opacity-80"></iconify-icon>
                        <span class="text-[10px] font-bold tracking-wider uppercase opacity-80">Presensi Hari Ini</span>
                    </div>
                    <div class="text-3xl font-bold tabular-nums tracking-tight"
                         x-data="{ t: '' }"
                         x-init="setInterval(() => { let d = new Date(); t = d.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'}); }, 1000)"
                         x-text="t">{{ now()->format('H:i:s') }}</div>
                    <p class="text-sm opacity-80 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 text-sm text-[#685E55] mb-4">
                        <iconify-icon icon="lucide:map-pin" width="14"></iconify-icon>
                        Lokasi: Gedung Pusat Nurul Iman
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div class="bg-[#F6F5F4] p-3 rounded-xl">
                            <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Check-In</p>
                            <p class="text-base font-semibold text-[#1D1A16]">
                                {{ $attendance?->check_in ? date('H:i', strtotime($attendance->check_in)) . ' WIB' : '--:--' }}
                            </p>
                        </div>
                        <div class="bg-[#F6F5F4] p-3 rounded-xl">
                            <p class="text-[10px] font-bold text-[#685E55] uppercase mb-1">Check-Out</p>
                            <p class="text-base font-semibold {{ $attendance?->check_out ? 'text-[#1D1A16]' : 'text-[#685E55]/40' }}">
                                {{ $attendance?->check_out ? date('H:i', strtotime($attendance->check_out)) . ' WIB' : '--:--' }}
                            </p>
                        </div>
                    </div>

                    @if(!$attendance || !$attendance->check_in)
                    <a href="{{ route('my-attendance.index') }}" class="w-full py-2.5 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#158f66] transition-colors shadow-sm flex items-center justify-center gap-2">
                        <iconify-icon icon="lucide:map-pin" width="15"></iconify-icon>
                        Check In Sekarang
                    </a>
                    @elseif(!$attendance->check_out)
                    <a href="{{ route('my-attendance.index') }}" class="w-full py-2.5 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#158f66] transition-colors shadow-sm flex items-center justify-center gap-2">
                        <iconify-icon icon="lucide:map-pin" width="15"></iconify-icon>
                        Check Out Sekarang
                    </a>
                    @else
                    <div class="w-full py-2.5 bg-[#F2FDF9] text-[#18A576] rounded-xl text-sm font-semibold text-center border border-[#18A576]/20">
                        ✓ Presensi Selesai
                    </div>
                    @endif
                </div>
            </div>

            {{-- Beban Mengajar --}}
            @php
                $targetHours   = 24;
                $currentHours  = $weeklyHours ?? 0;
                $pct           = $targetHours > 0 ? min(100, round(($currentHours / $targetHours) * 100)) : 0;
                $r             = 52;
                $circumference = 2 * M_PI * $r;
                $dashOffset    = $circumference * (1 - $pct / 100);
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6">
                <h3 class="text-sm font-bold text-[#1D1A16] mb-0.5">Beban Mengajar Minggu Ini</h3>
                <p class="text-xs text-[#685E55] mb-5">Target: {{ $targetHours }} Jam/Minggu</p>

                <div class="flex justify-center mb-4">
                    <div class="relative w-36 h-36">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none" stroke="#F0F0EF" stroke-width="10"/>
                            <circle cx="60" cy="60" r="{{ $r }}" fill="none" stroke="#18A576" stroke-width="10"
                                    stroke-dasharray="{{ number_format($circumference, 2) }}"
                                    stroke-dashoffset="{{ number_format($dashOffset, 2) }}"
                                    stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-[#1D1A16]">{{ $currentHours }}</span>
                            <span class="text-xs text-[#685E55]">jam</span>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-[#685E55] text-center mb-4">
                    @if($currentHours >= $targetHours)
                        Target tercapai 🎉
                    @else
                        Sisa <strong class="text-[#1D1A16]">{{ $targetHours - $currentHours }}</strong> jam untuk mencapai target
                    @endif
                </p>

                @if(auth()->user()->canAccessModule('jadwal_tugas'))
                <a href="{{ route('my-schedule') }}"
                   class="block w-full py-2 bg-[#FBFAF9] border border-[#E4E0DD] rounded-xl text-xs font-medium text-center text-[#685E55] hover:bg-gray-50 transition-colors">
                    Detail Jadwal
                </a>
                @endif
            </div>

            {{-- Statistik Bulan Ini --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6">
                <h3 class="text-sm font-bold text-[#1D1A16] mb-4">Statistik Bulan Ini</h3>
                <div class="space-y-3">
                    @foreach([
                        ['Kehadiran', $monthlyStats['hadir'] ?? 0, '#18A576'],
                        ['Izin',      $monthlyStats['izin']  ?? 0, '#3B82F6'],
                        ['Sakit',     $monthlyStats['sakit'] ?? 0, '#F59E0B'],
                        ['Alpa',      $monthlyStats['alpa']  ?? 0, '#DD3C3C'],
                    ] as $ms)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#685E55]">{{ $ms[0] }}</span>
                        <span class="text-sm font-bold" style="color:{{ $ms[2] }}">{{ $ms[1] }} hari</span>
                    </div>
                    @endforeach
                    <div class="h-px bg-[#E4E0DD] my-1"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-[#1D1A16]">Sisa Cuti</span>
                        <span class="text-sm font-bold text-[#18A576]">{{ $leaveBalance }} Hari</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Tautan Cepat --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/60 p-6">
                <h3 class="text-sm font-bold text-[#1D1A16] mb-4">Tautan Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    @if(auth()->user()->canAccessModule('izin_cuti'))
                    <a href="{{ route('my-attendance.leave-create') }}"
                       class="bg-[#F6F5F4]/50 hover:bg-[#F6F5F4] p-3 rounded-xl flex flex-col items-center gap-2 transition-colors text-center border border-transparent hover:border-[#E4E0DD]">
                        <div class="w-8 h-8 bg-[#18A576]/10 rounded-lg flex items-center justify-center">
                            <iconify-icon icon="lucide:file-plus" class="text-[#18A576]" width="16"></iconify-icon>
                        </div>
                        <span class="text-[10px] font-semibold text-[#1D1A16]">Form Izin</span>
                    </a>
                    @endif

                    @if(auth()->user()->canAccessModule('izin_cuti'))
                    <a href="{{ route('my-attendance.index') }}"
                       class="bg-[#F6F5F4]/50 hover:bg-[#F6F5F4] p-3 rounded-xl flex flex-col items-center gap-2 transition-colors text-center border border-transparent hover:border-[#E4E0DD]">
                        <div class="w-8 h-8 bg-[#18A576]/10 rounded-lg flex items-center justify-center">
                            <iconify-icon icon="lucide:history" class="text-[#18A576]" width="16"></iconify-icon>
                        </div>
                        <span class="text-[10px] font-semibold text-[#1D1A16]">Riwayat Absen</span>
                    </a>
                    @endif

                    @if(auth()->user()->canAccessModule('jadwal_tugas'))
                    <a href="{{ route('my-schedule') }}"
                       class="bg-[#F6F5F4]/50 hover:bg-[#F6F5F4] p-3 rounded-xl flex flex-col items-center gap-2 transition-colors text-center border border-transparent hover:border-[#E4E0DD]">
                        <div class="w-8 h-8 bg-[#18A576]/10 rounded-lg flex items-center justify-center">
                            <iconify-icon icon="lucide:calendar-days" class="text-[#18A576]" width="16"></iconify-icon>
                        </div>
                        <span class="text-[10px] font-semibold text-[#1D1A16]">Jadwal Saya</span>
                    </a>
                    @endif

                    <a href="{{ route('profile') }}"
                       class="bg-[#F6F5F4]/50 hover:bg-[#F6F5F4] p-3 rounded-xl flex flex-col items-center gap-2 transition-colors text-center border border-transparent hover:border-[#E4E0DD]">
                        <div class="w-8 h-8 bg-[#18A576]/10 rounded-lg flex items-center justify-center">
                            <iconify-icon icon="lucide:user-circle" class="text-[#18A576]" width="16"></iconify-icon>
                        </div>
                        <span class="text-[10px] font-semibold text-[#1D1A16]">Profil Akun</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
