@extends('layouts.admin')
@section('title', 'Profil Saya - HRIS PPTQ Nurul Iman')

@section('content')
@php
    $emp  = auth()->user()->employee;
    $user = auth()->user();
@endphp

<div class="max-w-[1200px] mx-auto">

    {{-- Hero Banner --}}
    <section class="relative border border-[#E4E0DD] rounded-2xl overflow-hidden mb-6"
             style="background:radial-gradient(ellipse 141% 141% at 100% 0%, rgba(24,165,118,0.12) 0%, rgba(240,253,244,1) 60%, #FBFAF9 100%);">
        <div class="px-8 lg:px-12 py-10 flex flex-col md:flex-row items-center md:items-end gap-6">
            <div class="w-36 h-36 rounded-full border-4 border-white shadow-xl bg-[#E8F5ED] flex items-center justify-center shrink-0 text-[#18A576] font-bold text-4xl" style="font-family:'Poppins',sans-serif;">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="flex-1 text-center md:text-left pb-1">
                <h2 class="text-2xl lg:text-3xl font-bold text-[#1D1A16] mb-3" style="font-family:'Poppins',sans-serif;">{{ $user->name }}</h2>
                <div class="flex flex-wrap justify-center md:justify-start gap-2">
                    @if($emp?->nik)
                    <span class="inline-flex items-center gap-1.5 bg-[#18A576]/10 text-[#18A576] text-xs font-semibold px-3 py-1.5 rounded-full">
                        <iconify-icon icon="lucide:id-card" width="12"></iconify-icon>NIP: {{ $emp->nik }}
                    </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 border border-[#E4E0DD] text-[#1D1A16] text-xs font-semibold px-3 py-1.5 rounded-full bg-white/80">
                        Status: {{ ucfirst($emp?->status ?? 'Aktif') }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- LEFT: 8 cols --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Informasi Personal & Kontak --}}
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E0DD] flex items-center gap-3">
                    <iconify-icon icon="lucide:user" class="text-[#18A576]" width="17"></iconify-icon>
                    <h3 class="text-sm font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Informasi Personal & Kontak</h3>
                </div>
                <div class="p-6 grid sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl border border-[#E4E0DD] p-5 space-y-4">
                        <div class="flex gap-3">
                            <iconify-icon icon="lucide:mail" class="text-[#18A576] shrink-0 mt-0.5" width="16"></iconify-icon>
                            <div>
                                <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-0.5">EMAIL INSTITUSI</p>
                                <p class="text-sm text-[#1D1A16]">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <iconify-icon icon="lucide:phone" class="text-[#18A576] shrink-0 mt-0.5" width="16"></iconify-icon>
                            <div>
                                <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-0.5">TELEPON / WA</p>
                                <p class="text-sm text-[#1D1A16]">{{ $emp?->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border border-[#E4E0DD] p-5 space-y-4">
                        <div class="flex gap-3">
                            <iconify-icon icon="lucide:map-pin" class="text-[#18A576] shrink-0 mt-0.5" width="16"></iconify-icon>
                            <div>
                                <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-0.5">ALAMAT DOMISILI</p>
                                <p class="text-sm text-[#1D1A16]">{{ $emp?->address ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <iconify-icon icon="lucide:calendar" class="text-[#18A576] shrink-0 mt-0.5" width="16"></iconify-icon>
                            <div>
                                <p class="text-[10px] font-bold text-[#685E55] uppercase tracking-wider mb-0.5">TANGGAL BERGABUNG</p>
                                <p class="text-sm text-[#1D1A16]">
                                    {{ $emp?->join_date ? \Carbon\Carbon::parse($emp->join_date)->translatedFormat('d F Y') : '-' }}
                                    @if($emp?->join_date)
                                    <span class="text-[#685E55]">({{ \Carbon\Carbon::parse($emp->join_date)->diffInYears(now()) }} Tahun)</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Riwayat Karir & Tugas --}}
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E0DD] flex items-center gap-3">
                    <iconify-icon icon="lucide:briefcase" class="text-[#18A576]" width="17"></iconify-icon>
                    <h3 class="text-sm font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Riwayat Karir & Tugas</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-5 ml-2">
                        <div class="relative pl-8">
                            <div class="absolute left-0 top-1.5 w-3 h-3 bg-[#18A576] rounded-full border-[3px] border-[#F2FDF9] shadow z-10"></div>
                            <div class="absolute left-[5px] top-5 bottom-[-18px] w-px bg-[#E4E0DD]"></div>
                            <div class="bg-white p-5 rounded-xl border border-[#E4E0DD] shadow-sm">
                                <div class="flex items-start justify-between mb-1">
                                    <p class="text-sm font-semibold text-[#1D1A16]">{{ $emp?->position ?? ($user->roles->first()?->name ?? 'Pegawai') }}</p>
                                    <span class="text-[10px] px-2 py-0.5 bg-[#18A576]/10 text-[#18A576] rounded-full font-bold whitespace-nowrap">
                                        {{ $emp?->join_date ? \Carbon\Carbon::parse($emp->join_date)->format('Y') : '2021' }} - Sekarang
                                    </span>
                                </div>
                                <p class="text-xs text-[#685E55]">{{ $emp?->unit_kerja ?? 'PPTQ Nurul Iman' }}</p>
                            </div>
                        </div>
                        <div class="relative pl-8">
                            <div class="absolute left-0 top-1.5 w-3 h-3 bg-[#685E55]/30 rounded-full border-[3px] border-[#FBFAF9] z-10"></div>
                            <div class="absolute left-[5px] top-5 bottom-[-18px] w-px bg-[#E4E0DD]"></div>
                            <div class="bg-[#F6F5F4]/50 p-5 rounded-xl border border-[#E4E0DD]">
                                <div class="flex items-start justify-between mb-1">
                                    <p class="text-sm font-semibold text-[#685E55]">Sekretaris Kesantrian</p>
                                    <span class="text-xs text-[#685E55]">2019 - 2021</span>
                                </div>
                                <p class="text-xs text-[#685E55]">Manajemen administrasi dan kedisiplinan santri berasrama.</p>
                            </div>
                        </div>
                        <div class="relative pl-8">
                            <div class="absolute left-0 top-1.5 w-3 h-3 bg-[#685E55]/30 rounded-full border-[3px] border-[#FBFAF9] z-10"></div>
                            <div class="bg-[#F6F5F4]/50 p-5 rounded-xl border border-[#E4E0DD]">
                                <div class="flex items-start justify-between mb-1">
                                    <p class="text-sm font-semibold text-[#685E55]">Pengajar Bahasa Arab</p>
                                    <span class="text-xs text-[#685E55]">2015 - 2019</span>
                                </div>
                                <p class="text-xs text-[#685E55]">Staff pengajar mapel Bahasa Arab dan Nahwu Sorof.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dokumen Kepegawaian --}}
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E4E0DD] flex items-center gap-3">
                    <iconify-icon icon="lucide:folder-open" class="text-[#18A576]" width="17"></iconify-icon>
                    <h3 class="text-sm font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Dokumen Kepegawaian</h3>
                </div>
                <div class="p-6 grid sm:grid-cols-2 gap-3">
                    @php
                    $docs = [
                        ['name'=>'SK Pengangkatan Tetap',       'date'=>'12 Jan 2015',  'size'=>'2.4 MB','icon'=>'lucide:file-text',      'color'=>'bg-blue-50 text-blue-600'],
                        ['name'=>'Ijazah S1 Pendidikan Agama',  'date'=>'05 Okt 2009',  'size'=>'4.1 MB','icon'=>'lucide:graduation-cap', 'color'=>'bg-violet-50 text-violet-600'],
                        ['name'=>'Sertifikat Pendidik (Serdik)','date'=>'20 Feb 2018',  'size'=>'1.5 MB','icon'=>'lucide:award',           'color'=>'bg-amber-50 text-amber-600'],
                        ['name'=>'KTP & Kartu Keluarga',        'date'=>'Updated 2023', 'size'=>'0.9 MB','icon'=>'lucide:id-card',         'color'=>'bg-green-50 text-green-600'],
                    ];
                    @endphp
                    @foreach($docs as $doc)
                    <div class="flex items-center justify-between p-4 border border-[#E4E0DD] rounded-xl hover:bg-[#F6F5F4]/30 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg {{ $doc['color'] }} flex items-center justify-center shrink-0">
                                <iconify-icon icon="{{ $doc['icon'] }}" width="18"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-[#1D1A16] leading-tight">{{ $doc['name'] }}</p>
                                <p class="text-[11px] text-[#685E55] mt-0.5">{{ $doc['date'] }} &bull; {{ $doc['size'] }}</p>
                            </div>
                        </div>
                        <button class="p-2 rounded-lg hover:bg-[#E4E0DD] text-[#685E55] transition-colors">
                            <iconify-icon icon="lucide:download" width="16"></iconify-icon>
                        </button>
                    </div>
                    @endforeach
                </div>
                <div class="px-6 pb-5 flex justify-center">
                    <button class="flex items-center gap-2 px-6 py-2.5 border border-[#E4E0DD] rounded-xl text-sm font-medium text-[#685E55] hover:bg-[#F6F5F4] transition-colors">
                        Lihat Semua Dokumen <iconify-icon icon="lucide:arrow-right" width="14"></iconify-icon>
                    </button>
                </div>
            </div>

        </div>

        {{-- RIGHT: 4 cols --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Statistik Beban Kerja --}}
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm p-6">
                <div class="flex items-center gap-2 mb-0.5">
                    <iconify-icon icon="lucide:bar-chart-2" class="text-[#18A576]" width="15"></iconify-icon>
                    <h4 class="text-sm font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Statistik Beban Kerja</h4>
                </div>
                <p class="text-[13px] text-[#685E55] mb-7">Kumulatif jam mengajar per semester</p>
                <div class="relative h-48 flex items-end justify-between mb-9 pl-5">
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                        @foreach([32,24,16,8,0] as $y)
                        <div class="w-full border-t border-dashed border-[#E4E0DD] relative">
                            <span class="absolute -left-5 -top-2.5 text-[10px] text-[#685E55]">{{ $y }}</span>
                        </div>
                        @endforeach
                    </div>
                    @foreach([['Ganjil 22/23','75%'],['Genap 22/23','65%'],['Ganjil 23/24','85%'],['Genap 23/24','60%']] as [$lbl,$h])
                    <div class="flex flex-col items-center gap-2 flex-1 h-full justify-end z-10">
                        <div class="w-6 bg-[#18A576] rounded-t-sm" style="height:{{ $h }}"></div>
                        <span class="text-[9px] text-[#685E55] text-center leading-tight">{{ $lbl }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="bg-[#F2FDF9] border border-[#18A576]/10 rounded-xl p-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <iconify-icon icon="lucide:clock" class="text-[#18A576]" width="14"></iconify-icon>
                        <span class="text-sm text-[#685E55]">Total Jam Aktif</span>
                    </div>
                    <span class="text-sm font-bold text-[#18A576]">{{ $emp?->workload_hours ?? 26 }} Jam / Minggu</span>
                </div>
            </div>

            {{-- Pengaturan Akun --}}
            <div class="bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden" id="account-settings">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-0.5">
                        <iconify-icon icon="lucide:shield" class="text-[#18A576]" width="15"></iconify-icon>
                        <h4 class="text-sm font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Pengaturan Akun</h4>
                    </div>
                    <p class="text-[13px] text-[#685E55] mb-5">Kelola keamanan dan akses sistem</p>
                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-3">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-xs font-medium text-[#685E55] mb-1.5">Sandi saat ini</label>
                            <input type="password" name="current_password" placeholder="••••••••"
                                   class="w-full px-3 py-2.5 border border-[#E4E0DD] rounded-xl text-sm bg-[#FBFAF9] focus:outline-none focus:ring-1 focus:ring-[#18A576]">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#685E55] mb-1.5">Sandi baru</label>
                            <input type="password" name="password" placeholder="••••••••"
                                   class="w-full px-3 py-2.5 border border-[#E4E0DD] rounded-xl text-sm bg-[#FBFAF9] focus:outline-none focus:ring-1 focus:ring-[#18A576]">
                        </div>
                        @if(session('success'))<p class="text-xs text-[#18A576] font-medium">{{ session('success') }}</p>@endif
                        @error('password')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
                        <button type="submit" class="w-full py-2.5 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#148c64] transition-colors flex items-center justify-center gap-2">
                            <iconify-icon icon="lucide:save" width="14"></iconify-icon>Simpan Sandi Baru
                        </button>
                    </form>
                    <div class="my-5 border-t border-[#E4E0DD]"></div>
                    <div class="flex items-center gap-2 mb-3">
                        <iconify-icon icon="lucide:bell" class="text-[#685E55]" width="14"></iconify-icon>
                        <p class="text-xs font-semibold text-[#685E55]">Preferensi Notifikasi</p>
                    </div>
                    <div class="space-y-3">
                        @foreach([['Email Aktivitas',true],['WhatsApp Log',true],['Pengingat Absensi',false]] as [$lbl,$chk])
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="text-sm text-[#1D1A16]">{{ $lbl }}</span>
                            <div class="relative shrink-0">
                                <input type="checkbox" class="sr-only peer" {{ $chk ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-[#E4E0DD] peer-checked:bg-[#18A576] rounded-full transition-colors duration-200"></div>
                                <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-200 peer-checked:translate-x-4"></div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div class="bg-[#F6F5F4]/40 py-3 px-6 border-t border-[#E4E0DD] text-center">
                    <p class="text-[10px] text-[#685E55]">Terakhir diubah: {{ now()->subDays(45)->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>

        </div>
    </div>{{-- /grid --}}

</div>{{-- /max-w --}}
@endsection