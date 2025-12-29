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
        // جدول منفصل
        Schema::create('short_video_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('short_video_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['like', 'love']); // نوع الريأكت
            $table->timestamps();
            $table->unique(['user_id', 'short_video_id']); // يوزر واحد = ريأكت واحد
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('short_vides_reactions');
    }
};
