@php
    $productData = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'price' => (float) $product->price,
        'stock' => (int) $product->stock,
    ])->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Process Sale
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="farm-container space-y-6">
            <div class="farm-panel p-6">
                <x-alert-messages />

                @if ($products->isEmpty())
                    <p class="text-sm farm-link-danger">No products with available stock. Please update inventory first.</p>
                @else
                    <form method="POST" action="{{ route('staff.sales.store') }}" id="saleForm">
                        @csrf
                        <div class="mb-4">
                            <label class="farm-label">Sale Date</label>
                            <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="farm-input md:w-64">
                        </div>

                        <div class="overflow-x-auto">
                            <table class="farm-table" id="saleItemsTable">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Stock</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Line Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="saleItemsBody"></tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <button type="button" id="addItemBtn" class="farm-btn-ghost">
                                Add Item
                            </button>
                            <div class="ms-auto text-right">
                                <p class="text-xs farm-muted">Grand Total</p>
                                <p class="text-2xl font-bold" style="color: var(--text-primary);">PHP <span id="grandTotal">0.00</span></p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="farm-btn-primary">
                                Save Sale & Generate Receipt
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <script>
        const products = @json($productData);
        const saleItemsBody = document.getElementById('saleItemsBody');
        const addItemBtn = document.getElementById('addItemBtn');
        const grandTotal = document.getElementById('grandTotal');

        const getProduct = (id) => products.find((product) => product.id === Number(id));

        const createProductOptions = () => {
            const options = ['<option value="">Select product</option>'];
            products.forEach((product) => {
                options.push(`<option value="${product.id}">${product.name}</option>`);
            });
            return options.join('');
        };

        const recalculate = () => {
            let total = 0;
            document.querySelectorAll('.sale-item-row').forEach((row, index) => {
                const productSelect = row.querySelector('.product-select');
                const quantityInput = row.querySelector('.quantity-input');
                const stockCell = row.querySelector('.stock-cell');
                const priceCell = row.querySelector('.price-cell');
                const lineTotalCell = row.querySelector('.line-total-cell');

                const product = getProduct(productSelect.value);
                const quantity = Number(quantityInput.value || 0);
                const price = product ? product.price : 0;
                const lineTotal = price * quantity;

                row.querySelector('.product-input-name').setAttribute('name', `items[${index}][product_id]`);
                row.querySelector('.qty-input-name').setAttribute('name', `items[${index}][quantity]`);

                stockCell.textContent = product ? product.stock : '-';
                priceCell.textContent = product ? `PHP ${price.toFixed(2)}` : 'PHP 0.00';
                lineTotalCell.textContent = `PHP ${lineTotal.toFixed(2)}`;

                total += lineTotal;
            });
            grandTotal.textContent = total.toFixed(2);
        };

        const addRow = () => {
            const row = document.createElement('tr');
            row.className = 'sale-item-row';
            row.innerHTML = `
                <td>
                    <select required class="product-select product-input-name farm-input">
                        ${createProductOptions()}
                    </select>
                </td>
                <td class="stock-cell">-</td>
                <td class="price-cell">PHP 0.00</td>
                <td>
                    <input type="number" min="1" value="1" required class="quantity-input qty-input-name farm-input w-24">
                </td>
                <td class="line-total-cell">PHP 0.00</td>
                <td>
                    <button type="button" class="remove-item farm-link-danger">Remove</button>
                </td>
            `;

            row.querySelector('.product-select').addEventListener('change', recalculate);
            row.querySelector('.quantity-input').addEventListener('input', recalculate);
            row.querySelector('.remove-item').addEventListener('click', () => {
                row.remove();
                recalculate();
                if (saleItemsBody.children.length === 0) {
                    addRow();
                }
            });

            saleItemsBody.appendChild(row);
            recalculate();
        };

        if (addItemBtn) {
            addItemBtn.addEventListener('click', addRow);
            addRow();
        }
    </script>
</x-app-layout>
