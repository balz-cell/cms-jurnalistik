<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('anggota_division', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_jurnal_id')->constrained('anggota_jurnals')->cascadeOnDelete();
            $table->foreignId('division_id')->constrained('divisions')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['anggota_jurnal_id', 'division_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_division');
        Schema::dropIfExists('divisions');
    }
};
