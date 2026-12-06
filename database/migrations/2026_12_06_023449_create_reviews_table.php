<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('rating');
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->boolean('contains_spoilers')->default(false);
            $table->integer('likes_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'movie_id']);
            $table->index(['movie_id', 'created_at']);
            $table->index(['movie_id', 'likes_count']);
        });

        DB::statement('alter table reviews add constraint reviews_rating_check check (rating between 1 and 10)');
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
