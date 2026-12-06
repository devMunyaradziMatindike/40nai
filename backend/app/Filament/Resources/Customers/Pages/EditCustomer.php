<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Customers\CustomerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch('swal:success', title: 'Deleted', text: 'Customer deleted.')),
        ];
    }
}
