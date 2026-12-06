<?php

namespace App\Models;

use App\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'number',
    'customer_id',
    'user_id',
    'status',
    'sale_date',
    'due_date',
    'subtotal',
    'tax_amount',
    'discount_amount',
    'total',
    'amount_paid',
    'balance_due',
    'payment_method',
    'notes',
    'delivered_at',
    'sold_at',
])]
class Sale extends Model
{
    protected function casts(): array
    {
        return [
            'status' => SaleStatus::class,
            'sale_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance_due' => 'decimal:2',
            'delivered_at' => 'datetime',
            'sold_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<SaleItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /** @return HasMany<Document, $this> */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function recalculateTotals(): void
    {
        $subtotal = (float) $this->items()->sum('line_total');
        $tax = (float) $this->tax_amount;
        $discount = (float) $this->discount_amount;
        $total = max(0, $subtotal + $tax - $discount);
        $paid = (float) $this->payments()->sum('amount');
        $balance = max(0, $total - $paid);

        $status = $this->status;
        if ($status !== SaleStatus::Cancelled && $status !== SaleStatus::Quotation) {
            if ($paid <= 0 && $total > 0) {
                $status = SaleStatus::Invoiced;
            } elseif ($balance > 0 && $paid > 0) {
                $status = SaleStatus::Partial;
            } elseif ($balance <= 0 && $total > 0) {
                $status = $this->delivered_at || $this->sold_at
                    ? ($this->sold_at ? SaleStatus::Sold : SaleStatus::Delivered)
                    : SaleStatus::Paid;
            }
        }

        $this->forceFill([
            'subtotal' => $subtotal,
            'total' => $total,
            'amount_paid' => $paid,
            'balance_due' => $balance,
            'status' => $status,
        ])->save();
    }
}
