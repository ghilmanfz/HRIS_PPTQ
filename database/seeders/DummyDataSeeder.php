<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\Leave;
use App\Models\Role;
use App\Models\ScheduleSession;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ADMIN USER =====
        $adminUser = User::create([
            'name' => 'Prof. Ahmad Fizi',
            'email' => 'admin@nuruliman.or.id',
            'username' => 'admin',
            'nip' => '198801012023011001',
            'phone' => '0812-3456-7890',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $adminUser->roles()->attach(Role::where('slug', 'administrator-utama')->first());

        // ===== SUBJECTS =====
        $subjects = [
            ['name' => 'Tahfidz Al-Quran', 'category' => 'Tahfidz', 'color' => '#16a34a'],
            ['name' => 'Bahasa Arab', 'category' => 'Bahasa', 'color' => '#eab308'],
            ['name' => 'Fiqih Imriti', 'category' => 'Kitab', 'color' => '#3b82f6'],
            ['name' => 'Fiqih Ibadah', 'category' => 'Kitab', 'color' => '#3b82f6'],
            ['name' => 'Hadits Arba\'in', 'category' => 'Kitab', 'color' => '#8b5cf6'],
            ['name' => 'Matematika', 'category' => 'Umum', 'color' => '#6b7280'],
            ['name' => 'Bahasa Arab Dasar', 'category' => 'Bahasa', 'color' => '#f59e0b'],
        ];
        foreach ($subjects as $s) {
            Subject::create($s);
        }

        // ===== CLASS ROOMS =====
        $classRooms = [
            ['name' => '7A', 'level' => 'Kelas 7', 'location' => 'Gedung Zaid', 'capacity' => 30],
            ['name' => '7B', 'level' => 'Kelas 7', 'location' => 'Gedung Zaid', 'capacity' => 30],
            ['name' => '8A', 'level' => 'Kelas 8', 'location' => 'Gedung Utama', 'capacity' => 28],
            ['name' => '8B', 'level' => 'Kelas 8', 'location' => 'Gedung Umar', 'capacity' => 28],
            ['name' => '9A', 'level' => 'Kelas 9', 'location' => 'Masjid Utama', 'capacity' => 25],
            ['name' => '9B', 'level' => 'Kelas 9', 'location' => 'Masjid Utama', 'capacity' => 25],
            ['name' => '9C', 'level' => 'Kelas 9', 'location' => 'Lab Bahasa', 'capacity' => 25],
            ['name' => '10A', 'level' => 'Kelas 10', 'location' => 'Gedung Utama', 'capacity' => 32],
        ];
        foreach ($classRooms as $cr) {
            ClassRoom::create($cr);
        }

        // ===== EMPLOYEES =====
        $employeesData = [
            [
                'name' => 'Ustadz Ahmad Fauzi, M.Pd',
                'email' => 'ahmad.fauzi@nuruliman.id',
                'username' => 'ahmad.fauzi',
                'nik' => '198805122015001',
                'full_name' => 'Ahmad Fauzi, M.Pd',
                'gender' => 'L',
                'role_type' => 'ustadz',
                'position' => 'Kepala Unit Tahfidz',
                'unit_kerja' => 'Kesantrian',
                'join_date' => '2010-07-01',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0812-3456-7890',
            ],
            [
                'name' => 'Ustadzah Siti Aminah, S.Ag',
                'email' => 'siti.aminah@nuruliman.id',
                'username' => 'siti.aminah',
                'nik' => '199203152018002',
                'full_name' => 'Siti Aminah, S.Ag',
                'gender' => 'P',
                'role_type' => 'ustadzah',
                'position' => 'Guru Bahasa Arab',
                'unit_kerja' => 'Madrasah',
                'join_date' => '2015-01-15',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0857-1122-3344',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.admin@nuruliman.id',
                'username' => 'budi.santoso',
                'nik' => '198511202010003',
                'full_name' => 'Budi Santoso',
                'gender' => 'L',
                'role_type' => 'staf',
                'position' => 'Staf Administrasi',
                'unit_kerja' => 'Administrasi',
                'join_date' => '2012-03-01',
                'status' => 'aktif',
                'roles' => ['staf-hrd'],
                'phone' => '0813-9988-7766',
            ],
            [
                'name' => 'Lukman Hakim, Lc',
                'email' => 'lukman.hakim@nuruliman.id',
                'username' => 'lukman.hakim',
                'nik' => '199007222017004',
                'full_name' => 'Lukman Hakim, Lc',
                'gender' => 'L',
                'role_type' => 'ustadz',
                'position' => 'Pengajar Fiqih',
                'unit_kerja' => 'Kesantrian',
                'join_date' => '2017-07-01',
                'status' => 'cuti',
                'roles' => ['pengajar'],
                'phone' => '0819-5544-3322',
            ],
            [
                'name' => 'Zahra Humaira, S.Pd',
                'email' => 'zahra.h@nuruliman.id',
                'username' => 'zahra.humaira',
                'nik' => '199501052020005',
                'full_name' => 'Zahra Humaira, S.Pd',
                'gender' => 'P',
                'role_type' => 'ustadzah',
                'position' => 'Pengajar Matematika',
                'unit_kerja' => 'Madrasah',
                'join_date' => '2020-01-10',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0852-6677-8899',
            ],
            [
                'name' => 'Ustadz Yusuf Mansur',
                'email' => 'yusuf.mansur@nuruliman.id',
                'username' => 'yusuf.mansur',
                'nik' => '198809102014006',
                'full_name' => 'Yusuf Mansur, S.Pd.I',
                'gender' => 'L',
                'role_type' => 'ustadz',
                'position' => 'Pengajar Fiqih',
                'unit_kerja' => 'Kesantrian',
                'join_date' => '2014-07-01',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0821-3344-5566',
            ],
            [
                'name' => 'Ustadzah Laila Sari',
                'email' => 'laila.sari@nuruliman.id',
                'username' => 'laila.sari',
                'nik' => '199112082019007',
                'full_name' => 'Laila Sari, S.Pd',
                'gender' => 'P',
                'role_type' => 'ustadzah',
                'position' => 'Guru Hadits',
                'unit_kerja' => 'Madrasah',
                'join_date' => '2019-02-01',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0856-7788-9900',
            ],
            [
                'name' => 'Ustadz Ridwan Kamil',
                'email' => 'ridwan.kamil@nuruliman.id',
                'username' => 'ridwan.kamil',
                'nik' => '198705152013008',
                'full_name' => 'Ridwan Kamil, S.Pd.I',
                'gender' => 'L',
                'role_type' => 'ustadz',
                'position' => 'Staf Administrasi',
                'unit_kerja' => 'Madrasah',
                'join_date' => '2013-06-01',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0812-8877-6655',
            ],
            [
                'name' => 'Ustadzah Fatimah',
                'email' => 'fatimah.az@nuruliman.or.id',
                'username' => 'fatimah',
                'nik' => '199507082023012005',
                'full_name' => 'Fatimah Azzahra, S.Pd',
                'gender' => 'P',
                'role_type' => 'ustadzah',
                'position' => 'Pengajar Tahfidz',
                'unit_kerja' => 'Kesantrian',
                'join_date' => '2018-01-01',
                'status' => 'aktif',
                'roles' => ['pengajar'],
                'phone' => '0878-1234-5678',
            ],
            [
                'name' => 'Ustadz Abdul Karim, S.Pd.I',
                'email' => 'abdul.karim@nuruliman.or.id',
                'username' => 'abdul.karim',
                'nik' => '198704102016009',
                'full_name' => 'Abdul Karim, S.Pd.I',
                'gender' => 'L',
                'role_type' => 'staf',
                'position' => 'Kepala Bagian Akademik',
                'unit_kerja' => 'Akademik',
                'join_date' => '2016-08-01',
                'status' => 'aktif',
                'roles' => ['pengurus-akademik'],
                'phone' => '0815-4455-6677',
            ],
            [
                'name' => 'Hasan Basri, S.E.',
                'email' => 'hasan.basri@nuruliman.or.id',
                'username' => 'hasan.basri',
                'nik' => '198503152020010010',
                'full_name' => 'Hasan Basri, S.E.',
                'gender' => 'L',
                'role_type' => 'staf',
                'position' => 'Bendahara Pondok',
                'unit_kerja' => 'Keuangan',
                'join_date' => '2020-03-01',
                'status' => 'aktif',
                'roles' => ['bendahara-pondok'],
                'phone' => '0816-5566-7788',
            ],
        ];

        foreach ($employeesData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
                'nip' => $data['nik'],
                'phone' => $data['phone'],
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);

            foreach ($data['roles'] as $roleSlug) {
                $role = Role::where('slug', $roleSlug)->first();
                if ($role) $user->roles()->attach($role);
            }

            Employee::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'full_name' => $data['full_name'],
                'gender' => $data['gender'],
                'role_type' => $data['role_type'],
                'position' => $data['position'],
                'unit_kerja' => $data['unit_kerja'],
                'join_date' => $data['join_date'],
                'status' => $data['status'],
                'leave_balance' => rand(5, 12),
                'address' => 'Jl. Pesantren No. ' . rand(1, 50) . ', Kel. Sukamaju, Bogor',
                'education_level' => collect(['S1', 'S2', 'Lc'])->random(),
                'place_of_birth' => collect(['Bogor', 'Jakarta', 'Bandung', 'Semarang'])->random(),
                'date_of_birth' => Carbon::create(rand(1985, 1996), rand(1, 12), rand(1, 28)),
            ]);
        }

        // Create admin employee record too
        Employee::create([
            'user_id' => $adminUser->id,
            'nik' => '198801012023011001',
            'full_name' => 'Prof. Ahmad Fizi',
            'gender' => 'L',
            'role_type' => 'staf',
            'position' => 'Superadmin',
            'unit_kerja' => 'Administrasi',
            'join_date' => '2010-01-01',
            'status' => 'aktif',
            'leave_balance' => 12,
        ]);

        // ===== SCHEDULE SESSIONS =====
        $employees = Employee::whereIn('role_type', ['ustadz', 'ustadzah'])->get();
        $subjectIds = Subject::pluck('id')->toArray();
        $classRoomIds = ClassRoom::pluck('id')->toArray();
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        $times = [
            ['07:00', '09:00'],
            ['07:30', '09:00'],
            ['08:00', '09:30'],
            ['09:00', '10:30'],
            ['09:00', '11:00'],
            ['10:00', '11:30'],
            ['13:00', '14:30'],
            ['13:30', '15:00'],
        ];

        foreach ($employees as $emp) {
            $numSessions = rand(3, 6);
            $usedSlots = [];

            for ($i = 0; $i < $numSessions; $i++) {
                $day = $days[array_rand($days)];
                $time = $times[array_rand($times)];
                $slot = $day . '-' . $time[0];

                if (in_array($slot, $usedSlots)) continue;
                $usedSlots[] = $slot;

                ScheduleSession::create([
                    'employee_id' => $emp->id,
                    'subject_id' => $subjectIds[array_rand($subjectIds)],
                    'class_room_id' => $classRoomIds[array_rand($classRoomIds)],
                    'day_of_week' => $day,
                    'start_time' => $time[0],
                    'end_time' => $time[1],
                    'semester' => 'Ganjil',
                    'academic_year' => '2024/2025',
                    'is_active' => true,
                ]);
            }
        }

        // ===== ATTENDANCE =====
        $allEmployees = Employee::all();
        $startDate = Carbon::now()->subDays(30);

        for ($d = 0; $d < 30; $d++) {
            $date = $startDate->copy()->addDays($d);
            if ($date->isWeekend()) continue; // skip weekends (simplified)

            foreach ($allEmployees as $emp) {
                $rand = rand(1, 100);
                if ($rand <= 85) {
                    $status = 'hadir';
                    $checkIn = sprintf('%02d:%02d', rand(6, 7), rand(0, 30));
                    $checkOut = sprintf('%02d:%02d', rand(15, 17), rand(0, 59));
                } elseif ($rand <= 92) {
                    $status = collect(['izin', 'sakit'])->random();
                    $checkIn = null;
                    $checkOut = null;
                } else {
                    $status = 'alpa';
                    $checkIn = null;
                    $checkOut = null;
                }

                Attendance::create([
                    'employee_id' => $emp->id,
                    'date' => $date->format('Y-m-d'),
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $status,
                    'location' => 'Gedung Pusat Nurul Iman',
                ]);
            }
        }

        // ===== LEAVES =====
        $leaveTypes = ['cuti_tahunan', 'izin_sakit', 'izin_keluar', 'cuti_umroh', 'izin_mendadak'];
        $reasons = [
            'cuti_tahunan' => 'Urusan Keluarga',
            'izin_sakit' => 'Demam Tinggi',
            'izin_keluar' => 'Keperluan Bank',
            'cuti_umroh' => 'Ibadah Umroh',
            'izin_mendadak' => 'Ban Bocor',
        ];

        $leaveCounter = 1;
        foreach ($allEmployees->take(5) as $emp) {
            $numLeaves = rand(2, 5);
            for ($i = 0; $i < $numLeaves; $i++) {
                $type = $leaveTypes[array_rand($leaveTypes)];
                $startDate = Carbon::now()->subDays(rand(10, 90));
                $endDate = $startDate->copy()->addDays(rand(1, 5));

                Leave::create([
                    'employee_id' => $emp->id,
                    'leave_code' => 'LV-' . str_pad($leaveCounter++, 3, '0', STR_PAD_LEFT),
                    'type' => $type,
                    'reason' => $reasons[$type],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => collect(['menunggu', 'disetujui', 'ditolak'])->random(),
                ]);
            }
        }

        // ===== ANNOUNCEMENTS =====
        $announcements = [
            [
                'title' => 'Rapat Koordinasi Persiapan Imtihan Akhir',
                'content' => 'Seluruh pengajar wajib hadir di Aula Utama untuk koordinasi persiapan ujian akhir semester.',
                'category' => 'akademik',
                'priority' => 'penting',
            ],
            [
                'title' => 'Pemutakhiran Data Sertifikasi Ustadz',
                'content' => 'Mohon seluruh ustadz dan ustadzah memperbarui data sertifikasi pendidik melalui modul profil.',
                'category' => 'sdm',
                'priority' => 'info',
            ],
            [
                'title' => 'Jadwal Piket Ramadhan 1445H',
                'content' => 'Jadwal piket ramadhan telah diperbarui, silakan cek di modul jadwal.',
                'category' => 'umum',
                'priority' => 'info',
            ],
            [
                'title' => 'Pelatihan Metode Agile dalam Pengajaran',
                'content' => 'Pelatihan untuk meningkatkan metode pengajaran modern bagi para ustadz dan ustadzah.',
                'category' => 'pelatihan',
                'priority' => 'info',
            ],
            [
                'title' => 'Penyusunan RPP Semester Genap 2024',
                'content' => 'Seluruh pengajar wajib menyelesaikan penyusunan RPP sebelum semester baru dimulai.',
                'category' => 'akademik',
                'priority' => 'penting',
            ],
            [
                'title' => 'Update Kebijakan Tunjangan Kinerja dan Evaluasi Akhir Tahun',
                'content' => 'Informasi terbaru mengenai kebijakan tunjangan kinerja dan proses evaluasi akhir tahun.',
                'category' => 'sdm',
                'priority' => 'info',
            ],
            [
                'title' => 'Rapat Koordinasi Persiapan Milad Yayasan ke-25',
                'content' => 'Koordinasi untuk persiapan perayaan milad yayasan ke-25.',
                'category' => 'event',
                'priority' => 'penting',
            ],
            [
                'title' => 'Pemeliharaan Rutin Server Portal (Downtime Terjadwal)',
                'content' => 'Server portal akan mengalami downtime untuk pemeliharaan rutin.',
                'category' => 'sistem',
                'priority' => 'info',
            ],
        ];

        foreach ($announcements as $idx => $ann) {
            Announcement::create(array_merge($ann, [
                'created_by' => $adminUser->id,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays($idx * 3),
            ]));
        }
    }
}
