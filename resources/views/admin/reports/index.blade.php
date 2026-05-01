@php
    $reportTypes = [
        'sales' => 'Sales Report',
        'inventory' => 'Inventory Report',
        'supplier' => 'Supplier Report',
        'low-stock' => 'Low Stock Report',
    ];
    $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
    $maxValue = count($chart['values']) > 0 ? max($chart['values']) : 0;
    $chartTitle = $chart['title'] ?? 'Report Graph';
    $chartUnit = $chart['unit'] ?? 'value';
    $chartDecimals = str_contains($chartUnit, 'unit') ? 0 : 2;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Reports
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="farm-container space-y-6">
            <div class="farm-panel p-5">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    <div class="md:col-span-2">
                        <label for="type" class="farm-label">Report Type</label>
                        <select id="type" name="type" class="farm-input">
                            @foreach ($reportTypes as $value => $label)
                                <option value="{{ $value }}" @selected($reportType === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="farm-btn-primary">
                        Load Report
                    </button>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.reports.export', ['type' => $reportType, 'format' => 'excel']) }}" class="farm-btn-ghost">
                            Export Excel
                        </a>
                        <a href="{{ route('admin.reports.export', ['type' => $reportType, 'format' => 'pdf']) }}" class="farm-btn-ghost">
                            Export PDF
                        </a>
                        <a href="{{ route('admin.reports.print', ['type' => $reportType]) }}" target="_blank" class="farm-btn-ghost">
                            Print
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($summary as $index => $card)
                    <div class="farm-kpi-card {{ $index === 1 ? 'is-blue' : ($index === 2 ? 'is-green' : '') }}">
                        <span class="farm-kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 19V5M19 19H5M9 16v-5M13 16V8M17 16v-7" /></svg>
                        </span>
                        <div>
                            <p class="farm-kpi-label">{{ $card['label'] }}</p>
                            <p class="farm-kpi-value">{{ $card['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <div class="lg:col-span-2 farm-panel p-5">
                    <div class="mb-4">
                        <h3 class="farm-section-title">{{ $chartTitle }}</h3>
                        <p class="mt-1 text-sm farm-muted">Shows {{ $chartUnit }} for the selected report.</p>
                    </div>
                    <div class="space-y-3">
                        @forelse ($chart['labels'] as $index => $label)
                            @php
                                $value = $chart['values'][$index] ?? 0;
                                $percent = $maxValue > 0 ? ($value / $maxValue) * 100 : 0;
                            @endphp
                            <div>
                                <div class="flex justify-between gap-3 text-xs farm-muted mb-1">
                                    <span>{{ $label }}</span>
                                    <span>{{ number_format($value, $chartDecimals) }}</span>
                                </div>
                                <div class="farm-progress-track">
                                    <div class="farm-progress-fill is-blue" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm farm-muted">No chart data available.</p>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-3 farm-panel p-5">
                    <h3 class="farm-section-title mb-4">{{ $title }}</h3>
                    <div class="overflow-x-auto">
                        <table class="farm-table">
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
                                        <td colspan="{{ max(1, count($columns)) }}" class="py-6 text-center farm-muted">No data found for this report.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
