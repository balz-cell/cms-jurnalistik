<?php

namespace Database\Seeders;

use App\Models\Carousel;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Selamat Datang di Portal Berita',
                'subtitle' => 'SMKN 2 Karanganyar',
                'display_order' => 1,
            ],
            [
                'title' => 'Prestasi Terbaru Siswa',
                'subtitle' => 'Juara Lomba Tingkat Nasional',
                'display_order' => 2,
            ],
            [
                'title' => 'Penerimaan Anggota Baru',
                'subtitle' => 'Ekstrakurikuler Jurnalistik 2024',
                'display_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            Carousel::create(array_merge($slide, [
                'image_path' => 'carousels/default-banner.png',
                'link_url' => '#',
                'is_active' => true,
            ]));
        }
    }
}