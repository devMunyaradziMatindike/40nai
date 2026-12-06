<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'number',
    'spent_at',
    'category',
    'vendor',
    'description',
    'amount',
    'method',
    'notes',
])]
class Expense extends Model
{
    protected function casts(): array
    {
        return [
            'spent_at' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /** @return array<string, string> */
    public static function categories(): array
    {
        return [
            'stock' => 'Stock / inventory',
            'rent' => 'Rent',
            'salaries' => 'Salaries',
            'utilities' => 'Utilities',
            'marketing' => 'Marketing',
            'transport' => 'Transport',
            'other' => 'Other',
        ];
    }
}
