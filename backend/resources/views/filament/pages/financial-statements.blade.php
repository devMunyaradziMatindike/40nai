<x-filament-panels::page>
    <form wire:submit.prevent>
        {{ $this->form }}
    </form>

    @php
        $report = $this->report();
        $income = $report->incomeStatement();
        $balance = $report->balanceSheet();
        $trial = $report->trialBalance();
        $audit = $report->auditTrail();
    @endphp

    <div class="grid gap-4 md:grid-cols-4">
        <x-filament::section>
            <x-slot name="heading">Income</x-slot>
            <p class="text-2xl font-bold tabular-nums">${{ number_format($report->income(), 2) }}</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Expenditure</x-slot>
            <p class="text-2xl font-bold tabular-nums">${{ number_format($report->expenditure(), 2) }}</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Invoiced</x-slot>
            <p class="text-2xl font-bold tabular-nums">${{ number_format($report->invoiced(), 2) }}</p>
        </x-filament::section>
        <x-filament::section>
            <x-slot name="heading">Receivables</x-slot>
            <p class="text-2xl font-bold tabular-nums">${{ number_format($report->receivables(), 2) }}</p>
        </x-filament::section>
    </div>

    @include('filament.pages.partials.statements-html', [
        'income' => $income,
        'balance' => $balance,
        'trial' => $trial,
        'audit' => $audit,
        'totals' => null,
    ])
</x-filament-panels::page>
