<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollPeriod extends Model
{
    protected $fillable = [
        'month',
        'year',
        'period_start',
        'period_end',
        'payment_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
        'payment_date' => 'date',
        'month'        => 'integer',
        'year'         => 'integer',
    ];

    // =================== Relations ===================

    public function entries(): HasMany
    {
        return $this->hasMany(PayrollEntry::class);
    }

    // =================== Accessors / Helpers ===================

    /**
     * E.g. "Maret 2026"
     */
    public function getLabelAttribute(): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return ($months[$this->month] ?? $this->month) . ' ' . $this->year;
    }

    public function isDraft(): bool    { return $this->status === 'draft'; }
    public function isProses(): bool   { return $this->status === 'proses'; }
    public function isSelesai(): bool  { return $this->status === 'selesai'; }
}
