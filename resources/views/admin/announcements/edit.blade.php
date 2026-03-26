@extends('layouts.admin')
@section('title', 'Edit Pengumuman - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 max-w-2xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('announcements.index') }}" class="p-2 rounded-xl border border-[#DCE0E5] text-[#55616D] hover:bg-[#F3F5F6] transition-colors">
            <iconify-icon icon="lucide:arrow-left" width="18"></iconify-icon>
        </a>
        <div>
            <nav class="flex items-center gap-2 text-xs text-[#55616D] mb-0.5">
                <a href="{{ route('announcements.index') }}" class="hover:text-[#14B866]">Pengumuman</a>
                <iconify-icon icon="lucide:chevron-right" width="12"></iconify-icon>
                <span class="text-[#151A1E] font-medium">Edit</span>
            </nav>
            <h1 class="text-xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Edit Pengumuman</h1>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
        <div class="px-6 py-5 border-b border-[#DCE0E5] flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center">
                <iconify-icon icon="lucide:megaphone" class="text-[#14B866]" width="16"></iconify-icon>
            </div>
            <h2 class="text-sm font-bold text-[#151A1E]">Detail Pengumuman</h2>
        </div>

        <form method="POST" action="{{ route('announcements.update', $announcement) }}" class="p-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
            <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Judul <span class="text-[#DD3C3C]">*</span></label>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required
                       class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('title') border-red-400 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Isi Pengumuman <span class="text-[#DD3C3C]">*</span></label>
                <textarea name="content" rows="7" required
                          class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('content') border-red-400 @enderror">{{ old('content', $announcement->content) }}</textarea>
                @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Kategori <span class="text-[#DD3C3C]">*</span></label>
                    <select name="category" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        @foreach(['akademik', 'sdm', 'umum', 'pelatihan', 'event', 'sistem'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $announcement->category) === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Prioritas <span class="text-[#DD3C3C]">*</span></label>
                    <select name="priority" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="info" {{ old('priority', $announcement->priority) === 'info' ? 'selected' : '' }}>Info</option>
                        <option value="penting" {{ old('priority', $announcement->priority) === 'penting' ? 'selected' : '' }}>Penting</option>
                    </select>
                    @error('priority')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Info Riwayat Edit --}}
            <div class="pt-2 border-t border-[#F3F5F6]">
                @if($announcement->updated_at && $announcement->updated_at->ne($announcement->created_at))
                <div class="flex items-center gap-2 px-4 py-3 bg-[#FFFBEB] border border-[#FDE68A] rounded-xl">
                    <iconify-icon icon="lucide:clock" class="text-[#D4AC0D] shrink-0" width="15"></iconify-icon>
                    <p class="text-xs text-[#92400E]">
                        <span class="font-semibold">Sudah pernah diedit.</span>
                        Terakhir diperbarui
                        <span class="font-semibold">{{ $announcement->updated_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        <span class="text-[#92400E]/70">({{ $announcement->updated_at->diffForHumans() }})</span>
                    </p>
                </div>
                @else
                <div class="flex items-center gap-2 px-4 py-3 bg-[#F0FDF4] border border-[#BBF7D0] rounded-xl">
                    <iconify-icon icon="lucide:check-circle" class="text-[#14B866] shrink-0" width="15"></iconify-icon>
                    <p class="text-xs text-[#166534]">
                        Belum pernah diedit. Dibuat pada
                        <span class="font-semibold">{{ $announcement->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        <span class="text-[#166534]/70">({{ $announcement->created_at->diffForHumans() }})</span>
                    </p>
                </div>
                @endif
            </div>

            <div class="flex gap-3 pt-1">
                <a href="{{ route('announcements.index') }}" class="flex-1 py-2.5 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold text-center hover:bg-[#F3F5F6] transition-colors">Batal</a>
                <button type="submit" class="flex-1 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
