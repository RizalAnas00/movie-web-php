<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watchlist_items', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('watched_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['user_id', 'movie_id']);
            $table->index(['user_id', 'watched_at']);
            $table->index('movie_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watchlist_items');
    }
};
