<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px">
    <colgroup>
        <col style="width:100px">
        <col>
        <col style="width:90px">
        <col style="width:90px">
        <col style="width:90px">
        <col style="width:90px">
    </colgroup>
    <thead>
        <tr>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:left">Sale</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:left">Customer</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:left">Status</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:right">Invoiced</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:right">Paid</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:right">Balance</th>
        </tr>
    </thead>
    <tbody>
        @forelse($audit as $sale)
            <tr>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;white-space:nowrap">{{ $sale->number }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1">{{ $sale->customer?->name }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1">{{ $sale->status->label() }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($sale->total, 2) }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($sale->amount_paid, 2) }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($sale->balance_due, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="padding:12px;color:#696966">No sales in this period.</td>
            </tr>
        @endforelse
    </tbody>
</table>
