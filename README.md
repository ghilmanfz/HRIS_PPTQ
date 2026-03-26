<div align="center">

# 🏫 HRIS PPTQ — Human Resource Information System
### Pondok Pesantren Tahfidzul Qur'an

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Vite](https://img.shields.io/badge/Vite-6.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

*Sistem Informasi Manajemen SDM untuk Pondok Pesantren Tahfidzul Qur'an*

</div>

---

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Struktur Modul & Role](#-struktur-modul--role)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi & Setup](#-instalasi--setup)
- [Konfigurasi Environment](#-konfigurasi-environment)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Direktori](#-struktur-direktori)
- [Skema Database](#-skema-database)
- [Menjalankan Tests](#-menjalankan-tests)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

---

## 🏷️ Tentang Proyek

**HRIS PPTQ** adalah sistem manajemen sumber daya manusia (Human Resource Information System) yang dirancang khusus untuk kebutuhan **Pondok Pesantren Tahfidzul Qur'an**. Sistem ini membantu pengelolaan data pegawai, jadwal mengajar, kehadiran, izin/cuti, laporan, hingga pengumuman secara terintegrasi dalam satu platform.

Sistem ini menggunakan arsitektur **Role-Based Access Control (RBAC)** berbasis modul, sehingga setiap pengguna hanya bisa mengakses fitur sesuai dengan role dan permission yang diberikan oleh administrator.

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 🔐 **Autentikasi** | Login/logout dengan sistem keamanan berbasis session |
| 📊 **Dashboard** | Dashboard informatif berbeda untuk Admin dan Pegawai |
| 👥 **Manajemen Pegawai** | CRUD data pegawai lengkap beserta dokumen pendukung |
| 📅 **Jadwal Mengajar** | Kelola jadwal mengajar per kelas & mata pelajaran |
| 🕐 **Presensi Kehadiran** | Check-in/out mandiri oleh pegawai dengan validasi lokasi GPS |
| 📝 **Pengajuan Izin/Cuti** | Pegawai mengajukan izin, admin menyetujui/menolak |
| 📢 **Pengumuman** | Admin membuat pengumuman untuk seluruh pegawai |
| 📈 **Laporan Strategis** | Laporan kehadiran dan rekap data pegawai |
| 👤 **Manajemen User** | Kelola akun pengguna sistem |
| 🛡️ **Manajemen Role** | Atur role dan permission berbasis modul secara fleksibel |
| 🗺️ **Lokasi Absen** | Konfigurasi titik lokasi valid untuk check-in/out |
| 🙍 **Profil Saya** | Pegawai dapat melihat profil & mengubah password akun |

---

## 🛠️ Tech Stack

### Backend
- **[Laravel 13](https://laravel.com/)** — PHP Framework
- **PHP 8.3+** — Bahasa pemrograman server-side
- **MySQL / MariaDB** — Database relasional
- **Laravel Tinker** — REPL interaktif untuk debugging

### Frontend
- **[Vite 6](https://vitejs.dev/)** — Build tool & dev server dengan hot reload
- **Blade Templating** — Template engine bawaan Laravel
- **CSS / JavaScript** — Styling dan interaktivitas UI

### Dev Tools
- **Laravel Pint** — Code formatter (PSR-12)
- **Laravel Pail** — Real-time log viewer di terminal
- **PHPUnit 12** — Framework unit & feature testing
- **Faker** — Generator data dummy untuk database seeder

---

## 🔑 Struktur Modul & Role

Sistem menggunakan **permission berbasis modul**. Setiap Role dapat dikonfigurasi hak aksesnya (Create, Read, Update, Delete) secara independen per modul:

| Kode Modul | Nama Modul | Akses Default |
|---|---|---|
| `dashboard_admin` | Dashboard Admin | Admin |
| `manajemen_pegawai` | Manajemen Pegawai | Admin |
| `jadwal_tugas` | Jadwal Mengajar | Admin & Pegawai |
| `presensi_kehadiran` | Kehadiran & Izin | Admin & Pegawai |
| `laporan_strategis` | Laporan Strategis | Admin |
| `pengumuman` | Pengumuman | Admin & Pegawai |
| `manajemen_user` | Manajemen User | Super Admin |
| `manajemen_role` | Manajemen Role | Super Admin |

### Contoh Role

| Role | Deskripsi Akses |
|---|---|
| **Super Admin** | Akses penuh ke semua modul |
| **Admin** | Manajemen pegawai, jadwal, kehadiran, laporan, pengumuman |
| **Guru/Pegawai** | Jadwal mengajar sendiri, presensi mandiri, profil |

---

## ⚙️ Persyaratan Sistem

Pastikan sistem Anda memenuhi persyaratan berikut sebelum instalasi:

- **PHP** >= 8.3
- **Composer** >= 2.x
- **Node.js** >= 18.x & **NPM** >= 9.x
- **MySQL** >= 8.0 atau **MariaDB** >= 10.4
- **Git**

---

## 🚀 Instalasi & Setup

### 1. Clone Repository

```bash
git clone https://github.com/ghilmanfz/HRIS_PPTQ.git
cd HRIS_PPTQ
```

### 2. Install Dependencies PHP

```bash
composer install
```

### 3. Install Dependencies Node.js

```bash
npm install
```

### 4. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Setup Database

Buat database baru di MySQL/MariaDB, sesuaikan konfigurasi di file `.env`, lalu jalankan:

```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets Frontend

```bash
npm run build
```

> **💡 Shortcut:** Gunakan script setup otomatis untuk menjalankan semua langkah di atas sekaligus:
> ```bash
> composer run setup
> ```

---

## 🔧 Konfigurasi Environment

Edit file `.env` dan sesuaikan nilai berikut:

```env
APP_NAME="HRIS PPTQ"
APP_ENV=local
APP_KEY=              # Di-generate otomatis saat php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hris_pptq
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@hrispptq.com"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## ▶️ Menjalankan Aplikasi

### Mode Development (semua service sekaligus)

```bash
composer run dev
```

Perintah ini menjalankan secara bersamaan:
- `php artisan serve` — Web server PHP lokal
- `npm run dev` — Vite dev server dengan hot reload
- `php artisan queue:listen` — Queue worker untuk background jobs
- `php artisan pail` — Real-time log viewer

### Mode Production

```bash
npm run build
php artisan optimize
php artisan serve
```

Akses aplikasi di: **[http://localhost:8000](http://localhost:8000)**

---

## 📁 Struktur Direktori

```
HRIS_PPTQ/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller modul admin
│   │   │   │   ├── EmployeeController.php
│   │   │   │   ├── ScheduleController.php
│   │   │   │   ├── AttendanceController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── RoleController.php
│   │   │   │   ├── AnnouncementController.php
│   │   │   │   └── AttendanceLocationController.php
│   │   │   ├── Auth/           # Controller autentikasi
│   │   │   │   └── LoginController.php
│   │   │   ├── Employee/       # Controller modul pegawai
│   │   │   │   ├── ScheduleController.php
│   │   │   │   ├── AttendanceController.php
│   │   │   │   └── ProfileController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/         # Middleware (auth, module permission)
│   ├── Models/                 # Eloquent Models
│   │   ├── User.php
│   │   ├── Employee.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── Attendance.php
│   │   ├── AttendanceLocation.php
│   │   ├── Leave.php
│   │   ├── Announcement.php
│   │   ├── ClassRoom.php
│   │   └── Subject.php
│   └── Providers/
├── database/
│   ├── migrations/             # Skema database
│   ├── seeders/                # Data awal (role, user admin, dll)
│   └── factories/              # Factory untuk testing
├── resources/
│   ├── views/                  # Blade templates
│   ├── css/                    # Stylesheet
│   └── js/                     # JavaScript
├── routes/
│   └── web.php                 # Definisi semua route aplikasi
├── public/                     # Entry point & aset publik
├── tests/
│   ├── Feature/                # Feature tests
│   └── Unit/                   # Unit tests
└── .env.example                # Template konfigurasi environment
```

---

## 🗄️ Skema Database

Tabel-tabel utama yang digunakan dalam sistem:

| Tabel | Keterangan |
|---|---|
| `users` | Akun pengguna sistem (login credentials) |
| `roles` | Daftar role yang tersedia |
| `permissions` | Permission akses modul per role (CRUD) |
| `employees` | Data lengkap pegawai (biodata, jabatan, dll) |
| `employee_documents` | Dokumen milik pegawai |
| `class_rooms` | Data kelas mengajar |
| `subjects` | Mata pelajaran |
| `schedule_sessions` | Sesi jadwal mengajar |
| `attendances` | Rekap data kehadiran pegawai |
| `attendance_locations` | Titik lokasi valid untuk presensi GPS |
| `leaves` | Pengajuan izin/cuti pegawai |
| `announcements` | Pengumuman dari admin |

---

## 🧪 Menjalankan Tests

```bash
php artisan test
```

Atau menggunakan Composer:

```bash
composer run test
```

---

## 🤝 Kontribusi

Kontribusi sangat terbuka dan diapresiasi! Ikuti langkah berikut:

1. **Fork** repository ini
2. Buat branch baru: `git checkout -b feature/nama-fitur`
3. Commit perubahan Anda: `git commit -m 'feat: tambah fitur X'`
4. Push ke branch: `git push origin feature/nama-fitur`
5. Buat **Pull Request** ke branch `main`

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

<div align="center">

Dibuat dengan ❤️ untuk **Pondok Pesantren Tahfidzul Qur'an**

</div>
