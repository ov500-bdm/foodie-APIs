<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => (string) ($this->id ?? ''),
            'title'       => $this->title ?? '',
            'subtitle'    => $this->subtitle ?? '',
            'gradient'    => $this->gradient ?? '',
            'actionType'  => $this->action_type ?? '',
            'actionValue' => $this->action_value ?? '',
        ];
    }
}
