<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->date('date'); // التاريخ المحدد
            $table->time('time'); // الوقت المحدد (07:00, 08:00, etc.)
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            // كل دكتور عنده slot واحد بس في كل وقت محدد
            $table->unique(['doctor_id', 'date', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};