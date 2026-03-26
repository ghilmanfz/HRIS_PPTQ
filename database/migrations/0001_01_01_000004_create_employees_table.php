<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nik')->unique();
            $table->string('full_name');
            $table->enum('gender', ['L', 'P']);
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->enum('role_type', ['ustadz', 'ustadzah', 'staf'])->default('staf');
            $table->string('position')->nullable(); // Jabatan: Kepala Bidang Tahfidz, etc.
            $table->string('unit_kerja')->nullable(); // Kesantrian, Madrasah, etc.
            $table->string('education_level')->nullable();
            $table->string('education_institution')->nullable();
            $table->date('join_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['aktif', 'cuti', 'nonaktif'])->default('aktif');
            $table->integer('leave_balance')->default(12); // Sisa cuti tahunan
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
