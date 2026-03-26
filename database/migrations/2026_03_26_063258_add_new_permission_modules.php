<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $newModules = [
            'dashboard',
            'dashboard_admin',
            'pengumuman',
            'manajemen_user',
            'manajemen_role',
        ];
        $actions = ['read', 'create', 'update', 'delete'];

        foreach ($newModules as $module) {
            foreach ($actions as $action) {
                DB::table('permissions')->insertOrIgnore([
                    'module'     => $module,
                    'action'     => $action,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        $modules = ['dashboard', 'dashboard_admin', 'pengumuman', 'manajemen_user', 'manajemen_role'];
        DB::table('permissions')->whereIn('module', $modules)->delete();
    }
};
