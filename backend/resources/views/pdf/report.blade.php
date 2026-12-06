<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: "Gill Sans", DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #181818;
        }
        h1 {
            font-family: "Gill Sans", DejaVu Sans, sans-serif;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .muted { color: #696966; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e5e5e1; padding: 8px; text-align: left; }
        th { background: #f9f9f5; }
        .right, td[style*="text-align:right"] { font-variant-numeric: tabular-nums; }
        .section { margin-top: 24px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="muted">4onai · {{ $from }} to {{ $to }} · Generated {{ now()->format('d M Y H:i') }}</div>
    {!! $body !!}
</body>
</html>
