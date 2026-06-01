<?php

namespace App\Models;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'show_in_sidebar',
    ];

    protected function casts(): array
    {
        return [
            'show_in_sidebar' => 'boolean',
        ];
    }

    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    public function topics()
    {
        return $this->hasMany(Topic::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}