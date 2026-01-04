<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['card', 'cash', 'apple_pay'])->default('card');
            $table->string('transaction_id')->unique()->nullable(); // من payment gateway
            $table->string('paymob_order_id')->nullable();
            $table->text('payment_response')->nullable();
            $table->string('card_last_four')->nullable(); // آخر 4 أرقام من الكارت
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};