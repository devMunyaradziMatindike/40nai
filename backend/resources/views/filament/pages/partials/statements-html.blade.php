<style>
    .fon-fin-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 0.875rem;
        font-variant-numeric: tabular-nums;
    }
    .fon-fin-table th,
    .fon-fin-table td {
        padding: 0.5rem 0.75rem;
        vertical-align: top;
        border-bottom: 1px solid rgb(229 229 225);
    }
    .fon-fin-table th {
        font-weight: 600;
        text-align: left;
        color: rgb(105 105 102);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .fon-fin-table .fon-fin-label {
        width: auto;
        text-align: left;
        padding-right: 1rem;
    }
    .fon-fin-table .fon-fin-amount {
        width: 7.5rem;
        text-align: right;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .fon-fin-table .fon-fin-code {
        width: 4.5rem;
        text-align: left;
        white-space: nowrap;
    }
    .fon-fin-table .fon-fin-strong {
        font-weight: 700;
    }
    .fon-fin-table .fon-fin-muted {
        color: rgb(105 105 102);
    }
    .fon-fin-table .fon-fin-top {
        border-top: 1px solid rgb(24 24 24);
    }
    .fon-fin-subhead {
        margin: 0 0 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: rgb(105 105 102);
    }
    .fon-fin-block + .fon-fin-block {
        margin-top: 1.25rem;
    }
</style>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-filament::section>
        <x-slot name="heading">Income statement</x-slot>
        <table class="fon-fin-table">
            <colgroup>
                <col>
                <col style="width:7.5rem">
            </colgroup>
            <tbody>
                <tr>
                    <td class="fon-fin-label">Revenue (cash received)</td>
                    <td class="fon-fin-amount fon-fin-strong">${{ number_format($income['revenue'], 2) }}</td>
                </tr>
                @foreach($income['lines'] as $line)
                    <tr>
                        <td class="fon-fin-label fon-fin-muted">{{ \App\Models\Expense::categories()[$line->category] ?? $line->category }}</td>
                        <td class="fon-fin-amount">${{ number_format($line->total, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td class="fon-fin-label fon-fin-top">Total expenses</td>
                    <td class="fon-fin-amount fon-fin-top">${{ number_format($income['expenses'], 2) }}</td>
                </tr>
                <tr>
                    <td class="fon-fin-label fon-fin-strong">Net {{ $income['net'] >= 0 ? 'profit' : 'loss' }}</td>
                    <td class="fon-fin-amount fon-fin-strong">${{ number_format($income['net'], 2) }}</td>
                </tr>
            </tbody>
        </table>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">Balance sheet</x-slot>

        <div class="fon-fin-block">
            <p class="fon-fin-subhead">Assets</p>
            <table class="fon-fin-table">
                <colgroup>
                    <col>
                    <col style="width:7.5rem">
                </colgroup>
                <tbody>
                    @foreach($balance['assets'] as $label => $amount)
                        <tr>
                            <td class="fon-fin-label">{{ $label }}</td>
                            <td class="fon-fin-amount">${{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fon-fin-block">
            <p class="fon-fin-subhead">Liabilities</p>
            <table class="fon-fin-table">
                <colgroup>
                    <col>
                    <col style="width:7.5rem">
                </colgroup>
                <tbody>
                    @foreach($balance['liabilities'] as $label => $amount)
                        <tr>
                            <td class="fon-fin-label">{{ $label }}</td>
                            <td class="fon-fin-amount">${{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fon-fin-block">
            <p class="fon-fin-subhead">Equity</p>
            <table class="fon-fin-table">
                <colgroup>
                    <col>
                    <col style="width:7.5rem">
                </colgroup>
                <tbody>
                    @foreach($balance['equity'] as $label => $amount)
                        <tr>
                            <td class="fon-fin-label fon-fin-strong">{{ $label }}</td>
                            <td class="fon-fin-amount fon-fin-strong">${{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</div>

<div class="mt-6">
    <x-filament::section>
        <x-slot name="heading">Trial balance</x-slot>
        <div style="overflow-x:auto">
            <table class="fon-fin-table">
                <colgroup>
                    <col style="width:4.5rem">
                    <col>
                    <col style="width:7.5rem">
                    <col style="width:7.5rem">
                </colgroup>
                <thead>
                    <tr>
                        <th class="fon-fin-code">Code</th>
                        <th class="fon-fin-label">Account</th>
                        <th class="fon-fin-amount">Debit</th>
                        <th class="fon-fin-amount">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trial as $row)
                        <tr>
                            <td class="fon-fin-code">{{ $row['code'] ?? '' }}</td>
                            <td class="fon-fin-label">{{ $row['account'] }}</td>
                            <td class="fon-fin-amount">${{ number_format($row['debit'], 2) }}</td>
                            <td class="fon-fin-amount">${{ number_format($row['credit'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</div>

<div class="mt-6">
    <x-filament::section>
        <x-slot name="heading">Audit trail — invoiced vs paid</x-slot>
        <div style="overflow-x:auto">
            <table class="fon-fin-table">
                <colgroup>
                    <col style="width:8rem">
                    <col>
                    <col style="width:7rem">
                    <col style="width:7.5rem">
                    <col style="width:7.5rem">
                    <col style="width:7.5rem">
                </colgroup>
                <thead>
                    <tr>
                        <th>Sale</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th class="fon-fin-amount">Invoiced</th>
                        <th class="fon-fin-amount">Paid</th>
                        <th class="fon-fin-amount">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($audit as $sale)
                        <tr>
                            <td class="fon-fin-label" style="white-space:nowrap">{{ $sale->number }}</td>
                            <td class="fon-fin-label">{{ $sale->customer?->name }}</td>
                            <td class="fon-fin-label">{{ $sale->status->label() }}</td>
                            <td class="fon-fin-amount">${{ number_format($sale->total, 2) }}</td>
                            <td class="fon-fin-amount">${{ number_format($sale->amount_paid, 2) }}</td>
                            <td class="fon-fin-amount fon-fin-strong">${{ number_format($sale->balance_due, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="fon-fin-muted" style="padding:1rem 0.75rem">No sales in this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</div>
