@php
    $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
@endphp
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>{{ $title }} - Print</title>
        <style>
            body { font-family: Arial, sans-serif; color: #111827; margin: 24px; }
            h1 { margin-bottom: 8px; }
            .meta { margin-bottom: 20px; color: #6b7280; font-size: 13px; }
            .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
            .card { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; }
            .label { color: #6b7280; font-size: 12px; }
            .value { font-size: 20px; font-weight: bold; margin-top: 4px; }
            table { width: 100%; border-collapse: collapse; font-size: 13px; }
            th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
            th { background: #f9fafb; }
        </style>
    </head>
    <body onload="window.print()">
        <h1>{{ $title }}</h1>
        <p class="meta">Generated on {{ now()->format('Y-m-d H:i') }}</p>

        <div class="cards">
            @foreach ($summary as $card)
                <div class="card">
                    <div class="label">{{ $card['label'] }}</div>
                    <div class="value">{{ $card['value'] }}</div>
                </div>
            @endforeach
        </div>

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
