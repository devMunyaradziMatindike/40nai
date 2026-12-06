<?php

namespace App\Models;

use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'price_usd',
    'data_gb',
    'validity_days',
    'minutes',
    'sms',
    'description',
    'popular',
    'active',
])]
class Plan extends Model
{
    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'popular' => 'boolean',
            'active' => 'boolean',
            'data_gb' => 'integer',
            'validity_days' => 'integer',
            'minutes' => 'integer',
            'sms' => 'integer',
        ];
    }
}
