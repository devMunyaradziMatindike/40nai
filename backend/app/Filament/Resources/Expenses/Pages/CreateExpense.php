<?php

namespace App\Filament\Resources\Expenses\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Expenses\ExpenseResource;
use App\Models\AuditEvent;
use Filament\Resources\Pages\CreateRecord;

class CreateExpense extends CreateRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = ExpenseResource::class;

    protected function afterCreate(): void
    {
        AuditEvent::record($this->record, 'expense.recorded');
        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Expenditure recorded',
            'text' => 'Expense '.$this->record->number.' saved.',
        ]);
    }
}
