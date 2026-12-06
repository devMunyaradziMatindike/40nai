<?php

namespace Database\Seeders;

use App\Enums\DocumentType;
use App\Enums\SaleStatus;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Phone;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Services\SaleDocumentService;
use App\Support\DocumentNumber;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        $salesperson = User::query()->where('email', 'sales@4onai.com')->first()
            ?? User::query()->where('email', 'admin@4onai.com')->first();

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'tanya@example.com'],
            [
                'name' => 'Tanya Moyo',
                'phone' => '+263771234567',
                'address' => 'Borrowdale',
                'city' => 'Harare',
            ],
        );

        $phone = Phone::query()->first();

        $sale = Sale::query()->updateOrCreate(
            ['number' => 'SO-2026-0001'],
            [
                'customer_id' => $customer->id,
                'user_id' => $salesperson?->id,
                'status' => SaleStatus::Invoiced,
                'sale_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'tax_amount' => 0,
                'discount_amount' => 0,
                'notes' => 'Demo sale for finance module',
            ],
        );

        if ($sale->items()->count() === 0 && $phone) {
            SaleItem::query()->create([
                'sale_id' => $sale->id,
                'item_type' => 'phone',
                'item_id' => $phone->id,
                'description' => $phone->name,
                'quantity' => 1,
                'unit_price' => $phone->price_usd,
                // Explicit: DatabaseSeeder uses WithoutModelEvents, so SaleItem's saving hook won't set this.
                'line_total' => round((float) $phone->price_usd * 1, 2),
            ]);
        }

        $sale->recalculateTotals();

        if ($sale->documents()->count() === 0) {
            app(SaleDocumentService::class)->issue($sale, DocumentType::Invoice);
        }

        if ($sale->payments()->count() === 0) {
            Payment::query()->create([
                'sale_id' => $sale->id,
                'customer_id' => $customer->id,
                'user_id' => $salesperson?->id,
                'number' => DocumentNumber::nextPayment(),
                'paid_at' => now()->subDay()->toDateString(),
                'amount' => round(((float) $sale->total) * 0.5, 2),
                'method' => 'ecocash',
                'reference' => 'ECO-DEMO-001',
                'notes' => 'Partial payment demo',
            ]);
            $sale->recalculateTotals();
        } else {
            $sale->payments()->whereNull('user_id')->update(['user_id' => $salesperson?->id]);
        }

        Expense::query()->updateOrCreate(
            ['number' => 'EXP-2026-0001'],
            [
                'spent_at' => now()->subDays(2)->toDateString(),
                'category' => 'rent',
                'vendor' => 'Shop landlord',
                'description' => 'Monthly shop rent',
                'amount' => 250,
                'method' => 'visa',
            ],
        );
    }
}
