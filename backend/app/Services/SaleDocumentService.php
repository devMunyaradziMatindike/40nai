<?php

namespace App\Services;

use App\Enums\DocumentType;
use App\Enums\SaleStatus;
use App\Models\AuditEvent;
use App\Models\Document;
use App\Models\Sale;
use App\Support\DocumentNumber;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SaleDocumentService
{
    public function issue(Sale $sale, DocumentType $type, ?string $notes = null): Document
    {
        $document = Document::query()->create([
            'sale_id' => $sale->id,
            'type' => $type,
            'number' => DocumentNumber::nextDocument($type),
            'issued_at' => now()->toDateString(),
            'amount' => $type === DocumentType::CreditNote
                ? -1 * abs((float) $sale->total)
                : (float) $sale->total,
            'status' => 'issued',
            'notes' => $notes,
        ]);

        if ($type === DocumentType::Quotation && $sale->status === SaleStatus::Quotation) {
            // keep quotation
        } elseif ($type === DocumentType::Invoice && in_array($sale->status, [SaleStatus::Quotation], true)) {
            $sale->update(['status' => SaleStatus::Invoiced]);
        } elseif ($type === DocumentType::Receipt && (float) $sale->balance_due <= 0) {
            $sale->update(['status' => SaleStatus::Paid]);
        }

        AuditEvent::record($sale, 'document.issued', meta: [
            'type' => $type->value,
            'number' => $document->number,
        ]);

        return $document;
    }

    public function download(Document $document): Response|StreamedResponse
    {
        $document->load(['sale.customer', 'sale.items']);

        $pdf = Pdf::loadView('pdf.document', [
            'document' => $document,
            'sale' => $document->sale,
            'customer' => $document->sale->customer,
            'items' => $document->sale->items,
        ])->setPaper('a4');

        return $pdf->download($document->number.'.pdf');
    }

    public function markDelivered(Sale $sale): void
    {
        $sale->update([
            'delivered_at' => now(),
            'status' => SaleStatus::Delivered,
        ]);
        AuditEvent::record($sale, 'sale.delivered');
    }

    public function markSold(Sale $sale): void
    {
        $sale->update([
            'sold_at' => now(),
            'status' => SaleStatus::Sold,
            'delivered_at' => $sale->delivered_at ?? now(),
        ]);
        AuditEvent::record($sale, 'sale.sold');
    }
}
