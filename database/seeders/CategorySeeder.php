<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pizza',         'slug' => 'pizza',         'emoji' => '🍕'],
            ['name' => 'Burger',        'slug' => 'burger',        'emoji' => '🍔'],
            ['name' => 'Biryani',       'slug' => 'biryani',       'emoji' => '🍲'],
            ['name' => 'Chinese',       'slug' => 'chinese',       'emoji' => '🥢'],
            ['name' => 'Desserts',      'slug' => 'desserts',      'emoji' => '🍰'],
            ['name' => 'Beverages',     'slug' => 'beverages',     'emoji' => '🥤'],
            ['name' => 'North Indian', 'slug' => 'north-indian',  'emoji' => '🥘'],
            ['name' => 'South Indian', 'slug' => 'south-indian',  'emoji' => '🥟'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
