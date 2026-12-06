<?php

namespace App\Support;

class PaymentMethods
{
    /** @return array<string, string> */
    public static function options(): array
    {
        return [
            'visa' => 'Visa',
            'mastercard' => 'Mastercard',
            'ecocash' => 'EcoCash',
            'omari' => "O'mari",
            'innbucks' => 'InnBucks',
            'cash' => 'Cash on delivery',
            'card' => 'Card',
            'other' => 'Other',
        ];
    }
}
