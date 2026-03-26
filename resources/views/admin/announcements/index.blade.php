@extends('layouts.admin')
@section('title', 'Pengumuman - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto" x-data="{ showModal: false, editAnn: null }">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs text-[#55616D] mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-[#14B866]">Dashboard</a>
                <iconify-icon icon="lucide:chevron-right" width="12"></iconify-icon>
                <span class="text-[#151A1E] font-medium">Pengumuman</span>
            </nav>
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Manajemen Pengumuman</h1>
            <p class="text-[#55616D] text-sm mt-1">Kelola informasi dan pengumuman untuk seluruh pegawai.</p>
        </div>
        <button @click="showModal = true; editAnn = null"
            class="flex items-center gap-2 px-5 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold shadow-[0px_4px_12px_0px_#14B86633] hover:bg-[#13a85b] transition-colors">
            <iconify-icon icon="lucide:plus" width="16"></iconify-icon>Buat Pengumuman
        </button>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
        <iconify-icon icon="lucide:check-circle" class="text-green-500" width="16"></iconify-icon>{{ session('success') }}
    </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl p-4 soft-shadow flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[200px]">
            <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#55616D]" width="15"></iconify-icon>
            <input type="text" placeholder="Cari pengumuman..." class="w-full pl-9 pr-4 py-2.5 border border-[#DCE0E5] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
        </div>
        <select class="border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none">
            <option>Semua Kategori</option>
            <option>akademik</option>
            <option>sdm</option>
            <option>umum</option>
            <option>pelatihan</option>
            <option>event</option>
            <option>sistem</option>
        </select>
        <select class="border border-[#DCE0E5] rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none">
            <option>Semua Prioritas</option>
            <option>penting</option>
            <option>info</option>
        </select>
    </div>

    {{-- Announcements Grid --}}
    <div class="grid gap-4">
        @forelse($announcements as $ann)
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    {{-- Left --}}
                    <div class="flex gap-4 flex-1 min-w-0">
                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-xl shrink-0 flex items-center justify-center
                            {{ $ann->priority === 'penting' ? 'bg-red-50' : 'bg-[#E8F5ED]' }}">
                            <iconify-icon
                                icon="{{ $ann->priority === 'penting' ? 'lucide:alert-triangle' : 'lucide:megaphone' }}"
                                class="{{ $ann->priority === 'penting' ? 'text-[#DD3C3C]' : 'text-[#14B866]' }}"
                                width="20"></iconify-icon>
                        </div>
                        {{-- Content --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide
                                    {{ $ann->priority === 'penting' ? 'bg-red-100 text-[#DD3C3C]' : 'bg-[#E8F5ED] text-[#14B866]' }}">
                                    {{ $ann->priority === 'penting' ? 'Penting' : 'Info' }}
                                </span>
                                @if($ann->category)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#F3F5F6] text-[#55616D] capitalize">{{ $ann->category }}</span>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-[#151A1E] truncate" style="font-family:'Outfit',sans-serif;">{{ $ann->title }}</h3>
                            <p class="text-sm text-[#55616D] mt-1 line-clamp-2">{{ Str::limit($ann->content, 180) }}</p>
                            <div class="flex flex-wrap items-center gap-4 mt-3 text-xs text-[#55616D]">
                                <span class="flex items-center gap-1.5"><iconify-icon icon="lucide:user" width="12"></iconify-icon>{{ $ann->author->name ?? 'Sistem' }}</span>
                                <span class="flex items-center gap-1.5"><iconify-icon icon="lucide:calendar" width="12"></iconify-icon>{{ $ann->published_at?->translatedFormat('d M Y') ?? $ann->created_at->translatedFormat('d M Y') }}</span>
                                <span class="flex items-center gap-1.5"><iconify-icon icon="lucide:clock" width="12"></iconify-icon>{{ $ann->published_at?->diffForHumans() ?? $ann->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    {{-- Actions --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('announcements.edit', $ann) }}"
                           class="p-2 rounded-xl border border-[#DCE0E5] text-[#55616D] hover:border-[#14B866] hover:text-[#14B866] transition-colors" title="Edit">
                            <iconify-icon icon="lucide:pencil" width="16"></iconify-icon>
                        </a>
                        <form method="POST" action="{{ route('announcements.destroy', $ann) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl border border-[#DCE0E5] text-[#55616D] hover:border-red-300 hover:text-[#DD3C3C] transition-colors" title="Hapus">
                                <iconify-icon icon="lucide:trash-2" width="16"></iconify-icon>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl soft-shadow p-16 text-center">
            <div class="w-16 h-16 bg-[#F3F5F6] rounded-2xl flex items-center justify-center mx-auto mb-4">
                <iconify-icon icon="lucide:megaphone" class="text-[#55616D]" width="28"></iconify-icon>
            </div>
            <h3 class="text-base font-semibold text-[#151A1E] mb-1">Belum Ada Pengumuman</h3>
            <p class="text-sm text-[#55616D]">Buat pengumuman baru untuk seluruh pegawai.</p>
            <button @click="showModal = true" class="mt-4 px-5 py-2.5 bg-[#14B866] text-white text-sm font-bold rounded-xl hover:bg-[#13a85b] transition-colors">
                Buat Pengumuman
            </button>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($announcements->hasPages())
    <div class="flex items-center justify-between">
        <p class="text-sm text-[#55616D]">{{ $announcements->firstItem() }}-{{ $announcements->lastItem() }} dari {{ $announcements->total() }} pengumuman</p>
        <div class="flex items-center gap-1">
            @if($announcements->onFirstPage())<button class="px-3 py-1.5 rounded-lg text-xs text-[#55616D] opacity-50 cursor-not-allowed border border-[#DCE0E5]">Sebelumnya</button>@else<a href="{{ $announcements->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[#DCE0E5] hover:bg-[#F3F5F6]">Sebelumnya</a>@endif
            @if($announcements->hasMorePages())<a href="{{ $announcements->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[#DCE0E5] hover:bg-[#F3F5F6]">Berikutnya</a>@else<button class="px-3 py-1.5 rounded-lg text-xs text-[#55616D] opacity-50 cursor-not-allowed border border-[#DCE0E5]">Berikutnya</button>@endif
        </div>
    </div>
    @endif

    {{-- Modal Buat Pengumuman --}}
    <div x-show="showModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-6 border-b border-[#DCE0E5]">
                <h2 class="text-lg font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Buat Pengumuman Baru</h2>
                <button @click="showModal = false" class="p-2 rounded-xl text-[#55616D] hover:bg-[#F3F5F6]">
                    <iconify-icon icon="lucide:x" width="18"></iconify-icon>
                </button>
            </div>
            <form method="POST" action="{{ route('announcements.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Judul Pengumuman <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Masukkan judul pengumuman..."
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866]">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Isi Pengumuman <span class="text-[#DD3C3C]">*</span></label>
                    <textarea name="content" rows="5" required placeholder="Tulis isi pengumuman di sini..."
                              class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866]">{{ old('content') }}</textarea>
                    @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Kategori <span class="text-[#DD3C3C]">*</span></label>
                        <select name="category" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                            <option value="">-- Pilih --</option>
                            <option value="akademik" {{ old('category') === 'akademik' ? 'selected' : '' }}>Akademik</option>
                            <option value="sdm" {{ old('category') === 'sdm' ? 'selected' : '' }}>SDM</option>
                            <option value="umum" {{ old('category') === 'umum' ? 'selected' : '' }}>Umum</option>
                            <option value="pelatihan" {{ old('category') === 'pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                            <option value="event" {{ old('category') === 'event' ? 'selected' : '' }}>Event</option>
                            <option value="sistem" {{ old('category') === 'sistem' ? 'selected' : '' }}>Sistem</option>
                        </select>
                        @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Prioritas <span class="text-[#DD3C3C]">*</span></label>
                        <select name="priority" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                            <option value="info" {{ old('priority', 'info') === 'info' ? 'selected' : '' }}>Info</option>
                            <option value="penting" {{ old('priority') === 'penting' ? 'selected' : '' }}>Penting</option>
                        </select>
                        @error('priority')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showModal = false" class="flex-1 py-2.5 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold hover:bg-[#F3F5F6] transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors">Publikasikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
