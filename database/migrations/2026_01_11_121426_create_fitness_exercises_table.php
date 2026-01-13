<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_exercises', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->foreignId('category_id')->constrained('fitness_exercise_categories')->onDelete('cascade');
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->integer('video_duration')->nullable()->comment('video duration in seconds - auto calculated');
            $table->integer('duration')->comment('duration in seconds')->default(0);
            $table->integer('sets')->default(3);
            $table->integer('reps')->nullable();
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->integer('calories_burned')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_exercises');
    }
};
