<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class FinanceReport
{
    /** Canonical expense category display order. */
    private const EXPENSE_ORDER = [
        'stock',
        'rent',
        'salaries',
        'utilities',
        'marketing',
        'transport',
        'other',
    ];

    public function __construct(
        public CarbonInterface $from,
        public CarbonInterface $to,
    ) {}

    public function income(): float
    {
        return (float) Payment::query()
            ->whereBetween('paid_at', [$this->from->toDateString(), $this->to->toDateString()])
            ->sum('amount');
    }

    public function expenditure(): float
    {
        return (float) Expense::query()
            ->whereBetween('spent_at', [$this->from->toDateString(), $this->to->toDateString()])
            ->sum('amount');
    }

    public function invoiced(): float
    {
        return (float) Sale::query()
            ->whereBetween('sale_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->whereNotIn('status', ['quotation', 'cancelled'])
            ->sum('total');
    }

    public function receivables(): float
    {
        return (float) Sale::query()
            ->whereNotIn('status', ['quotation', 'cancelled', 'paid', 'delivered', 'sold'])
            ->sum('balance_due');
    }

    public function salesCount(): int
    {
        return Sale::query()
            ->whereBetween('sale_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->whereNotIn('status', ['cancelled'])
            ->count();
    }

    /** @return array{revenue: float, expenses: float, net: float, lines: Collection} */
    public function incomeStatement(): array
    {
        $revenue = $this->income();
        $expenseLines = Expense::query()
            ->whereBetween('spent_at', [$this->from->toDateString(), $this->to->toDateString()])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get()
            ->sortBy(function ($line) {
                $index = array_search($line->category, self::EXPENSE_ORDER, true);

                return $index === false ? 999 : $index;
            })
            ->values();
        $expenses = (float) $expenseLines->sum('total');

        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'net' => $revenue - $expenses,
            'lines' => $expenseLines,
        ];
    }

    /** @return array{assets: array<string, float>, liabilities: array<string, float>, equity: array<string, float>} */
    public function balanceSheet(): array
    {
        $cash = $this->income() - $this->expenditure();
        $receivables = $this->receivables();
        $assets = [
            'Cash & bank' => max(0, $cash),
            'Accounts receivable' => $receivables,
        ];
        $liabilities = [
            'Accounts payable' => 0.0,
        ];
        $equity = [
            'Retained earnings' => array_sum($assets) - array_sum($liabilities),
        ];

        return compact('assets', 'liabilities', 'equity');
    }

    /** @return list<array{code: string, account: string, debit: float, credit: float}> */
    public function trialBalance(): array
    {
        $income = $this->income();
        $expenses = $this->expenditure();
        $receivables = $this->receivables();
        $cash = max(0, $income - $expenses);

        $rows = [
            ['code' => '1000', 'account' => 'Cash & bank', 'debit' => $cash, 'credit' => 0.0],
            ['code' => '1100', 'account' => 'Accounts receivable', 'debit' => $receivables, 'credit' => 0.0],
            ['code' => '4000', 'account' => 'Sales / income', 'debit' => 0.0, 'credit' => $income],
            ['code' => '5000', 'account' => 'Expenses', 'debit' => $expenses, 'credit' => 0.0],
        ];

        $debit = array_sum(array_column($rows, 'debit'));
        $credit = array_sum(array_column($rows, 'credit'));
        if (abs($debit - $credit) > 0.01) {
            $rows[] = [
                'code' => '9999',
                'account' => 'Balancing figure',
                'debit' => $debit < $credit ? round($credit - $debit, 2) : 0.0,
                'credit' => $credit < $debit ? round($debit - $credit, 2) : 0.0,
            ];
        }

        return $rows;
    }

    /** @return Collection<int, Sale> */
    public function auditTrail(): Collection
    {
        return Sale::query()
            ->with('customer')
            ->whereBetween('sale_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->orderBy('number')
            ->get();
    }
}
