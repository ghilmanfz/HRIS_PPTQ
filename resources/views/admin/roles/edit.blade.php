@extends('layouts.admin')
@section('title', 'Edit Role - HRIS PPTQ Nurul Iman')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1600px] mx-auto">
    <nav class="flex items-center gap-2 text-sm text-[#55616D]">
        <a href="{{ route('roles.index') }}" class="hover:text-[#1FAD66]">Manajemen Roles</a>
        <iconify-icon icon="lucide:chevron-right" width="14"></iconify-icon>
        <span class="text-[#151A1E] font-medium">Edit: {{ $role->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-12 gap-6">
        {{-- Left: Role List --}}
        <div class="lg:col-span-4 space-y-3">
            <h3 class="text-sm font-bold text-[#151A1E]">Daftar Peran</h3>
            @foreach($roles as $r)
            <a href="{{ route('roles.edit', $r) }}" class="block p-4 bg-white rounded-xl soft-shadow border-l-4 {{ $r->id === $role->id ? 'border-[#1FAD66] bg-[#F2FDF6]' : 'border-transparent hover:border-[#DCE0E5]' }} transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center"><iconify-icon icon="lucide:shield" class="text-[#1FAD66]" width="18"></iconify-icon></div>
                        <div><p class="text-sm font-bold text-[#151A1E]">{{ $r->name }}</p><p class="text-xs text-[#55616D]">{{ $r->users->count() }} pengguna</p></div>
                    </div>
                    @if($r->id === $role->id)<div class="w-2 h-2 bg-[#1FAD66] rounded-full"></div>@endif
                </div>
            </a>
            @endforeach
        </div>

        {{-- Right: Edit Form --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl soft-shadow overflow-hidden">
                <div class="p-6 border-b border-[#DCE0E5] flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center"><iconify-icon icon="lucide:shield-check" class="text-[#1FAD66]" width="24"></iconify-icon></div>
                        <div>
                            <h2 class="text-lg font-bold text-[#151A1E]">{{ $role->name }}</h2>
                            <p class="text-sm text-[#55616D]">{{ $role->permissions->count() }} izin aktif • Ubah hak akses peran ini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('roles.index') }}" class="px-4 py-2 border border-[#DCE0E5] rounded-xl text-sm font-medium text-[#55616D] hover:bg-[#F3F5F6] transition-colors">Batal</a>
                        <button form="editRoleForm" type="submit" class="px-4 py-2 bg-[#1FAD66] text-white rounded-xl text-sm font-bold hover:bg-[#198a52] transition-colors">Simpan</button>
                    </div>
                </div>
                <form method="POST" action="{{ route('roles.update', $role) }}" id="editRoleForm">
                    @csrf @method('PUT')
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead><tr class="bg-[#F3F5F6]/30 border-b border-[#DCE0E5]">
                                <th class="px-6 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider">Modul</th>
                                @foreach(['Lihat (Read)','Buat (Create)','Edit (Update)','Hapus (Delete)'] as $act)<th class="px-4 py-4 text-xs font-bold text-[#55616D] uppercase tracking-wider text-center">{{ $act }}</th>@endforeach
                            </tr></thead>
                            <tbody class="divide-y divide-[#F3F5F6]">
                                @foreach($permissions as $module => $modulePerms)
                                <tr class="hover:bg-[#F9FAFB] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-[#1FAD66]/10 rounded-lg flex items-center justify-center"><iconify-icon icon="lucide:layers" class="text-[#1FAD66]" width="14"></iconify-icon></div>
                                            @php
                                                $modLabels = [
                                                    'dashboard'          => 'Dashboard',
                                                    'dashboard_admin'    => 'Dashboard Admin',
                                                    'manajemen_pegawai'  => 'Manajemen Pegawai',
                                                    'jadwal_tugas'       => 'Jadwal & Tugas',
                                                    'presensi_kehadiran' => 'Presensi & Kehadiran',
                                                    'izin_cuti'          => 'Izin & Cuti',
                                                    'laporan_strategis'  => 'Laporan Strategis',
                                                    'pengumuman'         => 'Atur Pengumuman',
                                                    'manajemen_user'     => 'Manajemen User',
                                                    'manajemen_role'     => 'Manajemen Roles',
                                                ];
                                            @endphp
                                            <span class="text-sm font-semibold text-[#151A1E]">{{ $modLabels[$module] ?? ucwords(str_replace('_',' ',$module)) }}</span>
                                        </div>
                                    </td>
                                    @foreach(['read','create','update','delete'] as $action)
                                    @php $perm = $modulePerms->firstWhere('action', $action); @endphp
                                    <td class="px-4 py-4 text-center">
                                        @if($perm)
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#1FAD66]">
                                        @else
                                        <span class="text-[#DCE0E5]">—</span>
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 border-t border-[#DCE0E5]">
                        <h4 class="text-sm font-bold text-[#151A1E] mb-4">Pengaturan Tambahan</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 border border-[#DCE0E5] rounded-xl">
                                <div><p class="text-sm font-semibold text-[#151A1E]">Bypass Persetujuan Izin</p><p class="text-xs text-[#55616D]">Role ini dapat menyetujui izin tanpa validasi bertingkat</p></div>
                                <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" name="bypass_approval" class="sr-only peer" {{ $role->bypass_approval ? 'checked' : '' }}><div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-[#1FAD66] peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div></label>
                            </div>
                            <div class="flex items-center justify-between p-4 border border-[#DCE0E5] rounded-xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <iconify-icon icon="lucide:graduation-cap" class="text-blue-500" width="16"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#151A1E]">Pegawai Pengajar</p>
                                        <p class="text-xs text-[#55616D]">Role ini diidentifikasi sebagai pengajar — dapat menjadi pengganti di Tukar Jam</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" name="is_teacher" class="sr-only peer" {{ $role->is_teacher ? 'checked' : '' }}><div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-blue-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div></label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
