<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'bypass_approval',
        'is_teacher',
    ];

    protected function casts(): array
    {
        return [
            'bypass_approval' => 'boolean',
            'is_teacher'      => 'boolean',
        ];
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function hasPermission(string $module, string $action): bool
    {
        return $this->permissions()->where('module', $module)->where('action', $action)->exists();
    }
}
