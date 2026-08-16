<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => (string) ($this->notif_id ?? ''),
            'type'      => $this->type ?? '',
            'icon'      => $this->icon ?? '',
            'iconBg'    => $this->icon_bg ?? '',
            'title'     => $this->title ?? '',
            'text'      => $this->text ?? '',
            'time'      => $this->created_at ? $this->created_at->diffForHumans() : '',
            'isRead'    => (bool) $this->is_read,
            'createdAt' => $this->created_at ? $this->created_at->toISOString() : '',
        ];
    }
}
