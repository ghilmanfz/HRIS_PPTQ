@extends('layouts.admin')
@section('title', 'Tambah Pegawai Baru - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('employees.index') }}" class="p-2 rounded-xl border border-[#DCE0E5] text-[#55616D] hover:bg-[#F3F5F6] transition-colors">
            <iconify-icon icon="lucide:arrow-left" width="18"></iconify-icon>
        </a>
        <div>
            <nav class="flex items-center gap-2 text-xs text-[#55616D] mb-0.5">
                <a href="{{ route('employees.index') }}" class="hover:text-[#14B866]">Data Pegawai</a>
                <iconify-icon icon="lucide:chevron-right" width="12"></iconify-icon>
                <span class="text-[#151A1E] font-medium">Tambah Pegawai</span>
            </nav>
            <h1 class="text-xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tambah Pegawai Baru</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('employees.store') }}" class="space-y-6">
        @csrf

        @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        {{-- Akun Login --}}
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#EEF2FF] flex items-center justify-center"><iconify-icon icon="lucide:key-round" class="text-[#4F46E5]" width="16"></iconify-icon></div>
                <h3 class="text-sm font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Akun Login</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Username <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="contoh: ahmad.fauzi"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('username') border-red-400 @enderror">
                    @error('username')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Email <span class="text-[#DD3C3C]">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@nuruliman.id"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Password <span class="text-[#DD3C3C]">*</span></label>
                    <input type="password" name="password" required placeholder="Min. 6 karakter"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('password') border-red-400 @enderror">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Peran Sistem</label>
                    <select name="role_id" class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="">-- Pilih Peran --</option>
                        @foreach($roles as $role)<option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Data Pegawai --}}
        <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#E8F5ED] flex items-center justify-center"><iconify-icon icon="lucide:user" class="text-[#14B866]" width="16"></iconify-icon></div>
                <h3 class="text-sm font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Data Pribadi Pegawai</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Nama Lengkap <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Nama lengkap dengan gelar"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 focus:border-[#14B866] @error('full_name') border-red-400 @enderror">
                    @error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">NIK <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required placeholder="Nomor Induk Karyawan"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 @error('nik') border-red-400 @enderror">
                    @error('nik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Jenis Kelamin <span class="text-[#DD3C3C]">*</span></label>
                    <select name="gender" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 @error('gender') border-red-400 @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Peran / Tipe <span class="text-[#DD3C3C]">*</span></label>
                    <select name="role_type" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 @error('role_type') border-red-400 @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="ustadz" {{ old('role_type') === 'ustadz' ? 'selected' : '' }}>Ustadz</option>
                        <option value="ustadzah" {{ old('role_type') === 'ustadzah' ? 'selected' : '' }}>Ustadzah</option>
                        <option value="staf" {{ old('role_type') === 'staf' ? 'selected' : '' }}>Staf Administrasi</option>
                    </select>
                    @error('role_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Jabatan / Posisi</label>
                    <input type="text" name="position" value="{{ old('position') }}" placeholder="Guru Tahfidz, Kepala Staf, dll"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Unit Kerja</label>
                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja') }}" placeholder="Bidang Tahfidz, Akademik, dll"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Tanggal Bergabung</label>
                    <input type="date" name="join_date" value="{{ old('join_date') }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Saldo Cuti (hari)</label>
                    <input type="number" name="leave_balance" value="{{ old('leave_balance', 12) }}" min="0" max="30"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Alamat</label>
                    <textarea name="address" rows="2" placeholder="Alamat lengkap pegawai"
                              class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-3">
            <a href="{{ route('employees.index') }}" class="flex-1 py-3 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold text-center hover:bg-[#F3F5F6] transition-colors">Batal</a>
            <button type="submit" class="flex-1 py-3 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors shadow-[0px_4px_12px_0px_#14B86633]">
                <iconify-icon icon="lucide:user-plus" width="16" class="inline mr-1"></iconify-icon>Tambah Pegawai
            </button>
        </div>
    </form>
</div>
@endsection