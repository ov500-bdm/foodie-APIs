<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DishResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id ?? 0,
            'name'           => $this->name ?? '',
            'restaurantName' => $this->whenLoaded('restaurant', fn () => $this->restaurant?->name ?? ''),
            'restaurantId'   => $this->restaurant_id ?? 0,
            'price'          => $this->price ?? 0,
            'isVeg'          => (bool) $this->is_veg,
            'imageUrl'       => $this->image_url ?? '',
        ];
    }
}
