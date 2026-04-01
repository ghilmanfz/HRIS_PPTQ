<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollEntry extends Model
{
    protected $fillable = [
        'payroll_period_id',
        'employee_id',
        'employment_type_snapshot',
        // Gaji Pokok / Komponen Penghasilan
        'base_salary',
        'teaching_hours',
        'hourly_rate_snapshot',
        'teaching_pay',
        'swap_hours_added',
        'swap_hours_deducted',
        'working_days',
        'daily_rate_snapshot',
        'daily_pay',
        'transport_allowance',
        'meal_allowance',
        'tahfidz_bonus',
        'other_income',
        'other_income_note',
        // Potongan
        'infaq',
        'bpjs_health',
        'bpjs_employment',
        'pph21',
        'koperasi',
        'other_deduction',
        'other_deduction_note',
        // Hasil
        'gross_income',
        'total_deduction',
        'net_income',
        // Status
        'status',
        'notes',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'base_salary'           => 'decimal:2',
        'teaching_pay'          => 'decimal:2',
        'daily_pay'             => 'decimal:2',
        'transport_allowance'   => 'decimal:2',
        'meal_allowance'        => 'decimal:2',
        'tahfidz_bonus'         => 'decimal:2',
        'other_income'          => 'decimal:2',
        'infaq'                 => 'decimal:2',
        'bpjs_health'           => 'decimal:2',
        'bpjs_employment'       => 'decimal:2',
        'pph21'                 => 'decimal:2',
        'koperasi'              => 'decimal:2',
        'other_deduction'       => 'decimal:2',
        'gross_income'          => 'decimal:2',
        'total_deduction'       => 'decimal:2',
        'net_income'            => 'decimal:2',
        'hourly_rate_snapshot'  => 'decimal:2',
        'daily_rate_snapshot'   => 'decimal:2',
        'teaching_hours'        => 'decimal:2',
        'swap_hours_added'      => 'decimal:2',
        'swap_hours_deducted'   => 'decimal:2',
        'working_days'          => 'integer',
        'processed_at'          => 'datetime',
    ];

    // =================== Relations ===================

    public function period(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // =================== Helpers ===================

    public function isDraft(): bool    { return $this->status === 'draft'; }
    public function isFinalized(): bool { return $this->status === 'final'; }
    public function isPaid(): bool     { return $this->status === 'paid'; }
}
