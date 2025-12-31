<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialty_id')->constrained()->onDelete('cascade');
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['hospital', 'clinic'])->default('hospital');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('address');
            $table->string('phone')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('price_range')->default(0); // متوسط السعر بالجنيه
            
            // Statistics
            $table->integer('patients_count')->default(0); // 100+ ألف مريض
            $table->integer('specialists_count')->default(0); // 20+ ألف متخصص
            $table->integer('experience_years')->default(0); // 20+ عام الخبرة
            
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};