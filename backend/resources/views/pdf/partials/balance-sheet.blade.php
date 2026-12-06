<p style="font-size:11px;font-weight:bold;text-transform:uppercase;color:#696966;margin:0 0 8px">Assets</p>
<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px;margin-bottom:16px">
    <colgroup>
        <col>
        <col style="width:110px">
    </colgroup>
    @foreach($balance['assets'] as $label => $amount)
        <tr>
            <td style="padding:6px;border-bottom:1px solid #e5e5e1">{{ $label }}</td>
            <td style="padding:6px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($amount, 2) }}</td>
        </tr>
    @endforeach
</table>

<p style="font-size:11px;font-weight:bold;text-transform:uppercase;color:#696966;margin:0 0 8px">Liabilities</p>
<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px;margin-bottom:16px">
    <colgroup>
        <col>
        <col style="width:110px">
    </colgroup>
    @foreach($balance['liabilities'] as $label => $amount)
        <tr>
            <td style="padding:6px;border-bottom:1px solid #e5e5e1">{{ $label }}</td>
            <td style="padding:6px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($amount, 2) }}</td>
        </tr>
    @endforeach
</table>

<p style="font-size:11px;font-weight:bold;text-transform:uppercase;color:#696966;margin:0 0 8px">Equity</p>
<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px">
    <colgroup>
        <col>
        <col style="width:110px">
    </colgroup>
    @foreach($balance['equity'] as $label => $amount)
        <tr>
            <td style="padding:8px;font-weight:bold">{{ $label }}</td>
            <td style="padding:8px;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($amount, 2) }}</td>
        </tr>
    @endforeach
</table>
