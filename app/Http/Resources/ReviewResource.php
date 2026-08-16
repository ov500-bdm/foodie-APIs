<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userName = $this->user?->name ?? 'Anonymous';
        $parts    = explode(' ', $userName);
        $initials = strtoupper($parts[0][0] ?? '');
        if (count($parts) > 1) {
            $initials .= strtoupper($parts[1][0] ?? '');
        }

        return [
            'id'         => $this->id ?? 0,
            'userName'   => $userName,
            'userAvatar' => $initials,
            'rating'     => (float) ($this->rating ?? 0),
            'text'       => $this->text ?? '',
            'photos'     => $this->photos ?? [],
            'date'       => $this->created_at ? $this->created_at->diffForHumans() : '',
            'createdAt'  => $this->created_at ? $this->created_at->toISOString() : '',
        ];
    }
}
