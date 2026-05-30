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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('order_number')->unique();  // ORD-2026-XXXX
        $table->string('customer_name');
        $table->string('customer_phone', 20);
        $table->text('address');
        $table->enum('delivery_type', ['pickup', 'delivery'])->default('delivery');
        $table->text('notes')->nullable();
        $table->decimal('total_price', 12, 2);
        $table->enum('status', ['pending', 'confirmed', 'shipped', 'done', 'cancelled'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
