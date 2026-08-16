<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CustomizationOption;

class CartService
{
    /**
     * Calculates the bill for the given cart.
     *
     * @param Cart $cart
     * @return array
     */
    public function calculateBill(Cart $cart): array
    {
        $cart->loadMissing(['restaurant', 'items.dish']);

        $optionIds = [];
        foreach ($cart->items as $item) {
            if ($item->customizations) {
                foreach ($item->customizations as $customization) {
                    if (! empty($customization['optionId'])) {
                        $optionIds[] = $customization['optionId'];
                    }
                }
            }
        }

        $optionsMap = ! empty($optionIds)
            ? CustomizationOption::whereIn('id', array_unique($optionIds))->get()->keyBy('id')
            : collect();

        $itemTotal = 0;
        foreach ($cart->items as $item) {
            $itemPrice = $item->dish?->price ?? 0;
            if ($item->customizations) {
                foreach ($item->customizations as $customization) {
                    $optId = $customization['optionId'] ?? null;
                    if ($optId && isset($optionsMap[$optId])) {
                        $itemPrice += $optionsMap[$optId]->price;
                    }
                }
            }
            $itemTotal += $itemPrice * $item->quantity;
        }

        $deliveryFee     = $cart->restaurant?->delivery_fee ?? config('foodie.orders.default_delivery_fee');
        $taxesAndCharges = (int) round($itemTotal * config('foodie.orders.tax_percentage') / 100);
        $couponDiscount  = 0;

        if ($cart->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->first();
            if ($coupon && $coupon->isValid()) {
                $couponDiscount = min($coupon->discount_amount, $coupon->max_discount ?? $coupon->discount_amount);
            }
        }

        $grandTotal = max(0, $itemTotal + $deliveryFee + $taxesAndCharges - $couponDiscount);

        return [
            'itemTotal'       => $itemTotal,
            'deliveryFee'     => $deliveryFee,
            'taxesAndCharges' => $taxesAndCharges,
            'couponDiscount'  => $couponDiscount,
            'couponCode'      => $cart->coupon_code,
            'grandTotal'      => $grandTotal,
            'optionsMap'      => $optionsMap,
        ];
    }
}
