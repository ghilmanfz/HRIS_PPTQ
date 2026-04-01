<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom payroll ke tabel employees
        Schema::table('employees', function (Blueprint $table) {
            $table->enum('employment_type', ['tetap', 'honorer', 'harian'])
                  ->default('honorer')
                  ->after('status')
                  ->comment('tetap=gaji bulanan tetap, honorer=per jam mengajar, harian=per hari hadir');
            $table->decimal('monthly_salary', 12, 2)->nullable()->after('employment_type')
                  ->comment('Gaji pokok bulanan (untuk employment_type=tetap)');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('monthly_salary')
                  ->comment('Rate per jam mengajar (untuk employment_type=honorer, shared rate dari payroll_settings)');
            $table->decimal('daily_rate', 10, 2)->nullable()->after('hourly_rate')
                  ->comment('Rate per hari hadir (untuk employment_type=harian)');
        });

        // Tambah kolom is_teacher ke tabel roles
        Schema::table('roles', function (Blueprint $table) {
            $table->boolean('is_teacher')->default(false)->after('bypass_approval')
                  ->comment('Apakah role ini termasuk pengajar (muncul dalam pilihan tukar jam)');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['employment_type', 'monthly_salary', 'hourly_rate', 'daily_rate']);
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('is_teacher');
        });
    }
};
