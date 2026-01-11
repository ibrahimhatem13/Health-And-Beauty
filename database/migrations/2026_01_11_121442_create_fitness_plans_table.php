<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->integer('duration_weeks');
            $table->enum('type', ['cardio', 'strength', 'mixed'])->default('mixed');
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->decimal('success_rate', 5, 2)->nullable()->comment('success rate percentage');
            $table->string('image')->nullable();
            $table->json('goals')->nullable()->comment('array of plan goals');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_plans');
    }
};