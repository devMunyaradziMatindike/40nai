<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px">
    <colgroup>
        <col>
        <col style="width:110px">
    </colgroup>
    <tr>
        <td style="padding:8px;border-bottom:1px solid #e5e5e1">Revenue (cash received)</td>
        <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($income['revenue'], 2) }}</td>
    </tr>
    @foreach($income['lines'] as $line)
        <tr>
            <td style="padding:6px;border-bottom:1px solid #f0f0f0;color:#696966">{{ \App\Models\Expense::categories()[$line->category] ?? $line->category }}</td>
            <td style="padding:6px;border-bottom:1px solid #f0f0f0;text-align:right;white-space:nowrap">${{ number_format($line->total, 2) }}</td>
        </tr>
    @endforeach
    <tr>
        <td style="padding:8px;border-top:1px solid #181818">Total expenses</td>
        <td style="padding:8px;border-top:1px solid #181818;text-align:right;white-space:nowrap">${{ number_format($income['expenses'], 2) }}</td>
    </tr>
    <tr>
        <td style="padding:10px;font-weight:bold">Net {{ $income['net'] >= 0 ? 'profit' : 'loss' }}</td>
        <td style="padding:10px;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($income['net'], 2) }}</td>
    </tr>
</table>
