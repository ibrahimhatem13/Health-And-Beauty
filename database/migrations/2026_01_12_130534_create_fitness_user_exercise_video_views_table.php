<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fitness_user_exercise_video_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('exercise_id')->constrained('fitness_exercises')->onDelete('cascade');
            $table->foreignId('user_plan_id')->nullable()->constrained('fitness_user_plans')->onDelete('cascade');
            $table->integer('week_number')->nullable();
            $table->integer('day_number')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->integer('watch_duration')->default(0)->comment('total watch time in seconds');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // منع التكرار
            $table->unique(['user_id', 'exercise_id', 'user_plan_id', 'week_number', 'day_number'], 'unique_user_exercise_view');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitness_user_exercise_video_views');
    }
};
