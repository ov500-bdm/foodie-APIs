<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    protected $table = 'app_notifications';

    protected $fillable = [
        'notif_id',
        'user_id',
        'type',
        'icon',
        'icon_bg',
        'title',
        'text',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    /**
     * Route model binding uses notif_id.
     */
    public function getRouteKeyName(): string
    {
        return 'notif_id';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
