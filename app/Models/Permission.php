<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'action',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public static function modules(): array
    {
        return [
            // Modul umum (semua user)
            'dashboard'          => 'Dashboard',
            // Modul admin
            'dashboard_admin'    => 'Dashboard Admin',
            'manajemen_pegawai'  => 'Manajemen Pegawai',
            'jadwal_tugas'       => 'Jadwal Mengajar',
            'tukar_jam'          => 'Tukar Jam Mengajar',
            'presensi_kehadiran' => 'Kehadiran & Izin',
            'izin_cuti'          => 'Izin & Cuti',
            'payroll'            => 'Payroll & Penggajian',
            'laporan_strategis'  => 'Laporan',
            'pengumuman'         => 'Atur Pengumuman',
            'manajemen_user'     => 'Manajemen User',
            'manajemen_role'     => 'Manajemen Roles',
        ];
    }

    public static function actions(): array
    {
        return ['read', 'create', 'update', 'delete'];
    }
}
