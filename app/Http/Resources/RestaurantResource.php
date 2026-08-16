<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id ?? 0,
            'name'         => $this->name ?? '',
            'cuisine'      => $this->cuisine ?? '',
            'rating'       => (float) ($this->rating ?? 0),
            'ratingCount'  => $this->rating_count ?? 0,
            'deliveryTime' => $this->delivery_time ?? '',
            'deliveryFee'  => $this->delivery_fee ?? 0,
            'priceRange'   => $this->price_range ?? '',
            'imageUrl'     => $this->image_url ?? '',
            'isOpen'       => (bool) $this->is_open,
            'opensAt'      => $this->opens_at ?? '',
            'offer'        => $this->offer ?? '',
            'isFavorite'   => $request->user() ? in_array($this->id, $request->user()->getFavoriteRestaurantIds()) : false,
        ];
    }
}
