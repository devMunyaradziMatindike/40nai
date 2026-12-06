<?php

namespace App\Filament\Resources\Accessories\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Accessories\AccessoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAccessory extends CreateRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = AccessoryResource::class;
}
