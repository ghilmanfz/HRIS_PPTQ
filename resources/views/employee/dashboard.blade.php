@extends('layouts.portal')
@section('title', 'Dashboard - Portal Pegawai PPTQ Nurul Iman')

@section('content')
@php $employee = auth()->user()->employee; @endphp
<div class="flex h-screen overflow-hidden bg-[#FBFAF9]">

    {{-- Employee Sidebar --}}
    <aside class="hidden lg:flex flex-col w-64 bg-white border-r border-[#E4E0DD] shrink-0">
        <div class="p-5 flex items-center gap-3 border-b border-[#E4E0DD]">
            <div class="w-8 h-8 bg-[#17823B] rounded-full flex items-center justify-center"><iconify-icon icon="lucide:book-open" class="text-white" width="16"></iconify-icon></div>
            <span class="text-[#17823B] font-bold text-base" style="font-family:'Poppins',sans-serif;">HRIS PPTQ<br>Nurul Iman</span>
        </div>
        <nav class="flex-1 px-4 mt-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#F2FDF9] text-[#18A576] font-medium text-sm" style="font-family:'Roboto',sans-serif;"><iconify-icon icon="lucide:layout-dashboard" width="18"></iconify-icon>Dashboard</a>
            <a href="{{ route('my-schedule') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#685E55] font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family:'Roboto',sans-serif;"><iconify-icon icon="lucide:calendar" width="18"></iconify-icon>Jadwal Saya</a>
            <a href="{{ route('my-attendance.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#685E55] font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family:'Roboto',sans-serif;"><iconify-icon icon="lucide:clipboard-check" width="18"></iconify-icon>Kehadiran & Cuti</a>
            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#685E55] font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family:'Roboto',sans-serif;"><iconify-icon icon="lucide:user" width="18"></iconify-icon>Profil Saya</a>
        </nav>
        <div class="p-4 border-t border-[#E4E0DD] space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#685E55] font-medium text-sm hover:bg-gray-50 transition-colors"><iconify-icon icon="lucide:settings" width="18"></iconify-icon>Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#DD3C3C] font-medium text-sm hover:bg-red-50 transition-colors"><iconify-icon icon="lucide:log-out" width="18"></iconify-icon>Keluar</button></form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        {{-- Topnav --}}
        <header class="h-16 bg-white border-b border-[#E4E0DD] flex items-center justify-between px-4 lg:px-8 shrink-0">
            <div class="relative max-w-xs w-full hidden md:block">
                <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#685E55]" width="15"></iconify-icon>
                <input type="text" placeholder="Cari data..." class="w-full pl-9 pr-4 py-2 border border-[#E4E0DD] rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-[#18A576]">
            </div>
            <div class="flex items-center gap-5 ml-auto">
                <div class="relative"><iconify-icon icon="lucide:bell" class="text-[#685E55] cursor-pointer" width="20"></iconify-icon><span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-[#DD3C3C] border-2 border-white rounded-full"></span></div>
                <div class="w-px h-8 bg-[#E4E0DD]"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-[#1D1A16]">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-[#685E55]">{{ $employee?->position ?? auth()->user()->roles->first()?->name }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#18A576] font-bold text-sm">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 lg:p-8">
            <div class="max-w-[1200px] mx-auto grid lg:grid-cols-12 gap-6">

                {{-- Left Column --}}
                <div class="lg:col-span-8 space-y-6">

                    {{-- Welcome --}}
                    <div class="bg-gradient-to-r from-[#18A576] to-[#17823B] rounded-2xl p-6 text-white">
                        <p class="text-sm opacity-80 mb-1">Selamat datang kembali,</p>
                        <h1 class="text-2xl font-bold" style="font-family:'Poppins',sans-serif;">{{ auth()->user()->name }}</h1>
                        <p class="text-sm opacity-80 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                        <div class="mt-4 flex items-center gap-4 text-xs">
                            <div class="bg-white/20 px-3 py-1.5 rounded-lg"><span>{{ $employee?->position ?? '-' }}</span></div>
                            <div class="bg-white/20 px-3 py-1.5 rounded-lg"><span>NIK: {{ $employee?->nik ?? '-' }}</span></div>
                        </div>
                    </div>

                    {{-- Announcements --}}
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-base font-bold text-[#1D1A16]">Pengumuman Terbaru</h2>
                            <span class="text-xs text-[#18A576] font-medium">{{ $announcements->count() }} pengumuman</span>
                        </div>
                        <div class="flex gap-4 overflow-x-auto pb-2 -mx-1 px-1">
                            @forelse($announcements as $ann)
                            <div class="w-72 flex-shrink-0 bg-white rounded-xl border border-[#E4E0DD] p-5 shadow-sm">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-2 py-0.5 bg-[#F2FDF9] text-[#18A576] text-[10px] font-bold rounded-full">{{ ucfirst($ann->category) }}</span>
                                    <span class="text-[10px] text-[#685E55]">{{ $ann->published_at?->diffForHumans() }}</span>
                                </div>
                                <h4 class="text-sm font-semibold text-[#1D1A16] leading-snug">{{ $ann->title }}</h4>
                                <p class="text-xs text-[#685E55] mt-2 leading-relaxed line-clamp-2">{{ Str::limit($ann->content, 80) }}</p>
                            </div>
                            @empty
                            <div class="w-full text-center text-[#685E55] text-sm py-8">Belum ada pengumuman.</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Today's Schedule --}}
                    <div>
                        <h2 class="text-base font-bold text-[#1D1A16] mb-4">Jadwal Hari Ini</h2>
                        <div class="space-y-3">
                            @forelse($todaySchedules as $sch)
                            <div class="bg-white rounded-xl border border-[#E4E0DD] p-4 flex items-center gap-4 shadow-sm">
                                <div class="w-12 h-12 bg-[#18A576]/10 rounded-xl flex items-center justify-center shrink-0"><iconify-icon icon="lucide:book-open" class="text-[#18A576]" width="20"></iconify-icon></div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-[#1D1A16]">{{ $sch['subject'] ?? '-' }}</p>
                                    <p class="text-xs text-[#685E55]">{{ $sch['time'] ?? '' }} • {{ $sch['classroom'] ?? '' }}</p>
                                </div>
                                <span class="px-2.5 py-1 bg-[#F2FDF9] text-[#18A576] text-xs font-bold rounded-full">{{ ucfirst($sch['status'] ?? 'upcoming') }}</span>
                            </div>
                            @empty
                            <div class="bg-white rounded-xl border border-[#E4E0DD] p-8 text-center text-[#685E55] text-sm">Tidak ada jadwal hari ini.</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Motivational Quote --}}
                    <div class="bg-[#F2FDF9] rounded-2xl p-6 border border-[#18A576]/20 text-center">
                        <iconify-icon icon="lucide:quote" class="text-[#18A576] opacity-50" width="32"></iconify-icon>
                        <p class="text-base font-semibold text-[#1D1A16] mt-3 leading-relaxed italic">"Sebaik-baik manusia adalah yang paling bermanfaat bagi orang lain."</p>
                        <p class="text-xs text-[#685E55] mt-2">— HR. Ahmad</p>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-4 space-y-5">

                    {{-- Attendance Card --}}
                    <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden">
                        <div class="bg-[#18A576] p-5 text-white">
                            <div class="flex items-center gap-2 mb-1"><iconify-icon icon="lucide:clock" width="16"></iconify-icon><span class="text-xs font-medium opacity-80">Presensi Hari Ini</span></div>
                            <div class="text-4xl font-bold tabular-nums" x-data="{ t:'' }" x-init="setInterval(()=>{ let d=new Date(); t=d.toLocaleTimeString('id-ID') },1000)" x-text="t">{{ now()->format('H:i:s') }}</div>
                            <p class="text-xs opacity-70 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                        </div>
                        <div class="p-5 space-y-3">
                            @if($attendance && $attendance->check_in)
                            <div class="flex items-center justify-between p-3 bg-[#F2FDF9] rounded-xl">
                                <span class="text-xs font-medium text-[#685E55]">Check In</span>
                                <span class="text-sm font-bold text-[#18A576]">{{ date('H:i', strtotime($attendance->check_in)) }}</span>
                            </div>
                            @if($attendance->check_out)
                            <div class="flex items-center justify-between p-3 bg-[#F2FDF9] rounded-xl">
                                <span class="text-xs font-medium text-[#685E55]">Check Out</span>
                                <span class="text-sm font-bold text-[#18A576]">{{ date('H:i', strtotime($attendance->check_out)) }}</span>
                            </div>
                            <div class="p-3 bg-[#F2FDF9] rounded-xl text-center"><span class="text-xs text-[#685E55]">Status: </span><span class="text-xs font-bold text-[#18A576]">Selesai</span></div>
                            @else
                            <form method="POST" action="{{ route('my-attendance.check-out') }}">@csrf<button class="w-full py-3 bg-[#18A576] text-white rounded-xl font-bold text-sm hover:bg-[#148c64] transition-colors">Check Out Sekarang</button></form>
                            @endif
                            @else
                            <form method="POST" action="{{ route('my-attendance.check-in') }}">@csrf<button class="w-full py-3 bg-[#18A576] text-white rounded-xl font-bold text-sm hover:bg-[#148c64] transition-colors">Check In Sekarang</button></form>
                            @endif
                        </div>
                    </div>

                    {{-- Monthly Stats --}}
                    <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm p-5">
                        <h3 class="text-sm font-bold text-[#1D1A16] mb-4">Statistik Bulan Ini</h3>
                        <div class="space-y-3">
                            @foreach([['Kehadiran',$monthlyStats['hadir'] ?? 0,'hari','#18A576'],['Izin',$monthlyStats['izin'] ?? 0,'hari','#3B82F6'],['Alpa',$monthlyStats['alpa'] ?? 0,'hari','#DD3C3C']] as $ms)
                            <div class="flex items-center justify-between"><span class="text-sm text-[#685E55]">{{ $ms[0] }}</span><span class="text-sm font-bold" style="color:{{ $ms[3] }}">{{ $ms[1] }} {{ $ms[2] }}</span></div>
                            @endforeach
                            <div class="h-px bg-[#E4E0DD]"></div>
                            <div class="flex items-center justify-between"><span class="text-sm font-semibold text-[#1D1A16]">Sisa Cuti</span><span class="text-sm font-bold text-[#18A576]">{{ $employee?->leave_balance ?? 0 }} Hari</span></div>
                        </div>
                    </div>

                    {{-- Quick Links --}}
                    <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm p-5">
                        <h3 class="text-sm font-bold text-[#1D1A16] mb-4">Aksi Cepat</h3>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach([['lucide:file-text','Ajukan Izin',route('my-attendance.leave-create')],['lucide:calendar','Jadwal Saya',route('my-schedule')],['lucide:user','Profil',route('profile')],['lucide:clipboard-check','Kehadiran',route('my-attendance.index')]] as $ql)
                            <a href="{{ $ql[2] }}" class="flex flex-col items-center justify-center p-3 border border-[#E4E0DD] rounded-xl hover:border-[#18A576]/40 hover:bg-[#F2FDF9] transition-all text-center gap-2">
                                <iconify-icon icon="{{ $ql[0] }}" class="text-[#18A576]" width="20"></iconify-icon>
                                <span class="text-xs font-medium text-[#1D1A16]">{{ $ql[1] }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="h-14 border-t border-[#E4E0DD] bg-white flex items-center justify-center shrink-0">
            <p class="text-xs text-[#685E55]">© {{ date('Y') }} PPTQ Nurul Iman - Sistem Informasi Sumber Daya Manusia</p>
        </footer>
    </div>
</div>
@endsection
