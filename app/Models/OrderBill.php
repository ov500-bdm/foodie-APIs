<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderBill extends Model
{
    protected $fillable = [
        'order_id',
        'item_total',
        'delivery_fee',
        'taxes_and_charges',
        'coupon_discount',
        'grand_total',
    ];

    protected function casts(): array
    {
        return [
            'item_total'        => 'integer',
            'delivery_fee'      => 'integer',
            'taxes_and_charges' => 'integer',
            'coupon_discount'   => 'integer',
            'grand_total'       => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
