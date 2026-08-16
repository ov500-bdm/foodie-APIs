<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dish extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'restaurant_id',
        'menu_category_id',
        'name',
        'description',
        'price',
        'original_price',
        'is_veg',
        'rating',
        'rating_count',
        'image_url',
        'ingredients',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'integer',
            'original_price' => 'integer',
            'is_veg'         => 'boolean',
            'rating'         => 'decimal:1',
            'rating_count'   => 'integer',
            'ingredients'    => 'array',
            'is_available'   => 'boolean',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function menuCategory(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class);
    }

    public function customizationGroups(): HasMany
    {
        return $this->hasMany(CustomizationGroup::class);
    }
}
