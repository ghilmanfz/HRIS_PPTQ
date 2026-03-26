<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ScheduleSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'subject_id',
        'class_room_id',
        'day_of_week',
        'start_time',
        'end_time',
        'semester',
        'academic_year',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function getDurationInHoursAttribute(): float
    {
        return Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time)) / 60;
    }

    public function getDayLabelAttribute(): string
    {
        return ucfirst($this->day_of_week);
    }

    public static function daysOfWeek(): array
    {
        return ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'ahad'];
    }
}
