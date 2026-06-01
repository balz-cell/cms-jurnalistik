<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaJurnal extends Model
{
    use HasFactory;

    protected $table = 'anggota_jurnals';

    protected $fillable = [
        'user_id',
        'nis',
        'photo',
        'full_name',
        'division',
        'position',
        'status',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function divisions()
    {
        return $this->belongsToMany(Division::class, 'anggota_division')
            ->withTimestamps();
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return '/storage/' . $this->photo;
        }
        if ($this->user && $this->user->avatar) {
            return $this->user->avatar;
        }
        return '/images/default-avatar.svg';
    }
}
