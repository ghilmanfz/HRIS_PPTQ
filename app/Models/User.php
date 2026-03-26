<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'nip',
        'phone',
        'avatar',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles()->where('slug', $slug)->exists();
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles()->whereIn('slug', $slugs)->exists();
    }

    public function hasPermission(string $module, string $action): bool
    {
        return $this->roles()->whereHas('permissions', function ($q) use ($module, $action) {
            $q->where('module', $module)->where('action', $action);
        })->exists();
    }

    public function canAccessModule(string $module): bool
    {
        return $this->hasPermission($module, 'read');
    }

    public function accessibleModules(): array
    {
        return $this->roles()
            ->with('permissions')
            ->get()
            ->flatMap(fn($r) => $r->permissions)
            ->where('action', 'read')
            ->pluck('module')
            ->unique()
            ->values()
            ->toArray();
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['administrator-utama', 'staf-hrd']);
    }
}
