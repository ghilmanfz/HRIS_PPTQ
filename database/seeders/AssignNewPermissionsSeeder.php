<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class AssignNewPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // New modules added in migration 2026_03_26_063258
        $newModules = ['dashboard', 'dashboard_admin', 'pengumuman', 'manajemen_user', 'manajemen_role'];
        $newPermIds = Permission::whereIn('module', $newModules)->pluck('id');

        // Administrator Utama (1) + Staf HRD (3) → all new permissions
        foreach ([1, 3] as $roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $role->permissions()->syncWithoutDetaching($newPermIds);
            }
        }

        // Pengurus Akademik (2), Bendahara (4), Pengajar (5) → dashboard read only
        $dashboardRead = Permission::where('module', 'dashboard')
            ->where('action', 'read')
            ->pluck('id');

        foreach ([2, 4, 5] as $roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $role->permissions()->syncWithoutDetaching($dashboardRead);
            }
        }

        $this->command->info('Done: attached new permissions to roles.');
    }
}
