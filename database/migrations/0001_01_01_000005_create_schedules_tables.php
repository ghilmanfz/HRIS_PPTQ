<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tahfidz Al-Quran, Bahasa Arab, Fiqih, Hadits, Matematika, etc.
            $table->string('category')->nullable(); // Tahfidz, Kitab, Bahasa, Umum
            $table->string('color')->default('#16a34a'); // For calendar display
            $table->timestamps();
        });

        Schema::create('class_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 7A, 8B, 9C, 10A, etc.
            $table->string('level')->nullable(); // Kelas 7, Kelas 8, etc.
            $table->string('location')->nullable(); // Gedung Zaid, Lab Bahasa, Masjid Utama
            $table->integer('capacity')->default(30);
            $table->timestamps();
        });

        Schema::create('schedule_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_room_id')->constrained()->cascadeOnDelete();
            $table->enum('day_of_week', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'ahad']);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('semester')->nullable(); // Ganjil, Genap
            $table->string('academic_year')->nullable(); // 2024/2025
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_sessions');
        Schema::dropIfExists('class_rooms');
        Schema::dropIfExists('subjects');
    }
};
