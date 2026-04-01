<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // PAYROLL SETTINGS — Konfigurasi global penggajian
        // ============================================================
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();    // Contoh: 'hourly_rate', 'infaq_amount', 'payroll_day'
            $table->string('value');            // Nilai dari setting (selalu string, cast di model)
            $table->string('label');            // Label tampilan: "Rate Per Jam Honorer"
            $table->string('type')->default('number'); // number | percent | date | text
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ============================================================
        // PAYROLL PERIODS — Periode penggajian per bulan
        // ============================================================
        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');   // 1 - 12
            $table->unsignedSmallInteger('year');   // 2024, 2025, ...
            $table->date('period_start');           // Awal periode (misal: 26 Feb)
            $table->date('period_end');             // Akhir periode (misal: 25 Mar)
            $table->date('payment_date')->nullable(); // Tanggal pembayaran aktual
            $table->enum('status', ['draft', 'proses', 'selesai'])->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['month', 'year']); // Satu periode per bulan
        });

        // ============================================================
        // PAYROLL ENTRIES — Slip gaji per pegawai per periode
        // ============================================================
        Schema::create('payroll_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();

            // Snapshot tipe kepegawaian saat diproses
            $table->enum('employment_type_snapshot', ['tetap', 'honorer', 'harian']);

            // ---- KOMPONEN PEMASUKAN ----
            // Untuk tetap:
            $table->decimal('base_salary', 12, 2)->default(0)
                  ->comment('Gaji pokok (untuk tetap)');

            // Untuk honorer:
            $table->decimal('teaching_hours', 5, 2)->default(0)
                  ->comment('Total jam mengajar bulan ini (dari absen + swap)');
            $table->decimal('hourly_rate_snapshot', 10, 2)->default(0)
                  ->comment('Rate/jam saat diproses (snapshot dari payroll_settings)');
            $table->decimal('teaching_pay', 12, 2)->default(0)
                  ->comment('= teaching_hours × hourly_rate_snapshot');
            $table->decimal('swap_hours_added', 5, 2)->default(0)
                  ->comment('Jam tambahan dari menggantikan pengajar lain');
            $table->decimal('swap_hours_deducted', 5, 2)->default(0)
                  ->comment('Jam dikurangi karena digantikan');

            // Untuk harian:
            $table->integer('working_days')->default(0)
                  ->comment('Jumlah hari hadir bulan ini');
            $table->decimal('daily_rate_snapshot', 10, 2)->default(0)
                  ->comment('Rate/hari saat diproses');
            $table->decimal('daily_pay', 12, 2)->default(0)
                  ->comment('= working_days × daily_rate_snapshot');

            // Tunjangan bersama (semua tipe):
            $table->decimal('transport_allowance', 10, 2)->default(0)
                  ->comment('Tunjangan transport (diambil dari payroll_settings)');
            $table->decimal('meal_allowance', 10, 2)->default(0)
                  ->comment('Tunjangan makan (diambil dari payroll_settings)');
            $table->decimal('tahfidz_bonus', 10, 2)->default(0)
                  ->comment('Bonus tahfidz');
            $table->decimal('other_income', 10, 2)->default(0)
                  ->comment('Pemasukan lain (bonus insidental, dll)');
            $table->string('other_income_note', 255)->nullable()
                  ->comment('Keterangan pemasukan lain');

            // ---- KOMPONEN POTONGAN ----
            $table->decimal('infaq', 10, 2)->default(0);
            $table->decimal('bpjs_health', 10, 2)->default(0);
            $table->decimal('bpjs_employment', 10, 2)->default(0);
            $table->decimal('pph21', 10, 2)->default(0)
                  ->comment('Pajak PPh 21 (umumnya hanya untuk tetap)');
            $table->decimal('koperasi', 10, 2)->default(0);
            $table->decimal('other_deduction', 10, 2)->default(0)
                  ->comment('Potongan lain (cicilan, dll)');
            $table->string('other_deduction_note', 255)->nullable()
                  ->comment('Keterangan potongan lain');

            // ---- HASIL AKHIR ----
            $table->decimal('gross_income', 12, 2)->default(0)
                  ->comment('Total seluruh pemasukan sebelum potongan');
            $table->decimal('total_deduction', 12, 2)->default(0)
                  ->comment('Total seluruh potongan');
            $table->decimal('net_income', 12, 2)->default(0)
                  ->comment('THP = gross_income - total_deduction');

            $table->enum('status', ['draft', 'final', 'paid'])->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['payroll_period_id', 'employee_id']);
        });

        // ============================================================
        // SESSION SWAPS — Permintaan tukar sesi mengajar
        // ============================================================
        Schema::create('session_swaps', function (Blueprint $table) {
            $table->id();
            $table->string('swap_code')->unique(); // SW-001, SW-002, ...
            $table->foreignId('requester_id')->constrained('employees')->cascadeOnDelete()
                  ->comment('Pengajar yang meminta tukar');
            $table->foreignId('substitute_id')->constrained('employees')->cascadeOnDelete()
                  ->comment('Pengajar yang menggantikan');
            $table->foreignId('schedule_id')->constrained('schedule_sessions')->cascadeOnDelete()
                  ->comment('Sesi yang ditukar');
            $table->date('swap_date')
                  ->comment('Tanggal spesifik tukar jam (bukan permanen)');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu');
            $table->text('reason')->nullable();
            $table->text('admin_note')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            // Snapshot untuk audit / payroll engine
            $table->decimal('session_hours', 5, 2)->default(0)
                  ->comment('Durasi sesi dalam jam (diisi saat disetujui)');
            $table->enum('requester_type', ['tetap', 'honorer', 'harian'])->nullable()
                  ->comment('Employment type requester saat swap terjadi (snapshot)');
            $table->enum('substitute_type', ['tetap', 'honorer', 'harian'])->nullable()
                  ->comment('Employment type substitute saat swap terjadi (snapshot)');

            $table->timestamps();
        });

        // ============================================================
        // SWAP PAYROLL LOGS — Rekam efek tukar jam ke payroll (audit)
        // ============================================================
        Schema::create('swap_payroll_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_swap_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('hours_added', 5, 2)->default(0)
                  ->comment('Jam bertambah (untuk substitute yang honorer)');
            $table->decimal('hours_deducted', 5, 2)->default(0)
                  ->comment('Jam berkurang (untuk requester yang honorer)');
            $table->decimal('pay_effect', 10, 2)->default(0)
                  ->comment('Efek rupiah ke payroll (positif=tambah, negatif=kurang)');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('swap_payroll_logs');
        Schema::dropIfExists('session_swaps');
        Schema::dropIfExists('payroll_entries');
        Schema::dropIfExists('payroll_periods');
        Schema::dropIfExists('payroll_settings');
    }
};
