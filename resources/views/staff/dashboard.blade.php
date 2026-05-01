<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: rgb(var(--farm-ink));">
            Staff Dashboard
        </h2>
    </x-slot>

    <div class="py-7 farm-page-bg min-h-[calc(100vh-4rem)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-alert-messages />

            <section class="farm-panel p-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <span class="farm-pill">Shift Control</span>
                        <h3 class="mt-3 text-2xl font-bold leading-tight" style="color: rgb(var(--farm-ink));">
                            Move inventory faster and reduce cashier friction
                        </h3>
                        <p class="mt-2 text-sm farm-muted">
                            Start common actions from here and keep product availability visible throughout the day.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('staff.products.create') }}" class="farm-btn-primary">Add Product</a>
                        <a href="{{ route('staff.sales.create') }}" class="farm-btn-ghost">New Sale</a>
                        <a href="{{ route('staff.inventory.index') }}" class="farm-btn-ghost">Stock In/Out</a>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <article class="farm-kpi-card">
                    <span class="farm-kpi-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0-8 4.5m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" /></svg>
                    </span>
                    <div>
                        <p class="farm-kpi-label">Available Products</p>
                        <p class="farm-kpi-value">{{ $stats['available_products'] }}</p>
                        <p class="mt-2 text-xs farm-muted">Items ready for sale</p>
                    </div>
                </article>
                <article class="farm-kpi-card is-warning">
                    <span class="farm-kpi-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4M12 17h.01M10.3 4.3 2.9 17.1A2 2 0 0 0 4.6 20h14.8a2 2 0 0 0 1.7-2.9L13.7 4.3a2 2 0 0 0-3.4 0Z" /></svg>
                    </span>
                    <div>
                        <p class="farm-kpi-label">Low Stock Alerts</p>
                        <p class="farm-kpi-value">{{ $stats['low_stock_alerts'] }}</p>
                        <p class="mt-2 text-xs farm-muted">Needs restocking attention</p>
                    </div>
                </article>
                <article class="farm-kpi-card is-blue">
                    <span class="farm-kpi-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h15l-2 8H8L6 6ZM6 6 5 3H3M9 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2ZM18 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" /></svg>
                    </span>
                    <div>
                        <p class="farm-kpi-label">Daily Sales</p>
                        <p class="farm-kpi-value">PHP {{ number_format($stats['daily_sales'], 2) }}</p>
                        <p class="mt-2 text-xs farm-muted">Recorded today</p>
                    </div>
                </article>
            </section>

            <section class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                <div class="xl:col-span-3 farm-panel p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-base font-semibold" style="color: rgb(var(--farm-ink));">Low Stock Snapshot</h4>
                        <a href="{{ route('staff.inventory.index') }}" class="text-sm farm-link">Update inventory</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="farm-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Coverage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockProducts as $product)
                                    @php
                                        $coverage = min(100, max(0, ($product->stock / 10) * 100));
                                    @endphp
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category }}</td>
                                        <td>{{ $product->stock }}</td>
                                        <td>
                                            <div class="farm-progress-track">
                                                <div class="farm-progress-fill is-warning" style="width: {{ $coverage }}%;"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center farm-muted">Current stock levels are healthy.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="xl:col-span-2 farm-panel p-5">
                    <h4 class="text-base font-semibold mb-3" style="color: rgb(var(--farm-ink));">Action Rhythm</h4>
                    <div class="space-y-3">
                        <div class="p-4 rounded-lg" style="background: rgba(var(--farm-ink), 0.05); border: 1px solid rgba(var(--farm-ink), 0.12);">
                            <p class="text-xs font-semibold uppercase" style="color: rgb(var(--farm-ink));">Start of Shift</p>
                            <p class="mt-1 text-sm farm-muted">Review low stock rows and pre-plan stock-in requests.</p>
                        </div>
                        <div class="p-4 rounded-lg" style="background: rgba(var(--farm-leaf), 0.09); border: 1px solid rgba(var(--farm-leaf), 0.28);">
                            <p class="text-xs font-semibold uppercase" style="color: rgb(var(--farm-leaf));">During Sales</p>
                            <p class="mt-1 text-sm" style="color: rgb(var(--farm-ink));">Process POS entries continuously to keep stock count accurate.</p>
                        </div>
                        <div class="p-4 rounded-lg" style="background: rgba(var(--farm-ink), 0.05); border: 1px solid rgba(var(--farm-ink), 0.12);">
                            <p class="text-xs font-semibold uppercase" style="color: rgb(var(--farm-ink));">End of Shift</p>
                            <p class="mt-1 text-sm farm-muted">Record final stock movement and verify today's sales receipts.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
