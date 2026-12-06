<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->enum('department', ['cast', 'directing', 'writing', 'production', 'camera', 'editing', 'sound', 'art', 'visual_effects']);
            $table->string('character_name')->nullable();
            $table->string('job', 100)->nullable();
            $table->smallInteger('billing_order')->default(0);
            $table->timestamps();

            $table->index(['movie_id', 'department', 'billing_order']);
            $table->index(['person_id', 'department']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_credits');
    }
};
