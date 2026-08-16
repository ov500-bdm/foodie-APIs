<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'code',
        'discount_amount',
        'min_order',
        'max_discount',
        'is_active',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'discount_amount' => 'integer',
            'min_order'       => 'integer',
            'max_discount'    => 'integer',
            'is_active'       => 'boolean',
            'expires_at'      => 'datetime',
        ];
    }

    /**
     * Check if the coupon is valid (active and not expired).
     */
    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }
}
