<table style="width:100%;border-collapse:collapse;table-layout:fixed;font-size:12px">
    <colgroup>
        <col style="width:60px">
        <col>
        <col style="width:110px">
        <col style="width:110px">
    </colgroup>
    <thead>
        <tr>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:left">Code</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:left">Account</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:right">Debit</th>
            <th style="padding:8px;background:#f9f9f5;border-bottom:1px solid #e5e5e1;text-align:right">Credit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trial as $row)
            <tr>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;white-space:nowrap">{{ $row['code'] ?? '' }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1">{{ $row['account'] }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($row['debit'], 2) }}</td>
                <td style="padding:8px;border-bottom:1px solid #e5e5e1;text-align:right;white-space:nowrap">${{ number_format($row['credit'], 2) }}</td>
            </tr>
        @endforeach
        @php
            $debit = collect($trial)->sum('debit');
            $credit = collect($trial)->sum('credit');
        @endphp
        <tr>
            <td style="padding:10px;font-weight:bold" colspan="2">Totals</td>
            <td style="padding:10px;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($debit, 2) }}</td>
            <td style="padding:10px;text-align:right;white-space:nowrap;font-weight:bold">${{ number_format($credit, 2) }}</td>
        </tr>
    </tbody>
</table>
