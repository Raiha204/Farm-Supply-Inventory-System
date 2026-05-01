<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $lowStockThreshold = 10;

        $stats = [
            'available_products' => Product::where('stock', '>', 0)->count(),
            'low_stock_alerts' => Product::where('stock', '<=', $lowStockThreshold)->count(),
            'daily_sales' => (float) Sale::whereDate('date', today())->sum('total_amount'),
        ];

        $lowStockProducts = Product::query()
            ->where('stock', '<=', $lowStockThreshold)
            ->orderBy('stock')
            ->limit(10)
            ->get();

        return view('staff.dashboard', compact('stats', 'lowStockProducts'));
    }
}
