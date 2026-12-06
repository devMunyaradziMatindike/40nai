<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\User;
use App\Services\FinanceReport;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SalesFinanceStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Sales & finance (this month)';

    protected function getStats(): array
    {
        $user = Auth::user();
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();

        $salesQuery = Sale::query()
            ->whereBetween('sale_date', [$from, $to])
            ->whereNot('status', 'cancelled');

        $paymentsQuery = Payment::query()->whereBetween('paid_at', [$from, $to]);

        if ($user instanceof User && $user->isSalesperson()) {
            $salesQuery->where('user_id', $user->id);
            $paymentsQuery->where(function (Builder $builder) use ($user) {
                $builder
                    ->where('user_id', $user->id)
                    ->orWhereHas('sale', fn (Builder $sale) => $sale->where('user_id', $user->id));
            });

            $income = (float) $paymentsQuery->sum('amount');
            $outstanding = (float) Sale::query()
                ->where('user_id', $user->id)
                ->whereNot('status', 'cancelled')
                ->sum('balance_due');

            return [
                Stat::make('My sales', (string) $salesQuery->count())
                    ->description('Orders this month')
                    ->descriptionIcon('heroicon-m-shopping-cart')
                    ->color('primary'),
                Stat::make('My income', '$'.number_format($income, 2))
                    ->description('Payments received')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('success'),
                Stat::make('My outstanding', '$'.number_format($outstanding, 2))
                    ->description('Invoiced vs unpaid')
                    ->descriptionIcon('heroicon-m-scale')
                    ->color('danger'),
            ];
        }

        $report = new FinanceReport(now()->startOfMonth(), now()->endOfDay());

        return [
            Stat::make('Sales', (string) $salesQuery->count())
                ->description('Orders this month')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),
            Stat::make('Income', '$'.number_format($report->income(), 2))
                ->description('Payments received')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Expenditure', '$'.number_format($report->expenditure(), 2))
                ->description(Expense::query()->whereBetween('spent_at', [$from, $to])->count().' expense records')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),
            Stat::make('Outstanding', '$'.number_format($report->receivables(), 2))
                ->description('Invoiced vs unpaid')
                ->descriptionIcon('heroicon-m-scale')
                ->color('danger'),
        ];
    }
}
