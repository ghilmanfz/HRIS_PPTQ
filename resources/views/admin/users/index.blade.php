@extends('layouts.admin')
@section('title', 'Manajemen User - HRIS PPTQ Nurul Iman')

@section('content')
{{-- Layout override: hilangkan padding bawaan main, pakai sendiri --}}
<div class="-m-4 lg:-m-8">
<div x-data="{
    selectedId: {{ $users->first()?->id ?? 'null' }},
    showAddModal: false
}" class="flex h-[calc(100vh-64px)]">

    {{-- â•â• KIRI: Tabel â•â• --}}
    <div class="flex-1 min-w-0 flex flex-col overflow-hidden">
        {{-- Header + Filter --}}
        <div class="px-6 pt-6 pb-4 space-y-4 border-b border-[#DCE0E5] bg-white">
            <div>
                <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Manajemen User</h1>
                <p class="text-[#55616D] text-sm mt-0.5">Kelola data ustadz, ustadzah, dan staf operasional pondok.</p>
            </div>
            <form method="GET" action="{{ route('users.index') }}"
                  class="flex flex-wrap items-center gap-2.5">
                <div class="relative flex-1 min-w-[180px]">
                    <iconify-icon icon="lucide:search" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#55616D]" width="14"></iconify-icon>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, NIP, atau email..."
                           class="w-full pl-9 pr-4 py-2 border border-[#DCE0E5] rounded-lg text-sm bg-[#FAFAF9] focus:outline-none focus:border-[#14B866]">
                </div>
                <select name="role" onchange="this.form.submit()"
                    class="border border-dashed border-[#DCE0E5] rounded-lg px-3 py-2 text-sm bg-white text-[#151A1E] font-medium focus:outline-none focus:border-[#14B866]">
                    <option value="">&#9668; Peran: Semua</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->slug }}" {{ request('role')===$role->slug?'selected':'' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()"
                    class="border border-dashed border-[#DCE0E5] rounded-lg px-3 py-2 text-sm bg-white text-[#151A1E] font-medium focus:outline-none focus:border-[#14B866]">
                    <option value="">Status: Semua</option>
                    <option value="aktif"    {{ request('status')==='aktif'?'selected':'' }}>Status: Aktif</option>
                    <option value="nonaktif" {{ request('status')==='nonaktif'?'selected':'' }}>Status: Nonaktif</option>
                </select>
                <a href="{{ route('users.index', array_merge(request()->query(), ['export'=>'csv'])) }}"
                   class="flex items-center gap-1.5 px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm font-medium text-[#55616D] hover:bg-[#F3F5F6] bg-white transition-colors">
                    <iconify-icon icon="lucide:download" width="14"></iconify-icon>Export CSV
                </a>
                <button type="button" @click="showAddModal = true"
                    class="flex items-center gap-1.5 px-4 py-2 bg-[#1FAD66] text-white rounded-lg text-sm font-semibold hover:bg-[#188a51] transition-colors shadow-[0_4px_12px_#1FAD6633] ml-auto">
                    <iconify-icon icon="lucide:user-plus" width="15"></iconify-icon>Tambah Pengguna
                </button>
            </form>
        </div>

        {{-- Tabel scroll area --}}
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#FAFAF9] border-b border-[#DCE0E5] sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="w-4 h-4 rounded accent-[#1FAD66]"></th>
                        <th class="px-4 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Nama Pengguna</th>
                        <th class="px-4 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">NIP / ID</th>
                        <th class="px-4 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Peran</th>
                        <th class="px-4 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-xs font-bold text-[#55616D] uppercase tracking-wider">Terakhir Aktif</th>
                        <th class="px-4 py-3 w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6] bg-white">
                    @forelse($users as $user)
                    <tr class="transition-colors cursor-pointer"
                        :class="selectedId === {{ $user->id }} ? 'bg-[#1FAD66]/[0.06]' : 'hover:bg-[#FAFAF9]'"
                        @click="selectedId = {{ $user->id }}">
                        <td class="px-4 py-3.5"><input type="checkbox" class="w-4 h-4 rounded accent-[#1FAD66]" @click.stop></td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" class="w-9 h-9 rounded-full object-cover border border-[#DCE0E5] shrink-0">
                                @else
                                <div class="w-9 h-9 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#17823B] font-bold text-xs shrink-0">{{ strtoupper(substr($user->name,0,2)) }}</div>
                                @endif
                                <div>
                                    <p class="text-sm font-semibold text-[#151A1E]">{{ $user->name }}</p>
                                    <p class="text-xs text-[#55616D]">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 font-mono text-xs text-[#55616D]">{{ $user->nip ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @forelse($user->roles as $role)
                                <span class="px-2.5 py-0.5 bg-[#1FAD66]/10 border border-[#1FAD66]/20 text-[#1FAD66] text-xs font-semibold rounded-full">{{ $role->name }}</span>
                                @empty
                                <span class="text-xs text-[#55616D]">-</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($user->is_active)
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-[#14B866]">
                                <span class="w-1.5 h-1.5 bg-[#14B866] rounded-full"></span>Aktif
                            </span>
                            @else
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-[#55616D]">
                                <span class="w-1.5 h-1.5 bg-[#DCE0E5] rounded-full"></span>Nonaktif
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-[#55616D]">{{ $user->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                        <td class="px-4 py-3.5">
                            <div x-data="{ open: false }" class="relative" @click.stop>
                                <button @click="open = !open" class="p-1.5 rounded-lg text-[#55616D] hover:bg-[#F3F5F6]">
                                    <iconify-icon icon="lucide:more-vertical" width="16"></iconify-icon>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                     class="absolute right-0 mt-1 w-44 bg-white rounded-xl border border-[#DCE0E5] shadow-lg z-30 py-1.5">
                                    <button @click="selectedId = {{ $user->id }}; open = false"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-[#151A1E] hover:bg-[#F3F5F6]">
                                        <iconify-icon icon="lucide:eye" width="14"></iconify-icon>Lihat Detail
                                    </button>
                                    <div class="border-t border-[#F3F5F6] my-1"></div>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" @click.stop>
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus user ini?')"
                                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-[#DD3C3C] hover:bg-red-50">
                                            <iconify-icon icon="lucide:trash-2" width="14"></iconify-icon>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-[#55616D] text-sm">Belum ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-5 py-3.5 border-t border-[#DCE0E5] bg-[#FAFAF9] flex items-center justify-between shrink-0">
            <span class="text-xs text-[#55616D]">Menampilkan {{ $users->firstItem() ?? 0 }} dari {{ $users->total() }} pengguna</span>
            <div class="flex items-center gap-1">
                @if($users->onFirstPage())
                <span class="px-3 py-1.5 border border-[#DCE0E5] rounded-lg text-xs text-[#55616D] opacity-40 bg-white">Sebelumnya</span>
                @else
                <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1.5 border border-[#DCE0E5] rounded-lg text-xs font-medium bg-white hover:bg-[#F3F5F6]">Sebelumnya</a>
                @endif
                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold {{ $page == $users->currentPage() ? 'bg-[#1FAD66] text-white' : 'text-[#55616D] hover:bg-gray-100' }}">{{ $page }}</a>
                @endforeach
                @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1.5 border border-[#DCE0E5] rounded-lg text-xs font-medium bg-white hover:bg-[#F3F5F6]">Berikutnya</a>
                @else
                <span class="px-3 py-1.5 border border-[#DCE0E5] rounded-lg text-xs text-[#55616D] opacity-40 bg-white">Berikutnya</span>
                @endif
            </div>
        </div>
    </div>

    {{-- â•â• KANAN: Panel Detail (selalu tampil) â•â• --}}
    <aside class="w-[320px] shrink-0 border-l border-[#DCE0E5] bg-white flex flex-col overflow-hidden">
        @foreach($users as $user)
        <div x-show="selectedId === {{ $user->id }}"
             style="{{ $loop->first ? '' : 'display:none' }}"
             class="flex flex-col h-full">

            {{-- Profile Header --}}
            <div class="bg-[#F2FDF7]/60 px-6 py-6 flex flex-col items-center border-b border-[#DCE0E5] shrink-0">
                <div class="relative mb-3">
                    @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-md">
                    @else
                    <div class="w-20 h-20 rounded-full bg-[#E8F5ED] border-4 border-white shadow-md flex items-center justify-center text-[#17823B] font-bold text-xl">{{ strtoupper(substr($user->name,0,2)) }}</div>
                    @endif
                    <div class="absolute bottom-1 right-1 w-4 h-4 bg-white rounded-full shadow flex items-center justify-center">
                        <div class="w-2.5 h-2.5 rounded-full {{ $user->is_active ? 'bg-[#1FAD66]' : 'bg-[#DCE0E5]' }}"></div>
                    </div>
                </div>
                <h3 class="text-sm font-bold text-[#151A1E] text-center leading-tight">{{ $user->name }}</h3>
                <p class="text-xs text-[#55616D] text-center mt-0.5">{{ $user->nip ?? $user->email }}</p>
            </div>

            {{-- Scrollable Details --}}
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-5">

                {{-- Informasi Akun & Peran --}}
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <iconify-icon icon="lucide:shield-check" class="text-[#1FAD66]" width="12"></iconify-icon>
                        <span class="text-[10px] font-bold text-[#1FAD66] tracking-widest uppercase">Informasi Akun & Peran</span>
                    </div>
                    <div class="bg-[#F9FAFB] border border-[#DCE0E5] rounded-xl px-4 py-3 flex items-center justify-between mb-3">
                        <span class="text-sm text-[#55616D]">Status Akun</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold {{ $user->is_active ? 'text-[#1FAD66]' : 'text-[#55616D]' }}">{{ $user->is_active ? 'AKTIF' : 'NONAKTIF' }}</span>
                            <form method="POST" action="{{ route('users.update', $user) }}" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="name" value="{{ $user->name }}">
                                <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                @foreach($user->roles as $r)<input type="hidden" name="roles[]" value="{{ $r->id }}">@endforeach
                                <button type="submit" title="Toggle aktif/nonaktif"
                                    class="w-10 h-5 rounded-full relative transition-colors shrink-0 {{ $user->is_active ? 'bg-[#1FAD66]' : 'bg-[#DCE0E5]' }}">
                                    <div class="absolute top-0.5 {{ $user->is_active ? 'right-0.5' : 'left-0.5' }} w-4 h-4 bg-white rounded-full shadow"></div>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="text-xs font-semibold text-[#55616D] mb-2">Peran Terdaftar</p>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($user->roles as $role)
                        <span class="px-2.5 py-1 bg-[#1FAD66]/10 border border-[#1FAD66]/20 text-[#1FAD66] text-xs font-semibold rounded-full">{{ $role->name }}</span>
                        @empty
                        <span class="px-2.5 py-1 border border-dashed border-[#DCE0E5] text-[#55616D] text-xs rounded-full">Belum ada peran</span>
                        @endforelse
                    </div>
                </div>

                {{-- Informasi Pekerjaan --}}
                @if($user->employee)
                <div class="pt-4 border-t border-[#F3F5F6]">
                    <div class="flex items-center gap-2 mb-3">
                        <iconify-icon icon="lucide:briefcase" class="text-[#1FAD66]" width="12"></iconify-icon>
                        <span class="text-[10px] font-bold text-[#1FAD66] tracking-widest uppercase">Informasi Pekerjaan</span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-[10px] text-[#55616D] uppercase tracking-wider font-semibold">Jabatan Struktural</p>
                            <p class="text-sm font-semibold text-[#151A1E] mt-0.5">{{ $user->employee->position ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-[#55616D] uppercase tracking-wider font-semibold">Unit Kerja</p>
                            <p class="text-sm font-semibold text-[#151A1E] mt-0.5">{{ $user->employee->unit_kerja ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Kontak & Hubungan --}}
                <div class="pt-4 border-t border-[#F3F5F6]">
                    <div class="flex items-center gap-2 mb-3">
                        <iconify-icon icon="lucide:mail" class="text-[#1FAD66]" width="12"></iconify-icon>
                        <span class="text-[10px] font-bold text-[#1FAD66] tracking-widest uppercase">Kontak & Hubungan</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#F3F5F6] flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:mail" class="text-[#55616D]" width="13"></iconify-icon>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] text-[#55616D] uppercase tracking-wider font-semibold">Email Institusi</p>
                                <p class="text-xs font-semibold text-[#151A1E] truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                        @if($user->phone)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#F3F5F6] flex items-center justify-center shrink-0">
                                <iconify-icon icon="lucide:phone" class="text-[#55616D]" width="13"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-[10px] text-[#55616D] uppercase tracking-wider font-semibold">Nomor WhatsApp</p>
                                <p class="text-xs font-semibold text-[#151A1E]">{{ $user->phone }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="p-4 border-t border-[#DCE0E5] bg-[#FAFAF9] space-y-2 shrink-0">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <input type="hidden" name="is_active" value="{{ $user->is_active ? 1 : 0 }}">
                    @foreach($user->roles as $r)<input type="hidden" name="roles[]" value="{{ $r->id }}">@endforeach
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-2.5 bg-[#1FAD66] text-white rounded-lg text-sm font-semibold hover:bg-[#188a51] transition-colors">
                        <iconify-icon icon="lucide:save" width="14"></iconify-icon>Simpan Perubahan
                    </button>
                </form>
                <form method="POST" action="{{ route('users.reset-password', $user) }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Reset kata sandi {{ addslashes($user->name) }} ke default?')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 bg-white border border-[#DCE0E5] text-[#55616D] rounded-lg text-sm font-semibold hover:bg-[#F3F5F6] transition-colors">
                        <iconify-icon icon="lucide:refresh-cw" width="14"></iconify-icon>Reset Kata Sandi
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </aside>

{{-- Modal Tambah User --}}
<div x-show="showAddModal"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
     @keydown.escape.window="showAddModal = false">
    <div @click.away="showAddModal = false"
         class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-5 border-b border-[#DCE0E5] flex items-center justify-between">
            <h3 class="text-base font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Tambah Pengguna Baru</h3>
            <button @click="showAddModal = false" class="p-1.5 rounded-lg text-[#55616D] hover:bg-[#F3F5F6]">
                <iconify-icon icon="lucide:x" width="18"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('users.store') }}" class="p-6 space-y-4">
            @csrf
            @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-600">
                <ul class="list-disc list-inside space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Nama Lengkap <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:border-[#14B866]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Username <span class="text-[#DD3C3C]">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:border-[#14B866]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip') }}"
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:border-[#14B866]">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Email <span class="text-[#DD3C3C]">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2.5 border border-[#DCE0E5] rounded-xl text-sm focus:outline-none focus:border-[#14B866]">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-[#151A1E] mb-1.5">Peran <span class="text-[#DD3C3C]">*</span></label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($roles as $role)
                        <label class="flex items-center gap-2 px-3 py-2 border border-[#DCE0E5] rounded-xl text-sm cursor-pointer hover:bg-[#F0FDF4] transition-colors">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="accent-[#14B866]">{{ $role->name }}
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <p class="text-xs text-[#55616D]">
                <iconify-icon icon="lucide:info" width="12" class="inline"></iconify-icon>
                Password default: <strong>password</strong> - wajib diganti setelah login pertama.
            </p>
            <div class="flex gap-3 pt-1">
                <button type="button" @click="showAddModal = false"
                    class="flex-1 py-2.5 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-semibold hover:bg-[#F3F5F6] transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 py-2.5 bg-[#1FAD66] text-white rounded-xl text-sm font-bold hover:bg-[#188a51] transition-colors">Tambah Pengguna</button>
            </div>
        </form>
    </div>
</div>

</div>
</div>
@endsection