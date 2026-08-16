<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\ApplyCouponRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Dish;
use App\Services\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user());

        if (! $cart->restaurant_id || $cart->items->isEmpty()) {
            return ApiResponse::success(data: [
                'restaurantId'      => null,
                'restaurantName'    => null,
                'restaurantAddress' => null,
                'items'             => [],
                'bill'              => [
                    'itemTotal'        => 0,
                    'deliveryFee'      => 0,
                    'taxesAndCharges'  => 0,
                    'couponDiscount'   => 0,
                    'couponCode'       => null,
                    'grandTotal'       => 0,
                ],
            ]);
        }

        $cart->load(['restaurant', 'items.dish']);

        return ApiResponse::success(data: new CartResource($cart));
    }

    public function addItem(AddToCartRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $dish = Dish::with('restaurant')->findOrFail($validated['dishId']);

        try {
            DB::transaction(function () use (&$cart, $user, $dish, $validated) {
                $cart = $this->getOrCreateCart($user);

                if ($cart->restaurant_id && $cart->restaurant_id !== $dish->restaurant_id) {
                    if (empty($validated['clearCart'])) {
                        throw new \Exception('DIFFERENT_RESTAURANT', 409);
                    }
                    $cart->items()->delete();
                    $cart->update(['restaurant_id' => $dish->restaurant_id, 'coupon_code' => null]);
                } elseif (! $cart->restaurant_id) {
                    $cart->update(['restaurant_id' => $dish->restaurant_id]);
                }

                $cart->items()->create([
                    'dish_id'        => $dish->id,
                    'quantity'       => $validated['quantity'] ?? 1,
                    'customizations' => $validated['customizations'] ?? null,
                ]);
            });
        } catch (\Exception $e) {
            if ($e->getMessage() === 'DIFFERENT_RESTAURANT') {
                return ApiResponse::error('Cart contains items from another restaurant', 409, 'DIFFERENT_RESTAURANT');
            }
            throw $e;
        }

        $cart->load(['restaurant', 'items.dish']);

        return ApiResponse::success(data: new CartResource($cart));
    }

    public function updateItem(UpdateCartItemRequest $request, CartItem $cartItem): JsonResponse
    {
        $cart = $request->user()->cart;

        if (! $cart || $cartItem->cart_id !== $cart->id) {
            return ApiResponse::error('Cart item not found', 404, 'NOT_FOUND');
        }

        $cartItem->update(['quantity' => $request->validated('quantity')]);
        $cart->load(['restaurant', 'items.dish']);

        return ApiResponse::success(data: new CartResource($cart));
    }

    public function removeItem(Request $request, CartItem $cartItem): JsonResponse
    {
        $cart = $request->user()->cart;

        if (! $cart || $cartItem->cart_id !== $cart->id) {
            return ApiResponse::error('Cart item not found', 404, 'NOT_FOUND');
        }

        DB::transaction(function () use ($cart, $cartItem) {
            $cartItem->delete();

            if ($cart->items()->count() === 0) {
                $cart->update(['restaurant_id' => null, 'coupon_code' => null]);
            }
        });

        $cart->load(['restaurant', 'items.dish']);

        return ApiResponse::success(data: new CartResource($cart));
    }

    public function applyCoupon(ApplyCouponRequest $request, CouponService $couponService): JsonResponse
    {
        try {
            $cart = $request->user()->cart;
            
            if (! $cart) {
                return ApiResponse::error('Cart not found', 404, 'NOT_FOUND');
            }

            $result = $couponService->applyCoupon($cart, $request->validated('couponCode'));
            
            return ApiResponse::success(data: $result);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), $e->getCode() ?: 400, 'COUPON_ERROR');
        }
    }

    public function removeCoupon(Request $request): JsonResponse
    {
        $cart = $request->user()->cart;

        if ($cart) {
            $cart->update(['coupon_code' => null]);
            $cart->load(['restaurant', 'items.dish']);
        }

        return ApiResponse::success(data: $cart ? new CartResource($cart) : null);
    }

    private function getOrCreateCart($user): Cart
    {
        return $user->cart ?? Cart::create(['user_id' => $user->id]);
    }
}
