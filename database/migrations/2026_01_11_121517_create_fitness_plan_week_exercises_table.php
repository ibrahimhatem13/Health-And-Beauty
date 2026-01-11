<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_plan_week_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_week_id')->constrained('fitness_plan_weeks')->onDelete('cascade');
            $table->foreignId('exercise_id')->constrained('fitness_exercises')->onDelete('cascade');
            $table->integer('day_number')->comment('day in the week 1-7');
            $table->integer('order')->default(1)->comment('exercise order in the day');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_plan_week_exercises');
    }
};