<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id ?? 0,
            'orderId'           => $this->order_id ?? '',
            'restaurantId'      => $this->restaurant_id ?? 0,
            'restaurantName'    => $this->restaurant?->name ?? '',
            'date'              => $this->created_at?->format('d M Y, h:i A') ?? '',
            'status'            => $this->status ?? 'placed',
            'estimatedDelivery' => $this->estimated_delivery ?? '',
            'items'             => $this->items ? $this->items->map(fn ($item) => [
                'name'           => $item->name ?? '',
                'quantity'       => $item->quantity ?? 0,
                'price'          => $item->price ?? 0,
                'isVeg'          => $item->is_veg ?? false,
                'customizations' => $item->customizations_text ?? '',
            ]) : [],
            'bill'              => [
                'itemTotal'       => $this->bill?->item_total ?? 0,
                'deliveryFee'     => $this->bill?->delivery_fee ?? 0,
                'taxesAndCharges' => $this->bill?->taxes_and_charges ?? 0,
                'couponDiscount'  => $this->bill?->coupon_discount ?? 0,
                'grandTotal'      => $this->bill?->grand_total ?? 0,
            ],
            'deliveryAddress'   => $this->delivery_address_snapshot ?? [],
            'paymentMethod'     => $this->payment_method ?? '',
            'steps'             => [
                ['key' => 'placed', 'label' => 'Placed'],
                ['key' => 'preparing', 'label' => 'Preparing'],
                ['key' => 'out_for_delivery', 'label' => 'On The Way'],
                ['key' => 'delivered', 'label' => 'Delivered'],
            ],
        ];
    }
}
