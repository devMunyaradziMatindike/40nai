<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn () => UserResource::canDelete($this->record))
                ->successNotification(null)
                ->after(fn () => $this->dispatch('swal:success', title: 'Deleted', text: 'User deleted.')),
        ];
    }
}
