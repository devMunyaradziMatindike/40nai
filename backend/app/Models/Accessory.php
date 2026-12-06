<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'brand',
    'price_usd',
    'description',
    'image_url',
    'featured',
    'in_stock',
])]
class Accessory extends Model
{
    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'featured' => 'boolean',
            'in_stock' => 'boolean',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
