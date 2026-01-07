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
        Schema::create('fashion_short_video_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('fashion_short_video_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['like', 'love']); // نوع الريأكت
            $table->timestamps();
            $table->unique(['user_id', 'fashion_short_video_id'],'fashion_video_user_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fashion_short_video_reactions');
    }
};
