<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $lowStockThreshold = 10;

        $stats = [
            'total_products' => Product::count(),
            'total_sales' => (float) Sale::sum('total_amount'),
            'low_stock_alerts' => Product::where('stock', '<=', $lowStockThreshold)->count(),
            'supplier_count' => Supplier::count(),
        ];

        $lowStockProducts = Product::query()
            ->where('stock', '<=', $lowStockThreshold)
            ->orderBy('stock')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'lowStockProducts', 'lowStockThreshold'));
    }
}
