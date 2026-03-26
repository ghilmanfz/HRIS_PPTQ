@extends('layouts.portal')
@section('title', 'HRIS PPTQ Nurul Iman - Portal SDM')

@section('content')
{{-- Header --}}
<header class="sticky top-0 z-50 w-full glass-blur border-b border-[#DCE0E5]">
    <div class="max-w-[1440px] mx-auto px-4 lg:px-20 h-20 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-[#17823B] rounded-full flex items-center justify-center">
                <iconify-icon icon="lucide:book-open" class="text-white" width="18"></iconify-icon>
            </div>
            <span class="text-[#17823B] font-bold text-xl" style="font-family:'Poppins',sans-serif;">HRIS PPTQ Nurul Iman</span>
        </div>
        <div class="hidden lg:flex items-center gap-4">
            <div class="flex items-center gap-2 px-4 py-2 bg-white border border-[#E4E0DC] rounded-full shadow-sm">
                <iconify-icon icon="lucide:calendar" class="text-[#13864D]" width="14"></iconify-icon>
                <span class="text-[#1D1A16] font-medium text-sm" style="font-family:'Jost',sans-serif;">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white border border-[#E4E0DC] rounded-full shadow-sm" x-data="{ time: '' }" x-init="setInterval(() => { let d = new Date(); time = d.toLocaleTimeString('id-ID') + ' WIB, ' + d.toLocaleDateString('id-ID', {weekday:'long',day:'numeric',month:'long',year:'numeric'}) }, 1000)">
                <iconify-icon icon="lucide:clock" class="text-[#13864D]" width="14"></iconify-icon>
                <span class="text-[#1D1A16] font-medium text-sm" style="font-family:'Jost',sans-serif;" x-text="time">{{ now()->translatedFormat('H:i:s') }} WIB</span>
            </div>
        </div>
        <div class="flex items-center gap-6 text-[#53616E] text-xs font-semibold" style="font-family:'Open Sans',sans-serif;">
            <div class="hidden sm:flex items-center gap-2"><iconify-icon icon="lucide:book-open" width="14"></iconify-icon><span>Panduan</span></div>
            <div class="w-px h-4 bg-[#DCE0E5] hidden sm:block"></div>
            <div class="flex items-center gap-2"><iconify-icon icon="lucide:circle-help" width="14"></iconify-icon><span>Bantuan</span></div>
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="bg-[#F2FDF7] pt-12 pb-20 lg:pb-32">
    <div class="max-w-[1440px] mx-auto px-4 lg:px-20 grid lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#F2FDF6] border border-[#17823B]/20 rounded-full mb-6">
                <iconify-icon icon="lucide:shield-check" class="text-[#17823B]" width="12"></iconify-icon>
                <span class="text-[#17823B] text-[10px] font-bold tracking-widest uppercase" style="font-family:'Open Sans',sans-serif;">Sistem Internal Resmi</span>
            </div>
            <h1 class="text-4xl lg:text-[48px] leading-tight font-extrabold text-[#151A1E] mb-6">Sistem Informasi Sumber Daya Manusia<br><span class="text-[#17823B]" style="font-family:'Open Sans',sans-serif;">PPTQ Nurul Iman</span></h1>
            <p class="text-[#53616E] text-lg leading-relaxed mb-10 max-w-2xl" style="font-family:'Open Sans',sans-serif;">Platform pusat pengelolaan administrasi dan operasional tenaga pengajar serta staf kependidikan. Dirancang untuk mendukung tata kelola SDM yang terstruktur dan transparan.</p>
            <div class="grid sm:grid-cols-2 gap-y-4 gap-x-8 mb-10">
                @foreach(['Manajemen data ustadz, ustadzah, dan staf','Jadwal mengajar & distribusi tugas','Rekap kehadiran harian & bulanan','Pengelolaan izin dan cuti terpusat','Laporan beban kerja & produktivitas','Dashboard monitoring pimpinan'] as $f)
                <div class="flex items-center gap-3"><iconify-icon icon="lucide:circle-check" class="text-[#1fae7f]" width="20"></iconify-icon><span class="text-[#151A1E]/80" style="font-family:'Open Sans',sans-serif;">{{ $f }}</span></div>
                @endforeach
            </div>
            <div class="pt-6 border-t border-[#1AB366]/10 flex items-center gap-4">
                <div class="flex -space-x-3">
                    @foreach(['AF','SA','BS'] as $i)<div class="w-8 h-8 rounded-full border-2 border-white bg-[#E8F5ED] flex items-center justify-center text-xs font-bold text-[#17823B]">{{ $i }}</div>@endforeach
                </div>
                <p class="text-[#53616E] text-sm" style="font-family:'Open Sans',sans-serif;"><span class="text-[#151A1E] font-bold">{{ \App\Models\Employee::where('status','aktif')->count() }}+</span> Pegawai aktif terdaftar</p>
            </div>
        </div>
        <div class="lg:col-span-5 flex justify-center lg:justify-end">
            @auth
            @php $employee = auth()->user()->employee; @endphp
            <div class="w-full max-w-[448px] bg-white rounded-2xl shadow-2xl border border-[#E0E2E6] p-8 space-y-6">
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="w-[120px] h-[120px] rounded-full border-4 border-[#17823B]/10 overflow-hidden bg-[#E8F5ED] flex items-center justify-center">
                        <span class="text-[#17823B] text-3xl font-bold">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-[#151A1E]" style="font-family:'Poppins',sans-serif;">{{ auth()->user()->name }}</h2>
                        <p class="text-[#53616E] text-sm" style="font-family:'Open Sans',sans-serif;">{{ $employee?->position ?? auth()->user()->roles->first()?->name ?? '-' }}</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-[#F2FDF6]/50 rounded-xl"><span class="text-[#53616E] text-xs font-medium">ID Pegawai</span><span class="text-[#151A1E] text-sm font-bold">{{ $employee?->nik ?? auth()->user()->nip ?? '-' }}</span></div>
                    <div class="flex items-center justify-between p-3 bg-[#F2FDF6]/50 rounded-xl"><span class="text-[#53616E] text-xs font-medium">Status Sesi</span><div class="flex items-center gap-2"><div class="w-2 h-2 bg-[#1AB366] rounded-full"></div><span class="text-[#1AB366] text-sm font-bold">Aktif</span></div></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 border border-[#DCE0E5] rounded-xl"><p class="text-[#53616E] text-[10px] uppercase tracking-wider">Sisa Cuti</p><p class="text-[#17823B] text-lg font-bold">{{ $employee?->leave_balance ?? 0 }} Hari</p></div>
                    <div class="p-4 border border-[#DCE0E5] rounded-xl"><p class="text-[#53616E] text-[10px] uppercase tracking-wider">Kehadiran</p><p class="text-[#17823B] text-lg font-bold">{{ $employee ? number_format($employee->attendance_percentage,0) : 0 }}%</p></div>
                </div>
                <div class="space-y-3 pt-2">
                    <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('dashboard') }}" class="w-full py-3 bg-[#17823B] text-white rounded-xl font-bold text-sm flex items-center justify-center gap-2 hover:bg-[#136d31] transition-colors"><iconify-icon icon="lucide:log-in" width="18"></iconify-icon>Masuk Ke Sistem</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full py-3 bg-white text-[#E11D48] border border-[#E11D48]/20 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 hover:bg-[#FFF1F2] transition-colors"><iconify-icon icon="lucide:log-out" width="18"></iconify-icon>Keluar Sistem</button></form>
                </div>
            </div>
            @else
            <div class="w-full max-w-[448px] bg-white rounded-2xl soft-shadow overflow-hidden">
                <div class="bg-[#F2FDF6]/30 p-8 text-center border-b border-[#DCE0E5]/40">
                    <h2 class="text-2xl font-bold text-[#151A1E] mb-2">Masuk ke Sistem</h2>
                    <p class="text-[#53616E] text-sm" style="font-family:'Open Sans',sans-serif;">Gunakan akun resmi Anda untuk mengakses portal HRIS</p>
                </div>
                <form method="POST" action="{{ route('login') }}" class="p-8 space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-[#151A1E] mb-2.5" style="font-family:'Open Sans',sans-serif;">Username atau Email</label>
                        <div class="relative flex items-center">
                            <iconify-icon icon="lucide:mail" class="absolute left-3 text-[#53616E]" width="16"></iconify-icon>
                            <input type="text" name="login" value="{{ old('login') }}" placeholder="ustadz.abdullah@nuruliman.or.id" class="w-full pl-10 pr-4 py-3 bg-white border border-[#DCE0E5] rounded-xl text-sm text-[#53616E] @error('login') border-red-400 @enderror" required autofocus>
                        </div>
                        @error('login')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2.5">
                            <label class="text-sm font-semibold text-[#151A1E]">Kata Sandi</label>
                            <a href="#" class="text-[#17823B] text-xs font-medium">Lupa password?</a>
                        </div>
                        <div class="relative flex items-center">
                            <iconify-icon icon="lucide:lock" class="absolute left-3 text-[#53616E]" width="16"></iconify-icon>
                            <input type="password" name="password" placeholder="••••••••••••" class="w-full pl-10 pr-4 py-3 bg-white border border-[#DCE0E5] rounded-xl text-sm @error('password') border-red-400 @enderror" required>
                        </div>
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded accent-[#17823B]">
                        <label for="remember" class="text-sm font-medium text-[#151A1E]">Ingat sesi saya</label>
                    </div>

                    {{-- ── DEV AUTOFILL PANEL (only in local env) ─────────────── --}}
                    @if(app()->environment('local', 'development') && !empty($devAccounts))
                    <div class="rounded-xl border border-dashed border-amber-300 bg-amber-50/60 p-3 space-y-2">
                        <div class="flex items-center gap-2 mb-1">
                            <iconify-icon icon="lucide:flask-conical" class="text-amber-500" width="13"></iconify-icon>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-amber-600">Dev — Autofill Akun</span>
                        </div>
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($devAccounts as $acc)
                            @if($acc['has_user'])
                            {{-- Clickable: role has an active user --}}
                            <button type="button"
                                    onclick="devFill('{{ addslashes($acc['login']) }}', '{{ addslashes($acc['password']) }}')"
                                    class="flex items-center gap-1.5 px-2.5 py-2 bg-white border border-amber-200 rounded-lg text-left hover:bg-amber-50 hover:border-amber-400 transition-all">
                                <div class="w-6 h-6 rounded-full bg-[#17823B]/10 flex items-center justify-center flex-shrink-0">
                                    <span class="text-[9px] font-bold text-[#17823B]">{{ strtoupper(substr($acc['role'], 0, 2)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold text-[#151A1E] truncate leading-tight">{{ $acc['role'] }}</p>
                                    <p class="text-[9px] text-[#53616E] truncate leading-tight">{{ $acc['login'] }}</p>
                                </div>
                            </button>
                            @else
                            {{-- Disabled: role exists but no active user --}}
                            <div class="flex items-center gap-1.5 px-2.5 py-2 bg-gray-50 border border-dashed border-gray-200 rounded-lg opacity-60 cursor-not-allowed">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                                    <span class="text-[9px] font-bold text-gray-400">{{ strtoupper(substr($acc['role'], 0, 2)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold text-gray-400 truncate leading-tight">{{ $acc['role'] }}</p>
                                    <p class="text-[9px] text-gray-400 truncate leading-tight italic">Belum ada user</p>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="w-full py-3.5 bg-[#17823B] text-white font-bold rounded-xl shadow-[0px_6px_16px_0px_#17823B33] flex items-center justify-center gap-3 hover:bg-[#136d31] transition-colors"><iconify-icon icon="lucide:log-in" width="18"></iconify-icon><span>Masuk Sekarang</span></button>
                    <div class="pt-6 border-t border-[#DCE0E5] text-center">
                        <p class="text-[#53616E] text-xs mb-4">Mengalami kendala saat login?</p>
                        <button type="button" class="w-full py-2.5 border border-[#17823B]/20 text-[#17823B] font-medium text-sm rounded-xl flex items-center justify-center gap-3 hover:bg-[#17823B]/5 transition-colors"><iconify-icon icon="lucide:phone-call" width="14"></iconify-icon><span>Hubungi Admin HR</span></button>
                    </div>
                </form>
            </div>
            @endauth
        </div>
    </div>
</section>

{{-- Features & Announcements --}}
<main class="max-w-[1440px] mx-auto px-4 lg:px-20 py-16 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 space-y-16">
        <section>
            <div class="section-indicator mb-8"><h2 class="text-2xl font-bold text-[#16181D]" style="font-family:'Inter',sans-serif;">Fitur Utama Operasional</h2></div>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach([['lucide:users','Manajemen Data Pegawai','Pengelolaan profil lengkap, riwayat pendidikan, kepangkatan, dan sertifikasi pendidik secara digital.'],['lucide:calendar','Jadwal & Distribusi','Sistem otomatisasi pembagian jam mengajar dan pemantauan beban kerja guru secara real-time.'],['lucide:clipboard-check','Rekap Kehadiran','Laporan presensi harian, keterlambatan, dan jam kerja efektif dengan sinkronisasi mesin absen.'],['lucide:file-text','Pengelolaan Izin & Cuti','Alur pengajuan izin sakit, cuti tahunan, dan keperluan dinas luar dengan persetujuan berjenjang.']] as $c)
                <div class="p-6 bg-white rounded-xl card-shadow border border-transparent hover:border-[#1AB366]/20 transition-all card-hover-effect">
                    <div class="w-12 h-12 bg-[#1AB366]/10 rounded-xl flex items-center justify-center mb-6"><iconify-icon icon="{{ $c[0] }}" class="text-[#1AB366]" width="24"></iconify-icon></div>
                    <h3 class="text-lg font-bold text-[#16181D] mb-3" style="font-family:'Inter',sans-serif;">{{ $c[1] }}</h3>
                    <p class="text-[#343842] text-sm leading-relaxed">{{ $c[2] }}</p>
                </div>
                @endforeach
            </div>
        </section>
        <section>
            <div class="flex items-center justify-between mb-8">
                <div class="section-indicator"><h2 class="text-2xl font-bold text-[#16181D]" style="font-family:'Inter',sans-serif;">Pengumuman Terbaru</h2></div>
            </div>
            @auth
            <div class="bg-white rounded-xl border border-[#E0E2E6] divide-y divide-[#E0E2E6]">
                @php $announcements = \App\Models\Announcement::where('is_published',true)->orderBy('published_at','desc')->take(4)->get(); @endphp
                @forelse($announcements as $ann)
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 bg-[#f3f4f6] text-[#1F2228] text-[10px] font-bold rounded-full">{{ ucfirst($ann->category) }}</span>
                        <div class="flex items-center gap-1.5 text-[#343842] text-xs"><iconify-icon icon="lucide:clock" width="12"></iconify-icon><span>{{ $ann->published_at?->diffForHumans() ?? '-' }}</span></div>
                    </div>
                    <h4 class="text-sm font-semibold text-[#16181D]">{{ $ann->title }}</h4>
                </div>
                @empty
                <div class="p-12 text-center text-gray-400 text-sm">Belum ada pengumuman.</div>
                @endforelse
            </div>
            @else
            <div class="relative bg-white rounded-xl border border-[#E0E2E6] overflow-hidden min-h-[320px]">
                <div class="p-8 space-y-6 blur-[6px] opacity-40 select-none">
                    <div class="border-b border-[#E0E2E6] pb-4"><div class="flex items-center gap-4 mb-2"><span class="px-3 py-0.5 bg-[#f3f4f6] rounded-full text-[10px] font-bold">Akademik</span><span class="text-xs text-[#343842]">2 jam yang lalu</span></div><p class="font-semibold text-sm">Penyusunan RPP Semester Genap</p></div>
                    <div class="border-b border-[#E0E2E6] pb-4"><div class="flex items-center gap-4 mb-2"><span class="px-3 py-0.5 bg-[#f3f4f6] rounded-full text-[10px] font-bold">SDM</span><span class="text-xs text-[#343842]">Kemarin, 14:20</span></div><p class="font-semibold text-sm">Update Kebijakan Tunjangan Kinerja</p></div>
                    <div><div class="flex items-center gap-4 mb-2"><span class="px-3 py-0.5 bg-[#f3f4f6] rounded-full text-[10px] font-bold">Event</span><span class="text-xs text-[#343842]">12 Des 2023</span></div><p class="font-semibold text-sm">Rapat Koordinasi Milad Yayasan ke-25</p></div>
                </div>
                <div class="absolute inset-0 flex flex-col items-center justify-center bg-white/40 backdrop-blur-[4px] p-8 text-center">
                    <div class="w-14 h-14 bg-[#E2E8F0] rounded-full flex items-center justify-center mb-4"><iconify-icon icon="lucide:lock" class="text-[#475569]" width="28"></iconify-icon></div>
                    <h4 class="text-lg font-bold text-[#1E293B] mb-2">Akses Terbatas</h4>
                    <p class="text-[#64748B] text-sm max-w-md">Pengumuman internal hanya dapat diakses oleh pegawai yang sudah terverifikasi. Silakan login.</p>
                </div>
            </div>
            @endauth
        </section>
    </div>
    <aside class="lg:col-span-4 space-y-8">
        <section class="bg-white rounded-xl card-shadow p-6">
            <div class="flex items-center gap-3 mb-6"><iconify-icon icon="lucide:zap" class="text-[#1AB366]" width="20"></iconify-icon><h3 class="text-lg font-bold text-[#16181D]">Aksi Cepat</h3></div>
            <div class="space-y-3">
                @foreach([['lucide:file-text','Ajukan Cuti / Izin'],['lucide:calendar','Lihat Jadwal Saya'],['lucide:clipboard-check','Rekap Kehadiran'],['lucide:users','Kontak HR']] as $a)
                <a href="#" class="w-full flex items-center justify-between p-3.5 border border-[#E0E2E6] rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-3"><iconify-icon icon="{{ $a[0] }}" class="text-[#16181D]" width="16"></iconify-icon><span class="text-sm font-medium text-[#16181D]">{{ $a[1] }}</span></div>
                    <iconify-icon icon="lucide:chevron-right" class="text-[#16181D]/50" width="16"></iconify-icon>
                </a>
                @endforeach
            </div>
        </section>
        <section class="bg-[#F2FDF7] rounded-xl card-shadow p-6" x-data="{ faq1:false, faq2:false }">
            <div class="flex items-center gap-3 mb-6"><iconify-icon icon="lucide:circle-help" class="text-[#0A4326]" width="20"></iconify-icon><h3 class="text-lg font-bold text-[#0A4326]">Bagian Bantuan</h3></div>
            <div class="space-y-4 mb-6">
                <div class="border-b border-[#1AB366]/20 pb-4"><button @click="faq1=!faq1" class="w-full flex items-center justify-between text-left mb-2"><span class="text-sm font-semibold text-[#0A4326]">Bagaimana cara reset password?</span><iconify-icon icon="lucide:chevron-down" class="text-[#0A4326] transition-transform" :class="faq1&&'rotate-180'" width="16"></iconify-icon></button><p x-show="faq1" x-collapse class="text-xs text-[#0A4326]/80 leading-relaxed">Hubungi admin IT atau gunakan fitur 'Lupa Password' di halaman login.</p></div>
                <div class="border-b border-[#1AB366]/20 pb-4"><button @click="faq2=!faq2" class="w-full flex items-center justify-between text-left"><span class="text-sm font-semibold text-[#0A4326]">Kapan batas pengajuan cuti?</span><iconify-icon icon="lucide:chevron-down" class="text-[#0A4326] transition-transform" :class="faq2&&'rotate-180'" width="16"></iconify-icon></button><p x-show="faq2" x-collapse class="text-xs text-[#0A4326]/80 leading-relaxed mt-2">Minimal 3 hari kerja sebelum tanggal pelaksanaan.</p></div>
            </div>
            <button class="w-full py-3 bg-[#1AB366] text-white rounded-lg font-bold text-sm flex items-center justify-center gap-2 hover:bg-[#13864D] transition-colors"><iconify-icon icon="lucide:phone-call" width="16"></iconify-icon>Hubungi Tim HR</button>
        </section>
    </aside>
</main>

{{-- Footer --}}
<footer class="bg-white border-t border-[#E0E2E6] pt-16 pb-8">
    <div class="max-w-[1440px] mx-auto px-4 lg:px-20">
        <div class="grid md:grid-cols-2 lg:grid-cols-12 gap-12 mb-16">
            <div class="lg:col-span-4 space-y-6">
                <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#18A576] rounded-full flex items-center justify-center"><iconify-icon icon="lucide:leaf" class="text-white" width="20"></iconify-icon></div><span class="text-[#18A576] font-bold text-xl">Nurul Iman SiSDM</span></div>
                <p class="text-[#343842] text-sm leading-relaxed max-w-xs">Membangun generasi berilmu dan beradab melalui tata kelola institusi yang modern dan transparan.</p>
            </div>
            <div class="lg:col-span-2 space-y-6"><h4 class="text-[#1AB366] text-sm font-bold tracking-[1.4px] uppercase">Navigasi</h4><ul class="space-y-3 text-[#343842] text-sm"><li>Beranda Portal</li><li>Struktur Organisasi</li><li>Kalender Akademik</li></ul></div>
            <div class="lg:col-span-2 space-y-6"><h4 class="text-[#1AB366] text-sm font-bold tracking-[1.4px] uppercase">Dukungan</h4><ul class="space-y-3 text-[#343842] text-sm"><li>Pusat Bantuan IT</li><li>Panduan Pengguna</li><li>Kebijakan Privasi</li></ul></div>
            <div class="lg:col-span-4 space-y-6"><h4 class="text-[#1AB366] text-sm font-bold tracking-[1.4px] uppercase">Hubungi Kami</h4><ul class="space-y-3 text-[#343842] text-sm"><li>Email: it-support@nuruliman.edu</li><li>Telp: (021) 1234-5678</li><li>Internal Ext: 102 (HR)</li></ul></div>
        </div>
        <div class="pt-8 border-t border-[#E0E2E6]"><p class="text-[#343842] text-xs font-medium">&copy; {{ date('Y') }} PPTQ Nurul Iman. Seluruh hak cipta dilindungi.</p></div>
    </div>
</footer>
@endsection

@if(app()->environment('local', 'development'))
@push('scripts')
<script>
function devFill(login, password) {
    const loginInput    = document.querySelector('input[name="login"]');
    const passwordInput = document.querySelector('input[name="password"]');
    if (loginInput)    { loginInput.value    = login;    loginInput.dispatchEvent(new Event('input')); }
    if (passwordInput) { passwordInput.value = password; passwordInput.dispatchEvent(new Event('input')); }
    // brief flash to confirm fill
    [loginInput, passwordInput].forEach(el => {
        if (!el) return;
        el.style.transition = 'background 0.3s';
        el.style.background = '#F0FDF4';
        setTimeout(() => { el.style.background = ''; }, 600);
    });
}
</script>
@endpush
@endif
