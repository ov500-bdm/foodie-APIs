<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => (string) ($this->id ?? ''),
            'type'      => $this->type ?? 'Home',
            'address'   => $this->address ?? '',
            'city'      => $this->city ?? '',
            'pincode'   => $this->pincode ?? '',
            'landmark'  => $this->landmark ?? '',
            'isDefault' => (bool) $this->is_default,
        ];
    }
}
