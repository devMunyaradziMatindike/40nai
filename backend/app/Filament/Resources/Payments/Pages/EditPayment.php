<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPayment extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch('swal:success', title: 'Deleted', text: 'Payment deleted.')),
        ];
    }
}
