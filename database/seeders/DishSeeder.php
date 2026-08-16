<?php

namespace Database\Seeders;

use App\Models\CustomizationGroup;
use App\Models\CustomizationOption;
use App\Models\Dish;
use App\Models\MenuCategory;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $laPinoz = Restaurant::where('name', 'La Pinoz Pizza')->first();
        $meghana = Restaurant::where('name', 'Meghana Foods Biryani')->first();
        $truffles = Restaurant::where('name', 'Truffles Burger House')->first();

        if ($laPinoz) {
            $pizzasCategory = MenuCategory::firstOrCreate([
                'restaurant_id' => $laPinoz->id,
                'name'          => '7-Inches Personal Pizza',
            ], ['sort_order' => 1]);

            $pizza = Dish::updateOrCreate(
                ['restaurant_id' => $laPinoz->id, 'name' => 'Farmhouse Special Pizza'],
                [
                    'menu_category_id' => $pizzasCategory->id,
                    'description'      => 'Loaded with crisp capsicum, juicy tomatoes, sweet corn, and double mozzarella cheese.',
                    'price'            => 299,
                    'original_price'   => 349,
                    'image_url'        => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500',
                    'is_veg'           => true,
                    'is_available'     => true,
                    'rating'           => 4.8,
                    'rating_count'     => 340,
                ]
            );

            // Size Customization Group
            $sizeGroup = CustomizationGroup::updateOrCreate([
                'dish_id' => $pizza->id,
                'title'   => 'Select Pizza Crust Size',
            ], [
                'required' => true,
                'type'     => 'radio',
            ]);

            CustomizationOption::updateOrCreate(['customization_group_id' => $sizeGroup->id, 'label' => 'Personal 7"'], ['price' => 0]);
            CustomizationOption::updateOrCreate(['customization_group_id' => $sizeGroup->id, 'label' => 'Medium 10"'], ['price' => 150]);
            CustomizationOption::updateOrCreate(['customization_group_id' => $sizeGroup->id, 'label' => 'Large 14"'], ['price' => 300]);
        }

        if ($meghana) {
            $biryaniCategory = MenuCategory::firstOrCreate([
                'restaurant_id' => $meghana->id,
                'name'          => 'Signature Biryanis',
            ], ['sort_order' => 1]);

            Dish::updateOrCreate(
                ['restaurant_id' => $meghana->id, 'name' => 'Special Chicken Biryani'],
                [
                    'menu_category_id' => $biryaniCategory->id,
                    'description'      => 'Aromatic basmati rice cooked with tender boneless chicken pieces and authentic Andhra spices.',
                    'price'            => 360,
                    'original_price'   => 400,
                    'image_url'        => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=500',
                    'is_veg'           => false,
                    'is_available'     => true,
                    'rating'           => 4.9,
                    'rating_count'     => 1200,
                ]
            );
        }

        if ($truffles) {
            $burgerCategory = MenuCategory::firstOrCreate([
                'restaurant_id' => $truffles->id,
                'name'          => 'Gourmet Burgers',
            ], ['sort_order' => 1]);

            Dish::updateOrCreate(
                ['restaurant_id' => $truffles->id, 'name' => 'Classic Lamb Cheese Burger'],
                [
                    'menu_category_id' => $burgerCategory->id,
                    'description'      => 'Juicy grilled lamb patty layered with sharp cheddar cheese, caramelized onions, and signature burger sauce.',
                    'price'            => 320,
                    'original_price'   => 380,
                    'image_url'        => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500',
                    'is_veg'           => false,
                    'is_available'     => true,
                    'rating'           => 4.7,
                    'rating_count'     => 850,
                ]
            );
        }
    }
}
