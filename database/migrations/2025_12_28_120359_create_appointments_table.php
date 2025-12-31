<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('specialty_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_schedule_id')->constrained()->onDelete('cascade');
            
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->text('notes')->nullable();
            
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            
            // Pricing
            $table->decimal('consultation_fee', 10, 2)->default(0); // عيادة الأسنان
            $table->decimal('service_fee', 10, 2)->default(0); // المجموع الفرعي
            $table->decimal('app_fee', 10, 2)->default(0); // عمولة التطبيق
            $table->decimal('total_amount', 10, 2)->default(0); // المبلغ الكلي
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};