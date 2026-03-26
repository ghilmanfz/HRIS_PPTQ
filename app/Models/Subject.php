<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'color',
    ];

    public function scheduleSessions()
    {
        return $this->hasMany(ScheduleSession::class);
    }
}
