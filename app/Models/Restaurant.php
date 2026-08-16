<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'cuisine',
        'rating',
        'rating_count',
        'delivery_time',
        'delivery_fee',
        'price_range',
        'image_url',
        'cover_url',
        'is_open',
        'opens_at',
        'offer',
        'coupon_code',
        'description',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'rating'       => 'decimal:1',
            'rating_count' => 'integer',
            'delivery_fee' => 'integer',
            'is_open'      => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'restaurant_category');
    }

    public function menuCategories(): HasMany
    {
        return $this->hasMany(MenuCategory::class)->orderBy('sort_order');
    }

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
