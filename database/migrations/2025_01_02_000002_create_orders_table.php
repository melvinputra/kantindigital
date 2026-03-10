<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stand_id')->constrained()->cascadeOnDelete();
            $table->enum('pickup_session', ['istirahat_1', 'istirahat_2']);
            $table->enum('payment_method', ['saldo', 'cash']);
            $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            $table->enum('order_status', ['menunggu', 'diproses', 'siap', 'selesai'])->default('menunggu');
            $table->decimal('total_price', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
