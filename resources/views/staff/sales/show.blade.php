<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">
                Sale #{{ $sale->id }}
            </h2>
            <a href="{{ route('staff.sales.receipt', $sale) }}" target="_blank" class="farm-btn-ghost">
                Print Receipt
            </a>
        </div>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-alert-messages />

            <div class="farm-panel p-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="farm-muted">Sale ID</p>
                        <p class="font-semibold">#{{ $sale->id }}</p>
                    </div>
                    <div>
                        <p class="farm-muted">Date</p>
                        <p class="font-semibold">{{ $sale->date?->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <p class="farm-muted">Total Amount</p>
                        <p class="font-semibold text-lg">PHP {{ number_format($sale->total_amount, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="farm-panel p-5">
                <h3 class="farm-section-title mb-3">Sold Items</h3>
                <div class="overflow-x-auto">
                    <table class="farm-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td>{{ $item->product?->name }}</td>
                                    <td>PHP {{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="font-semibold">PHP {{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
