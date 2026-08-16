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
        try {
            Schema::table('wishlists', function (Blueprint $table) {
                $table->index(['user_id', 'item_type', 'item_id'], 'wishlists_user_type_item_idx');
            });
        } catch (\Exception $e) {
            // Index likely already exists
        }

        try {
            Schema::table('otps', function (Blueprint $table) {
                $table->index(['phone', 'country_code', 'otp_id'], 'otps_phone_country_otp_id_idx');
            });
        } catch (\Exception $e) {
            // Index likely already exists
        }

        try {
            Schema::table('coupons', function (Blueprint $table) {
                $table->index('code', 'coupons_code_idx');
            });
        } catch (\Exception $e) {
            // Index likely already exists
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropIndex('wishlists_user_type_item_idx');
        });

        Schema::table('otps', function (Blueprint $table) {
            $table->dropIndex('otps_phone_country_otp_id_idx');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropIndex('coupons_code_idx');
        });
    }
};
