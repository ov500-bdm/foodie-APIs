<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DishDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id ?? 0,
            'name'            => $this->name ?? '',
            'description'     => $this->description ?? '',
            'price'           => $this->price ?? 0,
            'originalPrice'   => $this->original_price ?? 0,
            'isVeg'           => (bool) $this->is_veg,
            'rating'          => (float) ($this->rating ?? 0),
            'ratingCount'     => $this->rating_count ?? 0,
            'imageUrl'        => $this->image_url ?? '',
            'restaurantId'    => $this->restaurant_id ?? 0,
            'restaurantName'  => $this->whenLoaded('restaurant', fn () => $this->restaurant?->name ?? ''),
            'ingredients'     => $this->ingredients ?? [],
            'customizations'  => $this->whenLoaded('customizationGroups', fn () =>
                $this->customizationGroups ? $this->customizationGroups->map(fn ($group) => [
                    'id'       => (string) ($group->id ?? ''),
                    'title'    => $group->title ?? '',
                    'required' => (bool) $group->required,
                    'type'     => $group->type ?? '',
                    'options'  => $group->options ? $group->options->map(fn ($option) => [
                        'id'    => (string) ($option->id ?? ''),
                        'label' => $option->label ?? '',
                        'price' => $option->price ?? 0,
                    ]) : collect([]),
                ]) : collect([])
            ),
        ];
    }
}
