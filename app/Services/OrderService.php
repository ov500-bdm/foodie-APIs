<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CustomizationOption;
use App\Models\Order;
use App\Models\OrderBill;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    /**
     * Place an order from the user's current active cart.
     *
     * @throws \Exception
     */
    public function placeOrder(User $user, array $validated): Order
    {
        $address = Address::where('id', $validated['addressId'])
            ->where('user_id', $user->id)
            ->first();

        if (! $address) {
            throw new \App\Exceptions\AddressNotFoundException('Address not found', 404);
        }

        return DB::transaction(function () use ($user, $address, $validated) {
            $cart = Cart::where('user_id', $user->id)
                ->with(['restaurant', 'items.dish'])
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->count() === 0) {
                throw new \App\Exceptions\EmptyCartException('Cart is empty', 400);
            }

            if (! $cart->restaurant || ! $cart->restaurant->is_open) {
                throw new \Exception('This restaurant is currently closed and not accepting orders.', 400);
            }

            $bill = $this->cartService->calculateBill($cart);
            $optionsMap = $bill['optionsMap'];

            $orderItemsData = [];

            foreach ($cart->items as $cartItem) {
                $dish = $cartItem->dish;
                $itemPrice = $dish->price;
                $customizationLabels = [];

                if ($cartItem->customizations) {
                    foreach ($cartItem->customizations as $customization) {
                        $optId = $customization['optionId'] ?? null;
                        if ($optId && isset($optionsMap[$optId])) {
                            $option = $optionsMap[$optId];
                            $itemPrice += $option->price;
                            $customizationLabels[] = $option->label;
                        }
                    }
                }

                $orderItemsData[] = [
                    'dish_id'             => $dish->id,
                    'name'                => $dish->name,
                    'quantity'            => $cartItem->quantity,
                    'price'               => $itemPrice,
                    'is_veg'              => $dish->is_veg,
                    'customizations_text' => ! empty($customizationLabels) ? implode(' • ', $customizationLabels) : null,
                ];
            }

            $itemTotal       = $bill['itemTotal'];
            $deliveryFee     = $bill['deliveryFee'];
            $taxesAndCharges = $bill['taxesAndCharges'];
            $couponDiscount  = $bill['couponDiscount'];
            $grandTotal      = $bill['grandTotal'];

            if ($cart->coupon_code) {
                $coupon = Coupon::where('code', $cart->coupon_code)->lockForUpdate()->first();
                if ($coupon && $coupon->isValid()) {
                    $coupon->increment('used_count');
                }
            }

            $prefix = config('foodie.orders.id_prefix');
            do {
                $orderId = $prefix . '-' . str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            } while (Order::where('order_id', $orderId)->exists());

            $addressSnapshot = "{$address->address}, {$address->city} {$address->pincode}";

            $order = Order::create([
                'order_id'                  => $orderId,
                'user_id'                   => $user->id,
                'restaurant_id'             => $cart->restaurant_id,
                'status'                    => 'confirmed',
                'address_id'                => $address->id,
                'delivery_address_snapshot' => $addressSnapshot,
                'contact_number'            => $validated['contactNumber'],
                'delivery_instructions'     => $validated['deliveryInstructions'] ?? null,
                'payment_method'            => $validated['paymentMethod'],
                'coupon_code'               => $cart->coupon_code,
                'estimated_delivery'        => $cart->restaurant->delivery_time ?? '30-40 min',
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            OrderBill::create([
                'order_id'          => $order->id,
                'item_total'        => $itemTotal,
                'delivery_fee'      => $deliveryFee,
                'taxes_and_charges' => $taxesAndCharges,
                'coupon_discount'   => $couponDiscount,
                'grand_total'       => $grandTotal,
            ]);

            $cart->items()->delete();
            $cart->update(['restaurant_id' => null, 'coupon_code' => null]);

            return $order;
        });
    }

    /**
     * Reorder an existing order.
     *
     * @return array [Cart, int $skippedItems]
     * @throws \Exception
     */
    public function reorder(User $user, Order $order): array
    {
        $skippedItems = 0;
            
        $cart = DB::transaction(function () use ($user, $order, &$skippedItems) {
            $cart = $user->cart ?? Cart::create(['user_id' => $user->id]);

            $cart->items()->delete();
            $cart->update(['restaurant_id' => $order->restaurant_id, 'coupon_code' => null]);

            $order->load('items.dish');

            foreach ($order->items as $orderItem) {
                $dish = $orderItem->dish;
                
                if (! $dish || ! $dish->is_available) {
                    $skippedItems++;
                    continue;
                }

                $cart->items()->create([
                    'dish_id'        => $orderItem->dish_id,
                    'quantity'       => $orderItem->quantity,
                    'customizations' => $orderItem->customizations ?? null,
                ]);
            }

            if ($cart->items()->count() === 0) {
                throw new \Exception('ALL_ITEMS_UNAVAILABLE');
            }

            return $cart;
        });

        $cart->load(['restaurant', 'items.dish']);

        return [$cart, $skippedItems];
    }
}
