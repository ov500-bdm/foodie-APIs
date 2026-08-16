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
            $table->string('order_id', 20)->unique();  // FG-XXXXX
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('restaurant_id')->constrained()->restrictOnDelete();
            $table->string('status', 30)->default('confirmed');
            $table->foreignId('address_id')->nullable()->constrained()->nullOnDelete();
            $table->text('delivery_address_snapshot');  // Full address text snapshot
            $table->string('contact_number', 15);
            $table->text('delivery_instructions')->nullable();
            $table->string('payment_method', 30);       // cod, upi, card
            $table->string('coupon_code', 50)->nullable();
            $table->string('estimated_delivery', 50)->nullable();  // "30-40 min"
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
