<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customization_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dish_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->boolean('required')->default(false);
            $table->enum('type', ['radio', 'checkbox'])->default('radio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customization_groups');
    }
};
