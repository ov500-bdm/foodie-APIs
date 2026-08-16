<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomizationOption extends Model
{
    protected $fillable = ['customization_group_id', 'label', 'price'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomizationGroup::class, 'customization_group_id');
    }
}
