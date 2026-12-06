<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'sale_id',
    'item_type',
    'item_id',
    'description',
    'quantity',
    'unit_price',
    'line_total',
])]
class SaleItem extends Model
{
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<Sale, $this> */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    protected static function booted(): void
    {
        static::saving(function (SaleItem $item): void {
            $item->line_total = round(((float) $item->unit_price) * ((int) $item->quantity), 2);
        });

        static::saved(fn (SaleItem $item) => $item->sale?->recalculateTotals());
        static::deleted(fn (SaleItem $item) => $item->sale?->recalculateTotals());
    }
}
