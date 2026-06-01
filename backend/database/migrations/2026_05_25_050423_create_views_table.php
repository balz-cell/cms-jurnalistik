<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')
                  ->constrained('contents')
                  ->cascadeOnDelete();
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('viewer_ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('viewed_at')->nullable(); // <-- ganti ke nullable
        });

        // Index untuk query analytics
        Schema::table('views', function (Blueprint $table) {
            $table->index(['content_id', 'viewed_at']);
            $table->index(['viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('views');
    }
};