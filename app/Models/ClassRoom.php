<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'location',
        'capacity',
    ];

    public function scheduleSessions()
    {
        return $this->hasMany(ScheduleSession::class);
    }
}
