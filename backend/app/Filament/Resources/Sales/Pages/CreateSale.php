<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Sales\SaleResource;
use App\Models\AuditEvent;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateSale extends CreateRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = SaleResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();

        if ($user instanceof User && ($user->isSalesperson() || empty($data['user_id']))) {
            $data['user_id'] = $user->id;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->recalculateTotals();
        AuditEvent::record($this->record, 'sale.created');
        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Sale saved',
            'text' => 'Sale '.$this->record->number.' was created.',
        ]);
    }
}
