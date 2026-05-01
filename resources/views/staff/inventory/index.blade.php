<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Inventory (Stock In / Stock Out)
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="farm-container space-y-6">
            <div class="farm-panel p-6">
                <h3 class="farm-section-title mb-3">Record Inventory Transaction</h3>
                <x-alert-messages />

                <form method="POST" action="{{ route('staff.inventory.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="farm-label">Product</label>
                        <select name="product_id" required class="farm-input">
                            <option value="">Select product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="farm-label">Type</label>
                        <select name="type" id="txn_type" required class="farm-input">
                            <option value="IN" @selected(old('type') === 'IN')>Stock In</option>
                            <option value="OUT" @selected(old('type') === 'OUT')>Stock Out</option>
                        </select>
                    </div>

                    <div>
                        <label class="farm-label">Quantity</label>
                        <input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Date</label>
                        <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="farm-input">
                    </div>

                    <div class="md:col-span-3" id="supplier_group">
                        <label class="farm-label">Supplier (optional for Stock In)</label>
                        <select name="supplier_id" class="farm-input">
                            <option value="">No supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="farm-btn-primary w-full">
                            Save Transaction
                        </button>
                    </div>
                </form>
            </div>

            <div class="farm-panel p-5">
                <h3 class="farm-section-title mb-3">Recent Transactions</h3>
                <div class="overflow-x-auto">
                    <table class="farm-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->date?->format('Y-m-d') }}</td>
                                    <td>{{ $transaction->product?->name }}</td>
                                    <td>
                                        <span class="farm-badge {{ $transaction->type === 'IN' ? 'farm-badge-success' : 'farm-badge-danger' }}">{{ $transaction->type }}</span>
                                    </td>
                                    <td>{{ $transaction->quantity }}</td>
                                    <td>{{ $transaction->supplier?->full_name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center farm-muted">No transactions yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        const transactionType = document.getElementById('txn_type');
        const supplierGroup = document.getElementById('supplier_group');

        const toggleSupplier = () => {
            supplierGroup.style.display = transactionType.value === 'IN' ? 'block' : 'none';
        };

        transactionType.addEventListener('change', toggleSupplier);
        toggleSupplier();
    </script>
</x-app-layout>
