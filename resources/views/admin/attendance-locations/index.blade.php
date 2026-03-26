@extends('layouts.admin')
@section('title', 'Lokasi Absen - HRIS PPTQ Nurul Iman')

@push('styles')
{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map .leaflet-pane,
    #map .leaflet-top,
    #map .leaflet-bottom { z-index: 10 !important; }

    .search-dropdown {
        position: absolute; top: 100%; left: 0; right: 0;
        background: white; border: 1px solid #E4E0DD; border-radius: 0.75rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 10001;
        max-height: 200px; overflow-y: auto; margin-top: 4px;
    }
    .search-dropdown-item {
        padding: 10px 14px; font-size: 13px; cursor: pointer;
        border-bottom: 1px solid #F3F5F6; color: #374151;
        display: flex; align-items: flex-start; gap: 8px;
    }
    .search-dropdown-item:last-child { border-bottom: none; }
    .search-dropdown-item:hover { background: #F0FDF9; color: #14532D; }
    .search-dropdown-item svg { flex-shrink: 0; margin-top: 2px; }
    .gps-btn-loading { animation: spin 1s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')
<div class="max-w-[1200px] mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1D1A16]" style="font-family:'Poppins',sans-serif;">Lokasi Absen</h1>
            <p class="text-sm text-[#685E55] mt-1">Kelola titik koordinat lokasi yang diizinkan untuk absensi pegawai.</p>
        </div>
        <button onclick="openAddModal()"
                class="flex items-center gap-2 bg-[#18A576] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#148e65] transition-colors shadow-sm">
            <iconify-icon icon="lucide:plus" width="16"></iconify-icon>Tambah Lokasi
        </button>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="bg-[#F0FDF4] border border-[#BBF7D0] text-[#14532D] px-4 py-3 rounded-xl text-sm flex items-center gap-3">
        <iconify-icon icon="lucide:check-circle-2" class="text-[#18A576]" width="18"></iconify-icon>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-[#FFF1F2] border border-[#FECDD3] text-[#881337] px-4 py-3 rounded-xl text-sm flex items-center gap-3">
        <iconify-icon icon="lucide:alert-circle" class="text-[#F43F5E]" width="18"></iconify-icon>
        {{ session('error') }}
    </div>
    @endif

    {{-- Map + Table layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Map --}}
        <div class="lg:col-span-3 bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E0DD] flex items-center gap-2">
                <iconify-icon icon="lucide:map" class="text-[#18A576]" width="18"></iconify-icon>
                <h2 class="text-sm font-semibold text-[#1D1A16]">Peta Lokasi Absen</h2>
                <span class="ml-auto text-xs text-[#685E55]">Klik marker untuk detail</span>
            </div>
            <div id="map" class="w-full" style="height:420px;"></div>
        </div>

        {{-- Locations list --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E4E0DD] shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#E4E0DD] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <iconify-icon icon="lucide:map-pin" class="text-[#18A576]" width="18"></iconify-icon>
                    <h2 class="text-sm font-semibold text-[#1D1A16]">Daftar Lokasi</h2>
                </div>
                <span class="bg-[#F2FDF9] text-[#18A576] text-xs font-bold px-2.5 py-1 rounded-full">{{ $locations->count() }}</span>
            </div>
            <div class="flex-1 overflow-y-auto divide-y divide-[#F3F5F6]">
                @forelse($locations as $loc)
                <div class="px-5 py-4 hover:bg-[#F9FAFB] transition-colors group location-card" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}" data-name="{{ $loc->name }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 flex-1 min-w-0">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 {{ $loc->is_active ? 'bg-[#F0FDF9]' : 'bg-gray-100' }}">
                                <iconify-icon icon="lucide:map-pin" class="{{ $loc->is_active ? 'text-[#18A576]' : 'text-gray-400' }}" width="16"></iconify-icon>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-[#1D1A16] truncate">{{ $loc->name }}</p>
                                    @if($loc->is_active)
                                    <span class="flex-shrink-0 text-[10px] font-bold bg-[#F0FDF9] text-[#18A576] px-2 py-0.5 rounded-full border border-[#18A576]/20">Aktif</span>
                                    @else
                                    <span class="flex-shrink-0 text-[10px] font-bold bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Nonaktif</span>
                                    @endif
                                </div>
                                @if($loc->address)
                                <p class="text-xs text-[#685E55] mt-0.5 truncate">{{ $loc->address }}</p>
                                @endif
                                <div class="flex items-center gap-3 mt-1.5 text-[10px] text-[#685E55]/80">
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:navigation" width="10"></iconify-icon>
                                        {{ $loc->latitude }}, {{ $loc->longitude }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <iconify-icon icon="lucide:circle-dashed" width="10"></iconify-icon>
                                        Radius {{ $loc->radius_meters }}m
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                            <button onclick="openEditModal({{ $loc->id }}, '{{ addslashes($loc->name) }}', '{{ addslashes($loc->address ?? '') }}', {{ $loc->latitude }}, {{ $loc->longitude }}, {{ $loc->radius_meters }}, {{ $loc->is_active ? 'true' : 'false' }}, '{{ addslashes($loc->notes ?? '') }}')"
                                    class="p-1.5 hover:bg-blue-50 rounded-lg text-blue-600 transition-colors">
                                <iconify-icon icon="lucide:pencil" width="14"></iconify-icon>
                            </button>
                            <form method="POST" action="{{ route('attendance-locations.destroy', $loc) }}" onsubmit="return confirm('Hapus lokasi {{ addslashes($loc->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 hover:bg-red-50 rounded-lg text-red-500 transition-colors">
                                    <iconify-icon icon="lucide:trash-2" width="14"></iconify-icon>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                    <div class="w-14 h-14 bg-[#F3F5F6] rounded-full flex items-center justify-center mb-4">
                        <iconify-icon icon="lucide:map-pin-off" class="text-[#685E55]" width="24"></iconify-icon>
                    </div>
                    <p class="text-sm font-semibold text-[#1D1A16] mb-1">Belum ada lokasi</p>
                    <p class="text-xs text-[#685E55]">Tambahkan titik lokasi absen pertama Anda.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Info box --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 flex items-start gap-3">
        <iconify-icon icon="lucide:info" class="text-amber-600 flex-shrink-0 mt-0.5" width="18"></iconify-icon>
        <div>
            <p class="text-sm font-semibold text-amber-800">Panduan Lokasi Absen</p>
            <ul class="text-xs text-amber-700 mt-1.5 space-y-1 list-disc list-inside">
                <li>Radius adalah jarak maksimum (meter) dari titik koordinat agar absensi dapat dilakukan.</li>
                <li>Pastikan koordinat akurat — gunakan Google Maps dan klik kanan → "Koordinat tempat ini".</li>
                <li>Anda dapat menonaktifkan lokasi tanpa menghapusnya (lokasi nonaktif tidak dapat digunakan absensi).</li>
            </ul>
        </div>
    </div>

</div>

{{-- ===== MODAL: Tambah Lokasi ===== --}}
<div id="modal-add" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;padding:1rem;">
    <div style="position:relative;z-index:10000;background:white;border-radius:1rem;box-shadow:0 25px 60px rgba(0,0,0,0.25);width:100%;max-width:32rem;max-height:90vh;overflow-y:auto;">
        <div class="flex items-center justify-between p-6 border-b border-[#E4E0DD]">
            <h3 class="text-lg font-bold text-[#1D1A16]">Tambah Lokasi Absen</h3>
            <button onclick="closeModal('modal-add')" class="p-2 hover:bg-gray-100 rounded-xl">
                <iconify-icon icon="lucide:x" width="18" class="text-[#685E55]"></iconify-icon>
            </button>
        </div>
        <form method="POST" action="{{ route('attendance-locations.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Nama Lokasi <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Gedung Pusat Nurul Iman" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]" value="{{ old('name') }}">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Alamat</label>
                <input type="text" name="address" placeholder="Jl. Contoh No. 1, Kota" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]" value="{{ old('address') }}">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Latitude <span class="text-red-500">*</span></label>
                    <input type="number" name="latitude" id="add-lat" step="0.0000001" required placeholder="-6.2088" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]" value="{{ old('latitude') }}">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Longitude <span class="text-red-500">*</span></label>
                    <input type="number" name="longitude" id="add-lng" step="0.0000001" required placeholder="106.8456" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]" value="{{ old('longitude') }}">
                </div>
            </div>

            {{-- Search + GPS toolbar --}}
            <div class="space-y-2">
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider">Cari Lokasi / Gunakan GPS</label>
                <div class="flex gap-2">
                    {{-- Search box --}}
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <iconify-icon icon="lucide:search" class="text-[#685E55]" width="14"></iconify-icon>
                        </div>
                        <input type="text" id="add-search" placeholder="Ketik nama tempat, alamat..."
                               autocomplete="off"
                               class="w-full border border-[#E4E0DD] rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
                        <div id="add-search-dropdown" class="search-dropdown" style="display:none;"></div>
                    </div>
                    {{-- GPS button --}}
                    <button type="button" id="add-gps-btn" onclick="useMyGPS('add')"
                            title="Gunakan lokasi GPS perangkat saya"
                            class="flex items-center gap-2 border border-[#18A576] text-[#18A576] px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-[#F0FDF9] transition-colors whitespace-nowrap flex-shrink-0">
                        <iconify-icon icon="lucide:locate-fixed" width="15" id="add-gps-icon"></iconify-icon>
                        <span id="add-gps-label">Lokasi Saya</span>
                    </button>
                </div>
                <p id="add-gps-status" class="text-xs text-[#685E55] hidden"></p>
            </div>

            <div id="add-map" class="w-full rounded-xl overflow-hidden border border-[#E4E0DD]" style="height:220px;"></div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Radius (meter) <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-3">
                    <input type="range" id="add-radius-range" min="10" max="500" value="{{ old('radius_meters', 50) }}" class="flex-1 accent-[#18A576]" oninput="document.getElementById('add-radius-val').textContent=this.value;document.getElementById('add-radius-hidden').value=this.value">
                    <span class="text-sm font-bold text-[#1D1A16] w-14 text-right"><span id="add-radius-val">{{ old('radius_meters', 50) }}</span> m</span>
                </div>
                <input type="hidden" name="radius_meters" id="add-radius-hidden" value="{{ old('radius_meters', 50) }}">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Catatan</label>
                <textarea name="notes" rows="2" placeholder="Catatan tambahan (opsional)" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576] resize-none">{{ old('notes') }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-[#18A576]">
                    <span class="text-sm text-[#1D1A16]">Aktifkan lokasi ini</span>
                </label>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-[#E4E0DD]">
                <button type="button" onclick="closeModal('modal-add')" class="flex-1 py-2.5 border border-[#E4E0DD] text-[#685E55] rounded-xl text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#148e65] transition-colors">Simpan Lokasi</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL: Edit Lokasi ===== --}}
<div id="modal-edit" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;padding:1rem;">
    <div style="position:relative;z-index:10000;background:white;border-radius:1rem;box-shadow:0 25px 60px rgba(0,0,0,0.25);width:100%;max-width:32rem;max-height:90vh;overflow-y:auto;">
        <div class="flex items-center justify-between p-6 border-b border-[#E4E0DD]">
            <h3 class="text-lg font-bold text-[#1D1A16]">Edit Lokasi Absen</h3>
            <button onclick="closeModal('modal-edit')" class="p-2 hover:bg-gray-100 rounded-xl">
                <iconify-icon icon="lucide:x" width="18" class="text-[#685E55]"></iconify-icon>
            </button>
        </div>
        <form id="edit-form" method="POST" action="" class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Nama Lokasi <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="edit-name" required class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Alamat</label>
                <input type="text" name="address" id="edit-address" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Latitude <span class="text-red-500">*</span></label>
                    <input type="number" name="latitude" id="edit-lat" step="0.0000001" required class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Longitude <span class="text-red-500">*</span></label>
                    <input type="number" name="longitude" id="edit-lng" step="0.0000001" required class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
                </div>
            </div>

            {{-- Search + GPS toolbar (Edit) --}}
            <div class="space-y-2">
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider">Cari Lokasi / Gunakan GPS</label>
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <iconify-icon icon="lucide:search" class="text-[#685E55]" width="14"></iconify-icon>
                        </div>
                        <input type="text" id="edit-search" placeholder="Ketik nama tempat, alamat..."
                               autocomplete="off"
                               class="w-full border border-[#E4E0DD] rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576]">
                        <div id="edit-search-dropdown" class="search-dropdown" style="display:none;"></div>
                    </div>
                    <button type="button" id="edit-gps-btn" onclick="useMyGPS('edit')"
                            title="Gunakan lokasi GPS perangkat saya"
                            class="flex items-center gap-2 border border-[#18A576] text-[#18A576] px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-[#F0FDF9] transition-colors whitespace-nowrap flex-shrink-0">
                        <iconify-icon icon="lucide:locate-fixed" width="15" id="edit-gps-icon"></iconify-icon>
                        <span id="edit-gps-label">Lokasi Saya</span>
                    </button>
                </div>
                <p id="edit-gps-status" class="text-xs text-[#685E55] hidden"></p>
            </div>

            <div id="edit-map" class="w-full rounded-xl overflow-hidden border border-[#E4E0DD]" style="height:220px;"></div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Radius (meter) <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-3">
                    <input type="range" id="edit-radius-range" min="10" max="500" value="50" class="flex-1 accent-[#18A576]" oninput="document.getElementById('edit-radius-val').textContent=this.value;document.getElementById('edit-radius-hidden').value=this.value">
                    <span class="text-sm font-bold text-[#1D1A16] w-14 text-right"><span id="edit-radius-val">50</span> m</span>
                </div>
                <input type="hidden" name="radius_meters" id="edit-radius-hidden" value="50">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#685E55] uppercase tracking-wider mb-1.5">Catatan</label>
                <textarea name="notes" id="edit-notes" rows="2" class="w-full border border-[#E4E0DD] rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#18A576]/30 focus:border-[#18A576] resize-none"></textarea>
            </div>
            <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" id="edit-is-active" value="1" class="w-4 h-4 accent-[#18A576]">
                    <span class="text-sm text-[#1D1A16]">Aktifkan lokasi ini</span>
                </label>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-[#E4E0DD]">
                <button type="button" onclick="closeModal('modal-edit')" class="flex-1 py-2.5 border border-[#E4E0DD] text-[#685E55] rounded-xl text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#18A576] text-white rounded-xl text-sm font-semibold hover:bg-[#148e65] transition-colors">Perbarui Lokasi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const locations = @json($locations);
const defaultLat = locations.length > 0 ? parseFloat(locations[0].latitude) : -6.2088;
const defaultLng = locations.length > 0 ? parseFloat(locations[0].longitude) : 106.8456;

// ── Modal helpers ──────────────────────────────────────────────
function openModal(id) {
    const el = document.getElementById(id);
    el.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.body.style.overflow = '';
}
function openAddModal() {
    openModal('modal-add');
    // Wait for modal to be visible before initialising the map
    requestAnimationFrame(() => requestAnimationFrame(() => initAddMap()));
}
// Close on backdrop click
['modal-add', 'modal-edit'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) closeModal(id);
    });
});

