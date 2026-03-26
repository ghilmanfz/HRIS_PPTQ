@extends('layouts.admin')
@section('title', 'Data Pegawai - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-[#55616D]">
        <a href="{{ route('dashboard') }}" class="hover:text-[#14B866]">Dashboard</a>
        <iconify-icon icon="lucide:chevron-right" width="14"></iconify-icon>
        <span class="text-[#151A1E] font-medium">Data Pegawai</span>
    </nav>

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Manajemen Pegawai</h1>
        <p class="text-[#55616D] text-sm mt-1">Kelola data seluruh ustadz, ustadzah, dan staf kependidikan.</p>
    </div>

    {{-- Filters & Actions --}}
    <div class="bg-white rounded-2xl p-4 soft-shadow flex flex-col md:flex-row items-start md:items-center gap-4">
        <div class="relative flex-1 max-w-sm">
            <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#55616D]" width="16"></iconify-icon>
            <input type="text" placeholder="Cari nama, NIK, email..." class="w-full pl-9 pr-4 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866]">
        </div>
        <div class="flex items-center gap-2 flex-1">
            <button class="flex items-center gap-2 px-4 py-2.5 border border-[#DCE0E5] rounded-xl text-sm font-medium text-[#55616D] hover:bg-[#F3F5F6] transition-colors"><iconify-icon icon="lucide:filter" width="15"></iconify-icon>Filter</button>
            <div class="inline-flex p-1 bg-[#F3F5F6] rounded-xl gap-1">
                @foreach(['Semua','Ustadz','Ustadzah','Staf'] as $tab)
                <button class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $loop->first ? 'bg-white shadow text-[#151A1E]' : 'text-[#55616D] hover:bg-white/50' }} transition-all">{{ $tab }}</button>
                @endforeach
            </div>
        </div>
        <a href="{{ route('employees.create') }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold shadow-[0px_4px_12px_0px_#14B86633] hover:bg-[#13a85b] transition-colors ml-auto">
            <iconify-icon icon="lucide:user-plus" width="16"></iconify-icon>Tambah Pegawai
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl table-container-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Nama & Jabatan</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">NIK</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Peran</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6]">
                    @forelse($employees as $emp)
                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-10 h-10 rounded-full bg-[#E8F5ED] flex items-center justify-center font-bold text-[#17823B] text-sm">{{ strtoupper(substr($emp->full_name,0,2)) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-[#151A1E]">{{ $emp->full_name }}</p>
                            <p class="text-xs text-[#55616D] mt-0.5">{{ $emp->position ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4"><span class="text-sm text-[#55616D] font-mono">{{ $emp->nik }}</span></td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 bg-[#EEF2FF] text-[#4F46E5] text-xs font-semibold rounded-full">{{ $emp->user?->roles->first()?->name ?? '-' }}</span></td>
                        <td class="px-6 py-4">
                            @if($emp->status === 'aktif')
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-[#14B866]"><div class="w-1.5 h-1.5 bg-[#14B866] rounded-full"></div>Aktif</span>
                            @else
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-[#DD3C3C]"><div class="w-1.5 h-1.5 bg-[#DD3C3C] rounded-full"></div>Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4"><p class="text-sm text-[#55616D]">{{ $emp->user?->phone ?? $emp->user?->email ?? '-' }}</p></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('employees.show', $emp) }}" class="p-1.5 rounded-lg text-[#55616D] hover:bg-[#F3F5F6] hover:text-[#14B866] transition-colors" title="Lihat"><iconify-icon icon="lucide:eye" width="16"></iconify-icon></a>
                                <a href="{{ route('employees.edit', $emp) }}" class="p-1.5 rounded-lg text-[#55616D] hover:bg-[#F3F5F6] hover:text-blue-600 transition-colors" title="Edit"><iconify-icon icon="lucide:pencil" width="16"></iconify-icon></a>
                                <form method="POST" action="{{ route('employees.destroy', $emp) }}" onsubmit="return confirm('Hapus pegawai ini?')">@csrf @method('DELETE')<button type="submit" class="p-1.5 rounded-lg text-[#55616D] hover:bg-red-50 hover:text-[#DD3C3C] transition-colors" title="Hapus"><iconify-icon icon="lucide:trash-2" width="16"></iconify-icon></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-[#55616D]">Belum ada data pegawai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-[#DCE0E5] flex items-center justify-between">
            <p class="text-sm text-[#55616D]">Menampilkan {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }} pegawai</p>
            <div class="flex items-center gap-1">
                @if($employees->onFirstPage())<button class="px-3 py-1.5 rounded-lg text-xs text-[#55616D] opacity-50 cursor-not-allowed border border-[#DCE0E5]">Sebelumnya</button>@else<a href="{{ $employees->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[#DCE0E5] hover:bg-[#F3F5F6]">Sebelumnya</a>@endif
                @foreach($employees->getUrlRange(1,$employees->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $page === $employees->currentPage() ? 'bg-[#14B866] text-white shadow' : 'border border-[#DCE0E5] text-[#55616D] hover:bg-[#F3F5F6]' }}">{{ $page }}</a>
                @endforeach
                @if($employees->hasMorePages())<a href="{{ $employees->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[#DCE0E5] hover:bg-[#F3F5F6]">Berikutnya</a>@else<button class="px-3 py-1.5 rounded-lg text-xs text-[#55616D] opacity-50 cursor-not-allowed border border-[#DCE0E5]">Berikutnya</button>@endif
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([['Total Pegawai',$totalStats['total'] ?? $employees->total(),'lucide:users','blue'],['Aktif Mengajar',$totalStats['aktif'] ?? 0,'lucide:user-check','green'],['Cuti',$totalStats['cuti'] ?? 0,'lucide:calendar-off','yellow'],['Non-Aktif',$totalStats['nonaktif'] ?? 0,'lucide:user-x','red']] as $s)
        <div class="bg-white rounded-xl p-5 soft-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-{{ $s[3] }}-50 rounded-xl flex items-center justify-center"><iconify-icon icon="{{ $s[2] }}" class="text-{{ $s[3] }}-500" width="20"></iconify-icon></div>
                <div><p class="text-xl font-extrabold text-[#151A1E]">{{ $s[1] }}</p><p class="text-xs text-[#55616D]">{{ $s[0] }}</p></div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
