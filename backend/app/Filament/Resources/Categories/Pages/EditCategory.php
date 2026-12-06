<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch(
                    'swal:success',
                    title: 'Deleted',
                    text: 'The category was deleted successfully.',
                )),
        ];
    }
}
