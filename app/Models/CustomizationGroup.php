<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomizationGroup extends Model
{
    protected $fillable = ['dish_id', 'title', 'required', 'type'];

    protected function casts(): array
    {
        return [
            'required' => 'boolean',
        ];
    }

    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(CustomizationOption::class);
    }
}
