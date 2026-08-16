<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use Exception;

class CouponService
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    /**
     * Apply a coupon to a cart.
     *
     * @param Cart $cart
     * @param string $code
     * @return array
     * @throws Exception
     */
    public function applyCoupon(Cart $cart, string $code): array
    {
        $code = strtoupper($code);
        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon || ! $coupon->isValid()) {
            throw new Exception('Invalid or expired coupon code', 400);
        }

        if ($cart->items()->count() === 0) {
            throw new Exception('Cart is empty', 400);
        }

        $bill = $this->cartService->calculateBill($cart);
        $itemTotal = $bill['itemTotal'] ?? 0;
        
        if ($itemTotal < $coupon->min_order) {
            throw new Exception("Minimum order of ₹{$coupon->min_order} required for this coupon", 400);
        }

        $cart->update(['coupon_code' => $coupon->code]);

        $discount = min($coupon->discount_amount, $coupon->max_discount ?? $coupon->discount_amount);

        return [
            'couponCode'     => $coupon->code,
            'discountAmount' => $discount,
            'message'        => "₹{$discount} off applied! You saved ₹{$discount}",
        ];
    }
}
