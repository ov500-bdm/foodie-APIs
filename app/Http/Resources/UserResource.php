<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $firstRole = $this->roles->first()?->slug ?? ($this->is_super_admin ? 'super-admin' : 'customer');
        $permissions = $this->getAllPermissions()->pluck('slug')->toArray();

        return [
            'id'             => $this->id ?? 0,
            'name'           => $this->name ?? '',
            'phone'          => $this->country_code ? "{$this->country_code}{$this->phone}" : ($this->phone ?? ''),
            'email'          => $this->email ?? '',
            'avatar'         => $this->avatar ?? '',
            'isSuperAdmin'   => (bool) $this->is_super_admin,
            'role'           => $firstRole,
            'permissions'    => $permissions ?: [],
        ];
    }
}
