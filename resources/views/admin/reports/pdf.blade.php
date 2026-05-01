@php
    $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
@endphp
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>{{ $title }}</title>
        <style>
            body { font-family: DejaVu Sans, sans-serif; color: #111827; }
            h1 { margin-bottom: 6px; }
            .meta { margin-bottom: 18px; color: #6b7280; font-size: 11px; }
            .cards { width: 100%; margin-bottom: 16px; }
            .cards td { border: 1px solid #e5e7eb; padding: 8px; width: 33.33%; vertical-align: top; }
            .label { color: #6b7280; font-size: 10px; }
            .value { font-size: 16px; font-weight: bold; margin-top: 4px; }
            table { width: 100%; border-collapse: collapse; font-size: 11px; }
            th, td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; }
            th { background: #f3f4f6; }
        </style>
    </head>
    <body>
        <h1>{{ $title }}</h1>
        <p class="meta">Generated on {{ now()->format('Y-m-d H:i') }}</p>

        <table class="cards" cellspacing="0" cellpadding="0">
            <tr>
                @foreach ($summary as $card)
                    <td>
                        <div class="label">{{ $card['label'] }}</div>
                        <div class="value">{{ $card['value'] }}</div>
                    </td>
                @endforeach
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @foreach ($row as $value)
                            <td>{{ $value }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td>No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>
