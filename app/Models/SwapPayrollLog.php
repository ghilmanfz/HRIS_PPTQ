<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SwapPayrollLog extends Model
{
    protected $fillable = [
        'session_swap_id',
        'payroll_period_id',
        'employee_id',
        'hours_added',
        'hours_deducted',
        'pay_effect',
        'note',
    ];

    protected $casts = [
        'hours_added'    => 'decimal:2',
        'hours_deducted' => 'decimal:2',
        'pay_effect'     => 'decimal:2',
    ];

    // =================== Relations ===================

    public function sessionSwap(): BelongsTo
    {
        return $this->belongsTo(SessionSwap::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
