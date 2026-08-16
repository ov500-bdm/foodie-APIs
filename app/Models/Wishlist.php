<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'item_id', 'item_type'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the wishlisted item (restaurant or dish).
     */
    public function item()
    {
        return match ($this->item_type) {
            'restaurant' => Restaurant::find($this->item_id),
            'dish'       => Dish::find($this->item_id),
            default      => null,
        };
    }
}
