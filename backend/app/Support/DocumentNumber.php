<?php

namespace App\Support;

use App\Enums\DocumentType;
use App\Models\Document;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DocumentNumber
{
    public static function nextSale(): string
    {
        return self::next('SO', Sale::class, 'number');
    }

    public static function nextDocument(DocumentType $type): string
    {
        return self::next($type->prefix(), Document::class, 'number');
    }

    public static function nextPayment(): string
    {
        return self::next('PAY', Payment::class, 'number');
    }

    public static function nextExpense(): string
    {
        return self::next('EXP', Expense::class, 'number');
    }

    /**
     * @param  class-string  $model
     */
    private static function next(string $prefix, string $model, string $column): string
    {
        $year = now()->format('Y');
        $needle = "{$prefix}-{$year}-";

        return DB::transaction(function () use ($model, $column, $needle, $prefix, $year) {
            $latest = $model::query()
                ->where($column, 'like', $needle.'%')
                ->orderByDesc($column)
                ->value($column);

            $seq = 1;
            if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
                $seq = ((int) $matches[1]) + 1;
            }

            return sprintf('%s-%s-%04d', $prefix, $year, $seq);
        });
    }
}
