<?php

namespace App\Models;

use Database\Factories\PhoneFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'brand',
    'condition',
    'price_usd',
    'storage_gb',
    'color',
    'description',
    'image_url',
    'featured',
    'in_stock',
])]
class Phone extends Model
{
    /** @use HasFactory<PhoneFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'featured' => 'boolean',
            'in_stock' => 'boolean',
            'storage_gb' => 'integer',
        ];
    }
}
