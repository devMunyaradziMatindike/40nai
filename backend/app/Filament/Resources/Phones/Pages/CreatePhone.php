<?php

namespace App\Filament\Resources\Phones\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Phones\PhoneResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePhone extends CreateRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = PhoneResource::class;
}
