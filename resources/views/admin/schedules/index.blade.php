@extends('layouts.admin')
@section('title', 'Jadwal Mengajar - HRIS PPTQ Nurul Iman')

@section('content')
@php
    $hours = ['07:00','08:00','09:00','10:00','11:00','12:00','13:00','14:00'];
    $dayLabels = ['senin'=>'Senin','selasa'=>'Selasa','rabu'=>'Rabu','kamis'=>'Kamis','jumat'=>'Jumat','sabtu'=>'Sabtu','ahad'=>'Ahad'];
    $colors = [
        'bg-blue-50 border-blue-200 text-blue-800',
        'bg-green-50 border-green-200 text-green-800',
        'bg-yellow-50 border-yellow-200 text-yellow-800',
        'bg-purple-50 border-purple-200 text-purple-800',
        'bg-pink-50 border-pink-200 text-pink-800',
    ];
    $todayDay = strtolower(now()->locale('id')->isoFormat('dddd'));
@endphp

<div class="p-6 lg:p-8 max-w-[1600px] mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Jadwal Mengajar</h1>
            <p class="text-[#55616D] text-sm mt-1">Semester {{ $semester }} &mdash; TA {{ $academic_year }}</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#55616D]" width="15"></iconify-icon>
                <input type="text" placeholder="Cari guru / mapel..." class="pl-9 pr-4 py-2 border border-[#DCE0E5] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
            </div>
            {{-- Tambah Sesi Modal Trigger --}}
            <button x-data @click="$dispatch('open-add-schedule')"
                class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors shadow-[0px_4px_12px_0px_#14B86633]">
                <iconify-icon icon="lucide:plus" width="16"></iconify-icon>Tambah Sesi
            </button>
        </div>
    </div>

    <div class="flex flex-col xl:flex-row gap-6">
        {{-- Schedule Grid --}}
        <div class="flex-1 min-w-0 bg-white rounded-2xl table-container-shadow overflow-hidden">
            <div class="overflow-x-auto">
                <div class="min-w-[860px]">
                    {{-- Grid Header (7 hari) --}}
                    <div class="grid bg-[#F3F5F6]/50 border-b border-[#DCE0E5]" style="grid-template-columns:72px repeat(7,1fr)">
                        <div class="h-16 flex items-center justify-center border-r border-[#DCE0E5]">
                            <iconify-icon icon="lucide:clock" class="text-[#55616D]" width="16"></iconify-icon>
                        </div>
                        @foreach($days as $dayKey)
                        <div class="h-16 flex flex-col items-center justify-center border-r border-[#DCE0E5] last:border-r-0 {{ $dayKey === $todayDay ? 'bg-[#F0FDF4]' : '' }}">
                            <span class="text-[10px] font-bold text-[#55616D] uppercase tracking-widest">{{ $dayLabels[$dayKey] ?? ucfirst($dayKey) }}</span>
                            @if($dayKey === $todayDay)
                            <div class="mt-1 w-6 h-6 bg-[#14B866] rounded-full flex items-center justify-center"><iconify-icon icon="lucide:check" class="text-white" width="12"></iconify-icon></div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- Grid Body --}}
                    <div class="divide-y divide-[#DCE0E5]">
                        @foreach($hours as $hour)
                        <div class="grid" style="grid-template-columns:72px repeat(7,1fr)">
                            {{-- Jam --}}
                            <div class="h-20 flex items-start justify-center pt-3 border-r border-[#DCE0E5] bg-[#F3F5F6]/30 text-xs font-semibold text-[#55616D]">{{ $hour }}</div>
                            {{-- Kolom tiap hari --}}
                            @foreach($days as $dayIdx => $dayKey)
                            @php
                                $daySessions = $grid[$dayIdx][$hour] ?? [];
                                $isWeekend = in_array($dayKey, ['sabtu','ahad']);
                            @endphp
                            <div class="p-1 border-r border-[#DCE0E5] last:border-r-0 {{ $isWeekend ? 'bg-[#F9FAFB]' : '' }} min-h-[80px]">
                                @forelse($daySessions as $idx => $session)
                                @php $colorClass = $colors[$idx % count($colors)]; @endphp
                                <div class="border rounded-lg p-1.5 mb-1 flex flex-col gap-0.5 {{ $colorClass }}">
                                    <p class="text-[10px] font-bold leading-tight truncate">{{ $session->subject->name ?? '-' }}</p>
                                    <p class="text-[9px] opacity-70 truncate">{{ $session->employee->full_name ?? '-' }}</p>
                                    <span class="text-[9px] font-bold bg-white/50 px-1 rounded w-fit">{{ $session->classRoom->name ?? '' }}</span>
                                </div>
                                @empty
                                @endforelse
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="w-full xl:w-72 space-y-5 shrink-0">

            {{-- Info Semester --}}
            <div class="bg-white rounded-2xl p-5 soft-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center"><iconify-icon icon="lucide:calendar-days" class="text-[#14B866]" width="16"></iconify-icon></div>
                    <h3 class="text-sm font-bold text-[#151A1E]">Info Periode</h3>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between"><span class="text-[#55616D]">Semester</span><span class="font-semibold text-[#151A1E]">{{ $semester }}</span></div>
                    <div class="flex justify-between"><span class="text-[#55616D]">Tahun Ajaran</span><span class="font-semibold text-[#151A1E]">{{ $academic_year }}</span></div>
                    <div class="flex justify-between"><span class="text-[#55616D]">Total Sesi</span><span class="font-semibold text-[#151A1E]">{{ $schedules->count() }} sesi</span></div>
                    <div class="flex justify-between"><span class="text-[#55616D]">Total Pengajar</span><span class="font-semibold text-[#151A1E]">{{ $employees->count() }} orang</span></div>
                </div>
            </div>

            {{-- Beban Kerja --}}
            <div class="bg-white rounded-2xl p-5 soft-shadow">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center"><iconify-icon icon="lucide:bar-chart-2" class="text-[#14B866]" width="16"></iconify-icon></div>
                    <h3 class="text-sm font-bold text-[#151A1E]">Beban Kerja</h3>
                </div>
                @forelse($workloads as $w)
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-semibold text-[#151A1E] truncate max-w-[140px]">{{ $w['name'] }}</span>
                        <span class="text-xs font-bold {{ $w['hours'] > 20 ? 'text-[#DD3C3C]' : 'text-[#55616D]' }} shrink-0 ml-2">{{ $w['hours'] }}j</span>
                    </div>
                    <div class="w-full h-2 bg-[#F3F5F6] rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $w['hours'] > 20 ? 'bg-[#DD3C3C]' : 'bg-[#14B866]' }}"
                             style="width:{{ min(100, ($w['hours'] / 30) * 100) }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-[#55616D] text-center py-4">Belum ada data beban kerja.</p>
                @endforelse
            </div>

            {{-- Legend --}}
            <div class="bg-white rounded-2xl p-5 soft-shadow">
                <h3 class="text-xs font-bold text-[#55616D] uppercase tracking-wider mb-3">Keterangan Warna</h3>
                <div class="space-y-2">
                    @foreach([['bg-blue-200','Tahfidz Al-Quran'],['bg-green-200','Kitab / Fiqh'],['bg-yellow-200','Bahasa Arab'],['bg-purple-200','Tahsin / Tilawah'],['bg-pink-200','Mata Pelajaran Lain']] as $leg)
                    <div class="flex items-center gap-2.5">
                        <div class="w-3 h-3 rounded-full {{ $leg[0] }} shrink-0"></div>
                        <span class="text-xs text-[#151A1E]">{{ $leg[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Sesi --}}
<div x-data="{ open: false }" @open-add-schedule.window="open = true" x-show="open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div @click.outside="open = false" class="bg-white rounded-2xl soft-shadow w-full max-w-lg p-6 space-y-5">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tambah Sesi Jadwal</h3>
            <button @click="open = false" class="p-1.5 rounded-lg hover:bg-[#F3F5F6]"><iconify-icon icon="lucide:x" width="18"></iconify-icon></button>
        </div>
        <form method="POST" action="{{ route('schedules.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Pengajar</label>
                    <select name="employee_id" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="">-- Pilih Pengajar --</option>
                        @foreach($employees as $emp)<option value="{{ $emp->id }}">{{ $emp->full_name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Mata Pelajaran</label>
                    <select name="subject_id" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($subjects as $sub)<option value="{{ $sub->id }}">{{ $sub->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Kelas / Ruangan</label>
                    <select name="class_room_id" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classRooms as $room)<option value="{{ $room->id }}">{{ $room->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Hari</label>
                    <select name="day_of_week" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        @foreach($dayLabels as $val => $label)<option value="{{ $val }}">{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Mulai</label>
                    <input type="time" name="start_time" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Selesai</label>
                    <input type="time" name="end_time" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#151A1E] mb-1.5">Semester</label>
                    <select name="semester" class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="Ganjil" {{ $semester === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $semester === 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
            </div>
            <input type="hidden" name="academic_year" value="{{ $academic_year }}">
            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="flex-1 py-2.5 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold hover:bg-[#F3F5F6] transition-colors">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
