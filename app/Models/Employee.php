<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nik',
        'full_name',
        'gender',
        'place_of_birth',
        'date_of_birth',
        'address',
        'role_type',
        'position',
        'unit_kerja',
        'education_level',
        'education_institution',
        'join_date',
        'end_date',
        'status',
        'leave_balance',
        'photo',
        'employment_type',
        'monthly_salary',
        'hourly_rate',
        'daily_rate',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth'  => 'date',
            'join_date'      => 'date',
            'end_date'       => 'date',
            'monthly_salary' => 'decimal:2',
            'hourly_rate'    => 'decimal:2',
            'daily_rate'     => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedules()
    {
        return $this->hasMany(ScheduleSession::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function payrollEntries()
    {
        return $this->hasMany(PayrollEntry::class);
    }

    public function swapsAsRequester()
    {
        return $this->hasMany(SessionSwap::class, 'requester_id');
    }

    public function swapsAsSubstitute()
    {
        return $this->hasMany(SessionSwap::class, 'substitute_id');
    }

    public function isTeacher(): bool
    {
        return in_array($this->role_type, ['ustadz', 'ustadzah']);
    }

    public function isHonorer(): bool
    {
        return $this->employment_type === 'honorer';
    }

    public function isTetap(): bool
    {
        return $this->employment_type === 'tetap';
    }

    public function isHarian(): bool
    {
        return $this->employment_type === 'harian';
    }

    public function getEmploymentTypeLabelAttribute(): string
    {
        return match ($this->employment_type) {
            'tetap'   => 'Tetap',
            'honorer' => 'Honorer',
            'harian'  => 'Harian',
            default   => $this->employment_type ?? '-',
        };
    }

    public function getYearsOfServiceAttribute(): int
    {
        if (!$this->join_date) return 0;
        return $this->join_date->diffInYears(Carbon::now());
    }

    public function getWeeklyTeachingHoursAttribute(): float
    {
        return $this->schedules()
            ->where('is_active', true)
            ->get()
            ->sum(function ($session) {
                return Carbon::parse($session->start_time)->diffInMinutes(Carbon::parse($session->end_time)) / 60;
            });
    }

    public function getAttendancePercentageAttribute(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 0;
        $hadir = $this->attendances()->where('status', 'hadir')->count();
        return round(($hadir / $total) * 100, 1);
    }

    public function getRoleTypeLabelAttribute(): string
    {
        return match($this->role_type) {
            'ustadz' => 'Ustadz',
            'ustadzah' => 'Ustadzah',
            'staf' => 'Staf',
            default => $this->role_type,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'aktif' => 'success',
            'cuti' => 'warning',
            'nonaktif' => 'danger',
            default => 'secondary',
        };
    }

}
