<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AnggotaJurnal;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@jurnalistik.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Administrator',
            'role' => 'admin',
        ]);

        // Kontributor
        $kontributor1 = User::create([
            'username' => 'budi_santoso',
            'email' => 'budi@jurnalistik.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Budi Santoso',
            'role' => 'kontributor',
        ]);

        $kontributor2 = User::create([
            'username' => 'siti_nur',
            'email' => 'siti@jurnalistik.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Siti Nurhaliza',
            'role' => 'kontributor',
        ]);

        // Anggota Jurnals
        $anggota1 = User::create([
            'username' => 'andi_pratama',
            'email' => 'andi@jurnalistik.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Andi Pratama',
            'role' => 'anggota_jurnals',
        ]);

        AnggotaJurnal::create([
            'user_id' => $anggota1->id,
            'division' => 'Redaksi',
            'position' => 'Wartawan',
            'status' => 'aktif',
            'joined_at' => '2023-07-15',
        ]);

        $anggota2 = User::create([
            'username' => 'dina_amalia',
            'email' => 'dina@jurnalistik.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Dina Amalia',
            'role' => 'anggota_jurnals',
        ]);

        AnggotaJurnal::create([
            'user_id' => $anggota2->id,
            'division' => 'Fotografi',
            'position' => 'Fotografer',
            'status' => 'aktif',
            'joined_at' => '2024-01-10',
        ]);

        // Regular Users
        User::create([
            'username' => 'rizki_maulana',
            'email' => 'rizki@student.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Rizki Maulana',
            'role' => 'user',
        ]);

        User::create([
            'username' => 'putri_ayu',
            'email' => 'putri@student.sch.id',
            'password' => bcrypt('password'),
            'full_name' => 'Putri Ayu',
            'role' => 'user',
        ]);
    }
}