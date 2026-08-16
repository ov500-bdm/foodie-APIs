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
        Schema::table('dishes', function (Blueprint $table) {
            $table->index(['restaurant_id', 'is_available'], 'dishes_restaurant_available_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['restaurant_id', 'status'], 'orders_restaurant_status_idx');
        });

        Schema::table('otps', function (Blueprint $table) {
            $table->index(['phone', 'country_code', 'verified_at'], 'otps_phone_verified_idx');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->index(['user_id', 'is_default'], 'addresses_user_default_idx');
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->index(['user_id', 'item_type', 'item_id'], 'wishlists_user_type_item_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropIndex('wishlists_user_type_item_idx');
        });

        Schema::table('dishes', function (Blueprint $table) {
            $table->dropIndex('dishes_restaurant_available_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_restaurant_status_idx');
        });

        Schema::table('otps', function (Blueprint $table) {
            $table->dropIndex('otps_phone_verified_idx');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropIndex('addresses_user_default_idx');
        });
    }
};
