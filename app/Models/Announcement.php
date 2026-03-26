<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'priority',
        'created_by',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'akademik' => 'Akademik',
            'sdm' => 'SDM',
            'umum' => 'Umum',
            'pelatihan' => 'Pelatihan',
            'event' => 'Event',
            'sistem' => 'Sistem',
            default => $this->category,
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'akademik' => 'blue',
            'sdm' => 'green',
            'umum' => 'gray',
            'pelatihan' => 'purple',
            'event' => 'orange',
            'sistem' => 'red',
            default => 'gray',
        };
    }
}
