<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">
                Sales Transactions
            </h2>
            <a href="{{ route('staff.sales.create') }}" class="farm-btn-primary">
                New Sale
            </a>
        </div>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="farm-container">
            <div class="farm-panel p-5">
                <x-alert-messages />

                <div class="overflow-x-auto">
                    <table class="farm-table">
                        <thead>
                            <tr>
                                <th>Sale #</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sales as $sale)
                                <tr>
                                    <td>#{{ $sale->id }}</td>
                                    <td>{{ $sale->date?->format('Y-m-d') }}</td>
                                    <td>{{ $sale->items_count }}</td>
                                    <td class="font-semibold">PHP {{ number_format($sale->total_amount, 2) }}</td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('staff.sales.show', $sale) }}" class="farm-link-blue">View</a>
                                            <a href="{{ route('staff.sales.receipt', $sale) }}" target="_blank" class="farm-link">Receipt</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center farm-muted">No sales recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $sales->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
