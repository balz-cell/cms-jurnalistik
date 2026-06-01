<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')
                  ->constrained('contents')
                  ->cascadeOnDelete();
            $table->foreignId('topic_id')
                  ->constrained('topics')
                  ->cascadeOnDelete();
            $table->timestamps(); // <-- ganti dari ->useCurrent() ke ->timestamps()

            $table->unique(['content_id', 'topic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_topic');
    }
};