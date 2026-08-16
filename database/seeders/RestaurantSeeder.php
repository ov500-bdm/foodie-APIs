<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name'          => 'La Pinoz Pizza',
                'cuisine'       => 'Italian, Pizza, Fast Food',
                'rating'        => 4.4,
                'rating_count'  => 1250,
                'delivery_time' => '25-30 min',
                'delivery_fee'  => 30,
                'price_range'   => '₹400 for two',
                'image_url'     => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=800',
                'cover_url'     => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=1200',
                'is_open'       => true,
                'opens_at'      => '11:00 AM',
                'offer'         => '50% OFF up to ₹100',
                'coupon_code'   => 'WELCOME50',
                'description'   => 'Authentic giant pizza slices and cheesy garlic bread.',
                'address'       => '100 Feet Road, Indiranagar, Bangalore',
                'categories'    => ['pizza', 'beverages'],
            ],
            [
                'name'          => 'Meghana Foods Biryani',
                'cuisine'       => 'Biryani, Andhra, South Indian',
                'rating'        => 4.7,
                'rating_count'  => 4500,
                'delivery_time' => '30-35 min',
                'delivery_fee'  => 40,
                'price_range'   => '₹600 for two',
                'image_url'     => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=800',
                'cover_url'     => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=1200',
                'is_open'       => true,
                'opens_at'      => '11:30 AM',
                'offer'         => 'Flat ₹50 OFF',
                'coupon_code'   => 'FOODIE20',
                'description'   => 'Famous spicy Andhra style biryanis made with ghee.',
                'address'       => 'Koramangala 5th Block, Bangalore',
                'categories'    => ['biryani', 'north-indian', 'south-indian'],
            ],
            [
                'name'          => 'Truffles Burger House',
                'cuisine'       => 'Burgers, American, Shakes',
                'rating'        => 4.6,
                'rating_count'  => 3200,
                'delivery_time' => '20-25 min',
                'delivery_fee'  => 25,
                'price_range'   => '₹500 for two',
                'image_url'     => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=800',
                'cover_url'     => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1200',
                'is_open'       => true,
                'opens_at'      => '12:00 PM',
                'offer'         => '60% OFF up to ₹120',
                'coupon_code'   => 'SUPER60',
                'description'   => 'Gourmet handcrafted burgers, steaks, and thick milkshakes.',
                'address'       => 'St. Marks Road, Ashok Nagar, Bangalore',
                'categories'    => ['burger', 'desserts', 'beverages'],
            ],
            [
                'name'          => 'Chinese Wok',
                'cuisine'       => 'Chinese, Asian, Noodles',
                'rating'        => 4.2,
                'rating_count'  => 890,
                'delivery_time' => '35-40 min',
                'delivery_fee'  => 30,
                'price_range'   => '₹350 for two',
                'image_url'     => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=800',
                'cover_url'     => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=1200',
                'is_open'       => true,
                'opens_at'      => '11:00 AM',
                'offer'         => '20% OFF',
                'coupon_code'   => null,
                'description'   => 'Wok tossed noodles, fried rice, and dim sums.',
                'address'       => 'MG Road, Bangalore',
                'categories'    => ['chinese'],
            ],
        ];

        foreach ($restaurants as $restData) {
            $catSlugs = $restData['categories'];
            unset($restData['categories']);

            $restaurant = Restaurant::updateOrCreate(['name' => $restData['name']], $restData);

            $categoryIds = Category::whereIn('slug', $catSlugs)->pluck('id');
            $restaurant->categories()->sync($categoryIds);
        }
    }
}
