<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class View extends Model
{
    use HasFactory;

    protected $fillable = [
        'content_id',
        'user_id',
        'viewer_ip',
        'user_agent',
        'viewed_at',
    ];

    public $timestamps = false; // <-- tambahin ini, karena gak pakai created_at/updated_at

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}