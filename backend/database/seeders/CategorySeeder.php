<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    private array $data = [
        'Berita Sekolah' => ['Kegiatan', 'Pengumuman', 'Kebijakan'],
        'Prestasi' => ['Akademik', 'Non-Akademik', 'Lomba'],
        'Ekstrakurikuler' => ['Pramuka', 'Paskibra', 'PMR'],
        'Olahraga' => ['Sepak Bola', 'Basket', 'Voli'],
        'Seni & Budaya' => ['Tari', 'Musik', 'Teater'],
        'Teknologi' => ['Coding', 'Robotik', 'Desain'],
    ];

    public function run(): void
    {
        foreach ($this->data as $categoryName => $topics) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'description' => "Kategori {$categoryName} SMKN 2 Karanganyar",
                'show_in_sidebar' => in_array($categoryName, ['Berita Sekolah', 'Prestasi', 'Olahraga']),
            ]);

            foreach ($topics as $topicName) {
                Topic::create([
                    'category_id' => $category->id,
                    'name' => $topicName,
                    'slug' => Str::slug($topicName),
                ]);
            }
        }
    }
}