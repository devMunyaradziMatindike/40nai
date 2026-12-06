<?php

namespace App\Filament\Resources\Accessories\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Accessories\AccessoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccessory extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = AccessoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch(
                    'swal:success',
                    title: 'Deleted',
                    text: 'The accessory was deleted successfully.',
                )),
        ];
    }
}
