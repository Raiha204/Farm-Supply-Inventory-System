<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Receipt #{{ $sale->id }}</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 24px; color: #111827; }
            .receipt { max-width: 480px; margin: 0 auto; border: 1px dashed #9ca3af; padding: 16px; }
            .header { text-align: center; margin-bottom: 12px; }
            .header h1 { font-size: 18px; margin: 0; }
            .header p { margin: 2px 0; font-size: 12px; color: #6b7280; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
            th, td { border-bottom: 1px solid #e5e7eb; padding: 6px 0; text-align: left; }
            .right { text-align: right; }
            .total { margin-top: 10px; font-size: 16px; font-weight: bold; text-align: right; }
            .footer { text-align: center; margin-top: 12px; font-size: 12px; color: #6b7280; }
        </style>
    </head>
    <body onload="window.print()">
        <div class="receipt">
            <div class="header">
                <h1>Farm Supply Receipt</h1>
                <p>Sale #{{ $sale->id }}</p>
                <p>Date: {{ $sale->date?->format('Y-m-d') }}</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="right">Qty</th>
                        <th class="right">Price</th>
                        <th class="right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>{{ $item->product?->name }}</td>
                            <td class="right">{{ $item->quantity }}</td>
                            <td class="right">{{ number_format($item->price, 2) }}</td>
                            <td class="right">{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="total">TOTAL: PHP {{ number_format($sale->total_amount, 2) }}</p>
            <p class="footer">Thank you for your purchase.</p>
        </div>
    </body>
</html>
