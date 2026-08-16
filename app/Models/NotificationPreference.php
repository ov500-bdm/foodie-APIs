<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'order_updates',
        'promotions',
        'offers',
    ];

    protected function casts(): array
    {
        return [
            'order_updates' => 'boolean',
            'promotions'    => 'boolean',
            'offers'        => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
