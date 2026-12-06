<?php

namespace App\Enums;

enum UserRole: string
{
    case Salesperson = 'salesperson';
    case Admin = 'admin';
    case Superadmin = 'superadmin';

    public function label(): string
    {
        return match ($this) {
            self::Salesperson => 'Salesperson',
            self::Admin => 'Admin',
            self::Superadmin => 'Superadmin',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }

    public function isAtLeast(self $role): bool
    {
        $rank = [
            self::Salesperson->value => 1,
            self::Admin->value => 2,
            self::Superadmin->value => 3,
        ];

        return ($rank[$this->value] ?? 0) >= ($rank[$role->value] ?? 0);
    }
}
