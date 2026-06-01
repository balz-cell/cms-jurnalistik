<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            ['name' => 'Kameramen', 'slug' => 'kameramen', 'order' => 1],
            ['name' => 'Penulis', 'slug' => 'penulis', 'order' => 2],
            ['name' => 'Editor', 'slug' => 'editor', 'order' => 3],
            ['name' => 'Reporter', 'slug' => 'reporter', 'order' => 4],
        ];

        foreach ($divisions as $div) {
            Division::firstOrCreate(
                ['slug' => $div['slug']],
                $div
            );
        }
    }
}
