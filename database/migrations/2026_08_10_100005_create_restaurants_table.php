<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cuisine');
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->string('delivery_time', 50)->nullable();   // "30-35 min"
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->string('price_range', 100)->nullable();    // "₹300 for two"
            $table->string('image_url')->nullable();
            $table->string('cover_url')->nullable();
            $table->boolean('is_open')->default(true);
            $table->string('opens_at', 20)->nullable();        // "11:00 AM"
            $table->string('offer')->nullable();               // "50% OFF up to ₹100"
            $table->string('coupon_code', 50)->nullable();
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
