@extends('layouts.admin')
@section('title', 'Manajemen Roles - HRIS PPTQ Nurul Iman')

@section('content')
{{-- Cancel layout padding, go full-height split --}}
<div class="-m-4 lg:-m-8">
@php
    $moduleLabels = [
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
    $moduleIcons = [
        'dashboard'          => 'lucide:layout-dashboard',
        'dashboard_admin'    => 'lucide:shield-half',
        'manajemen_pegawai'  => 'lucide:users',
        'jadwal_tugas'       => 'lucide:calendar-days',
        'presensi_kehadiran' => 'lucide:clipboard-check',
        'izin_cuti'          => 'lucide:file-text',
        'laporan_strategis'  => 'lucide:chart-column',
        'pengumuman'         => 'lucide:megaphone',
        'manajemen_user'     => 'lucide:user-cog',
        'manajemen_role'     => 'lucide:shield-check',
    ];
@endphp

<div x-data="{
    mode: 'view',
    selectedRoleId: {{ $roles->first()?->id ?? 'null' }},
    selectRole(id) { this.mode = 'view'; this.selectedRoleId = id; },
    startCreate() { this.mode = 'create'; this.selectedRoleId = null; },
    cancelCreate() { this.mode = 'view'; this.selectedRoleId = {{ $roles->first()?->id ?? 'null' }}; },
    startEdit(id) { this.mode = 'edit'; this.selectedRoleId = id; },
    cancelEdit() { this.mode = 'view'; },
    checkAll(formId) {
        document.querySelectorAll('#' + formId + ' input[type=checkbox][name=\'permissions[]\']').forEach(cb => cb.checked = true);
    },
    uncheckAll(formId) {
        document.querySelectorAll('#' + formId + ' input[type=checkbox][name=\'permissions[]\']').forEach(cb => cb.checked = false);
    }
}" class="flex h-[calc(100vh-64px)]">

    {{-- ===== LEFT PANEL: Role List ===== --}}
    <div class="w-[380px] shrink-0 bg-white border-r border-[#E3E1DD] flex flex-col">

        {{-- Sub-header --}}
        <div class="bg-white border-b border-[#E3E1DD] px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#1FAD66]/10 rounded-lg flex items-center justify-center">
                    <iconify-icon icon="lucide:shield-check" class="text-[#1FAD66]" width="20"></iconify-icon>
                </div>
                <div>
                    <h1 class="text-base font-bold text-[#25221E]" style="font-family:'Poppins',sans-serif;">Manajemen Hak Akses (Roles)</h1>
                    <p class="text-[10px] font-semibold text-[#645F54] uppercase tracking-widest">Konfigurasi Peran & Perizinan Sistem</p>
                </div>
            </div>
        </div>

        {{-- Search + Add Button --}}
        <div class="px-5 py-3 border-b border-[#E3E1DD] flex items-center gap-2">
            <div class="relative flex-1">
                <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#645F54]" width="14"></iconify-icon>
                <input type="text" placeholder="Cari peran atau akses..."
                       class="w-full pl-9 pr-3 py-2 bg-[#F6F5F4]/70 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-[#1FAD66] focus:border-[#1FAD66]">
            </div>
            <button @click="startCreate()"
                    class="flex items-center gap-1.5 px-3 py-2 bg-[#1FAD66] text-white rounded-lg text-sm font-semibold hover:bg-[#17823B] transition-colors whitespace-nowrap shadow-sm">
                <iconify-icon icon="lucide:plus" width="15"></iconify-icon>
                Tambah Role Baru
            </button>
        </div>

        {{-- Role count --}}
        <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-xs font-semibold text-[#645F54] uppercase tracking-wider">Daftar Peran</span>
            <span class="text-xs font-bold text-[#1FAD66] bg-[#1FAD66]/10 px-2 py-0.5 rounded-full">Total {{ $roles->count() }} Roles</span>
        </div>

        {{-- Role cards --}}
        <div class="flex-1 overflow-y-auto px-5 pb-5 space-y-3">
            @foreach($roles as $role)
            <button type="button" @click="selectRole({{ $role->id }})"
                    :class="selectedRoleId === {{ $role->id }} && mode !== 'create'
                        ? 'border-[#1FAD66] bg-[#F2FDF6] ring-1 ring-[#1FAD66]/20'
                        : 'border-[#E3E1DD] hover:border-[#1FAD66]/40 hover:bg-[#FAFAF9]'"
                    class="w-full text-left p-4 bg-white rounded-xl border transition-all relative overflow-hidden">
                {{-- Active left bar --}}
                <div x-show="selectedRoleId === {{ $role->id }} && mode !== 'create'"
                     style="display:none"
                     class="absolute left-0 top-0 bottom-0 w-1 bg-[#1FAD66] rounded-l-xl"></div>
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                            <iconify-icon icon="lucide:shield" class="text-[#1FAD66]" width="18"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#25221E]">{{ $role->name }}</p>
                            <p class="text-xs text-[#645F54] mt-0.5 line-clamp-2">{{ $role->description ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-[#1FAD66] bg-[#1FAD66]/10 px-2 py-0.5 rounded-full whitespace-nowrap flex-shrink-0">
                        {{ $role->users_count }} User
                    </span>
                </div>
            </button>
            @endforeach
        </div>

        {{-- Note footer --}}
        <div class="px-5 py-4 border-t border-[#E3E1DD] bg-[#FFFBEB]/60">
            <div class="flex items-start gap-2">
                <iconify-icon icon="lucide:info" class="text-[#D4AC0D] flex-shrink-0 mt-0.5" width="14"></iconify-icon>
                <p class="text-xs text-[#92610A] leading-relaxed">
                    <span class="font-semibold">Catatan:</span> Perubahan hak akses akan berlaku bagi seluruh user yang terkait dengan peran tersebut setelah sesi login berikutnya.
                </p>
            </div>
        </div>
    </div>

    {{-- ===== RIGHT PANEL ===== --}}
    <div class="flex-1 bg-[#FAFAF9] overflow-y-auto">

        {{-- === VIEW MODE: Show role detail + permissions === --}}
        @foreach($roles as $role)
        <div x-show="mode === 'view' && selectedRoleId === {{ $role->id }}"
             style="{{ $loop->first ? '' : 'display:none' }}"
             class="h-full flex flex-col">

            {{-- Role header bar --}}
            <div class="bg-white border-b border-[#E3E1DD] px-6 lg:px-10 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="lucide:shield-check" class="text-[#1FAD66]" width="24"></iconify-icon>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#25221E]" style="font-family:'Poppins',sans-serif;">{{ $role->name }}</h2>
                        <div class="flex items-center gap-4 mt-0.5">
                            <span class="text-xs text-[#645F54] flex items-center gap-1">
                                <iconify-icon icon="lucide:users" width="12"></iconify-icon>
                                {{ $role->users_count }} Pengguna Terkait
                            </span>
                            <span class="text-xs text-[#645F54] flex items-center gap-1">
                                <iconify-icon icon="lucide:clock" width="12"></iconify-icon>
                                Terakhir diperbarui: {{ $role->updated_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="startEdit({{ $role->id }})"
                            class="flex items-center gap-1.5 px-4 py-2 border border-[#DCE0E5] bg-white text-[#25221E] rounded-lg text-sm font-medium hover:bg-[#F3F5F6] transition-colors">
                        <iconify-icon icon="lucide:pencil" width="14"></iconify-icon> Edit
                    </button>
                    <form method="POST" action="{{ route('roles.destroy', $role) }}"
                          onsubmit="return confirm('Hapus role {{ $role->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="flex items-center gap-1.5 px-4 py-2 border border-red-200 bg-white text-red-500 rounded-lg text-sm font-medium hover:bg-red-50 transition-colors">
                            <iconify-icon icon="lucide:trash-2" width="14"></iconify-icon> Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- Permissions table (read-only view) --}}
            <div class="flex-1 px-6 lg:px-10 py-6 space-y-6">
                @if($role->description)
                <p class="text-sm text-[#645F54] bg-white rounded-xl border border-[#E3E1DD] px-4 py-3">
                    {{ $role->description }}
                </p>
                @endif

                <div class="bg-white rounded-xl border border-[#E3E1DD] overflow-hidden shadow-sm">
                    <div class="px-6 py-4 border-b border-[#E3E1DD] flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#25221E]">Konfigurasi Hak Akses</h3>
                        <span class="text-xs text-[#645F54]">Tentukan tindakan apa saja yang diperbolehkan untuk peran ini.</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-[#F6F5F4]/50 border-b border-[#E3E1DD]">
                                    <th class="px-6 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider">Modul / Fitur</th>
                                    <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Lihat (Read)</th>
                                    <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Tambah (Create)</th>
                                    <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Edit (Update)</th>
                                    <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Hapus (Delete)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0F0EF]">
                                @foreach($permissions as $module => $modulePerms)
                                @php
                                    $label = $moduleLabels[$module] ?? ucwords(str_replace('_',' ',$module));
                                    $icon  = $moduleIcons[$module] ?? 'lucide:layers';
                                @endphp
                                <tr class="hover:bg-[#F9FAFB] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-[#1FAD66]/10 rounded-lg flex items-center justify-center">
                                                <iconify-icon icon="{{ $icon }}" class="text-[#1FAD66]" width="14"></iconify-icon>
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-[#25221E]">{{ $label }}</p>
                                                <p class="text-xs text-[#645F54]">Kelola hak akses modul {{ strtolower($label) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach(['read','create','update','delete'] as $action)
                                    @php $perm = $modulePerms->firstWhere('action', $action); @endphp
                                    <td class="px-4 py-4 text-center">
                                        @if($perm && $role->permissions->contains('id', $perm->id))
                                            <div class="inline-flex items-center justify-center w-6 h-6 bg-[#1FAD66] rounded-md">
                                                <iconify-icon icon="lucide:check" class="text-white" width="12"></iconify-icon>
                                            </div>
                                        @elseif($perm)
                                            <div class="inline-flex items-center justify-center w-6 h-6 bg-[#F0F0EF] rounded-md">
                                                <iconify-icon icon="lucide:minus" class="text-[#CBD5E0]" width="12"></iconify-icon>
                                            </div>
                                        @else
                                            <span class="text-[#DCE0E5]">â€”</span>
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Additional settings (read-only) --}}
                <div class="bg-white rounded-xl border border-[#E3E1DD] px-6 py-5">
                    <h4 class="text-xs font-bold text-[#645F54] uppercase tracking-wider mb-4">Pengaturan Tambahan</h4>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center">
                                <iconify-icon icon="lucide:shield-alert" class="text-orange-400" width="16"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-[#25221E]">Bypass Approval</p>
                                <p class="text-xs text-[#645F54]">Izinkan peran ini menyetujui cuti sendiri.</p>
                            </div>
                        </div>
                        @if($role->bypass_approval)
                            <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">Aktif</span>
                        @else
                            <span class="text-xs font-bold text-[#645F54] bg-[#F0F0EF] px-2 py-1 rounded-full">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- === EDIT MODE: Edit existing role === --}}
        @foreach($roles as $role)
        <div x-show="mode === 'edit' && selectedRoleId === {{ $role->id }}"
             style="display:none"
             class="h-full flex flex-col">

            {{-- Edit header bar --}}
            <div class="bg-white border-b border-[#E3E1DD] px-6 lg:px-10 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="lucide:shield-check" class="text-[#1FAD66]" width="24"></iconify-icon>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#25221E]" style="font-family:'Poppins',sans-serif;">{{ $role->name }}</h2>
                        <p class="text-xs text-[#645F54]">Edit konfigurasi peran dan hak akses</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="cancelEdit()"
                            class="flex items-center gap-1.5 px-4 py-2 border border-[#DCE0E5] bg-white text-[#55616D] rounded-lg text-sm font-medium hover:bg-[#F3F5F6] transition-colors">
                        <iconify-icon icon="lucide:x" width="14"></iconify-icon> Batal
                    </button>
                    <button type="submit" form="editForm{{ $role->id }}"
                            class="flex items-center gap-1.5 px-4 py-2 bg-[#1FAD66] text-white rounded-lg text-sm font-bold hover:bg-[#17823B] transition-colors shadow-sm">
                        <iconify-icon icon="lucide:save" width="14"></iconify-icon> Simpan Perubahan
                    </button>
                </div>
            </div>

            {{-- Edit form body --}}
            <div class="flex-1 px-6 lg:px-10 py-6 space-y-6">
                <form method="POST" action="{{ route('roles.update', $role) }}" id="editForm{{ $role->id }}">
                    @csrf @method('PUT')

                    {{-- Permissions table --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-[#E3E1DD] flex items-center justify-between">
                            <h3 class="text-sm font-bold text-[#25221E]">Konfigurasi Hak Akses</h3>
                            <button type="button" @click="checkAll('editForm{{ $role->id }}')"
                                    class="text-xs font-semibold text-[#1FAD66] hover:underline">Pilih Semua Hak Akses</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-[#F6F5F4]/50 border-b border-[#E3E1DD]">
                                        <th class="px-6 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider">Modul / Fitur</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Lihat (Read)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Tambah (Create)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Edit (Update)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Hapus (Delete)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F0F0EF]">
                                    @foreach($permissions as $module => $modulePerms)
                                    @php
                                        $label = $moduleLabels[$module] ?? ucwords(str_replace('_',' ',$module));
                                        $icon  = $moduleIcons[$module] ?? 'lucide:layers';
                                    @endphp
                                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-[#1FAD66]/10 rounded-lg flex items-center justify-center">
                                                    <iconify-icon icon="{{ $icon }}" class="text-[#1FAD66]" width="14"></iconify-icon>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-[#25221E]">{{ $label }}</p>
                                                    <p class="text-xs text-[#645F54]">Kelola hak akses modul {{ strtolower($label) }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        @foreach(['read','create','update','delete'] as $action)
                                        @php $perm = $modulePerms->firstWhere('action', $action); @endphp
                                        <td class="px-4 py-4 text-center">
                                            @if($perm)
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $perm->id }}"
                                                   {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }}
                                                   class="w-5 h-5 rounded border-gray-300 text-[#1FAD66] accent-[#1FAD66] cursor-pointer">
                                            @else
                                            <span class="text-[#DCE0E5]">â€”</span>
                                            @endif
                                        </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Additional settings --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] px-6 py-5">
                        <h4 class="text-xs font-bold text-[#645F54] uppercase tracking-wider mb-4">Pengaturan Tambahan</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 border border-[#E3E1DD] rounded-xl bg-[#FAFAF9]">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center">
                                        <iconify-icon icon="lucide:shield-alert" class="text-orange-400" width="16"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#25221E]">Bypass Approval</p>
                                        <p class="text-xs text-[#645F54]">Izinkan peran ini menyetujui cuti sendiri.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="bypass_approval" class="sr-only peer" {{ $role->bypass_approval ? 'checked' : '' }}>
                                    <div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-[#1FAD66] peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between p-4 border border-[#E3E1DD] rounded-xl bg-[#FAFAF9]">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <iconify-icon icon="lucide:graduation-cap" class="text-blue-500" width="16"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#25221E]">Pegawai Pengajar</p>
                                        <p class="text-xs text-[#645F54]">Role ini diidentifikasi sebagai pengajar — dapat menjadi pengganti di Tukar Jam.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_teacher" class="sr-only peer" {{ $role->is_teacher ? 'checked' : '' }}>
                                    <div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-blue-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endforeach

        {{-- === CREATE MODE: New role form === --}}
        <div x-show="mode === 'create'"
             style="display:none"
             class="h-full flex flex-col">

            {{-- Create header bar --}}
            <div class="bg-white border-b border-[#E3E1DD] px-6 lg:px-10 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#1FAD66]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="lucide:shield-plus" class="text-[#1FAD66]" width="24"></iconify-icon>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#25221E]" style="font-family:'Poppins',sans-serif;">Tambah Role Baru</h2>
                        <p class="text-xs text-[#645F54]">Buat peran baru dan tentukan izin akses sistem.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="cancelCreate()"
                            class="flex items-center gap-1.5 px-4 py-2 border border-[#DCE0E5] bg-white text-[#55616D] rounded-lg text-sm font-medium hover:bg-[#F3F5F6] transition-colors">
                        <iconify-icon icon="lucide:x" width="14"></iconify-icon> Batal
                    </button>
                    <button type="submit" form="createRoleForm"
                            class="flex items-center gap-1.5 px-4 py-2 bg-[#1FAD66] text-white rounded-lg text-sm font-bold hover:bg-[#17823B] transition-colors shadow-sm">
                        <iconify-icon icon="lucide:save" width="14"></iconify-icon> Simpan Role Baru
                    </button>
                </div>
            </div>

            {{-- Create form body --}}
            <div class="flex-1 px-6 lg:px-10 py-6 space-y-6">
                <form method="POST" action="{{ route('roles.store') }}" id="createRoleForm">
                    @csrf

                    {{-- Name + Description --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] px-6 py-5 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-[#645F54] uppercase tracking-wider mb-2">Nama Role</label>
                            <input type="text" name="name" required
                                   placeholder="Contoh: Staf Keuangan, Pengawas Area, dll."
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-[#DCE0E5] rounded-lg text-sm text-[#25221E] focus:outline-none focus:ring-2 focus:ring-[#1FAD66]/30 focus:border-[#1FAD66] bg-white placeholder-[#AAB4BE] transition-all">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#645F54] uppercase tracking-wider mb-2">Deskripsi Peran</label>
                            <textarea name="description" rows="3"
                                      placeholder="Masukkan deskripsi tugas dan wewenang peran ini secara singkat..."
                                      class="w-full px-4 py-3 border border-[#DCE0E5] rounded-lg text-sm text-[#25221E] focus:outline-none focus:ring-2 focus:ring-[#1FAD66]/30 focus:border-[#1FAD66] bg-white placeholder-[#AAB4BE] transition-all resize-none">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- Permissions table --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-[#E3E1DD] flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-[#25221E]">Konfigurasi Hak Akses</h3>
                                <p class="text-xs text-[#645F54] mt-0.5">Tentukan tindakan apa saja yang diperbolehkan untuk peran ini.</p>
                            </div>
                            <button type="button" @click="checkAll('createRoleForm')"
                                    class="text-xs font-semibold text-[#1FAD66] hover:underline">Pilih Semua Hak Akses</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-[#F6F5F4]/50 border-b border-[#E3E1DD]">
                                        <th class="px-6 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider">Modul / Fitur</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Lihat (Read)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Tambah (Create)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Edit (Update)</th>
                                        <th class="px-4 py-3 text-xs font-bold text-[#645F54] uppercase tracking-wider text-center">Hapus (Delete)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F0F0EF]">
                                    @foreach($permissions as $module => $modulePerms)
                                    @php
                                        $label = $moduleLabels[$module] ?? ucwords(str_replace('_',' ',$module));
                                        $icon  = $moduleIcons[$module] ?? 'lucide:layers';
                                    @endphp
                                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-[#1FAD66]/10 rounded-lg flex items-center justify-center">
                                                    <iconify-icon icon="{{ $icon }}" class="text-[#1FAD66]" width="14"></iconify-icon>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-[#25221E]">{{ $label }}</p>
                                                    <p class="text-xs text-[#645F54]">Kelola hak akses modul {{ strtolower($label) }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        @foreach(['read','create','update','delete'] as $action)
                                        @php $perm = $modulePerms->firstWhere('action', $action); @endphp
                                        <td class="px-4 py-4 text-center">
                                            @if($perm)
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $perm->id }}"
                                                   class="w-5 h-5 rounded border-gray-300 text-[#1FAD66] accent-[#1FAD66] cursor-pointer">
                                            @else
                                            <span class="text-[#DCE0E5]">â€”</span>
                                            @endif
                                        </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Additional settings --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] px-6 py-5">
                        <h4 class="text-xs font-bold text-[#645F54] uppercase tracking-wider mb-4">Pengaturan Tambahan</h4>
                    {{-- Additional settings (create mode) --}}
                    <div class="bg-white rounded-xl border border-[#E3E1DD] px-6 py-5">
                        <h4 class="text-xs font-bold text-[#645F54] uppercase tracking-wider mb-4">Pengaturan Tambahan</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 border border-[#E3E1DD] rounded-xl bg-[#FAFAF9]">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center">
                                        <iconify-icon icon="lucide:shield-alert" class="text-orange-400" width="16"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#25221E]">Bypass Approval</p>
                                        <p class="text-xs text-[#645F54]">Izinkan peran ini menyetujui cuti sendiri.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="bypass_approval" class="sr-only peer">
                                    <div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-[#1FAD66] peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between p-4 border border-[#E3E1DD] rounded-xl bg-[#FAFAF9]">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <iconify-icon icon="lucide:graduation-cap" class="text-blue-500" width="16"></iconify-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#25221E]">Pegawai Pengajar</p>
                                        <p class="text-xs text-[#645F54]">Role ini diidentifikasi sebagai pengajar — dapat menjadi pengganti di Tukar Jam.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_teacher" class="sr-only peer">
                                    <div class="w-10 h-6 bg-[#DCE0E5] rounded-full peer peer-checked:bg-blue-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Empty state: no roles at all --}}
        @if($roles->isEmpty())
        <div x-show="mode === 'view'" class="flex items-center justify-center h-full">
            <div class="text-center">
                <div class="w-16 h-16 bg-[#1FAD66]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <iconify-icon icon="lucide:shield" class="text-[#1FAD66]" width="32"></iconify-icon>
                </div>
                <p class="text-[#645F54] font-medium">Belum ada role yang dibuat.</p>
                <p class="text-sm text-[#AAB4BE] mt-1">Klik "Tambah Role Baru" untuk memulai.</p>
            </div>
        </div>
        @endif

    </div>{{-- end right panel --}}
</div>{{-- end flex container --}}
</div>{{-- end -m-4 --}}
@endsection
