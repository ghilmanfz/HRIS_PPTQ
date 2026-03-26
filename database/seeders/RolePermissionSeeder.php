<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions for each module
        $modules = Permission::modules();
        $actions = Permission::actions();

        $permissions = [];
        foreach ($modules as $key => $label) {
            foreach ($actions as $action) {
                $permissions[] = Permission::create([
                    'module' => $key,
                    'action' => $action,
                ]);
            }
        }

        // Create roles
        $adminRole = Role::create([
            'name' => 'Administrator Utama',
            'slug' => 'administrator-utama',
            'description' => 'Akses penuh ke seluruh modul sistem HRIS tanpa batasan.',
            'bypass_approval' => true,
        ]);
        // Admin gets all permissions
        $adminRole->permissions()->attach(Permission::all());

        $akademikRole = Role::create([
            'name' => 'Pengurus Akademik',
            'slug' => 'pengurus-akademik',
            'description' => 'Mengelola jadwal ustadz/ustadzah dan distribusi tugas mengajar.',
        ]);
        $akademikRole->permissions()->attach(
            Permission::where(function ($q) {
                    $q->whereIn('module', ['jadwal_tugas', 'presensi_kehadiran']);
                })
                ->orWhere(function ($q) {
                    $q->where('module', 'manajemen_pegawai')->where('action', 'read');
                })
                ->orWhere(function ($q) {
                    $q->where('module', 'dashboard')->where('action', 'read');
                })
                ->orWhere(function ($q) {
                    $q->where('module', 'pengumuman')->where('action', 'read');
                })
                ->pluck('id')
        );

        $hrdRole = Role::create([
            'name' => 'Staf HRD',
            'slug' => 'staf-hrd',
            'description' => 'Fokus pada administrasi data pegawai, presensi, dan pengelolaan cuti.',
        ]);
        $hrdRole->permissions()->attach(
            Permission::whereIn('module', [
                'dashboard', 'manajemen_pegawai', 'presensi_kehadiran', 'izin_cuti', 'laporan_strategis'
            ])->pluck('id')
        );

        $bendaharaRole = Role::create([
            'name' => 'Bendahara Pondok',
            'slug' => 'bendahara-pondok',
            'description' => 'Melihat laporan kehadiran dan beban kerja untuk keperluan penggajian.',
        ]);
        $bendaharaRole->permissions()->attach(
            Permission::where(function ($q) {
                    $q->whereIn('module', ['laporan_strategis', 'presensi_kehadiran'])
                      ->where('action', 'read');
                })
                ->orWhere(function ($q) {
                    $q->where('module', 'dashboard')->where('action', 'read');
                })
                ->pluck('id')
        );

        $pengajarRole = Role::create([
            'name' => 'Pengajar',
            'slug' => 'pengajar',
            'description' => 'Fokus pada proses mengajar santri.',
        ]);
        // Pengajar only gets read on jadwal_tugas, presensi, and dashboard
        $pengajarRole->permissions()->attach(
            Permission::where(function ($q) {
                    $q->whereIn('module', ['jadwal_tugas', 'presensi_kehadiran'])
                      ->where('action', 'read');
                })
                ->orWhere(function ($q) {
                    $q->where('module', 'dashboard')->where('action', 'read');
                })
                ->pluck('id')
        );
    }
}
