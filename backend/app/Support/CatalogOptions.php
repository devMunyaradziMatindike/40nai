<?php

namespace App\Support;

use App\Models\Accessory;
use App\Models\Phone;

class CatalogOptions
{
    /** @return array<string, string> */
    public static function phoneBrands(): array
    {
        return self::merge(
            [
                'Apple',
                'Samsung',
                'Google',
                'Xiaomi',
                'Huawei',
                'OnePlus',
                'Tecno',
                'Infinix',
                'Nokia',
                'Motorola',
                'Oppo',
                'Vivo',
            ],
            Phone::query()->distinct()->orderBy('brand')->pluck('brand')->all(),
        );
    }

    /** @return array<string, string> */
    public static function accessoryBrands(): array
    {
        return self::merge(
            [
                'Apple',
                'Samsung',
                'Sony',
                'JBL',
                'Anker',
                'Baseus',
                'Belkin',
                'Spigen',
                'Generic',
            ],
            Accessory::query()->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand')->all(),
        );
    }

    /** @return array<int|string, string> */
    public static function storage(): array
    {
        return [
            64 => '64 GB',
            128 => '128 GB',
            256 => '256 GB',
            512 => '512 GB',
            1024 => '1 TB',
        ];
    }

    /** @return array<string, string> */
    public static function colors(): array
    {
        return self::merge(
            [
                'Black',
                'White',
                'Silver',
                'Gold',
                'Blue',
                'Green',
                'Purple',
                'Pink',
                'Red',
                'Titanium',
                'Natural Titanium',
                'Graphite',
            ],
            Phone::query()->whereNotNull('color')->distinct()->orderBy('color')->pluck('color')->all(),
        );
    }

    /**
     * @param  list<string|null>  $preset
     * @param  list<string|null>  $fromDb
     * @return array<string, string>
     */
    private static function merge(array $preset, array $fromDb): array
    {
        $values = collect([...$preset, ...$fromDb])
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => trim((string) $value))
            ->unique()
            ->sort()
            ->values();

        return $values->mapWithKeys(fn (string $value) => [$value => $value])->all();
    }
}
