<?php

namespace Database\Seeders;

use Database\Seeders\CarouselSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ConfigurationSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ConfigurationSeeder::class,
            CategorySeeder::class,
            ContentSeeder::class,
            CarouselSeeder::class,
            DivisionSeeder::class,
        ]);
    }
}