<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE anggota_jurnals MODIFY division VARCHAR(100) NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE anggota_jurnals SET division = "" WHERE division IS NULL');
        DB::statement('ALTER TABLE anggota_jurnals MODIFY division VARCHAR(100) NOT NULL');
    }
};
