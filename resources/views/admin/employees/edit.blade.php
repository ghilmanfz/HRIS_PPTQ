@extends('layouts.admin')
@section('title', 'Edit Pegawai - HRIS PPTQ Nurul Iman')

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
                <span class="text-[#151A1E] font-medium">Edit</span>
            </nav>
            <h1 class="text-xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Edit Data Pegawai</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-6">
        @csrf @method('PUT')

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
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Username</label>
                    <input type="text" name="username" value="{{ old('username', $employee->user->username) }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 @error('username') border-red-400 @enderror">
                    @error('username')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $employee->user->email) }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20 @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Password Baru <span class="text-[#55616D] text-xs font-normal">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->user->phone) }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Peran Sistem</label>
                    <select name="role_id" class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="">-- Pilih Peran --</option>
                        @foreach($roles as $role)<option value="{{ $role->id }}" {{ $employee->user->roles->contains($role->id) ? 'selected' : '' }}>{{ $role->name }}</option>@endforeach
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
                    <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name) }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $employee->nik) }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Jenis Kelamin</label>
                    <select name="gender" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="L" {{ old('gender', $employee->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $employee->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Peran / Tipe</label>
                    <select name="role_type" required class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="ustadz" {{ old('role_type', $employee->role_type) === 'ustadz' ? 'selected' : '' }}>Ustadz</option>
                        <option value="ustadzah" {{ old('role_type', $employee->role_type) === 'ustadzah' ? 'selected' : '' }}>Ustadzah</option>
                        <option value="staf" {{ old('role_type', $employee->role_type) === 'staf' ? 'selected' : '' }}>Staf Administrasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Jabatan</label>
                    <input type="text" name="position" value="{{ old('position', $employee->position) }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Unit Kerja</label>
                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $employee->unit_kerja) }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                        <option value="aktif" {{ old('status', $employee->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="cuti" {{ old('status', $employee->status) === 'cuti' ? 'selected' : '' }}>Cuti</option>
                        <option value="nonaktif" {{ old('status', $employee->status) === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Tanggal Bergabung</label>
                    <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Saldo Cuti (hari)</label>
                    <input type="number" name="leave_balance" value="{{ old('leave_balance', $employee->leave_balance) }}" min="0" max="30"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Alamat</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#14B866]/20">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-3">
            <a href="{{ route('employees.index') }}" class="flex-1 py-3 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold text-center hover:bg-[#F3F5F6] transition-colors">Batal</a>
            <button type="submit" class="flex-1 py-3 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#13a85b] transition-colors shadow-[0px_4px_12px_0px_#14B86633]">
                <iconify-icon icon="lucide:save" width="16" class="inline mr-1"></iconify-icon>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                        <option value="aktif" {{ old('status', $employee->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="cuti" {{ old('status', $employee->status) === 'cuti' ? 'selected' : '' }}>Cuti</option>
                        <option value="nonaktif" {{ old('status', $employee->status) === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bergabung</label>
                    <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Saldo Cuti (hari)</label>
                    <input type="number" name="leave_balance" value="{{ old('leave_balance', $employee->leave_balance) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Role --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Hak Akses Sistem</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($roles as $role)
                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-primary-400 cursor-pointer">
                    <input type="radio" name="role_id" value="{{ $role->id }}"
                           {{ $employee->user->roles->contains($role->id) ? 'checked' : '' }}
                           class="mr-3 text-primary-600 focus:ring-primary-500">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $role->name }}</p>
                        <p class="text-xs text-gray-500">{{ $role->description }}</p>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('employees.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
