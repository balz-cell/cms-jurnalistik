<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    private static $categories = [
        'Berita Sekolah',
        'Prestasi',
        'Ekstrakurikuler',
        'Olahraga',
        'Seni & Budaya',
        'Teknologi',
        'Lingkungan',
        'Opini',
    ];

    private static $index = 0;

    public function definition(): array
    {
        $name = self::$categories[self::$index % count(self::$categories)];
        self::$index++;

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'show_in_sidebar' => fake()->boolean(70),
        ];
    }
}