<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Enums\DocumentType;
use App\Filament\Concerns\NotifiesWithSweetAlert;
use App\Filament\Resources\Sales\SaleResource;
use App\Services\SaleDocumentService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditSale extends EditRecord
{
    use NotifiesWithSweetAlert;

    protected static string $resource = SaleResource::class;

    protected function afterSave(): void
    {
        $this->record->recalculateTotals();
        $this->dispatch('swal:success', title: 'Saved', text: 'Sale updated successfully.');
    }

    protected function getHeaderActions(): array
    {
        $docs = app(SaleDocumentService::class);

        return [
            Action::make('quotation')
                ->label('Generate quotation')
                ->icon(Heroicon::OutlinedDocument)
                ->action(function () use ($docs) {
                    $doc = $docs->issue($this->record, DocumentType::Quotation);
                    $this->dispatch('swal:success', title: 'Quotation ready', text: $doc->number);
                }),
            Action::make('invoice')
                ->label('Generate invoice')
                ->icon(Heroicon::OutlinedDocumentText)
                ->action(function () use ($docs) {
                    $doc = $docs->issue($this->record, DocumentType::Invoice);
                    $this->dispatch('swal:success', title: 'Invoice ready', text: $doc->number);
                }),
            Action::make('creditNote')
                ->label('Credit note')
                ->icon(Heroicon::OutlinedReceiptRefund)
                ->color('warning')
                ->action(function () use ($docs) {
                    $doc = $docs->issue($this->record, DocumentType::CreditNote);
                    $this->dispatch('swal:success', title: 'Credit note ready', text: $doc->number);
                }),
            Action::make('receipt')
                ->label('Receipt')
                ->icon(Heroicon::OutlinedBanknotes)
                ->action(function () use ($docs) {
                    $doc = $docs->issue($this->record, DocumentType::Receipt);
                    $this->dispatch('swal:success', title: 'Receipt ready', text: $doc->number);
                }),
            Action::make('delivered')
                ->label('Mark delivered')
                ->icon(Heroicon::OutlinedTruck)
                ->action(function () use ($docs) {
                    $docs->markDelivered($this->record);
                    $this->refreshFormData(['status', 'delivered_at']);
                    $this->dispatch('swal:success', title: 'Delivered', text: 'Sale marked as delivered.');
                }),
            Action::make('sold')
                ->label('Mark sold')
                ->icon(Heroicon::OutlinedCheckBadge)
                ->color('success')
                ->action(function () use ($docs) {
                    $docs->markSold($this->record);
                    $this->refreshFormData(['status', 'sold_at', 'delivered_at']);
                    $this->dispatch('swal:success', title: 'Sold', text: 'Sale marked as sold.');
                }),
            DeleteAction::make()
                ->successNotification(null)
                ->after(fn () => $this->dispatch('swal:success', title: 'Deleted', text: 'Sale deleted.')),
        ];
    }
}
