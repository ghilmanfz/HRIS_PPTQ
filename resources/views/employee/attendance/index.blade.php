@extends('layouts.admin')
@section('title', 'Kehadiran & Izin - HRIS PPTQ Nurul Iman')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #attendance-map { height: 180px; border-radius: 0.75rem; z-index: 1; }
    .leaflet-pane, .leaflet-map-pane, .leaflet-tile-pane,
    .leaflet-overlay-pane, .leaflet-marker-pane,
    .leaflet-tooltip-pane, .leaflet-popup-pane { z-index: 10 !important; }
    .leaflet-control-container { z-index: 11 !important; }
</style>
@endpush

@section('content')
@php $employee = auth()->user()->employee; @endphp
<div class="max-w-[1200px] mx-auto space-y-6">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">
        <iconify-icon icon="lucide:check-circle-2" width="18" class="flex-shrink-0 text-green-500"></iconify-icon>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
        <iconify-icon icon="lucide:alert-circle" width="18" class="flex-shrink-0 text-red-500"></iconify-icon>
        {{ session('error') }}
    </div>
    @endif

    {{-- Top Cards --}}
    <div class="grid xl:grid-cols-3 gap-6">

        {{-- Location Map Card --}}
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/50 overflow-hidden">
            <div class="p-5 flex items-center justify-between border-b border-[#E4E0DD]/50">
                <div class="flex items-center gap-3">
                    <iconify-icon icon="lucide:map-pin" class="text-[#18A576]" width="20"></iconify-icon>
                    <div>
                        <h2 class="text-base font-semibold text-[#1D1A16]">Lokasi Presensi</h2>
                        <p class="text-xs text-[#685E55] mt-0.5" id="location-name-label">
                            @if($attendanceLocations->isNotEmpty())
                                {{ $attendanceLocations->first()->name }}
                            @else
                                Belum ada lokasi yang dikonfigurasi
                            @endif
                        </p>
                    </div>
                </div>
                {{-- GPS Status Badge --}}
                <div id="gps-status-badge"
                     class="flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold transition-all"
                     style="border-color:#E4E0DD;color:#685E55;">
                    <iconify-icon icon="lucide:loader-2" width="12" id="gps-badge-icon" class="animate-spin"></iconify-icon>
                    <span id="gps-badge-text">Mendeteksi GPS...</span>
                </div>
            </div>
            <div class="px-5 pb-5 pt-4">
                <div id="attendance-map"></div>
            </div>
        </div>

        {{-- Check-in / Check-out Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/50 flex flex-col">
            <div class="p-6 flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <iconify-icon icon="lucide:timer" class="text-[#18A576]" width="20"></iconify-icon>
                    <h2 class="text-base font-semibold text-[#1D1A16]">Presensi Hari Ini</h2>
                </div>
                <p class="text-sm text-[#685E55] ml-8 mb-6">{{ now()->translatedFormat('l, d F Y') }}</p>

                {{-- Live Clock --}}
                <div class="text-center mb-6">
                    <div class="text-4xl font-bold tabular-nums text-[#1D1A16]"
                         x-data="{ t: '' }"
                         x-init="setInterval(() => { let d=new Date(); t=d.toLocaleTimeString('id-ID'); }, 1000)"
                         x-text="t">{{ now()->format('H:i:s') }}</div>
                    <div class="flex items-center justify-center gap-1.5 mt-2 text-[#685E55]">
                        <iconify-icon icon="lucide:clock" width="13"></iconify-icon>
                        <span class="text-xs">Waktu Server (WIB)</span>
                    </div>
                </div>

                @if($todayAttendance && $todayAttendance->check_in)
                    {{-- Already checked in --}}
                    <div class="p-3 bg-[#F0FDF9] border border-[#18A576]/20 rounded-xl text-center mb-4">
                        <p class="text-xs text-[#685E55]">
                            Check In: <strong class="text-[#18A576] text-sm">{{ date('H:i', strtotime($todayAttendance->check_in)) }}</strong>
                        </p>
                        @if($todayAttendance->location)
                        <p class="text-xs text-[#685E55] mt-0.5">{{ $todayAttendance->location }}</p>
                        @endif
                    </div>

                    @if(!$todayAttendance->check_out)
                        <form method="POST" action="{{ route('my-attendance.check-out') }}" id="checkout-form">
                            @csrf
                            <input type="hidden" name="latitude"  id="checkout-lat">
                            <input type="hidden" name="longitude" id="checkout-lng">
                            <button type="button" id="checkout-btn" onclick="submitWithGPS('checkout')"
                                    class="w-full py-4 rounded-xl font-semibold text-lg shadow-sm transition-colors text-white bg-[#18A576] hover:bg-[#148c64] flex items-center justify-center gap-2">
                                <iconify-icon icon="lucide:log-out" width="18" id="checkout-btn-icon"></iconify-icon>
                                <span id="checkout-btn-label">Check Out Sekarang</span>
                            </button>
                        </form>
                    @else
                        <div class="p-3 bg-[#F0FDF9] rounded-xl text-center">
                            <p class="text-xs font-bold text-[#18A576]">
                                ✓ Sudah Check Out: {{ date('H:i', strtotime($todayAttendance->check_out)) }}
                            </p>
                        </div>
                    @endif
                @else
                    {{-- Check-in form --}}
                    <form method="POST" action="{{ route('my-attendance.check-in') }}" id="checkin-form">
                        @csrf
                        <input type="hidden" name="latitude"  id="checkin-lat">
                        <input type="hidden" name="longitude" id="checkin-lng">
                        <button type="button" id="checkin-btn" onclick="submitWithGPS('checkin')"
                                class="w-full py-4 rounded-xl font-semibold text-lg shadow-sm transition-colors text-white bg-[#18A576] hover:bg-[#148c64] flex items-center justify-center gap-2">
                            <iconify-icon icon="lucide:map-pin" width="18" id="checkin-btn-icon"></iconify-icon>
                            <span id="checkin-btn-label">Check In Sekarang</span>
                        </button>
                    </form>
                @endif
            </div>

            <div class="bg-[#F6F5F4]/40 border-t border-[#E4E0DD] p-4 flex items-start gap-2">
                <iconify-icon icon="lucide:info" class="text-[#685E55] flex-shrink-0 mt-0.5" width="14"></iconify-icon>
                <p class="text-xs text-[#685E55]" id="gps-hint-text">Pastikan GPS aktif sebelum presensi.</p>
            </div>
        </div>
    </div>

    {{-- History Table --}}
    <div x-data="{ tab: 'history' }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div class="inline-flex p-1 bg-[#F6F5F4] rounded-xl w-fit">
                <a href="{{ route('my-attendance.leave-create') }}"
                   class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-[#685E55] hover:bg-white/50 transition-colors">
                    <iconify-icon icon="lucide:plus" width="15"></iconify-icon>
                    <span>Pengajuan Baru</span>
                </a>
                <button @click="tab='history'" :class="tab==='history' ? 'bg-white shadow' : ''"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all">
                    <iconify-icon icon="lucide:clock" width="15"></iconify-icon>
                    <span>Riwayat & Status</span>
                </button>
            </div>
            <div class="text-sm italic text-[#685E55]">
                Sisa Jatah Cuti Tahunan:
                <span class="font-bold text-[#1D1A16] not-italic">{{ $employee?->leave_balance ?? 0 }} Hari</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#E4E0DD]/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F6F5F4]/50 border-b border-[#E4E0DD]">
                            <th class="px-6 py-4 text-xs font-semibold text-[#685E55] uppercase tracking-wide">ID Pengajuan</th>
                            <th class="px-6 py-4 text-xs font-semibold text-[#685E55] uppercase tracking-wide">Jenis & Alasan</th>
                            <th class="px-6 py-4 text-xs font-semibold text-[#685E55] uppercase tracking-wide">Waktu Pelaksanaan</th>
                            <th class="px-6 py-4 text-xs font-semibold text-[#685E55] uppercase tracking-wide">Status</th>
                            <th class="px-6 py-4 text-xs font-semibold text-[#685E55] uppercase tracking-wide text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E0DD]">
                        @forelse($attendanceHistory as $att)
                        <tr class="hover:bg-[#F6F5F4]/30 transition-colors">
                            <td class="px-6 py-4 text-xs font-mono font-semibold text-[#685E55]">
                                ATT-{{ str_pad($att->id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-[#1D1A16]">{{ ucfirst($att->status) }}</p>
                                <p class="text-xs text-[#685E55]">{{ $att->location ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <iconify-icon icon="lucide:calendar" class="text-[#685E55]" width="12"></iconify-icon>
                                    <span class="text-sm text-[#1D1A16]">{{ $att->date }}</span>
                                </div>
                                <p class="text-xs text-[#685E55] mt-0.5 ml-5">00:00:00</p>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $smap = [
                                        'hadir' => 'border-[#18A576]/40 text-[#18A576] bg-[#F0FDF9]',
                                        'izin'  => 'border-yellow-200 text-yellow-700 bg-yellow-50',
                                        'sakit' => 'border-blue-200 text-blue-600 bg-blue-50',
                                        'alpa'  => 'border-red-200 text-red-600 bg-red-50',
                                        'cuti'  => 'border-purple-200 text-purple-600 bg-purple-50',
                                    ];
                                @endphp
                                <span class="px-3 py-0.5 border rounded-full text-xs font-semibold {{ $smap[$att->status] ?? 'border-[#E4E0DD] text-[#685E55]' }}">
                                    {{ ucfirst($att->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-xs text-[#685E55] font-mono">
                                    {{ $att->check_in  ? date('H:i', strtotime($att->check_in))  : '-' }}
                                    /
                                    {{ $att->check_out ? date('H:i', strtotime($att->check_out)) : '-' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#685E55] text-sm">
                                <iconify-icon icon="lucide:calendar-x" width="32" class="text-[#E4E0DD] mx-auto mb-2 block"></iconify-icon>
                                Belum ada riwayat kehadiran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-[#E4E0DD]">
                <p class="text-xs text-[#685E55]">Menampilkan {{ $attendanceHistory->count() }} data terakhir</p>
            </div>
        </div>
    </div>

    {{-- Info Box --}}
    <div class="p-5 bg-[#FFFAF0] border border-[#FAB938]/20 rounded-2xl flex gap-4">
        <div class="w-10 h-10 bg-[#FAB938]/20 rounded-full flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:alert-circle" class="text-[#FAB938]" width="20"></iconify-icon>
        </div>
        <div>
            <h3 class="text-sm font-bold text-[#a57d04] mb-1">Panduan Pengajuan Cuti & Izin</h3>
            <p class="text-xs text-[#4B3202] leading-relaxed opacity-90">
                Pengajuan cuti tahunan wajib dilakukan minimal 3 hari kerja sebelum tanggal pelaksanaan.
                Untuk izin sakit lebih dari 2 hari, harap melampirkan surat keterangan dokter.
                Pengajuan yang belum disetujui lebih dari 3 hari akan otomatis ditolak.
            </p>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@php
$locationsJson = $attendanceLocations->map(function($l) {
    return [
        'id'     => $l->id,
        'name'   => $l->name,
        'lat'    => (float) $l->latitude,
        'lng'    => (float) $l->longitude,
        'radius' => (int)   $l->radius_meters,
    ];
})->values()->toArray();
@endphp
<script>
// ── Attendance locations passed from server ─────────────────────
const LOCATIONS = @json($locationsJson);

let myMap = null, userMarker = null;

// ── Haversine distance in metres ────────────────────────────────
function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371000;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2)**2
            + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180)
            * Math.sin(dLng/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// ── Leaflet map init ────────────────────────────────────────────
function initMap() {
    const cLat = LOCATIONS.length ? LOCATIONS[0].lat : -6.2088;
    const cLng = LOCATIONS.length ? LOCATIONS[0].lng : 106.8456;

    myMap = L.map('attendance-map', { zoomControl: true, scrollWheelZoom: false })
             .setView([cLat, cLng], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(myMap);

    const locIcon = L.divIcon({
        html: `<div style="width:28px;height:28px;background:#18A576;border-radius:50%;
                           border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3);
                           display:flex;align-items:center;justify-content:center;">
                   <div style="width:8px;height:8px;background:white;border-radius:50%;"></div>
               </div>`,
        iconSize: [28, 28], iconAnchor: [14, 14], className: ''
    });

    LOCATIONS.forEach(loc => {
        L.circle([loc.lat, loc.lng], {
            radius: loc.radius,
            color: '#18A576', fillColor: '#18A576',
            fillOpacity: 0.12, weight: 2, dashArray: '5 5'
        }).addTo(myMap);

        L.marker([loc.lat, loc.lng], { icon: locIcon })
         .bindTooltip(loc.name, { direction: 'top' })
         .addTo(myMap);
    });
}

// ── GPS status badge helper ─────────────────────────────────────
function setBadge(state) {
    const badge = document.getElementById('gps-status-badge');
    const icon  = document.getElementById('gps-badge-icon');
    const text  = document.getElementById('gps-badge-text');
    const hint  = document.getElementById('gps-hint-text');

    const cfg = {
        loading:      { border:'#E4E0DD', color:'#685E55', bg:'transparent',  icon:'lucide:loader-2',    spin:true,  text:'Mendeteksi GPS...',    hint:'Sedang mendeteksi lokasi Anda...' },
        within:       { border:'#18A576', color:'#18A576', bg:'#F0FDF9',      icon:'lucide:check-circle', spin:false, text:'Dalam Radius',         hint:'Lokasi terdeteksi. Silakan lakukan presensi.' },
        outside:      { border:'#EF4444', color:'#EF4444', bg:'#FEF2F2',      icon:'lucide:x-circle',     spin:false, text:'Di Luar Radius',       hint:'Anda di luar area absen. Menuju ke lokasi yang ditentukan.' },
        'no-gps':     { border:'#F59E0B', color:'#B45309', bg:'#FFFBEB',      icon:'lucide:map-pin-off',  spin:false, text:'GPS Tidak Aktif',      hint:'Izinkan akses lokasi pada browser agar presensi GPS berfungsi.' },
        'no-location':{ border:'#6B7280', color:'#6B7280', bg:'#F9FAFB',      icon:'lucide:info',         spin:false, text:'Bebas Lokasi',         hint:'Belum ada lokasi dikonfigurasi. Presensi bisa dari mana saja.' },
    };

    const c = cfg[state] || cfg.loading;
    badge.style.borderColor = c.border;
    badge.style.color       = c.color;
    badge.style.background  = c.bg;
    icon.setAttribute('icon', c.icon);
    icon.className = c.spin ? 'animate-spin' : '';
    text.textContent = c.text;
    if (hint) hint.textContent = c.hint;
}

// ── Auto GPS detection on page load ────────────────────────────
function detectGPS() {
    setBadge('loading');
    if (!navigator.geolocation) { setBadge('no-gps'); return; }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;

            // Blue dot = user position
            const userIcon = L.divIcon({
                html: `<div style="width:18px;height:18px;background:#3B82F6;border-radius:50%;
                                   border:3px solid white;box-shadow:0 2px 8px rgba(59,130,246,.5);"></div>`,
                iconSize: [18, 18], iconAnchor: [9, 9], className: ''
            });
            if (userMarker) myMap.removeLayer(userMarker);
            userMarker = L.marker([lat, lng], { icon: userIcon })
                          .bindTooltip('Posisi Anda', { direction: 'top' })
                          .addTo(myMap);

            if (LOCATIONS.length === 0) { setBadge('no-location'); return; }

            let within = false, matchName = '';
            LOCATIONS.forEach(loc => {
                if (haversine(lat, lng, loc.lat, loc.lng) <= loc.radius) {
                    within = true; matchName = loc.name;
                }
            });

            setBadge(within ? 'within' : 'outside');

            if (within) {
                const lbl = document.getElementById('location-name-label');
                if (lbl) lbl.textContent = matchName;
            }
        },
        function() { setBadge('no-gps'); },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

// ── Attach GPS before submitting check-in / check-out ──────────
function submitWithGPS(type) {
    const btn   = document.getElementById(type + '-btn');
    const bIcon = document.getElementById(type + '-btn-icon');
    const bLbl  = document.getElementById(type + '-btn-label');
    const form  = document.getElementById(type + '-form');

    btn.disabled = true;
    bIcon.setAttribute('icon', 'lucide:loader-2');
    bIcon.className = 'animate-spin';
    bLbl.textContent = 'Mendeteksi GPS...';

    if (!navigator.geolocation) { form.submit(); return; }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            document.getElementById(type + '-lat').value = pos.coords.latitude;
            document.getElementById(type + '-lng').value = pos.coords.longitude;
            form.submit();
        },
        function() {
            bLbl.textContent = 'Mengirim...';
            setTimeout(() => form.submit(), 500);
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

// ── Boot ────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    requestAnimationFrame(() => requestAnimationFrame(() => {
        initMap();
        detectGPS();
    }));
});
</script>
@endpush
