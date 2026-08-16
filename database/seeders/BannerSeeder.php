<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'       => '50% OFF on First Order',
                'subtitle'    => 'Use code WELCOME50 at checkout',
                'gradient'    => ['#FF5A3C', '#FF8A65'],
                'action_type' => 'coupon',
                'action_value'=> 'WELCOME50',
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'title'       => 'Craving Biryani?',
                'subtitle'    => 'Top rated biryanis near you starting at ₹199',
                'gradient'    => ['#E65100', '#F57C00'],
                'action_type' => 'category',
                'action_value'=> 'biryani',
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'title'       => 'Weekend Pizza Feast',
                'subtitle'    => 'Flat ₹150 OFF on orders above ₹499',
                'gradient'    => ['#C62828', '#E53935'],
                'action_type' => 'restaurant',
                'action_value'=> 'la-pinoz-pizza',
                'sort_order'  => 3,
                'is_active'   => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['title' => $b['title']], $b);
        }
    }
}
