<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_code',
        'type',
        'reason',
        'description',
        'start_date',
        'end_date',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'attachment',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'cuti_tahunan' => 'Cuti Tahunan',
            'izin_sakit' => 'Izin Sakit',
            'izin_keluar' => 'Izin Keluar',
            'cuti_umroh' => 'Cuti Umroh',
            'izin_mendadak' => 'Izin Mendadak',
            'dinas_luar' => 'Dinas Luar',
            default => $this->type,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'warning',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function getDurationDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public static function generateCode(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $num = $last ? intval(substr($last->leave_code, 3)) + 1 : 1;
        return 'LV-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
