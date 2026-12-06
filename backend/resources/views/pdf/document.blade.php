<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $document->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #181818; }
        .header { display: table; width: 100%; margin-bottom: 24px; }
        .brand { font-size: 28px; font-weight: bold; }
        .meta { text-align: right; }
        .badge { display: inline-block; background: #34ef5a; padding: 4px 10px; font-weight: bold; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e5e5e1; padding: 8px; text-align: left; }
        th { background: #f9f9f5; }
        .totals { width: 280px; margin-left: auto; margin-top: 16px; }
        .totals td { border: 0; padding: 4px 8px; }
        .totals .grand { font-size: 16px; font-weight: bold; }
        .muted { color: #696966; }
    </style>
</head>
<body>
    <div class="header">
        <div style="float:left;width:55%">
            <div class="brand">4onai</div>
            <div class="muted">Phones &amp; accessories for Zimbabwe</div>
        </div>
        <div class="meta" style="float:right;width:40%">
            <div class="badge">{{ $document->type->label() }}</div>
            <div style="margin-top:8px"><strong>{{ $document->number }}</strong></div>
            <div>Date: {{ $document->issued_at->format('d M Y') }}</div>
            <div>Sale: {{ $sale->number }}</div>
        </div>
        <div style="clear:both"></div>
    </div>

    <div style="margin-bottom:20px">
        <strong>Bill to</strong><br>
        {{ $customer->name }}<br>
        @if($customer->phone) {{ $customer->phone }}<br> @endif
        @if($customer->email) {{ $customer->email }}<br> @endif
        @if($customer->address) {{ $customer->address }} @endif
        @if($customer->city) {{ $customer->city }} @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>${{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td style="text-align:right">${{ number_format($sale->subtotal, 2) }}</td></tr>
        <tr><td>Tax</td><td style="text-align:right">${{ number_format($sale->tax_amount, 2) }}</td></tr>
        <tr><td>Discount</td><td style="text-align:right">${{ number_format($sale->discount_amount, 2) }}</td></tr>
        <tr class="grand"><td>Total</td><td style="text-align:right">${{ number_format(abs($document->amount), 2) }}</td></tr>
        <tr><td>Paid</td><td style="text-align:right">${{ number_format($sale->amount_paid, 2) }}</td></tr>
        <tr><td>Balance</td><td style="text-align:right">${{ number_format($sale->balance_due, 2) }}</td></tr>
    </table>

    @if($document->notes)
        <p style="margin-top:24px"><strong>Notes:</strong> {{ $document->notes }}</p>
    @endif
</body>
</html>
