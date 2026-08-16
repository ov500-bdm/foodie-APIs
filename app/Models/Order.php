<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'restaurant_id',
        'status',
        'address_id',
        'delivery_address_snapshot',
        'contact_number',
        'delivery_instructions',
        'payment_method',
        'coupon_code',
        'estimated_delivery',
    ];

    protected $appends = ['total_amount'];

    public function getTotalAmountAttribute(): float
    {
        return (float) ($this->bill?->grand_total ?? 0);
    }

    /**
     * Route model binding uses order_id (FG-XXXXX) instead of primary key.
     */
    public function getRouteKeyName(): string
    {
        return 'order_id';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function bill(): HasOne
    {
        return $this->hasOne(OrderBill::class);
    }

    /**
     * Check if the order is still active/ongoing.
     */
    public function isOngoing(): bool
    {
        return in_array($this->status, ['confirmed', 'preparing', 'on_the_way']);
    }

    /**
     * Validate if a status transition is allowed.
     */
    public function isValidStatusTransition(string $newStatus): bool
    {
        $allowedTransitions = [
            'placed'           => ['confirmed', 'accepted', 'preparing', 'cancelled'],
            'confirmed'        => ['accepted', 'preparing', 'cancelled'],
            'accepted'         => ['preparing', 'out_for_delivery', 'on_the_way', 'cancelled'],
            'preparing'        => ['out_for_delivery', 'on_the_way', 'cancelled'],
            'out_for_delivery' => ['delivered', 'cancelled'],
            'on_the_way'       => ['delivered', 'cancelled'],
        ];

        $currentStatus = strtolower($this->status);
        $validNext = $allowedTransitions[$currentStatus] ?? [];

        return in_array(strtolower($newStatus), $validNext);
    }
}
