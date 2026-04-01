<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SessionSwap extends Model
{
    protected $fillable = [
        'swap_code',
        'requester_id',
        'substitute_id',
        'schedule_id',
        'swap_date',
        'status',
        'reason',
        'admin_note',
        'approved_by',
        'approved_at',
        'session_hours',
        'requester_type',
        'substitute_type',
    ];

    protected $casts = [
        'swap_date'    => 'date',
        'approved_at'  => 'datetime',
        'session_hours'=> 'decimal:2',
    ];

    // =================== Boot ===================

    protected static function booted(): void
    {
        static::creating(function (SessionSwap $swap) {
            if (empty($swap->swap_code)) {
                $swap->swap_code = 'SWP-' . strtoupper(Str::random(8));
            }
        });
    }

    // =================== Relations ===================

    public function requester(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requester_id');
    }

    public function substitute(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'substitute_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ScheduleSession::class, 'schedule_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payrollLogs(): HasMany
    {
        return $this->hasMany(SwapPayrollLog::class);
    }

    // =================== Helpers ===================

    public function isPending(): bool   { return $this->status === 'menunggu'; }
    public function isApproved(): bool  { return $this->status === 'disetujui'; }
    public function isRejected(): bool  { return $this->status === 'ditolak'; }
    public function isCompleted(): bool { return $this->status === 'selesai'; }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu'  => '<span class="badge badge-warning">Menunggu</span>',
            'disetujui' => '<span class="badge badge-success">Disetujui</span>',
            'ditolak'   => '<span class="badge badge-danger">Ditolak</span>',
            'selesai'   => '<span class="badge badge-info">Selesai</span>',
            default     => '<span class="badge badge-secondary">' . $this->status . '</span>',
        };
    }
}
