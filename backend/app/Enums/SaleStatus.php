<?php

namespace App\Enums;

enum SaleStatus: string
{
    case Quotation = 'quotation';
    case Invoiced = 'invoiced';
    case Partial = 'partial';
    case Paid = 'paid';
    case Delivered = 'delivered';
    case Sold = 'sold';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Quotation => 'Quotation',
            self::Invoiced => 'Invoiced',
            self::Partial => 'Partially paid',
            self::Paid => 'Paid',
            self::Delivered => 'Delivered',
            self::Sold => 'Sold',
            self::Cancelled => 'Cancelled',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
