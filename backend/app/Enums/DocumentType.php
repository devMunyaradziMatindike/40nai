<?php

namespace App\Enums;

enum DocumentType: string
{
    case Quotation = 'quotation';
    case Invoice = 'invoice';
    case CreditNote = 'credit_note';
    case Receipt = 'receipt';

    public function label(): string
    {
        return match ($this) {
            self::Quotation => 'Quotation',
            self::Invoice => 'Invoice',
            self::CreditNote => 'Credit note',
            self::Receipt => 'Receipt',
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::Quotation => 'QT',
            self::Invoice => 'INV',
            self::CreditNote => 'CN',
            self::Receipt => 'RC',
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
