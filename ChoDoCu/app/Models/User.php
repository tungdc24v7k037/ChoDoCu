<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    'email',
    'password',
    'avatar',
    'phone',
    'address',
    'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'locked_at' => 'datetime',
        'locked_until' => 'datetime',
    ];
}
    public function listings(): HasMany
{
    return $this->hasMany(Listing::class);
}
public function roles()
{
    return $this->belongsToMany(Role::class, 'user_roles');
}

public function hasRole(string $slug): bool
{
    return $this->roles()->where('slug', $slug)->exists();
}

public function hasPermission(string $slug): bool
{
    return $this->roles()
        ->whereHas('permissions', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })
        ->exists();
}
public function favorites(): HasMany
{
    return $this->hasMany(Favorite::class);
}
// Kiểm tra tài khoản có đang bị khóa không
public function isLocked(): bool
{
    return $this->locked_at !== null
        && (
            $this->locked_until === null
            || $this->locked_until->isFuture()
        );
}

// Kiểm tra quyền quản lý tài khoản khác
public function canManageUser(User $target): bool
{
    // Không được tự khóa chính mình
    if ($this->id === $target->id) {
        return false;
    }

    $this->loadMissing('roles');
    $target->loadMissing('roles');

    // Không được khóa Super Admin
    if ($target->roles->contains('slug', 'super-admin')) {
        return false;
    }

    // Super Admin được quản lý Admin và thành viên
    if ($this->roles->contains('slug', 'super-admin')) {
        return true;
    }

    // Admin chỉ được quản lý thành viên thông thường
    return $this->roles->contains('slug', 'admin')
        && !$target->roles->contains('slug', 'admin');
}
}