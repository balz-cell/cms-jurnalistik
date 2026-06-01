<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
    ];

    public function anggotaJurnals()
    {
        return $this->belongsToMany(AnggotaJurnal::class, 'anggota_division')
            ->withTimestamps();
    }
}
