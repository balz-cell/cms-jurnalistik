<?php

use App\Models\Configuration;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Configuration::firstOrCreate(
            ['key' => 'hero_image'],
            ['key' => 'hero_image', 'value' => null, 'type' => 'text']
        );
        Configuration::firstOrCreate(
            ['key' => 'hero_title'],
            ['key' => 'hero_title', 'value' => 'Selamat Datang di Portal Berita Jurnalistik SMKN 2 Karanganyar', 'type' => 'text']
        );
    }

    public function down(): void
    {
        Configuration::whereIn('key', ['hero_image', 'hero_title'])->delete();
    }
};