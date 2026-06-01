<?php

namespace Database\Seeders;

use App\Models\Configuration;
use Illuminate\Database\Seeder;

class ConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            ['key' => 'website_title', 'value' => 'Jurnalistik SMKN 2 Karanganyar'],
            ['key' => 'website_description', 'value' => 'Portal Berita Resmi Ekstrakurikuler Jurnalistik SMKN 2 Karanganyar'],
            ['key' => 'about', 'value' => 'Kami adalah ekstrakurikuler jurnalistik yang berdedikasi untuk menyajikan berita terkini seputar SMKN 2 Karanganyar.'],
            ['key' => 'instagram', 'value' => '@jurnalistik_smkn2kra'],
            ['key' => 'facebook', 'value' => 'jurnalistiksmkn2kra'],
            ['key' => 'email', 'value' => 'jurnal@smkn2kra.sch.id'],
            ['key' => 'address', 'value' => 'Jl. Raya Karanganyar No. 123, Karanganyar'],
            ['key' => 'phone', 'value' => '08123456789'],
            ['key' => 'logo', 'value' => 'logo.png'],
            ['key' => 'hero_image', 'value' => null],
            ['key' => 'hero_title', 'value' => 'Selamat Datang di Portal Berita Jurnalistik SMKN 2 Karanganyar'],
        ];

        foreach ($configs as $config) {
            Configuration::firstOrCreate(['key' => $config['key']], $config);
        }
    }
}