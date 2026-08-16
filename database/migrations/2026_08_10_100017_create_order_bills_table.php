<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('item_total');
            $table->unsignedInteger('delivery_fee');
            $table->unsignedInteger('taxes_and_charges');
            $table->unsignedInteger('coupon_discount')->default(0);
            $table->unsignedInteger('grand_total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_bills');
    }
};
