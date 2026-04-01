# Dokumentasi Flow Program — HRIS PPTQ (Pondok Pesantren Tahfidz Quran)

> **Stack**: Laravel 13.2 · PHP 8.3 · MySQL · Blade + Alpine.js + Leaflet.js + Vite  
> **Tanggal dokumen**: 28 Maret 2026

---

## Daftar Isi

### Bagian A — Alur Penggunaan (User Journey)
- [A1. Setup Awal Sistem (Admin Pertama Kali)](#a1-setup-awal-sistem-admin-pertama-kali)
- [A2. Skenario Harian — Administrator Utama](#a2-skenario-harian--administrator-utama)
- [A3. Skenario Harian — Pengajar / Ustadz](#a3-skenario-harian--pengajar--ustadz)
- [A4. Skenario Harian — Staf HRD](#a4-skenario-harian--staf-hrd)
- [A5. Skenario Harian — Pengurus Akademik](#a5-skenario-harian--pengurus-akademik)
- [A6. Skenario Harian — Bendahara Pondok](#a6-skenario-harian--bendahara-pondok)
- [A7. Alur Lengkap: Pengajuan Izin sampai Selesai](#a7-alur-lengkap-pengajuan-izin-sampai-selesai)
- [A8. Alur Lengkap: Absensi GPS Harian](#a8-alur-lengkap-absensi-gps-harian)
- [A9. Alur Lengkap: Tukar Jam Mengajar](#a9-alur-lengkap-tukar-jam-mengajar)
- [A10. Alur Lengkap: Proses Penggajian Bulanan](#a10-alur-lengkap-proses-penggajian-bulanan)

### Bagian B — Flow Teknis (Kode Program)
1. [Gambaran Umum Sistem](#1-gambaran-umum-sistem)
2. [Arsitektur Database](#2-arsitektur-database)
3. [Sistem Role & Permission](#3-sistem-role--permission)
4. [Flow Autentikasi (Login / Logout)](#4-flow-autentikasi-login--logout)
5. [Flow Dashboard](#5-flow-dashboard)
6. [Flow Manajemen Pegawai](#6-flow-manajemen-pegawai)
7. [Flow Jadwal Mengajar](#7-flow-jadwal-mengajar)
8. [Flow Absensi — Sisi Admin](#8-flow-absensi--sisi-admin)
9. [Flow Absensi Mandiri — Sisi Pegawai (GPS)](#9-flow-absensi-mandiri--sisi-pegawai-gps)
10. [Flow Lokasi Absen (Geo-fencing)](#10-flow-lokasi-absen-geo-fencing)
11. [Flow Pengajuan & Persetujuan Izin / Cuti](#11-flow-pengajuan--persetujuan-izin--cuti)
12. [Flow Laporan Strategis](#12-flow-laporan-strategis)
13. [Flow Manajemen Pengumuman](#13-flow-manajemen-pengumuman)
14. [Flow Manajemen User & Role](#14-flow-manajemen-user--role)
15. [Flow Profil Pegawai](#15-flow-profil-pegawai)
16. [Flow Tukar Jam Mengajar](#16-flow-tukar-jam-mengajar)
17. [Flow Payroll & Penggajian](#17-flow-payroll--penggajian)
18. [Middleware & Kontrol Akses](#18-middleware--kontrol-akses)
19. [Seeder & Data Awal](#19-seeder--data-awal)
20. [Diagram Relasi Antar Modul](#20-diagram-relasi-antar-modul)

---

# BAGIAN A — ALUR PENGGUNAAN PROGRAM

---

## A1. Setup Awal Sistem (Admin Pertama Kali)

Skenario ini dijalankan **satu kali** saat sistem pertama kali diinstal dan dioperasikan.

```
┌─────────────────────────────────────────────────────┐
│  LANGKAH 1: Instalasi & Migrasi                     │
│  php artisan migrate:fresh --seed                   │
│  → Role & Permission terbentuk otomatis             │
│  → Akun admin default: admin / password             │
│  → 11 pegawai dummy + jadwal + absensi 30 hari      │
│  → Pengaturan payroll default terbentuk otomatis    │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 2: Login sebagai Administrator Utama       │
│  Buka: http://localhost/login                       │
│  Username: admin  |  Password: password             │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 3: Atur Lokasi Absen (Geo-fencing)         │
│  Menu → Lokasi Absen                                │
│  Klik [+ Tambah Lokasi]                             │
│  → Isi nama gedung/lokasi                           │
│  → Gunakan GPS "Lokasi Saya" atau cari via peta     │
│  → Set radius (misal: 100 meter)                    │
│  → Simpan                                           │
│  (Ulangi untuk setiap gedung/titik absen)           │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 4: Tambah Data Pegawai                     │
│  Menu → Manajemen Pegawai → [+ Tambah Pegawai]      │
│  → Isi: nama, NIK, email, username, password        │
│  → Pilih: role (Pengajar / Staf HRD / dll)          │
│  → Pilih: tipe (ustadz/ustadzah/staf), unit kerja   │
│  → Pilih: tipe pegawai (Tetap / Honorer / Harian)  │
│  → Isi gaji pokok (tetap) atau rate per jam/hari    │
│  → Simpan                                           │
│  (Ulangi untuk setiap pegawai)                      │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 5: Input Jadwal Mengajar                   │
│  Menu → Jadwal Mengajar → [+ Tambah Sesi]           │
│  → Pilih: ustadz, mata pelajaran, kelas             │
│  → Pilih: hari, jam mulai, jam selesai              │
│  → Simpan                                           │
│  (Ulangi untuk setiap sesi mengajar)                │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 6: Sesuaikan Pengaturan Payroll            │
│  Menu → Payroll → tab Pengaturan                    │
│  → Rate per jam honorer (default: Rp 50.000)        │
│  → Tunjangan transport (default: Rp 300.000)        │
│  → Tunjangan makan (default: Rp 200.000)            │
│  → Infaq pondok wajib (default: Rp 150.000)         │
│  → BPJS Kesehatan, BPJS TK, Koperasi               │
│  → Tanggal gajian & tanggal mulai periode           │
│  → Simpan                                           │
└──────────────────────────┬──────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────┐
│  LANGKAH 7: Bagikan Kredensial ke Pegawai           │
│  Setiap pegawai mendapat:                           │
│  → URL sistem: http://[domain]/login                │
│  → Username & password awal                        │
│  → Pegawai disarankan ganti password via Profil     │
└─────────────────────────────────────────────────────┘
```

**Sistem siap digunakan!**

---

## A2. Skenario Harian — Administrator Utama

Administrator mengelola sistem secara menyeluruh. Berikut aktivitas tipikal sehari:

```
07:00 — Login ke sistem
   │   Buka /login → masukkan username/password
   │   → Diarahkan ke /dashboard
   │
   ▼
07:05 — Cek Dashboard Admin
   │   Lihat ringkasan:
   │   ✓ Berapa pegawai yang sudah hadir hari ini
   │   ✓ Tingkat kehadiran (attendance rate %)
   │   ✓ Pengajuan izin yang menunggu persetujuan
   │   ✓ Grafik kehadiran 7 hari terakhir
   │   ✓ Pengumuman terbaru
   │
   ▼
07:15 — Proses Pengajuan Izin / Cuti (jika ada)
   │   Menu → Kehadiran & Izin → tab "Pengajuan Izin"
   │   → Lihat daftar pengajuan "menunggu"
   │   → Klik [Setujui] atau [Tolak] (isi alasan jika ditolak)
   │
   ▼
07:30 — Proses Request Tukar Jam (jika ada)
   │   Menu → Tukar Jam Mengajar
   │   → Lihat daftar request "menunggu" dari pengajar
   │   → Klik [Setujui] → SwapPayrollLog terbuat otomatis
   │   → Atau [Tolak] → isi catatan admin
   │
   ▼
08:00 — Pantau Rekap Kehadiran
   │   Menu → Kehadiran & Izin
   │   → Pilih tanggal hari ini
   │   → Lihat tabel: siapa hadir, siapa belum absen, siapa izin
   │   → Jika ada pegawai yang lupa absen → bisa input manual:
   │       klik status pegawai tersebut, isi check-in/check-out
   │
   ▼
10:00 — Tambah / Edit Data (jika diperlukan)
   │   ● Pegawai baru masuk → Menu Pegawai → Tambah Pegawai
   │   ● Jadwal berubah → Menu Jadwal → Hapus sesi lama → Tambah baru
   │   ● Lokasi absen berubah → Menu Lokasi Absen → Edit/Tambah
   │   ● Role baru dibutuhkan → Menu Roles → Tambah Role + atur permission
   │
   ▼
13:00 — Buat Pengumuman (jika ada informasi penting)
   │   Menu → Pengumuman → [+ Buat Pengumuman]
   │   → Isi judul, konten, kategori, prioritas
   │   → Centang "Publikasikan sekarang" → Simpan
   │
   ▼
Awal Bulan — Proses Penggajian (dilakukan 1x per bulan)
   │   Menu → Payroll
   │   → Buat Periode Baru (misal: Maret 2026)
   │   → Klik [Proses] → engine hitung otomatis semua slip
   │   → Edit slip individual jika ada bonus/potongan khusus
   │   → Klik [Selesaikan] → semua slip jadi "final"
   │   → Distribusikan slip ke pegawai
   │
   ▼
17:00 — Logout
       Klik nama profil → [Keluar]
```

---

## A3. Skenario Harian — Pengajar / Ustadz

Pengajar melakukan absensi mandiri, mengajukan tukar jam, dan melihat slip gaji. Tidak bisa mengelola data pegawai lain.

```
07:00 — Login ke sistem
   │   Buka /login → masukkan username/password
   │   → Diarahkan ke /dashboard (versi pegawai)
   │
   ▼
07:05 — Lihat Dashboard Pribadi
   │   Ditampilkan:
   │   ✓ Jadwal mengajar hari ini (jam & kelas)
   │   ✓ Status kehadiran bulan ini (hadir/izin/sakit/alpa)
   │   ✓ Sisa jatah cuti
   │   ✓ Pengumuman terbaru dari pesantren
   │
   ▼
07:10 — Lakukan Check-In (Absensi Masuk)
   │   Menu → Kehadiran & Izin
   │   → Halaman menampilkan PETA (Leaflet) dengan:
   │       - Marker hijau: lokasi-lokasi absen terdaftar
   │       - Titik biru: posisi GPS saya saat ini
   │       - Badge status: "Dalam Jangkauan" (hijau) atau
   │                       "Di Luar Jangkauan" (merah)
   │   → Jika dalam jangkauan → Klik [Check In]
   │   → Browser meminta izin GPS → Klik "Izinkan"
   │   → Sistem memvalidasi GPS di server
   │   → Muncul notifikasi: "Check-in berhasil pukul 07:12 WIB"
   │
   ▼
08:00 — Lihat Jadwal Mengajar Saya
   │   Menu → Jadwal Mengajar
   │   → Tampil tabel jadwal mingguan milik saya
   │   → Lihat: hari, jam, mata pelajaran, kelas
   │
   ▼
   (... mengajar seharian ...)
   │
   ▼
12:00 — (Opsional) Ajukan Tukar Jam
   │   Jika berhalangan mengajar sesi tertentu:
   │   Menu → Tukar Jam Saya → [+ Ajukan Tukar Jam]
   │   → Pilih jadwal yang ingin ditukar
   │   → Pilih tanggal penukaran
   │   → Pilih pengajar pengganti (dari daftar pengajar aktif)
   │   → Isi alasan → Kirim
   │   → Status: "Menunggu" (menunggu persetujuan admin)
   │
   ▼
16:00 — Lakukan Check-Out (Absensi Pulang)
   │   Menu → Kehadiran & Izin
   │   → Klik [Check Out]
   │   → GPS divalidasi lagi
   │   → "Check-out berhasil pukul 16:03 WIB"
   │
   ▼
16:05 — (Opsional) Ajukan Izin untuk Hari Lain
   │   Jika besok ada keperluan:
   │   Menu → Kehadiran & Izin → [Ajukan Izin]
   │   → Pilih jenis: Izin / Sakit / Cuti
   │   → Isi alasan dan tanggal
   │   → Klik [Kirim Pengajuan]
   │   → Status: "Menunggu" (menunggu persetujuan admin)
   │
   ▼
Awal Bulan — Lihat Slip Gaji
   │   Menu → Slip Gaji Saya
   │   → Lihat daftar periode yang tersedia
   │   → Klik periode untuk melihat detail slip:
   │       - Gaji pokok / honor mengajar / gaji harian
   │       - Tunjangan transport & makan
   │       - Bonus tahfidz & pendapatan lain
   │       - Potongan (infaq, BPJS, koperasi)
   │       - Total gaji bersih
   │
   ▼
17:00 — Logout
```

---

## A4. Skenario Harian — Staf HRD

Staf HRD fokus pada administrasi kepegawaian, absensi, pengelolaan cuti, dan payroll.

```
08:00 — Login → Dashboard
   │   Lihat ringkasan kehadiran hari ini (jika punya akses dashboard_admin)
   │
   ▼
08:10 — Rekap Kehadiran Harian
   │   Menu → Kehadiran & Izin
   │   → Cek siapa yang belum absen
   │   → Konfirmasi ke pegawai yang bersangkutan
   │   → Input manual jika diperlukan (pilih status, isi jam)
   │
   ▼
09:00 — Proses Pengajuan Izin / Cuti
   │   Menu → Kehadiran & Izin → tab Pengajuan
   │   → Tinjau setiap pengajuan:
   │       - Lihat: nama, jenis izin, alasan, tanggal
   │       - Klik [Setujui] atau [Tolak]
   │
   ▼
10:00 — Update Data Pegawai (jika ada perubahan)
   │   Menu → Manajemen Pegawai
   │   → Cari pegawai → [Edit]
   │   → Update: jabatan, unit kerja, status (aktif/cuti/nonaktif)
   │   → Update tipe pegawai / gaji / rate jika ada perubahan
   │   → Update saldo cuti jika perlu
   │
   ▼
11:00 — Tambah Pegawai Baru (jika ada rekrutmen)
   │   Menu → Manajemen Pegawai → [+ Tambah Pegawai]
   │   → Isi semua data → Assign role → Simpan
   │
   ▼
Awal Bulan — Kelola Payroll
   │   Menu → Payroll
   │   → Buat periode baru untuk bulan berjalan
   │   → Klik [Proses] → engine hitung otomatis
   │   → Review setiap slip: cek komponen honorer, tetap, harian
   │   → Edit slip jika ada bonus tahfidz atau potongan khusus
   │   → Finalisasi setelah semua slip diverifikasi
   │
   ▼
14:00 — Cek Laporan Kehadiran Bulanan
   │   Menu → Laporan
   │   → Filter per unit kerja jika perlu
   │   → Lihat persentase kehadiran per pegawai
   │
   ▼
17:00 — Logout
```

---

## A5. Skenario Harian — Pengurus Akademik

Pengurus Akademik fokus pada jadwal, kehadiran ustadz, dan pengelolaan tukar jam.

```
08:00 — Login → Dashboard
   │
   ▼
08:10 — Kelola Jadwal Mengajar
   │   Menu → Jadwal Mengajar
   │   → Lihat grid jadwal mingguan semua kelas
   │   → Jika ada perubahan:
   │       - [+ Tambah Sesi] → pilih ustadz, mapel, kelas, hari, jam
   │       - [Hapus] sesi yang sudah tidak aktif
   │   → Pantau beban mengajar per ustadz (workload)
   │
   ▼
09:00 — Kelola Tukar Jam
   │   Menu → Tukar Jam Mengajar
   │   → Lihat semua request tukar jam yang masuk
   │   → Review request "menunggu":
   │       - Cek kesesuaian jadwal dan pengganti
   │       - Klik [Setujui] → log payroll dibuat otomatis
   │       - Klik [Tolak] → isi catatan alasan
   │   → Atau tambah tukar jam langsung (jika sudah dikoordinasi manual)
   │
   ▼
10:00 — Pantau Kehadiran Ustadz (jika ada izin)
   │   Menu → Kehadiran & Izin
   │   → Lihat siapa yang tidak hadir hari ini
   │   → Koordinasi penggantian mengajar jika diperlukan
   │
   ▼
17:00 — Logout
```

---

## A6. Skenario Harian — Bendahara Pondok

Bendahara membaca laporan, kehadiran, dan slip gaji untuk keperluan pencairan.

```
Awal Bulan (tanggal 1-5):

08:00 — Login → Dashboard
   │
   ▼
08:10 — Cek Status Payroll Bulan Ini
   │   Menu → Payroll
   │   → Lihat daftar periode payroll
   │   → Cek apakah periode bulan ini sudah "selesai"
   │   → Jika sudah selesai → semua slip siap dibayarkan
   │
   ▼
08:30 — Review Slip Gaji Per Pegawai
   │   Menu → Payroll → klik periode bulan ini
   │   → Lihat tabel semua slip: nama, tipe, gaji bersih
   │   → Pastikan tidak ada anomali (gaji 0, potongan berlebihan, dll)
   │
   ▼
09:00 — Buka Laporan Kehadiran Bulan Lalu
   │   Menu → Laporan
   │   → Pilih: Bulan (bulan lalu), Tahun
   │   → Lihat tabel: setiap pegawai + jumlah hari hadir
   │   → Lihat persentase kehadiran → data pendukung penggajian
   │
   ▼
09:30 — Filter per Unit Kerja (jika diperlukan)
   │   → Filter: Kesantrian / Madrasah / Administrasi / Keuangan
   │   → Lihat distribusi kehadiran per unit
   │
   ▼
Logout
```

---

## A7. Alur Lengkap: Pengajuan Izin sampai Selesai

Ini adalah alur **end-to-end** yang melibatkan dua pihak: pegawai dan admin.

```
╔══════════════════════════════════════════════════════════════════╗
║              ALUR PENGAJUAN IZIN / CUTI PEGAWAI                 ║
╚══════════════════════════════════════════════════════════════════╝

HARI H-1 (Pegawai mengajukan izin):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
[PEGAWAI] Login → Menu Kehadiran & Izin
    │
    ▼
[PEGAWAI] Klik tab "Riwayat Izin" → [Ajukan Izin/Cuti]
    │
    ▼
[PEGAWAI] Isi formulir:
    │   ┌────────────────────────────────┐
    │   │ Jenis  : [Izin ▼]              │
    │   │ Alasan : Keperluan keluarga     │
    │   │ Dari   : 27 Maret 2026         │
    │   │ Sampai : 27 Maret 2026         │
    │   └────────────────────────────────┘
    │
    ▼
[PEGAWAI] Klik [Kirim Pengajuan]
    │
    ▼
[SISTEM] Buat record Leave dengan:
    │   leave_code = "LV-012" (auto-generate)
    │   status     = "menunggu"
    │
    ▼
[PEGAWAI] Melihat status di riwayat izin: 🟡 "Menunggu"
    │   (Bisa dibatalkan selama masih "Menunggu")


HARI H (Admin memproses):
━━━━━━━━━━━━━━━━━━━━━━━━
[ADMIN] Login → Menu Kehadiran & Izin
    │
    ▼
[ADMIN] Lihat panel "Pengajuan Menunggu"
    │   Tampil: Nama Pegawai | Jenis | Alasan | Tanggal | Aksi
    │
    ├─── Klik [✓ Setujui]
    │       └─ status → "disetujui"
    │          approved_by = admin_id
    │          approved_at = sekarang
    │
    └─── Klik [✗ Tolak] → modal → isi alasan
            └─ status → "ditolak"
               rejection_reason = "..."


[PEGAWAI] Melihat status berubah:
    ✅ "Disetujui" (hijau)  → tidak perlu hadir pada tanggal tersebut
    ❌ "Ditolak" (merah)    → baca alasan penolakan → ajukan ulang atau hadir
```

---

## A8. Alur Lengkap: Absensi GPS Harian

Alur absensi mandiri setiap hari kerja dari perspektif pegawai.

```
╔══════════════════════════════════════════════════════════════════╗
║              ALUR ABSENSI GPS HARIAN PEGAWAI                    ║
╚══════════════════════════════════════════════════════════════════╝

PAGI — CHECK IN:
━━━━━━━━━━━━━━━
[PEGAWAI] Tiba di pesantren
    │
    ▼
[PEGAWAI] Buka browser → Login → Menu Kehadiran & Izin
    │
    ▼
[SISTEM] Halaman dimuat:
    │   → Leaflet map tampil
    │   → Marker hijau ⬤ = lokasi-lokasi absen pesantren
    │   → detectGPS() berjalan otomatis di background
    │
    ▼
[BROWSER] Minta izin akses lokasi GPS
    │   → Pegawai klik [Izinkan]
    │
    ▼
[SISTEM] Titik biru ● muncul di peta = posisi pegawai
    │
    ├── Dalam radius lokasi absen:
    │       Badge → 🟢 "Dalam Jangkauan"
    │       Tombol [Check In] aktif
    │
    └── Di luar radius:
            Badge → 🔴 "Di Luar Jangkauan"
            Tombol [Check In] tetap ada tapi akan ditolak server
    │
    ▼
[PEGAWAI] Klik [Check In]
    │
    ▼
[JS] submitWithGPS('checkin'):
    │   1. Ambil koordinat GPS terbaru
    │   2. Isi hidden input: latitude, longitude
    │   3. Submit form POST ke /my-attendance/check-in
    │
    ▼
[SERVER] Validasi ulang GPS di server:
    │   → Loop setiap AttendanceLocation aktif
    │   → Hitung jarak Haversine (server-side, tidak bisa dimanipulasi)
    │
    ├── Dalam radius → Catat attendance:
    │       date       = hari ini
    │       check_in   = 07:12:34
    │       status     = hadir
    │       location   = "Gedung Utama"
    │       latitude   = -6.1234567
    │       longitude  = 106.1234567
    │
    └── Di luar radius → Error:
            "Anda berada di luar jangkauan lokasi absen..."
    │
    ▼
[PEGAWAI] Notifikasi sukses:
    │   ✅ "Check-in berhasil pada 07:12 WIB di Gedung Utama"
    │
    ▼
Pegawai mulai beraktivitas...


SORE — CHECK OUT:
━━━━━━━━━━━━━━━━
[PEGAWAI] Selesai bekerja → Buka halaman Kehadiran & Izin
    │
    ▼
[SISTEM] Tampil: sudah check-in pukul 07:12, belum check-out
    │   Tombol [Check Out] aktif
    │
    ▼
[PEGAWAI] Klik [Check Out]
    │
    ▼
[JS] submitWithGPS('checkout') → ambil GPS → submit POST
    │
    ▼
[SERVER] Update attendance:
    │   check_out = 16:05:22
    │
    ▼
[PEGAWAI] ✅ "Check-out berhasil pada 16:05 WIB"
    │
    ▼
Data hari ini tersimpan:
    ┌─────────────────────────────────────┐
    │ Tanggal  : 26 Maret 2026           │
    │ Check-In : 07:12                   │
    │ Check-Out: 16:05                   │
    │ Status   : Hadir ✓                 │
    │ Lokasi   : Gedung Utama            │
    └─────────────────────────────────────┘
```

---

## A9. Alur Lengkap: Tukar Jam Mengajar

### A9.1 Pengajar Mengajukan Tukar Jam

```
Ustadz Rasyid tidak bisa mengajar Rabu 08:00 (kelas B4)
  └─► Login → /my-swaps → klik "Ajukan Tukar Jam"

  Form berisi:
    - Pilih jadwal sendiri yang ingin ditukar (ScheduleSession miliknya)
    - Tanggal pelaksanaan (swap_date)
    - Pilih pengajar pengganti (hanya pengajar is_teacher = true)
    - Alasan pengajuan

POST /my-swaps
  └─► Employee\SessionSwapController::store()
        ├─ Validasi: schedule_session_id, swap_date, substitute_employee_id, reason
        ├─ Pastikan schedule milik auth employee
        ├─ SessionSwap::create([
        │      swap_code = 'SWP-' + 4 digit random (auto-generated),
        │      requester_employee_id, substitute_employee_id,
        │      schedule_session_id, swap_date, reason,
        │      status = 'menunggu'
        │  ])
        └─ redirect my-swaps.index + flash success
```

### A9.2 Admin Meninjau & Menyetujui

```
Admin login → /session-swaps
  └─► Tabel semua pengajuan swap dengan status

POST /session-swaps/{swap}/approve
  └─► Admin\SessionSwapController::approve()
        ├─ Cek swap->isPending() → error jika bukan 'menunggu'
        ├─ $swap->update(['status' => 'disetujui'])
        └─ createSwapPayrollLogs($swap->fresh())
              ├─ Cari PayrollPeriod yang:
              │    status != 'selesai' AND
              │    period_start <= swap_date <= period_end
              │
              ├─ Jika ditemukan:
              │    ├─ SwapPayrollLog::firstOrCreate(
              │    │      [period_id, employee_id=requester, type='deducted'],
              │    │      [hours_deducted = durasi sesi dalam jam]
              │    │  )
              │    └─ SwapPayrollLog::firstOrCreate(
              │           [period_id, employee_id=substitute, type='added'],
              │           [hours_added = durasi sesi dalam jam]
              │       )
              └─ Jika tidak ada periode aktif → skip (tidak log)

POST /session-swaps/{swap}/reject
  └─► Admin\SessionSwapController::reject()
        ├─ Cek swap->isPending()
        └─ $swap->update(['status' => 'ditolak'])
```

### A9.3 Admin Buat Langsung (Bypass)

```
POST /session-swaps  (admin create)
  └─► Admin\SessionSwapController::store()
        ├─ Role admin: status langsung = 'disetujui'
        ├─ SessionSwap::create([...status='disetujui'...])
        └─ createSwapPayrollLogs($swap)  ← langsung dieksekusi
```

### A9.4 Efek ke Penggajian

```
Setelah swap disetujui → SwapPayrollLog tercatat:
  ┌─────────────────────────────────────────────────────┐
  │ period_id: 3  | employee: Rasyid | hours_deducted: 2│
  │ period_id: 3  | employee: Hendra | hours_added:    2│
  └─────────────────────────────────────────────────────┘

Saat PayrollEngine::calculate(Hendra, period):
  ├─ countTeachingHours() → jam dari jadwal reguler
  ├─ getSwapHours()       → hours_added dari SwapPayrollLog (+2)
  └─ Total jam = reguler + swap_jam_added
       ├─ Hendra dapat bayar LEBIH (ngajar tambah 2 jam)
       └─ Rasyid dapat bayar KURANG (jam terpotong 2)
```

**Status Lifecycle Tukar Jam:**
```
menunggu → disetujui (+ createSwapPayrollLogs)
         → ditolak
```

---

## A10. Alur Lengkap: Proses Penggajian Bulanan

### A10.1 Bendahara / Admin Buat Periode Gaji

```
Awal bulan April → Admin login → /payroll → klik "Buat Periode Baru"

POST /payroll/periods
  └─► Admin\PayrollController::storePeriod()
        ├─ Validasi: period_name, period_start, period_end
        ├─ PayrollPeriod::create([
        │      name = 'April 2026',
        │      period_start = '2026-03-26',
        │      period_end   = '2026-04-25',
        │      status = 'draft'
        │  ])
        └─ redirect payroll.showPeriod
```

### A10.2 Proses Engine Penggajian

```
Admin klik "Proses Penggajian"

POST /payroll/periods/{period}/process
  └─► Admin\PayrollController::process()
        ├─ PayrollEngine::processAll($period)
        │    └─ Loop semua Employee aktif:
        │         ├─ PayrollEngine::calculate($employee, $period)
        │         │    │
        │         │    ├─ [TETAP] employment_type = 'tetap'
        │         │    │    └─ base_salary = monthly_salary
        │         │    │
        │         │    ├─ [HONORER] employment_type = 'honorer'
        │         │    │    ├─ teaching_hours = countTeachingHours()
        │         │    │    │    (weekly_hours × weeks_in_period)
        │         │    │    ├─ swap_hours_added   = getSwapHours() hours_added
        │         │    │    ├─ swap_hours_deducted = getSwapHours() hours_deducted
        │         │    │    ├─ total_hours = teaching + added - deducted
        │         │    │    └─ base_salary = total_hours × hourly_rate (setting)
        │         │    │
        │         │    ├─ [HARIAN] employment_type = 'harian'
        │         │    │    ├─ work_days = countWorkingDays()
        │         │    │    │    (Attendance status='hadir' dalam period)
        │         │    │    └─ base_salary = work_days × daily_rate
        │         │    │
        │         │    ├─ Tunjangan dari PayrollSetting:
        │         │    │    ├─ transport_allowance (300.000)
        │         │    │    └─ meal_allowance (200.000)
        │         │    │
        │         │    ├─ Potongan dari PayrollSetting:
        │         │    │    ├─ infaq (150.000)
        │         │    │    ├─ bpjs_health (50.000)
        │         │    │    ├─ bpjs_employment (25.000)
        │         │    │    └─ koperasi (50.000)
        │         │    │
        │         │    ├─ gross_salary = base + transport + meal
        │         │    ├─ total_deduction = infaq + bpjs_h + bpjs_e + koperasi
        │         │    ├─ net_salary = gross - total_deduction
        │         │    │
        │         │    └─ PayrollEntry::updateOrCreate(
        │         │           [period_id, employee_id],
        │         │           [...semua field...status='draft']
        │         │       )
        │         │
        │         └─ Skip entry yang sudah status='paid'
        │
        └─ $period->update(['status' => 'proses'])
             redirect ke showPeriod
```

### A10.3 Review & Edit Manual Slip

```
GET /payroll/periods/{period}
  └─► showPeriod() → daftar semua PayrollEntry + total agregat

Admin ingin koreksi slip Rasyid:
  → Klik edit icon → modal Alpine.js terbuka
  → Edit: transport_allowance, adjustment_amount, adjustment_note
  → Klik "Simpan"

PUT /payroll/entries/{entry}
  └─► Admin\PayrollController::updateEntry()
        ├─ Validasi field allowance/deduction/adjustment
        ├─ Recalculate:
        │    gross = base + transport + meal + adjustment_amount
        │    total_deduction = infaq + bpjs + koperasi
        │    net = gross - total_deduction
        └─ $entry->save()
```

### A10.4 Finalisasi & Distribusi Slip

```
Admin klik "Finalisasi"

POST /payroll/periods/{period}/finalize
  └─► finalize()
        ├─ Update semua entries status='draft' → 'final'
        └─ $period->update(['status' => 'selesai'])

Status Lifecycle:
  PayrollPeriod:  draft → proses → selesai
  PayrollEntry:   draft → final  → paid
```

### A10.5 Pengajar Lihat Slip Gaji

```
Pengajar login → /my-payroll

GET /my-payroll
  └─► Employee\PayrollController::index()
        ├─ $entries = PayrollEntry milik employee ini
        │    status IN (final, paid) → yang sudah final saja
        └─ view('employee.payroll.index')

GET /my-payroll/{entry}
  └─► Employee\PayrollController::show()
        ├─ Pastikan entry->employee_id === auth employee
        └─ view('employee.payroll.show') → detail slip lengkap
```

---

# BAGIAN B — FLOW TEKNIS (KODE PROGRAM)

---

---

## 1. Gambaran Umum Sistem

HRIS PPTQ adalah sistem informasi manajemen sumber daya manusia yang dirancang khusus untuk lingkungan pondok pesantren tahfidz. Sistem mengelola:

- Data pegawai (ustadz, ustadzah, staf) dengan 3 tipe kepegawaian: tetap, honorer, harian
- Jadwal mengajar per sesi dengan grid mingguan
- Absensi harian dengan validasi GPS (geo-fencing Haversine)
- **Tukar jam mengajar** antar pengajar dengan alur persetujuan admin
- Pengajuan dan persetujuan izin/cuti
- **Penggajian otomatis** berdasarkan tipe kepegawaian + data kehadiran + tukar jam
- Laporan strategis kehadiran
- Pengumuman internal
- Manajemen user & role berbasis permission dengan flag `is_teacher`

### Stack Teknologi

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13.2 / PHP 8.3 |
| Frontend | Blade + Alpine.js (modals) + Leaflet.js (GPS maps) + Vite |
| Database | MySQL (Laragon, Windows) |
| Auth | Session-based (Laravel built-in) |
| Maps | Leaflet.js + Nominatim (geocoding) |
| Charts | Chart.js (dashboard) |

### Prinsip Desain Utama

```
Satu URL → akses dikontrol oleh permission modul
(bukan dua URL terpisah /admin/* dan /employee/*)
```

Artinya, URL seperti `/attendance` dan `/my-attendance` dijaga oleh middleware `module:presensi_kehadiran,create` dan `module:presensi_kehadiran`, sehingga satu user yang sama bisa mengakses URL yang tepat sesuai perannya.

---

## 2. Arsitektur Database

### Tabel Utama

```
users
  ├── id, name, email, username, nip, phone, avatar
  ├── password (bcrypt), is_active, last_login_at
  └── relasi: roles (many-to-many), employee (one-to-one)

roles
  ├── id, name, slug, description
  ├── bypass_approval (boolean)  ← persetujuan izin otomatis
  ├── is_teacher (boolean)       ← flag sebagai pengajar (untuk tukar jam)
  └── relasi: permissions (many-to-many), users (many-to-many)

permissions
  ├── id, module, action
  └── unique(module, action)

PIVOT: role_user        → users ↔ roles
PIVOT: permission_role  → roles ↔ permissions

employees
  ├── id, user_id (FK → users)
  ├── nik, full_name, gender, place_of_birth, date_of_birth, address
  ├── role_type (ustadz | ustadzah | staf)
  ├── position, unit_kerja, education_level, education_institution
  ├── join_date, end_date, status (aktif | cuti | nonaktif)
  ├── leave_balance, photo
  ├── employment_type (tetap | honorer | harian)  ← tipe kepegawaian
  ├── monthly_salary   ← gaji pokok bulanan (untuk tipe tetap)
  ├── hourly_rate      ← tarif per jam mengajar (untuk tipe honorer)
  └── daily_rate       ← tarif per hari hadir (untuk tipe harian)

  Computed Attributes (tidak disimpan di DB):
    ├── years_of_service         ← selisih join_date dengan today (tahun)
    ├── weekly_teaching_hours    ← total jam jadwal per minggu
    ├── attendance_percentage    ← % hadir 30 hari terakhir
    ├── employment_type_label    ← label lokalisasi employment_type
    ├── role_type_label          ← label lokalisasi role_type
    └── status_badge             ← warna badge HTML sesuai status

  Relations:
    ├── payrollEntries()    → PayrollEntry (1:M)
    ├── swapsAsRequester()  → SessionSwap (1:M)
    └── swapsAsSubstitute() → SessionSwap (1:M)

  Helpers: isTeacher(), isHonorer(), isTetap(), isHarian()

schedule_sessions
  ├── id, employee_id (FK), subject_id (FK), class_room_id (FK)
  ├── day_of_week, start_time, end_time
  ├── semester, academic_year, is_active
  └── relasi: employee, subject, classRoom

attendances
  ├── id, employee_id (FK), date
  ├── check_in, check_out
  ├── status (hadir | izin | sakit | alpa | cuti)
  ├── location, latitude, longitude, notes
  └── unique(employee_id, date)

attendance_locations
  ├── id, name, address
  ├── latitude, longitude, radius_meters
  ├── is_active, notes
  └── (digunakan untuk geo-fencing GPS)

leaves
  ├── id, employee_id (FK), leave_code
  ├── type (izin | sakit | cuti_tahunan | dll)
  ├── reason, start_date, end_date
  ├── status (menunggu | disetujui | ditolak)
  └── approved_by, approved_at, rejection_reason

session_swaps                       ← MODUL TUKAR JAM
  ├── id, swap_code (auto: SWP-XXXX)
  ├── requester_employee_id (FK → employees)  ← pengajar yang minta tukar
  ├── substitute_employee_id (FK → employees) ← pengajar pengganti
  ├── schedule_session_id (FK → schedule_sessions)
  ├── swap_date (date)   ← tanggal pelaksanaan tukar jam
  ├── reason
  └── status (menunggu | disetujui | ditolak)

  Helpers: isPending(), isApproved(), isRejected()

swap_payroll_logs                   ← LOG EFEK TUKAR JAM KE GAJI
  ├── id, payroll_period_id (FK → payroll_periods)
  ├── employee_id (FK → employees)
  ├── session_swap_id (FK → session_swaps)
  ├── hours_added    ← jam tambahan untuk pengganti
  ├── hours_deducted ← jam potongan untuk yang ditukar
  └── unique(payroll_period_id, employee_id, session_swap_id)

payroll_settings                    ← KONFIGURASI PENGGAJIAN
  ├── id, key (string, unique)
  ├── value, description
  └── Keys: hourly_rate, transport_allowance, meal_allowance,
             infaq, bpjs_health, bpjs_employment, koperasi,
             payroll_day, period_start_day

payroll_periods                     ← PERIODE GAJI BULANAN
  ├── id, name (e.g. 'April 2026')
  ├── period_start, period_end (date)
  └── status (draft | proses | selesai)

payroll_entries                     ← SLIP GAJI PER PEGAWAI
  ├── id, payroll_period_id (FK), employee_id (FK)
  ├── employment_type_snapshot       ← snapshot tipe saat dihitung
  ├── base_salary                    ← gaji pokok terhitung
  ├── teaching_hours, swap_hours_added, swap_hours_deducted
  ├── working_days                   ← hari hadir (untuk tipe harian)
  ├── transport_allowance, meal_allowance
  ├── adjustment_amount, adjustment_note  ← koreksi manual admin
  ├── gross_salary                   ← base + tunjangan + adjustment
  ├── infaq, bpjs_health, bpjs_employment, koperasi
  ├── total_deduction
  ├── net_salary                     ← gross - total_deduction
  └── status (draft | final | paid)

announcements
  ├── id, title, content, category, priority
  ├── created_by (FK → users), is_published, published_at
  └── relasi: author (user)

subjects, class_rooms   → master data untuk jadwal
employee_documents      → dokumen terlampir per pegawai
```

---

## 3. Sistem Role & Permission

### Role yang Tersedia

| Role | Slug | is_teacher | bypass_approval | Akses Utama |
|------|------|:----------:|:---------------:|-------------|
| Administrator Utama | `administrator-utama` | ✗ | ✗ | Semua modul, semua aksi |
| Pengurus Akademik | `pengurus-akademik` | ✗ | ✗ | Jadwal, Presensi (CRUD), Tukar Jam, Pegawai (read) |
| Staf HRD | `staf-hrd` | ✗ | ✗ | Pegawai, Presensi, Izin/Cuti, Laporan, Payroll |
| Bendahara Pondok | `bendahara-pondok` | ✗ | ✗ | Laporan & Presensi & Payroll (read only) |
| Pengajar | `pengajar` | ✓ | ✗ | Jadwal, Presensi, Tukar Jam, Slip Gaji (read) |

> **`is_teacher = true`** pada role menandai bahwa user dengan role tersebut dapat menjadi **pengajar pengganti** dalam sistem tukar jam. Daftar calon pengganti difilter berdasarkan flag ini.

### Modul & Aksi Permission (12 Modul)

```
Module               | read | create | update | delete
---------------------|------|--------|--------|-------
dashboard            |  ✓   |        |        |
dashboard_admin      |  ✓   |        |        |
manajemen_pegawai    |  ✓   |   ✓    |   ✓    |   ✓
jadwal_tugas         |  ✓   |   ✓    |   ✓    |   ✓
tukar_jam            |  ✓   |   ✓    |   ✓    |   ✓
presensi_kehadiran   |  ✓   |   ✓    |   ✓    |   ✓
izin_cuti            |  ✓   |   ✓    |   ✓    |   ✓
payroll              |  ✓   |   ✓    |   ✓    |   ✓
laporan_strategis    |  ✓   |   ✓    |   ✓    |   ✓
pengumuman           |  ✓   |   ✓    |   ✓    |   ✓
manajemen_user       |  ✓   |   ✓    |   ✓    |   ✓
manajemen_role       |  ✓   |   ✓    |   ✓    |   ✓
```

Total: **12 modul × 4 aksi = 48 permission** (dibuat via `firstOrCreate` di seeder)

### Permission Pengajar (Contoh)

```
Pengajar (is_teacher=true):
  ├── dashboard:read
  ├── jadwal_tugas:read
  ├── presensi_kehadiran:read
  ├── tukar_jam:read
  ├── tukar_jam:create     ← boleh ajukan tukar jam
  └── payroll:read         ← boleh lihat slip gaji sendiri
```

### Cara Kerja Permission Check

```php
// Di User model:
public function hasPermission(string $module, string $action): bool
{
    return $this->roles()
        ->whereHas('permissions', function ($q) use ($module, $action) {
            $q->where('module', $module)->where('action', $action);
        })->exists();
}

public function canAccessModule(string $module): bool
{
    return $this->hasPermission($module, 'read');
}
```

Permission dicek melalui relasi `User → role_user → roles → permission_role → permissions`. Tidak ada caching — setiap request melakukan query ke database.

---

## 4. Flow Autentikasi (Login / Logout)

### 4.1 Menampilkan Halaman Login

```
Browser GET /login
    └─► LoginController::showLoginForm()
            ├─ Cek Auth::check() → jika sudah login, redirect ke /dashboard
            ├─ Jika ENV=local/development:
            │    └─ Query semua Role dengan users aktif
            │         → buat array $devAccounts (role + login + has_user)
            └─ return view('auth.login', compact('devAccounts'))
```

**Dev Autofill Panel** (hanya di local env):
- Role yang punya user aktif → tombol amber yang bisa diklik, isi otomatis form login
- Role tanpa user → kartu abu-abu dengan tulisan "Belum ada user"
- JS `devFill(login, password)` mengisi input + animasi flash hijau

### 4.2 Proses Login

```
Browser POST /login (login, password, remember)
    └─► LoginController::login()
            ├─ Validasi: login required, password required
            ├─ Deteksi field: email vs username (filter_var FILTER_VALIDATE_EMAIL)
            ├─ Auth::attempt([field => value, 'is_active' => true], remember)
            │    ├─ GAGAL → back() + withErrors('login: kredensial tidak valid')
            │    └─ BERHASIL:
            │         ├─ session()->regenerate()
            │         ├─ User::update(['last_login_at' => now()])
            │         └─ redirectBasedOnRole() → redirect('/dashboard')
            └─ Semua role diarahkan ke /dashboard (konten disesuaikan)
```

### 4.3 Logout

```
Browser POST /logout
    └─► LoginController::logout()
            ├─ Auth::logout()
            ├─ session()->invalidate()
            ├─ session()->regenerateToken()
            └─ redirect()->route('portal')  [→ GET /login]
```

---

## 5. Flow Dashboard

```
Browser GET /dashboard  [middleware: auth]
    └─► DashboardController::index()
            ├─ $user = auth()->user()
            ├─ $employee = $user->employee  (bisa null jika user tanpa data pegawai)
            │
            ├─ DATA UNTUK SEMUA USER (jika punya employee record):
            │    ├─ $todaySchedules  → ScheduleSession hari ini untuk employee ini
            │    ├─ $attendance      → Attendance hari ini
            │    ├─ $weeklyHours     → computed attr: total jam mengajar/minggu
            │    ├─ $leaveBalance    → sisa jatah cuti
            │    └─ $monthlyStats    → {hadir, izin, sakit, alpa} bulan ini
            │
            ├─ $announcements → 3 pengumuman terbaru (published)
            │
            └─ DATA ADMIN (jika canAccessModule('dashboard_admin')):
                 ├─ $adminStats['totalEmployees']
                 ├─ $adminStats['todayPresent'] + attendanceRate
                 ├─ $adminStats['pendingLeaves']
                 ├─ $adminStats['weeklyAttendance'] → data 7 hari terakhir
                 ├─ $adminStats['unitDistribution'] → count per unit_kerja
                 └─ $adminStats['latestAnnouncements'] → 4 pengumuman
```

**View `dashboard.blade.php`** merender dua bagian:
1. **Bagian employee**: kartu jadwal hari ini, statistik kehadiran bulan ini, tombol check-in/out yang redirect ke `/my-attendance`
2. **Bagian admin** (jika `$adminStats !== null`): grafik kehadiran mingguan (Chart.js), distribusi unit kerja, pengumuman, kartu statistik agregat

---

## 6. Flow Manajemen Pegawai

> Akses: `module:manajemen_pegawai` (Admin Utama, Staf HRD)

### 6.1 Daftar Pegawai

```
GET /employees
    └─► Admin\EmployeeController::index()
            ├─ Query Employee::with('user')
            ├─ Filter: ?search (nama/NIK), ?role_type, ?status
            ├─ Paginate 10 per halaman + withQueryString()
            ├─ $totalStats: {total, aktif, cuti, nonaktif}
            └─ view('admin.employees.index')
```

### 6.2 Tambah Pegawai

```
GET  /employees/create → form tambah + daftar Role
POST /employees
    └─► store()
            ├─ Validasi: full_name, username (unique), email (unique),
            │            password, nik (unique), gender, role_type,
            │            employment_type (tetap|honorer|harian),
            │            monthly_salary (jika tetap),
            │            hourly_rate (jika honorer),
            │            daily_rate (jika harian)
            ├─ User::create(...)          → buat akun login
            ├─ $user->roles()->attach()   → assign role
            ├─ Employee::create(...)      → buat data pegawai (user_id FK)
            └─ redirect employees.index + flash success
```

### 6.3 Edit & Hapus Pegawai

```
GET  /employees/{id}/edit → load Employee + User + Roles
PUT  /employees/{id}
    └─► update()
            ├─ Validasi field yang berubah (termasuk employment_type + rates)
            ├─ $user->update() + role sync
            └─ $employee->update()

DELETE /employees/{id}
    └─► destroy()
            ├─ $employee->delete() (cascade: attendances, leaves, schedules)
            └─ $user->delete()
```

### 6.4 Detail Pegawai

```
GET /employees/{id}
    └─► show()
            ├─ load: user, schedules (dengan subject+classRoom),
            │        attendances (30 hari terakhir), leaves, documents
            ├─ Computed Attributes (dari Employee model):
            │    ├─ years_of_service       → selisih join_date (tahun)
            │    ├─ weekly_teaching_hours  → total jam jadwal/minggu
            │    ├─ attendance_percentage  → % hadir 30 hari terakhir
            │    ├─ employment_type_label  → "Pegawai Tetap" / "Honorer" / "Harian"
            │    └─ status_badge          → HTML badge berwarna
            └─ view('admin.employees.show')
```

### 6.5 Tipe Kepegawaian & Penggajian

| Tipe | Field Gaji | Cara Hitung Gaji |
|------|-----------|-----------------|
| `tetap` | `monthly_salary` | Langsung digunakan sebagai base_salary |
| `honorer` | `hourly_rate` (dari PayrollSetting) | total_jam × hourly_rate |
| `harian` | `daily_rate` | hari_hadir × daily_rate |

---

## 7. Flow Jadwal Mengajar

### 7.1 Admin — Kelola Jadwal

> Akses: `module:jadwal_tugas,create`

```
GET /schedules
    └─► Admin\ScheduleController::index()
            ├─ $schedules → ScheduleSession aktif + relasi employee/subject/classRoom
            ├─ $grid      → array 2D [dayIndex][timeSlot] = [sessions]
            │               (untuk tampilan tabel grid mingguan)
            ├─ $workloads → beban jam mengajar per ustadz (sorted desc)
            └─ view('admin.schedules.index')

POST /schedules
    └─► store()
            ├─ Validasi: employee_id, subject_id, class_room_id,
            │            day_of_week, start_time, end_time
            └─ ScheduleSession::create()

DELETE /schedules/{id}
    └─► destroy() → soft-delete sesi jadwal
```

### 7.2 Pegawai — Lihat Jadwal Sendiri

> Akses: `module:jadwal_tugas` (read)

```
GET /my-schedule
    └─► Employee\ScheduleController::index()
            ├─ $employee = auth()->user()->employee
            ├─ $schedules → jadwal aktif milik employee ini
            ├─ $weekDates → tanggal Senin-Ahad minggu ini (Carbon)
            └─ view('employee.schedule.index')
```

---

## 8. Flow Absensi — Sisi Admin

> Akses: `module:presensi_kehadiran,create`

```
GET /attendance?date=YYYY-MM-DD
    └─► Admin\AttendanceController::index()
            ├─ $date → dari query string (default: hari ini)
            ├─ $employees → semua pegawai aktif + relasi attendance untuk $date
            ├─ $stats → {total, hadir, izin, alpa, belum_absen}
            ├─ $pendingLeaves → pengajuan izin/cuti yang statusnya 'menunggu'
            ├─ $attendances → records attendance untuk $date (untuk tabel detail)
            └─ view('admin.attendance.index')

POST /attendance
    └─► store()
            ├─ Validasi bulk: date, attendances[*].employee_id, status, check_in, check_out
            ├─ Loop tiap pegawai:
            │    └─ Attendance::updateOrCreate(
            │           ['employee_id', 'date'],
            │           [status, check_in, check_out, location]
            │       )
            └─ redirect attendance.index + flash success
```

**Persetujuan Izin oleh Admin:**

```
POST /attendance/leaves/{leave}/approve
    └─► approveLeave()
            └─ $leave->update([status='disetujui', approved_by, approved_at])

POST /attendance/leaves/{leave}/reject
    └─► rejectLeave()
            └─ $leave->update([status='ditolak', rejection_reason, ...])
```

---

## 9. Flow Absensi Mandiri — Sisi Pegawai (GPS)

> Akses: `module:presensi_kehadiran` (read)

### 9.1 Halaman Kehadiran Saya

```
GET /my-attendance
    └─► Employee\AttendanceController::index()
            ├─ $employee → auth user's employee record
            ├─ $todayAttendance      → attendance hari ini (bisa null)
            ├─ $attendanceHistory    → 30 records terakhir
            ├─ $leaveHistory         → semua pengajuan izin
            ├─ $leaveBalance         → sisa cuti
            ├─ $monthlyStats         → {hadir, izin, sakit, alpa} bulan ini
            ├─ $attendanceLocations  → lokasi-lokasi GPS aktif
            └─ view('employee.attendance.index')
```

**View** merender:
- **Peta Leaflet** dengan marker hijau untuk setiap lokasi terdaftar + lingkaran radius (dashed)
- **Titik biru** = posisi GPS user (via `navigator.geolocation`)
- **Badge GPS status**: `loading` → `within` / `outside` / `no-gps` / `no-location`
- **Tombol Check-In** (hanya muncul jika belum check-in hari ini)
- **Tombol Check-Out** (hanya muncul jika sudah check-in, belum check-out)

### 9.2 Proses Check-In

```
[Client JS: submitWithGPS('checkin')]
    ├─ navigator.geolocation.getCurrentPosition()
    │    ├─ SUCCESS → isi hidden input latitude + longitude → submit form
    │    └─ ERROR   → alert "GPS tidak tersedia" → submit tanpa koordinat
    │
POST /my-attendance/check-in (latitude, longitude)
    └─► Employee\AttendanceController::checkIn()
            ├─ $employee = auth()->user()->employee
            ├─ Cek apakah ada AttendanceLocation aktif
            │
            ├─ JIKA ada koordinat GPS:
            │    ├─ Loop setiap AttendanceLocation::active()
            │    ├─ $loc->isWithinRadius(lat, lng)
            │    │    ├─ TRUE  → $gpsValid = true, $locationName = nama lokasi
            │    │    └─ FALSE → lanjut ke lokasi berikutnya
            │    └─ Jika tidak ada yang match:
            │         └─ return back()->with('error', 'Di luar jangkauan...')
            │
            ├─ JIKA tidak ada koordinat:
            │    ├─ Jika ada lokasi terdaftar → error (GPS wajib)
            │    └─ Jika tidak ada lokasi → izinkan (fallback)
            │
            ├─ Attendance::firstOrCreate(
            │       ['employee_id', 'date' => today],
            │       [status='hadir', check_in=now(), location, lat, lng]
            │   )
            ├─ wasRecentlyCreated = true → sukses
            └─ wasRecentlyCreated = false → sudah absen hari ini (error)
```

**Formula Haversine** (di `AttendanceLocation::isWithinRadius`):

$$d = 2R \cdot \arctan\left(\sqrt{a}, \sqrt{1-a}\right)$$

di mana $a = \sin^2\!\frac{\Delta\phi}{2} + \cos\phi_1\cos\phi_2\sin^2\!\frac{\Delta\lambda}{2}$, $R = 6{,}371{,}000$ meter.

### 9.3 Proses Check-Out

```
POST /my-attendance/check-out
    └─► checkOut()
            ├─ Cari attendance hari ini milik employee
            ├─ Jika ada && check_out masih null
            │    └─ $attendance->update(['check_out' => now()])
            └─ Jika tidak ada atau sudah check-out → error
```

---

## 10. Flow Lokasi Absen (Geo-fencing)

> Akses: `module:presensi_kehadiran,create` (Admin)

```
GET /attendance-locations
    └─► Admin\AttendanceLocationController::index()
            ├─ $locations → semua AttendanceLocation, aktif duluan
            └─ view('admin.attendance-locations.index')
                 ├─ Peta Leaflet dengan semua lokasi (marker + circle radius)
                 ├─ Modal TAMBAH: form + mini-map + GPS search Nominatim
                 └─ Modal EDIT: form pre-filled + mini-map

POST /attendance-locations           → store() → validasi + create
PUT  /attendance-locations/{id}      → update() → validasi + update
DELETE /attendance-locations/{id}    → destroy() → delete
```

**Fitur GPS di Modal:**
1. **Search box** → debounce 400ms → fetch Nominatim API → dropdown hasil
2. **Tombol "Lokasi Saya"** → `navigator.geolocation` → isi lat/lng + geser marker
3. **Drag marker** di mini-map → update input lat/lng secara real-time

**Logika Geo-fencing saat Absen:**
```
AttendanceLocation::active() → loop → isWithinRadius(lat, lng)
    → distanceTo() pakai Haversine → bandingkan dengan radius_meters
```

---

## 11. Flow Pengajuan & Persetujuan Izin / Cuti

### 11.1 Pegawai Mengajukan Izin

```
GET  /my-attendance/leave/create → form pengajuan
POST /my-attendance/leave
    └─► Employee\AttendanceController::storeLeave()
            ├─ Validasi: type (izin/sakit/cuti), reason, start_date, end_date
            ├─ Leave::create([
            │      employee_id, leave_code (auto-generated),
            │      type, reason, start_date, end_date,
            │      status = 'menunggu'
            │  ])
            └─ redirect my-attendance.index + flash success

DELETE /my-attendance/leave/{leave}
    └─► cancelLeave()
            ├─ Cek status === 'menunggu' (tidak bisa batalkan yang sudah diproses)
            └─ $leave->delete()
```

### 11.2 Admin Memproses Izin

```
Di halaman /attendance (sisi admin):
    - Tabel pending leaves ditampilkan
    - Tombol "Setujui" → POST /attendance/leaves/{leave}/approve
    - Tombol "Tolak"   → POST /attendance/leaves/{leave}/reject (+ alasan)

approveLeave() → update status='disetujui', approved_by, approved_at
rejectLeave()  → update status='ditolak', rejection_reason
```

**Status Lifecycle:**
```
menunggu → disetujui
         → ditolak
```

---

## 12. Flow Laporan Strategis

> Akses: `module:laporan_strategis`

```
GET /reports?month=M&year=Y&unit=nama_unit
    └─► Admin\ReportController::index()
            ├─ Filter: bulan, tahun, unit_kerja
            ├─ $employees → pegawai aktif (filtered by unit)
            ├─ $employeeStats → per pegawai:
            │    {name, role_type, hadir, izin, sakit, alpa, percentage, workload}
            ├─ $summary:
            │    ├─ avg_attendance → rata-rata kehadiran bulan ini (%)
            │    ├─ work_days      → hari kerja dalam bulan
            │    ├─ total_leaves   → total izin/sakit/cuti
            │    └─ avg_workload   → rata-rata jam mengajar/minggu
            ├─ $statusDist    → distribusi status untuk doughnut chart
            ├─ $monthlyTrend  → tren kehadiran 6 bulan terakhir (line chart)
            └─ view('admin.reports.index')
```

View menampilkan:
- **Kartu ringkasan**: 4 metrik utama
- **Line chart**: tren kehadiran 6 bulan (Chart.js)
- **Doughnut chart**: distribusi status kehadiran
- **Tabel detail**: per pegawai dengan progress bar persentase kehadiran

---

## 13. Flow Manajemen Pengumuman

> Akses: `module:pengumuman`

```
GET /announcements
    ├─ Semua user dengan akses pengumuman (read) → lihat daftar
    └─ Admin (create/update/delete) → tombol tambah/edit/hapus muncul

POST /announcements       [module:pengumuman,create]
PUT  /announcements/{id}  [module:pengumuman,update]
DELETE /announcements/{id} [module:pengumuman,delete]
    └─► AnnouncementController
            ├─ Validasi: title, content, category, priority, is_published
            ├─ Simpan created_by = auth()->id()
            └─ published_at diisi jika is_published = true
```

---

## 14. Flow Manajemen User & Role

### 14.1 Manajemen User

> Akses: `module:manajemen_user`

```
GET  /users                         → daftar semua user
POST /users         [create]        → buat user baru
PUT  /users/{id}    [update]        → edit user (nama, email, role, status)
POST /users/{id}/reset-password     → reset password ke default
DELETE /users/{id}  [delete]        → nonaktifkan / hapus user
```

### 14.2 Manajemen Role

> Akses: `module:manajemen_role`

```
GET  /roles                  → daftar role + jumlah user + permission matrix
POST /roles         [create] → buat role baru + assign permissions
GET  /roles/{id}/edit        → form edit role
PUT  /roles/{id}    [update] → update nama/deskripsi + sync permissions
DELETE /roles/{id}  [delete] → hapus role (gagal jika masih ada user)
```

**Saat membuat/edit role:**
```
RoleController::store()/update()
    ├─ Role::create([
    │      name, slug=Str::slug(name), description,
    │      bypass_approval,   ← persetujuan izin otomatis
    │      is_teacher         ← tandai sebagai pengajar (untuk tukar jam)
    │  ])
    └─ $role->permissions()->sync($validated['permissions'])
       (sync: otomatis tambah yang baru, hapus yang dilepas)
```

---

## 15. Flow Profil Pegawai

> Akses: semua user yang sudah login

```
GET /profile
    └─► Employee\ProfileController::index()
            ├─ $user     = auth()->user()
            ├─ $employee = $user->employee (dengan relasi schedules, attendances)
            └─ view('employee.profile.index')

PUT /profile/password
    └─► updatePassword()
            ├─ Validasi: current_password, password (new), password_confirmation
            ├─ Hash::check(current_password, $user->password) → error jika salah
            └─ $user->update(['password' => Hash::make(new_password)])
```

---

## 16. Flow Tukar Jam Mengajar

> Modul: `tukar_jam` | Admin: `/session-swaps` | Pegawai: `/my-swaps`

### 16.1 Pengajar Ajukan Tukar Jam

```
GET /my-swaps                      [module:tukar_jam]
    └─► Employee\SessionSwapController::index()
            ├─ $swaps     → semua SessionSwap milik employee ini (requester/substitute)
            ├─ $schedules → jadwal aktif milik employee ini (untuk dropdown)
            └─ $otherTeachers → Employee yang role-nya memiliki is_teacher=true
                                 (Role::where('is_teacher', true)->pluck('id'))
                                 dikecualikan diri sendiri

POST /my-swaps                     [module:tukar_jam,create]
    └─► Employee\SessionSwapController::store()
            ├─ Validasi:
            │    - schedule_session_id (harus milik auth employee, is_active=true)
            │    - swap_date (required, date)
            │    - substitute_employee_id (required, exists:employees)
            │    - reason (required, string)
            ├─ SessionSwap::create([
            │      swap_code        = 'SWP-' + Str::upper(Str::random(4)),
            │      requester_employee_id  = auth employee,
            │      substitute_employee_id = validated,
            │      schedule_session_id    = validated,
            │      swap_date, reason,
            │      status = 'menunggu'
            │  ])
            └─ redirect my-swaps.index + flash success

POST /my-swaps/{swap}/cancel
    └─► cancel()
            ├─ Pastikan $swap->requester_employee_id === auth employee
            ├─ Pastikan $swap->isPending()
            └─ $swap->delete()
```

### 16.2 Admin Kelola Tukar Jam

```
GET /session-swaps                 [module:tukar_jam,create]
    └─► Admin\SessionSwapController::index()
            ├─ $swaps → semua SessionSwap dengan relasi requester+substitute+schedule
            ├─ $employees → daftar pegawai (untuk form create admin)
            └─ $schedules → semua jadwal aktif

POST /session-swaps                [module:tukar_jam,create]
    └─► Admin\SessionSwapController::store()
            ├─ Validasi (sama seperti employee + tidak perlu cek ownership)
            ├─ SessionSwap::create([...status='disetujui'...])
            └─ createSwapPayrollLogs($swap)   ← langsung eksekusi

POST /session-swaps/{swap}/approve [module:tukar_jam,update]
    └─► approve()
            ├─ Cek $swap->isPending() → abort 422 jika bukan 'menunggu'
            ├─ $swap->update(['status' => 'disetujui'])
            └─ $this->createSwapPayrollLogs($swap->fresh())

POST /session-swaps/{swap}/reject  [module:tukar_jam,update]
    └─► reject()
            ├─ Cek $swap->isPending()
            └─ $swap->update(['status' => 'ditolak'])
```

### 16.3 createSwapPayrollLogs (Private Helper)

```php
private function createSwapPayrollLogs(SessionSwap $swap): void
{
    // 1. Cari periode gaji yang mencakup swap_date dan belum selesai
    $period = PayrollPeriod::where('status', '!=', 'selesai')
        ->where('period_start', '<=', $swap->swap_date)
        ->where('period_end',   '>=', $swap->swap_date)
        ->first();

    if (!$period) return;  // Tidak ada periode aktif → skip

    // 2. Hitung durasi sesi (dalam jam)
    // (dari schedule_session: start_time dan end_time)

    // 3. Log untuk yang MELEPAS jam (requester = jam berkurang)
    SwapPayrollLog::firstOrCreate(
        [
            'payroll_period_id' => $period->id,
            'employee_id'       => $swap->requester_employee_id,
            'session_swap_id'   => $swap->id,
        ],
        ['hours_deducted' => $durationHours, 'hours_added' => 0]
    );

    // 4. Log untuk yang MENGAMBIL jam (substitute = jam bertambah)
    SwapPayrollLog::firstOrCreate(
        [
            'payroll_period_id' => $period->id,
            'employee_id'       => $swap->substitute_employee_id,
            'session_swap_id'   => $swap->id,
        ],
        ['hours_deducted' => 0, 'hours_added' => $durationHours]
    );
}
```

**Status Lifecycle:**
```
menunggu ──► disetujui  →  createSwapPayrollLogs() dipanggil
         └─► ditolak    →  tidak ada efek ke payroll
```

---

## 17. Flow Payroll & Penggajian

> Modul: `payroll` | Admin: `/payroll` | Pegawai: `/my-payroll`

### 17.1 Buat Periode Gaji

```
GET /payroll                       [module:payroll]
    └─► Admin\PayrollController::index()
            ├─ $periods → semua PayrollPeriod
            ├─ $settings → PayrollSetting::all() → keyed by key
            └─ view('admin.payroll.index')

POST /payroll/periods              [module:payroll,create]
    └─► storePeriod()
            ├─ Validasi: period_name, period_start, period_end
            ├─ PayrollPeriod::create([name, period_start, period_end, status='draft'])
            └─ redirect showPeriod

GET /payroll/periods/{period}      [module:payroll]
    └─► showPeriod()
            ├─ $period→entries (dengan relasi employee)
            ├─ $totals → aggregate: sum(gross), sum(deduction), sum(net)
            └─ view('admin.payroll.show')
```

### 17.2 PayrollEngine: Kalkulasi Otomatis

```
POST /payroll/periods/{period}/process  [module:payroll,create]
    └─► process()
            └─ PayrollEngine::processAll($period)
                 ├─ $period->update(['status' => 'proses'])
                 └─ Loop Employee::where('status', 'aktif')->get():
                      └─ calculate($employee, $period)

PayrollEngine::calculate(Employee $employee, PayrollPeriod $period): PayrollEntry
  │
  ├─ [TETAP]   base_salary = $employee->monthly_salary
  │
  ├─ [HONORER] teaching_hours = countTeachingHours($employee, $period)
  │               = weekly_teaching_hours × weeks_in_period
  │             swap_added    = getSwapHours($employee, $period)->hours_added
  │             swap_deducted = getSwapHours($employee, $period)->hours_deducted
  │             total_hours   = teaching + swap_added - swap_deducted
  │             base_salary   = total_hours × PayrollSetting['hourly_rate']
  │
  ├─ [HARIAN]  working_days = countWorkingDays($employee, $period)
  │               = Attendance::where(employee, hadir, in_period)->count()
  │             base_salary  = working_days × $employee->daily_rate
  │
  ├─ Tunjangan dari PayrollSetting:
  │    transport_allowance = setting['transport_allowance']  (300.000)
  │    meal_allowance      = setting['meal_allowance']       (200.000)
  │
  ├─ Potongan dari PayrollSetting:
  │    infaq           = setting['infaq']           (150.000)
  │    bpjs_health     = setting['bpjs_health']     (50.000)
  │    bpjs_employment = setting['bpjs_employment'] (25.000)
  │    koperasi        = setting['koperasi']         (50.000)
  │
  ├─ gross_salary    = base + transport + meal
  ├─ total_deduction = infaq + bpjs_health + bpjs_employment + koperasi
  ├─ net_salary      = gross - total_deduction
  │
  └─ PayrollEntry::updateOrCreate(
         [period_id, employee_id],
         [employment_type_snapshot, base_salary, teaching_hours,
          swap_hours_added, swap_hours_deducted, working_days,
          transport_allowance, meal_allowance,
          infaq, bpjs_health, bpjs_employment, koperasi,
          gross_salary, total_deduction, net_salary,
          status = 'draft']
     )
     (Skip jika entry sudah status='paid')
```

### 17.3 Edit Manual Slip (Alpine.js Modal)

```
GET /payroll/periods/{period}
  → View dengan Alpine.js x-data untuk modal edit:

<div x-data="{
    editEntry: null,
    entries: @json($entries->keyBy('id')),
    getEntry(id) { return this.entries[id]; }
}">
  <!-- Tombol edit di tiap baris tabel -->
  <button @click="editEntry = {{ $entry->id }}">Edit</button>

  <!-- Modal overlay -->
  <div x-show="editEntry !== null"
       @keydown.escape.window="editEntry = null"
       @click.self="editEntry = null">
    <form :action="'/payroll/entries/' + editEntry" method="POST">
      @method('PUT')
      <!-- Field: transport_allowance, meal_allowance,
                  infaq, bpjs_health, koperasi,
                  adjustment_amount, adjustment_note -->
    </form>
  </div>
</div>

PUT /payroll/entries/{entry}       [module:payroll,update]
    └─► updateEntry()
            ├─ Validasi allowances, deductions, adjustment_amount, adjustment_note
            ├─ Recalculate:
            │    gross = base + transport + meal + adjustment_amount
            │    total_deduction = infaq + bpjs + koperasi
            │    net = gross - total_deduction
            └─ $entry->save()
```

### 17.4 Finalisasi Periode

```
POST /payroll/periods/{period}/finalize  [module:payroll,update]
    └─► finalize()
            ├─ Update semua entries (status=draft → final):
            │    $period->entries()->where('status','draft')
            │            ->update(['status' => 'final'])
            └─ $period->update(['status' => 'selesai'])

Status Lifecycle:
  PayrollPeriod: draft ──► proses ──► selesai
  PayrollEntry:  draft ──► final  ──► paid
```

### 17.5 Update Pengaturan Gaji

```
PUT /payroll/settings              [module:payroll,update]
    └─► updateSettings()
            └─ Loop tiap key → PayrollSetting::where('key')->update(['value'])
               Keys: hourly_rate, transport_allowance, meal_allowance,
                     infaq, bpjs_health, bpjs_employment, koperasi,
                     payroll_day, period_start_day
```

### 17.6 Pegawai Lihat Slip Gaji

```
GET /my-payroll                    [module:payroll]
    └─► Employee\PayrollController::index()
            ├─ $entries = PayrollEntry::where('employee_id', auth_employee)
            │              ->whereIn('status', ['final', 'paid'])
            │              ->with('period')
            │              ->latest()
            └─ view('employee.payroll.index')

GET /my-payroll/{entry}            [module:payroll]
    └─► Employee\PayrollController::show()
            ├─ Gate check: $entry->employee_id === auth employee
            └─ view('employee.payroll.show') → detail slip lengkap
```

---

## 18. Middleware & Kontrol Akses

### Middleware Stack

```
web.php Route Groups:

Route::middleware(['auth'])              → pastikan sudah login (session)
  └── Route::middleware(['module:X'])   → cek permission modul X (read)
       └── Route::middleware(['module:X,Y']) → cek permission modul X aksi Y
```

### Middleware `module`

```php
// Cara kerja middleware module (dikonfigurasi di bootstrap/app.php):

class ModuleMiddleware
{
    public function handle(Request $request, Closure $next, string $module, string $action = 'read')
    {
        if (!auth()->user()->hasPermission($module, $action)) {
            abort(403, 'Akses tidak diizinkan.');
        }
        return $next($request);
    }
}
```

### Sidebar — Kontrol Visibilitas Menu

Setiap item menu di sidebar dikonfigurasi dengan:
```php
[
    'route'  => 'attendance.index',
    'label'  => 'Kehadiran & Izin',
    'module' => 'presensi_kehadiran',
    'action' => 'create',       // tampilkan jika punya permission CREATE
    'require_no_action' => [    // sembunyikan jika JUGA punya permission ini
        'presensi_kehadiran' => 'create'
    ],
]
```

Contoh logika per role:
- **Admin** (punya `presensi_kehadiran:create`) → menu "Kehadiran & Izin" → `/attendance`
- **Pengajar** (hanya `presensi_kehadiran:read`) → menu "Kehadiran Saya" → `/my-attendance`
- **Admin** (punya `tukar_jam:update`) → menu "Tukar Jam" → `/session-swaps`
- **Pengajar** (hanya `tukar_jam:create`) → menu "Tukar Jam Saya" → `/my-swaps`
- **Admin** (punya `payroll:create`) → menu "Penggajian" → `/payroll`
- **Pengajar** (hanya `payroll:read`) → menu "Slip Gaji" → `/my-payroll`

---

## 19. Seeder & Data Awal

### Urutan Seeding

```
DatabaseSeeder::run()
    ├── RolePermissionSeeder::run()
    │    ├─ Buat 48 Permission (12 modul × 4 aksi) via firstOrCreate
    │    ├─ Buat 5 Role:
    │    │    ├─ administrator-utama  (is_teacher=false, bypass_approval=false)
    │    │    ├─ pengurus-akademik    (is_teacher=false, bypass_approval=false)
    │    │    ├─ staf-hrd             (is_teacher=false, bypass_approval=false)
    │    │    ├─ bendahara-pondok     (is_teacher=false, bypass_approval=false)
    │    │    └─ pengajar             (is_teacher=true,  bypass_approval=false)
    │    └─ Assign permissions ke setiap role
    │         (pengajar: tukar_jam:read+create, payroll:read, dll)
    │
    └── DummyDataSeeder::run()
         ├─ Admin User (username: admin, password: password)
         ├─ Master Data: Subjects (10), ClassRooms (8)
         │
         ├─ PayrollSettings (9 konfigurasi):
         │    ├─ hourly_rate          → 50.000 (per jam mengajar, honorer)
         │    ├─ transport_allowance  → 300.000 (tunjangan transport)
         │    ├─ meal_allowance       → 200.000 (tunjangan makan)
         │    ├─ infaq                → 150.000 (potongan infaq)
         │    ├─ bpjs_health          → 50.000 (potongan BPJS Kesehatan)
         │    ├─ bpjs_employment      → 25.000 (potongan BPJS Ketenagakerjaan)
         │    ├─ koperasi             → 50.000 (potongan koperasi)
         │    ├─ payroll_day          → 25 (tanggal pembayaran gaji)
         │    └─ period_start_day     → 26 (hari mulai periode gaji)
         │
         ├─ Employees (11 pegawai):
         │    ├─ Ahmad Fauzi     [pengajar, tetap,   monthly_salary=4.500.000]
         │    ├─ Siti Aminah     [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Muhammad Ridwan [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Fatimah Zahra   [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Umar Abdullah   [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Khadijah Nur    [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Ali Hasan       [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Zainab Putri    [pengajar, honorer, hourly_rate=50.000]
         │    ├─ Budi Santoso    [staf-hrd,     tetap, monthly_salary=3.500.000]
         │    ├─ Abdul Karim     [akademik,     tetap, monthly_salary=4.000.000]
         │    └─ Hasan Basri     [bendahara,    tetap, monthly_salary=3.800.000]
         │    └─ (setiap employee: User + Employee record + role attach)
         │
         ├─ Schedule Sessions (random per ustadz, 3-6 sesi/minggu)
         ├─ Attendances (30 hari terakhir, 85% hadir, skip weekend)
         ├─ Leaves (random per 5 pegawai pertama)
         └─ Announcements (8 pengumuman)
```

### Akun Dev (untuk Login Cepat)

| Role | Username | Email | Tipe Pegawai |
|------|----------|-------|--------------|
| Administrator Utama | `admin` | `admin@nuruliman.or.id` | — |
| Pengurus Akademik | `abdul.karim` | `abdul.karim@nuruliman.or.id` | tetap |
| Staf HRD | `budi.santoso` | `budi.admin@nuruliman.id` | tetap |
| Bendahara Pondok | `hasan.basri` | `hasan.basri@nuruliman.or.id` | tetap |
| Pengajar (tetap) | `ahmad.fauzi` | `ahmad.fauzi@nuruliman.id` | tetap |
| Pengajar (honorer) | `siti.aminah` | `siti.aminah@nuruliman.id` | honorer |

Password semua akun: `password`

---

## 20. Diagram Relasi Antar Modul

```
┌─────────────────────────────────────────────────────────────────┐
│                         BROWSER                                 │
│              (Blade + Alpine.js + Leaflet.js + Chart.js)        │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTTP Request
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                      routes/web.php                             │
│   Route::middleware(['auth', 'module:X,Y'])->group(...)         │
└──────────────────────────┬──────────────────────────────────────┘
                           │
              ┌────────────┴────────────┐
              ▼                         ▼
    ┌─────────────────┐      ┌──────────────────────┐
    │  Auth/Login     │      │  ModuleMiddleware     │
    │  Controller     │      │  → hasPermission()    │
    └────────┬────────┘      └──────────┬───────────┘
             │                          │
             ▼                          ▼
    ┌─────────────────────────────────────────────┐
    │              Controllers                     │
    │  ┌──────────────────┐  ┌──────────────────┐ │
    │  │ Admin/           │  │ Employee/         │ │
    │  │ Attendance       │  │ Attendance        │ │
    │  │ Employee         │  │ Schedule          │ │
    │  │ Schedule         │  │ Profile           │ │
    │  │ Report           │  │ SessionSwap       │ │
    │  │ Role/User        │  │ PayrollController │ │
    │  │ Announcement     │  └──────────────────┘ │
    │  │ AttLocation      │                        │
    │  │ SessionSwap      │                        │
    │  │ PayrollController│                        │
    │  └──────────────────┘                        │
    └──────────────────┬──────────────────────────┘
                       │ Eloquent ORM
                       ▼
    ┌─────────────────────────────────────────────┐
    │                 Models                       │
    │  User ──── roles (M:M) ──── Role            │
    │    │           │ is_teacher     │            │
    │    └── employee (1:1)    permissions (M:M)  │
    │              │           ── Permission       │
    │              ├── attendances (1:M)           │
    │              ├── schedules (1:M)             │
    │              ├── leaves (1:M)                │
    │              ├── payrollEntries (1:M)        │
    │              ├── swapsAsRequester (1:M)      │
    │              └── swapsAsSubstitute (1:M)     │
    │                                              │
    │  SessionSwap ──── SwapPayrollLog             │
    │       │               │                      │
    │  PayrollPeriod ───────┘                      │
    │       └── PayrollEntry (1:M)                 │
    │  PayrollSetting (key-value config)           │
    │  AttendanceLocation (standalone)             │
    │  PayrollEngine (service class)               │
    └──────────────────┬──────────────────────────┘
                       │
                       ▼
    ┌─────────────────────────────────────────────┐
    │              MySQL Database                  │
    │  users, roles, permissions, employees,       │
    │  attendances, attendance_locations,          │
    │  schedule_sessions, leaves, announcements,   │
    │  session_swaps, swap_payroll_logs,           │
    │  payroll_periods, payroll_entries,           │
    │  payroll_settings                            │
    └─────────────────────────────────────────────┘
```

### Flow GPS Absensi (End-to-End)

```
Pegawai buka /my-attendance
    │
    ▼
Browser muat peta Leaflet
    ├─ Tampilkan marker lokasi-lokasi valid (dari DB)
    └─ detectGPS() → navigator.geolocation.getCurrentPosition()
          ├─ Marker biru muncul di posisi user
          └─ Hitung jarak Haversine ke setiap lokasi (client-side)
               ├─ Dalam radius → badge "Dalam Jangkauan" (hijau)
               └─ Luar radius  → badge "Di Luar Jangkauan" (merah)

Klik "Check In"
    └─ submitWithGPS('checkin')
          ├─ getCurrentPosition() lagi (data segar)
          ├─ Isi hidden input: latitude, longitude
          └─ Submit form POST /my-attendance/check-in

Server (checkIn controller):
    ├─ Ambil lat/lng dari request
    ├─ Loop AttendanceLocation::active()
    ├─ isWithinRadius() → Haversine (server-side, definitif)
    │    ├─ Dalam radius → catat attendance (hadir)
    │    └─ Luar radius → return error 403
    └─ Flash success + redirect back
```

### Flow Terintegrasi: Tukar Jam → Payroll

```
[Pengajar ajukan tukar jam]
         │ POST /my-swaps
         ▼
  SessionSwap (status=menunggu)
         │
         │ POST /session-swaps/{id}/approve (Admin)
         ▼
  SessionSwap (status=disetujui)
         │
         ▼
  createSwapPayrollLogs()
    ├── SwapPayrollLog (requester: hours_deducted)
    └── SwapPayrollLog (substitute: hours_added)
         │
         │ POST /payroll/periods/{p}/process (Admin)
         ▼
  PayrollEngine::processAll()
    └── calculate(employee, period)
          ├── countTeachingHours() → jam reguler dari jadwal
          ├── getSwapHours()       → +/- jam dari SwapPayrollLog
          └── PayrollEntry (status=draft, net_salary=X)
                   │
                   │ PUT /payroll/entries/{e} (opsional edit)
                   │
                   │ POST /payroll/periods/{p}/finalize
                   ▼
          PayrollEntry (status=final)
                   │
                   │ GET /my-payroll/{entry} (Pengajar)
                   ▼
          Pengajar lihat slip gaji lengkap
```

---

*Dokumentasi ini diperbarui berdasarkan analisis source code pada 28 Maret 2026.*
