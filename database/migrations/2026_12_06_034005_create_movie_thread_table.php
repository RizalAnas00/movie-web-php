<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_thread', function (Blueprint $table) {
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('thread_id')->constrained()->cascadeOnDelete();

            $table->primary(['movie_id', 'thread_id']);
            $table->index('thread_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_thread');
    }
};
