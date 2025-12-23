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
        Schema::create('video_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained()->onDelete('cascade');
            $table->foreignId('presenter_id')->constrained()->onDelete('cascade'); // الضيف من جدول presenters
            $table->integer('order')->default(0); // ترتيب الضيوف
            $table->timestamps();

            // كل ضيف يظهر في كل فيديو مرة واحدة بس
            $table->unique(['video_id', 'presenter_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_guests');
    }
};
