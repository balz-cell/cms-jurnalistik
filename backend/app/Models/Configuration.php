<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuration extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    const CREATED_AT = null;

    public $timestamps = true;

    protected function casts(): array
    {
        return [
            'updated_at' => 'datetime',
        ];
    }

    public static function getValue(string $key, $default = null): ?string
    {
        return Cache::remember("config.{$key}", 3600, function () use ($key, $default) {
            $config = static::where('key', $key)->first();
            return $config ? $config->value : $default;
        });
    }

    public static function setValue(string $key, ?string $value, string $type = 'text'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );

        Cache::forget("config.{$key}");
    }

    public static function getAllAsArray(): array
    {
        return Cache::remember('config.all', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('config.all');
        });
    }
}