<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code'            => 'WELCOME50',
                'discount_amount' => 50,
                'min_order'       => 199,
                'max_discount'    => 100,
                'is_active'       => true,
                'expires_at'      => now()->addMonths(6),
            ],
            [
                'code'            => 'FOODIE20',
                'discount_amount' => 50,
                'min_order'       => 299,
                'max_discount'    => 50,
                'is_active'       => true,
                'expires_at'      => now()->addMonths(3),
            ],
            [
                'code'            => 'SUPER60',
                'discount_amount' => 120,
                'min_order'       => 349,
                'max_discount'    => 120,
                'is_active'       => true,
                'expires_at'      => now()->addMonths(2),
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}
