<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Payments\PaymentResource;
use App\Models\AuditEvent;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePayment extends CreateRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = PaymentResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();

        if ($user instanceof User) {
            $data['user_id'] = $user->id;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        AuditEvent::record($this->record, 'payment.recorded');
        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Income recorded',
            'text' => 'Payment '.$this->record->number.' saved.',
        ]);
    }
}
