<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Models\AnggotaJurnal;
use App\Models\Comment;
use App\Models\Content;
use App\Models\Gallery;
use App\Models\Like;
use App\Models\View;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'avatar',
        'role',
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
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // Relationships
    public function anggotaJurnal()
    {
        return $this->hasOne(AnggotaJurnal::class);
    }

    public function contents()
    {
        return $this->hasMany(Content::class, 'author_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function views()
    {
        return $this->hasMany(View::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'uploaded_by');
    }

    // Helper Methods
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isKontributor(): bool
    {
        return $this->role === UserRole::KONTRIBUTOR;
    }

    public function isAnggotaJurnals(): bool
    {
        return $this->role === UserRole::ANGGOTA_JURNALS;
    }

    public function isUser(): bool
    {
        return $this->role === UserRole::USER;
    }

    public function hasRole(array|string $roles): bool
    {
        if (is_string($roles)) {
            return $this->role->value === $roles;
        }
        return in_array($this->role->value, $roles);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return '/storage/' . $this->avatar;
        }
        return '/images/default-avatar.svg';
    }
}