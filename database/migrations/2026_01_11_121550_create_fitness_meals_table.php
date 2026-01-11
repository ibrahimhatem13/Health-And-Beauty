<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_meals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->integer('prep_time')->comment('preparation time in minutes');
            $table->decimal('calories', 8, 2);
            $table->decimal('serving_size', 8, 2)->comment('serving size in grams');
            $table->decimal('protein', 8, 2)->comment('protein in grams');
            $table->decimal('carbs', 8, 2)->comment('carbohydrates in grams');
            $table->decimal('sugar', 8, 2)->comment('sugar in grams');
            $table->decimal('magnesium', 8, 2)->nullable()->comment('magnesium in grams');
            $table->foreignId('category_id')->constrained('fitness_meal_categories')->onDelete('cascade');
            $table->json('tags')->nullable()->comment('meal tags like vegan, low-calorie, etc');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_meals');
    }
};