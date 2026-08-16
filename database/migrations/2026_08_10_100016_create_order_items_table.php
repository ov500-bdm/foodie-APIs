<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('dish_id')->nullable();
            $table->string('name');                       // Snapshot of dish name
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('price');             // Snapshot of dish price
            $table->boolean('is_veg')->default(false);
            $table->string('customizations_text')->nullable();  // "Regular • Extra Raita"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
