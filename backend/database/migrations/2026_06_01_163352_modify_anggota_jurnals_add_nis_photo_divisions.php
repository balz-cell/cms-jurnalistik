<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasNis = Schema::hasColumn('anggota_jurnals', 'nis');
        if (!$hasNis) {
            DB::statement('ALTER TABLE anggota_jurnals DROP FOREIGN KEY anggota_jurnals_user_id_foreign');
            DB::statement('ALTER TABLE anggota_jurnals DROP INDEX anggota_jurnals_user_id_unique');
            DB::statement('ALTER TABLE anggota_jurnals MODIFY user_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE anggota_jurnals ADD CONSTRAINT anggota_jurnals_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
            DB::statement('ALTER TABLE anggota_jurnals ADD nis VARCHAR(50) NULL AFTER user_id');
            DB::statement('ALTER TABLE anggota_jurnals ADD photo VARCHAR(255) NULL AFTER nis');
            DB::statement('ALTER TABLE anggota_jurnals ADD full_name VARCHAR(150) NULL AFTER photo');
        }
    }

    public function down(): void
    {
    }
};
