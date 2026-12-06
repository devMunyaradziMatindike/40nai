<?php

namespace App\Filament\Resources\Expenses\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Expenses\ExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExpense extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = ExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch('swal:success', title: 'Deleted', text: 'Expense deleted.')),
        ];
    }
}
