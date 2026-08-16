<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id ?? 0,
            'name'             => $this->name ?? '',
            'cuisine'          => $this->cuisine ?? '',
            'rating'           => (float) ($this->rating ?? 0),
            'ratingCount'      => $this->rating_count ?? 0,
            'deliveryTime'     => $this->delivery_time ?? '',
            'deliveryFee'      => $this->delivery_fee ?? 0,
            'priceRange'       => $this->price_range ?? '',
            'imageUrl'         => $this->image_url ?? '',
            'coverUrl'         => $this->cover_url ?? '',
            'isOpen'           => (bool) $this->is_open,
            'offer'            => $this->offer ?? '',
            'couponCode'       => $this->coupon_code ?? '',
            'isFavorite'       => $request->user() ? in_array($this->id, $request->user()->getFavoriteRestaurantIds()) : false,
            'description'      => $this->description ?? '',
            'address'          => $this->address ?? '',
            'menuCategories'   => $this->menuCategories ? $this->menuCategories->pluck('name') : collect([]),
        ];
    }

    private function getInitials(?string $name): string
    {
        if (! $name) {
            return '';
        }

        $parts = explode(' ', trim($name));
        $initials = strtoupper($parts[0][0] ?? '');

        if (count($parts) > 1) {
            $initials .= strtoupper($parts[1][0] ?? '');
        }

        return $initials;
    }
}
