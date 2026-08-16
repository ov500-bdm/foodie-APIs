<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderBill;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'test@example.com')->first();
        $laPinoz  = Restaurant::where('name', 'La Pinoz Pizza')->first();
        $meghana  = Restaurant::where('name', 'Meghana Foods Biryani')->first();
        $truffles = Restaurant::where('name', 'Truffles Burger House')->first();

        if (! $customer || ! $laPinoz) {
            return;
        }

        // Order 1: Delivered Order
        $pizza = Dish::where('restaurant_id', $laPinoz->id)->first();
        $order1 = Order::updateOrCreate(
            ['order_id' => 'FG-88201'],
            [
                'user_id'                   => $customer->id,
                'restaurant_id'             => $laPinoz->id,
                'status'                    => 'delivered',
                'delivery_address_snapshot' => '42, Maple Street, Koramangala, Bangalore',
                'contact_number'            => '9876543210',
                'payment_method'            => 'upi',
                'coupon_code'               => 'WELCOME50',
                'estimated_delivery'        => 'Delivered in 22 mins',
                'created_at'                => now()->subDays(2),
            ]
        );

        if ($pizza) {
            OrderItem::firstOrCreate(
                ['order_id' => $order1->id, 'dish_id' => $pizza->id],
                [
                    'name'                => $pizza->name,
                    'quantity'            => 2,
                    'price'               => $pizza->price,
                    'is_veg'              => $pizza->is_veg,
                    'customizations_text' => 'Personal 7"',
                ]
            );
        }

        OrderBill::updateOrCreate(
            ['order_id' => $order1->id],
            [
                'item_total'        => 598,
                'delivery_fee'      => 30,
                'taxes_and_charges' => 25,
                'coupon_discount'   => 50,
                'grand_total'       => 603,
            ]
        );

        // Order 2: Preparing Order
        if ($meghana) {
            $biryani = Dish::where('restaurant_id', $meghana->id)->first();
            $order2 = Order::updateOrCreate(
                ['order_id' => 'FG-88202'],
                [
                    'user_id'                   => $customer->id,
                    'restaurant_id'             => $meghana->id,
                    'status'                    => 'preparing',
                    'delivery_address_snapshot' => '7th Floor, Prestige Tech Park, Bangalore',
                    'contact_number'            => '9876543210',
                    'payment_method'            => 'cod',
                    'coupon_code'               => 'FOODIE20',
                    'estimated_delivery'        => '25-30 mins',
                    'created_at'                => now()->subMinutes(15),
                ]
            );

            if ($biryani) {
                OrderItem::firstOrCreate(
                    ['order_id' => $order2->id, 'dish_id' => $biryani->id],
                    [
                        'name'                => $biryani->name,
                        'quantity'            => 1,
                        'price'               => $biryani->price,
                        'is_veg'              => $biryani->is_veg,
                        'customizations_text' => 'Double Ghee',
                    ]
                );
            }

            OrderBill::updateOrCreate(
                ['order_id' => $order2->id],
                [
                    'item_total'        => 360,
                    'delivery_fee'      => 40,
                    'taxes_and_charges' => 20,
                    'coupon_discount'   => 50,
                    'grand_total'       => 370,
                ]
            );
        }
    }
}
