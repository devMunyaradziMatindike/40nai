<?php

namespace App\Filament\Widgets;

use App\Models\Accessory;
use App\Models\Category;
use App\Models\Phone;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogueStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Catalogue overview';

    protected function getStats(): array
    {
        $phones = Phone::query()->count();
        $phonesInStock = Phone::query()->where('in_stock', true)->count();
        $accessories = Accessory::query()->count();
        $categories = Category::query()->where('active', true)->count();

        return [
            Stat::make('Phones', (string) $phones)
                ->description("{$phonesInStock} in stock")
                ->descriptionIcon('heroicon-m-device-phone-mobile')
                ->color('success'),
            Stat::make('Accessories', (string) $accessories)
                ->description('Across '.$categories.' categories')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
            Stat::make('Categories', (string) $categories)
                ->description('Active shop aisles')
                ->descriptionIcon('heroicon-m-tag')
                ->color('gray'),
        ];
    }
}
