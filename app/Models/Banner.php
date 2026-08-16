<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'gradient',
        'action_type',
        'action_value',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gradient'  => 'array',
            'is_active' => 'boolean',
        ];
    }
}
