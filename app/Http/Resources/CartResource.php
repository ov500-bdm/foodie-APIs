<?php

namespace App\Http\Resources;

use App\Models\CustomizationOption;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cartService = app(\App\Services\CartService::class);
        $bill = $cartService->calculateBill($this->resource);
        $optionsMap = $bill['optionsMap'];

        $items = $this->items ? $this->items->map(function ($cartItem) use ($optionsMap) {
            $dish = $cartItem->dish;
            $itemPrice = $dish?->price ?? 0;
            $customizationDetails = [];

            if ($cartItem->customizations) {
                foreach ($cartItem->customizations as $customization) {
                    $optId = $customization['optionId'] ?? null;
                    if ($optId && isset($optionsMap[$optId])) {
                        $option = $optionsMap[$optId];
                        $itemPrice += $option->price;
                        $customizationDetails[] = [
                            'groupId'  => $customization['groupId'] ?? '',
                            'optionId' => (string) $option->id,
                            'label'    => $option->label ?? '',
                            'price'    => $option->price ?? 0,
                        ];
                    }
                }
            }

            return [
                'id'             => $cartItem->id ?? 0,
                'cartItemId'     => (string) ($cartItem->id ?? ''),
                'dishId'         => $cartItem->dish_id ?? 0,
                'name'           => $dish?->name ?? '',
                'isVeg'          => $dish?->is_veg ?? false,
                'quantity'       => $cartItem->quantity ?? 0,
                'basePrice'      => $dish?->price ?? 0,
                'customizations' => $customizationDetails,
                'itemTotal'      => $itemPrice * ($cartItem->quantity ?? 0),
            ];
        }) : collect([]);

        return [
            'id'                => $this->id ?? 0,
            'restaurantId'      => $this->restaurant_id ?? 0,
            'restaurantName'    => $this->restaurant?->name ?? '',
            'restaurantAddress' => $this->restaurant?->address ?? '',
            'items'             => $items,
            'bill'              => [
                'itemTotal'       => $bill['itemTotal'] ?? 0,
                'deliveryFee'     => $bill['deliveryFee'] ?? 0,
                'taxesAndCharges' => $bill['taxesAndCharges'] ?? 0,
                'couponDiscount'  => $bill['couponDiscount'] ?? 0,
                'couponCode'      => $bill['couponCode'] ?? '',
                'grandTotal'      => $bill['grandTotal'] ?? 0,
            ],
        ];
    }
}
