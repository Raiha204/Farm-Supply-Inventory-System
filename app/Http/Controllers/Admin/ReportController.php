<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportType = $request->query('type', 'sales');
        $reportData = $this->buildReportData($reportType);

        return view('admin.reports.index', [
            'reportType' => $reportType,
            ...$reportData,
        ]);
    }

    public function print(Request $request): View
    {
        $reportType = $request->query('type', 'sales');
        $reportData = $this->buildReportData($reportType);

        return view('admin.reports.print', [
            'reportType' => $reportType,
            ...$reportData,
        ]);
    }

    public function export(Request $request)
    {
        $reportType = $request->query('type', 'sales');
        $format = $request->query('format', 'excel');
        $reportData = $this->buildReportData($reportType);
        $filename = sprintf('%s-report-%s', $reportType, now()->format('YmdHis'));

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf', [
                'reportType' => $reportType,
                ...$reportData,
            ]);

            return $pdf->download($filename.'.pdf');
        }

        $rows = $reportData['rows'];
        $headers = count($rows) > 0 ? array_keys($rows[0]) : ['Message'];

        return response()->streamDownload(function () use ($headers, $rows): void {
            $file = fopen('php://output', 'w');

            fputcsv($file, $headers);

            if (count($rows) === 0) {
                fputcsv($file, ['No records found.']);
            } else {
                foreach ($rows as $row) {
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        }, $filename.'.csv', ['Content-Type' => 'text/csv']);
    }

    private function buildReportData(string $reportType): array
    {
        return match ($reportType) {
            'inventory' => $this->inventoryReport(),
            'supplier' => $this->supplierReport(),
            'low-stock' => $this->lowStockReport(),
            default => $this->salesReport(),
        };
    }

    private function salesReport(): array
    {
        $sales = Sale::query()
            ->withCount('items')
            ->latest('date')
            ->latest('id')
            ->get();

        $rows = $sales->map(fn (Sale $sale): array => [
            'Sale ID' => $sale->id,
            'Date' => $sale->date?->format('Y-m-d'),
            'Items' => $sale->items_count,
            'Total Amount' => number_format((float) $sale->total_amount, 2),
        ])->toArray();

        $dailySoldItems = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->select('sales.date', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('sales.date')
            ->orderByDesc('sales.date')
            ->limit(7)
            ->get()
            ->sortBy('date')
            ->values();

        return [
            'summary' => [
                ['label' => 'Total Sales', 'value' => 'PHP '.number_format((float) Sale::sum('total_amount'), 2)],
                ['label' => 'Transactions', 'value' => Sale::count()],
                ['label' => 'Items Sold', 'value' => SaleItem::sum('quantity')],
            ],
            'rows' => $rows,
            'chart' => [
                'title' => 'Items Sold by Date',
                'unit' => 'units sold',
                'labels' => $dailySoldItems->pluck('date')->map(fn ($value) => (string) $value)->toArray(),
                'values' => $dailySoldItems->pluck('total_sold')->map(fn ($value) => (float) $value)->toArray(),
            ],
            'title' => 'Sales Report',
        ];
    }

    private function inventoryReport(): array
    {
        $products = Product::query()
            ->orderBy('stock')
            ->get();

        $rows = $products->map(fn (Product $product): array => [
            'Product' => $product->name,
            'Category' => $product->category,
            'Price' => number_format((float) $product->price, 2),
            'Stock' => $product->stock,
            'Stock Value' => number_format((float) $product->price * $product->stock, 2),
        ])->toArray();

        return [
            'summary' => [
                ['label' => 'Total Products', 'value' => Product::count()],
                ['label' => 'Total Stock Units', 'value' => Product::sum('stock')],
                ['label' => 'Inventory Value', 'value' => number_format((float) Product::query()->selectRaw('SUM(price * stock) as total')->value('total'), 2)],
            ],
            'rows' => $rows,
            'chart' => [
                'title' => 'Stock by Product',
                'unit' => 'units',
                'labels' => $products->take(10)->pluck('name')->map(fn ($value) => Str::limit($value, 14))->toArray(),
                'values' => $products->take(10)->pluck('stock')->map(fn ($value) => (float) $value)->toArray(),
            ],
            'title' => 'Inventory Report',
        ];
    }

    private function supplierReport(): array
    {
        $suppliers = Supplier::query()
            ->withCount('transactions')
            ->withSum(['transactions as delivered_stock' => fn ($query) => $query->where('type', 'IN')], 'quantity')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $rows = $suppliers->map(fn (Supplier $supplier): array => [
            'Supplier' => $supplier->full_name,
            'Phone' => $supplier->phone_number,
            'Address' => $supplier->address,
            'Deliveries' => $supplier->transactions_count,
            'Delivered Units' => (int) ($supplier->delivered_stock ?? 0),
        ])->toArray();

        return [
            'summary' => [
                ['label' => 'Total Suppliers', 'value' => Supplier::count()],
                ['label' => 'Active Suppliers', 'value' => $suppliers->where('transactions_count', '>', 0)->count()],
                ['label' => 'Delivered Units', 'value' => Transaction::query()->where('type', 'IN')->sum('quantity')],
            ],
            'rows' => $rows,
            'chart' => [
                'title' => 'Delivered Units by Supplier',
                'unit' => 'units',
                'labels' => $suppliers->take(10)->map(fn (Supplier $supplier) => Str::limit($supplier->full_name, 14))->toArray(),
                'values' => $suppliers->take(10)->pluck('delivered_stock')->map(fn ($value) => (float) ($value ?? 0))->toArray(),
            ],
            'title' => 'Supplier Report',
        ];
    }

    private function lowStockReport(): array
    {
        $threshold = 10;

        $products = Product::query()
            ->where('stock', '<=', $threshold)
            ->orderBy('stock')
            ->get();

        $rows = $products->map(fn (Product $product): array => [
            'Product' => $product->name,
            'Category' => $product->category,
            'Current Stock' => $product->stock,
            'Status' => $product->stock === 0 ? 'Out of Stock' : 'Low Stock',
        ])->toArray();

        return [
            'summary' => [
                ['label' => 'Low Stock Products', 'value' => $products->count()],
                ['label' => 'Out of Stock', 'value' => $products->where('stock', 0)->count()],
                ['label' => 'Replenishment Need', 'value' => $products->sum(fn (Product $product) => max(0, $threshold - $product->stock))],
            ],
            'rows' => $rows,
            'chart' => [
                'title' => 'Low Stock Levels',
                'unit' => 'units remaining',
                'labels' => $products->pluck('name')->map(fn ($value) => Str::limit($value, 14))->toArray(),
                'values' => $products->pluck('stock')->map(fn ($value) => (float) $value)->toArray(),
            ],
            'title' => 'Low Stock Report',
        ];
    }
}
