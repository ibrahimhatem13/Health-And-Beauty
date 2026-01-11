<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_plan_weeks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('fitness_plans')->onDelete('cascade');
            $table->integer('week_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_plan_weeks');
    }
};