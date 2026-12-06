<?php

namespace App\Filament\Resources\Phones\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Phones\PhoneResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPhone extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = PhoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch(
                    'swal:success',
                    title: 'Deleted',
                    text: 'The phone was deleted successfully.',
                )),
        ];
    }
}
