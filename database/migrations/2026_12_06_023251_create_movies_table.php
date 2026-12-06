<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('overview')->nullable();
            $table->date('release_date')->nullable();
            $table->smallInteger('runtime_minutes')->nullable();
            $table->enum('status', ['rumored', 'planned', 'in_production', 'post_production', 'released', 'canceled'])->default('released');
            $table->string('original_language', 10)->nullable();
            $table->string('certification', 10)->nullable();
            $table->bigInteger('budget')->nullable();
            $table->bigInteger('revenue')->nullable();
            $table->string('imdb_id', 20)->nullable()->unique();
            $table->boolean('is_adult')->default(false);

            $table->double('popularity')->default(0);
            $table->decimal('rating_average', 3, 1)->default(0);
            $table->integer('ratings_count')->default(0);
            $table->integer('favorites_count')->default(0);
            $table->integer('threads_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index('release_date');
            $table->index('popularity');
            $table->index(['rating_average', 'ratings_count']);
            $table->fullText(['title', 'overview']);
        });

        DB::statement('alter table movies add constraint movies_rating_average_check check (rating_average >= 0 and rating_average <= 10)');
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