// ── Custom marker icon ─────────────────────────────────────────
const greenIcon = L.divIcon({
    className: '',
    html: `<div style="width:32px;height:32px;background:#18A576;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="white"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
           </div>`,
    iconSize: [32, 32], iconAnchor: [16, 32], popupAnchor: [0, -32]
});
const greyIcon = L.divIcon({
    className: '',
    html: `<div style="width:28px;height:28px;background:#9CA3AF;border:3px solid white;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,.2);display:flex;align-items:center;justify-content:center;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="white"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
           </div>`,
    iconSize: [28, 28], iconAnchor: [14, 28], popupAnchor: [0, -28]
});

// ── Main map ───────────────────────────────────────────────────
const mainMap = L.map('map').setView([defaultLat, defaultLng], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(mainMap);

if (locations.length > 0) {
    const bounds = [];
    locations.forEach(loc => {
        const lat = parseFloat(loc.latitude);
        const lng = parseFloat(loc.longitude);
        const icon = loc.is_active ? greenIcon : greyIcon;
        const marker = L.marker([lat, lng], { icon }).addTo(mainMap);
        L.circle([lat, lng], {
            radius: loc.radius_meters,
            color: loc.is_active ? '#18A576' : '#9CA3AF',
            fillColor: loc.is_active ? '#18A576' : '#9CA3AF',
            fillOpacity: 0.15, weight: 2
        }).addTo(mainMap);
        marker.bindPopup(`
            <div style="min-width:180px;font-family:sans-serif;">
                <p style="font-weight:700;font-size:13px;margin:0 0 4px">${loc.name}</p>
                ${loc.address ? `<p style="font-size:11px;color:#6B7280;margin:0 0 6px">${loc.address}</p>` : ''}
                <div style="font-size:11px;color:#374151;display:flex;flex-direction:column;gap:2px;">
                    <span>📍 ${loc.latitude}, ${loc.longitude}</span>
                    <span>🔵 Radius: ${loc.radius_meters}m</span>
                    <span>${loc.is_active ? '✅ Aktif' : '⛔ Nonaktif'}</span>
                </div>
            </div>`);
        bounds.push([lat, lng]);
    });
    if (bounds.length > 1) mainMap.fitBounds(bounds, { padding: [40, 40] });
}

document.querySelectorAll('.location-card').forEach(card => {
    card.addEventListener('click', () => {
        mainMap.flyTo([parseFloat(card.dataset.lat), parseFloat(card.dataset.lng)], 17, { duration: 1 });
    });
});

// ── Add modal map ──────────────────────────────────────────────
let addMap = null, addMarker = null, addCircle = null;

function initAddMap() {
    if (addMap) { addMap.invalidateSize(); return; }

    addMap = L.map('add-map').setView([defaultLat, defaultLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(addMap);
    addMap.invalidateSize();

    addMap.on('click', function(e) {
        document.getElementById('add-lat').value = e.latlng.lat.toFixed(7);
        document.getElementById('add-lng').value = e.latlng.lng.toFixed(7);
        placeAddMarker(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('add-radius-range').addEventListener('input', function() {
        document.getElementById('add-radius-hidden').value = this.value;
        if (addMarker) placeAddMarker(addMarker.getLatLng().lat, addMarker.getLatLng().lng);
    });
}

function placeAddMarker(lat, lng) {
    if (addMarker) addMap.removeLayer(addMarker);
    if (addCircle) addMap.removeLayer(addCircle);
    const r = parseInt(document.getElementById('add-radius-range').value);
    addMarker = L.marker([lat, lng], { icon: greenIcon }).addTo(addMap);
    addCircle = L.circle([lat, lng], { radius: r, color: '#18A576', fillColor: '#18A576', fillOpacity: 0.15, weight: 2 }).addTo(addMap);
    addMap.setView([lat, lng], 17);
}

// ── Edit modal map ─────────────────────────────────────────────
let editMap = null, editMarker = null, editCircle = null;

function openEditModal(id, name, address, lat, lng, radius, isActive, notes) {
    document.getElementById('edit-form').action = `/attendance-locations/${id}`;
    document.getElementById('edit-name').value    = name;
    document.getElementById('edit-address').value = address;
    document.getElementById('edit-lat').value     = lat;
    document.getElementById('edit-lng').value     = lng;
    document.getElementById('edit-radius-range').value    = radius;
    document.getElementById('edit-radius-val').textContent = radius;
    document.getElementById('edit-radius-hidden').value   = radius;
    document.getElementById('edit-notes').value           = notes;
    document.getElementById('edit-is-active').checked     = isActive;
    openModal('modal-edit');

    requestAnimationFrame(() => requestAnimationFrame(() => {
        if (!editMap) {
            editMap = L.map('edit-map').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(editMap);

            editMap.on('click', function(e) {
                document.getElementById('edit-lat').value = e.latlng.lat.toFixed(7);
                document.getElementById('edit-lng').value = e.latlng.lng.toFixed(7);
                placeEditMarker(e.latlng.lat, e.latlng.lng);
            });

            document.getElementById('edit-radius-range').addEventListener('input', function() {
                document.getElementById('edit-radius-val').textContent = this.value;
                document.getElementById('edit-radius-hidden').value    = this.value;
                if (editMarker) placeEditMarker(editMarker.getLatLng().lat, editMarker.getLatLng().lng);
            });
        }
        editMap.invalidateSize();
        placeEditMarker(lat, lng, radius);
        editMap.setView([lat, lng], 16);
    }));
}

function placeEditMarker(lat, lng, radius) {
    if (editMarker) editMap.removeLayer(editMarker);
    if (editCircle) editMap.removeLayer(editCircle);
    const r = radius ?? parseInt(document.getElementById('edit-radius-range').value);
    editMarker = L.marker([lat, lng], { icon: greenIcon }).addTo(editMap);
    editCircle = L.circle([lat, lng], { radius: r, color: '#18A576', fillColor: '#18A576', fillOpacity: 0.15, weight: 2 }).addTo(editMap);
}

// ── Search (Nominatim) ─────────────────────────────────────────
const _searchTimers = {};

function handleSearchInput(prefix, value) {
    clearTimeout(_searchTimers[prefix]);
    const dd = document.getElementById(prefix + '-search-dropdown');
    if (!value || value.length < 3) { dd.style.display = 'none'; return; }
    _searchTimers[prefix] = setTimeout(() => _doSearch(prefix, value), 400);
}

async function _doSearch(prefix, query) {
    const dd = document.getElementById(prefix + '-search-dropdown');
    dd.innerHTML = '<div class="search-dropdown-item" style="color:#685E55;cursor:default;">Mencari...</div>';
    dd.style.display = 'block';
    try {
        const url = `https://nominatim.openstreetmap.org/search?format=json&limit=5&countrycodes=id&q=${encodeURIComponent(query)}`;
        const res  = await fetch(url, { headers: { 'Accept-Language': 'id', 'User-Agent': 'HRISPPTQ/1.0' } });
        const data = await res.json();
        if (!data.length) {
            dd.innerHTML = '<div class="search-dropdown-item" style="color:#685E55;cursor:default;">Tidak ada hasil.</div>';
            return;
        }
        dd.innerHTML = data.map(r => {
            const lat = parseFloat(r.lat).toFixed(7);
            const lng = parseFloat(r.lon).toFixed(7);
            const name = r.display_name.replace(/"/g, '&quot;');
            return `<div class="search-dropdown-item"
                        onclick="_selectResult('${prefix}', ${lat}, ${lng}, this.dataset.name)"
                        data-name="${name}">
                        <iconify-icon icon="lucide:map-pin" width="12" style="flex-shrink:0;color:#18A576;"></iconify-icon>
                        <span>${r.display_name}</span>
                    </div>`;
        }).join('');
    } catch (e) {
        dd.innerHTML = '<div class="search-dropdown-item" style="color:#dc2626;cursor:default;">Gagal mencari. Coba lagi.</div>';
    }
}

function _selectResult(prefix, lat, lng, label) {
    lat = parseFloat(lat); lng = parseFloat(lng);
    document.getElementById(prefix + '-lat').value    = lat.toFixed(7);
    document.getElementById(prefix + '-lng').value    = lng.toFixed(7);
    document.getElementById(prefix + '-search').value = label;
    document.getElementById(prefix + '-search-dropdown').style.display = 'none';
    if (prefix === 'add') placeAddMarker(lat, lng);
    else                  placeEditMarker(lat, lng);
}

// Hide dropdown on outside click
document.addEventListener('click', function (e) {
    ['add', 'edit'].forEach(prefix => {
        const input = document.getElementById(prefix + '-search');
        const dd    = document.getElementById(prefix + '-search-dropdown');
        if (input && dd && !input.contains(e.target) && !dd.contains(e.target)) {
            dd.style.display = 'none';
        }
    });
});

// Bind search inputs (runs after DOM ready)
document.addEventListener('DOMContentLoaded', function () {
    ['add', 'edit'].forEach(prefix => {
        const input = document.getElementById(prefix + '-search');
        if (input) input.addEventListener('input', function () { handleSearchInput(prefix, this.value); });
    });
});

// ── GPS (Geolocation) ─────────────────────────────────────────
function useMyGPS(prefix) {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung geolokasi GPS.');
        return;
    }
    const btn    = document.getElementById(prefix + '-gps-btn');
    const icon   = document.getElementById(prefix + '-gps-icon');
    const label  = document.getElementById(prefix + '-gps-label');
    const status = document.getElementById(prefix + '-gps-status');

    icon.setAttribute('icon', 'lucide:loader-2');
    icon.classList.add('gps-btn-loading');
    btn.disabled = true;
    if (label)  label.textContent = 'Mendeteksi...';
    if (status) { status.textContent = ''; status.classList.add('hidden'); }

    navigator.geolocation.getCurrentPosition(
        function (pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            document.getElementById(prefix + '-lat').value = lat.toFixed(7);
            document.getElementById(prefix + '-lng').value = lng.toFixed(7);
            if (prefix === 'add') placeAddMarker(lat, lng);
            else                  placeEditMarker(lat, lng);
            // restore button
            icon.setAttribute('icon', 'lucide:locate-fixed');
            icon.classList.remove('gps-btn-loading');
            btn.disabled = false;
            if (label)  label.textContent = 'Lokasi Saya';
            if (status) {
                status.textContent = `✓ GPS berhasil: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                status.classList.remove('hidden');
            }
        },
        function (err) {
            const msgs = {
                1: 'Izin lokasi ditolak. Izinkan akses lokasi di browser Anda.',
                2: 'Posisi tidak tersedia. Coba lagi.',
                3: 'Waktu habis. Coba lagi.'
            };
            icon.setAttribute('icon', 'lucide:locate-fixed');
            icon.classList.remove('gps-btn-loading');
            btn.disabled = false;
            if (label)  label.textContent = 'Lokasi Saya';
            if (status) {
                status.textContent = msgs[err.code] || 'Gagal mendapatkan lokasi.';
                status.classList.remove('hidden');
                status.style.color = '#dc2626';
            }
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}
</script>
@endpush
@endsection
