<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::query()
            ->withCount('items')
            ->latest('date')
            ->latest('id')
            ->paginate(12);

        return view('staff.sales.index', compact('sales'));
    }

    public function create(): View
    {
        $products = Product::query()
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('staff.sales.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $sale = DB::transaction(function () use ($validated): Sale {
            $sale = Sale::create([
                'total_amount' => 0,
                'date' => $validated['date'],
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => sprintf('Insufficient stock for %s.', $product->name),
                    ]);
                }

                $lineTotal = (float) $product->price * $quantity;
                $totalAmount += $lineTotal;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);

                $product->stock -= $quantity;
                $product->save();

                Transaction::create([
                    'product_id' => $product->id,
                    'supplier_id' => null,
                    'type' => 'OUT',
                    'quantity' => $quantity,
                    'date' => $validated['date'],
                ]);
            }

            $sale->update([
                'total_amount' => $totalAmount,
            ]);

            return $sale;
        });

        return redirect()->route('staff.sales.show', $sale)->with('status', 'Sale completed successfully.');
    }

    public function show(Sale $sale): View
    {
        $sale->load('items.product');

        return view('staff.sales.show', compact('sale'));
    }

    public function receipt(Sale $sale): View
    {
        $sale->load('items.product');

        return view('staff.sales.receipt', compact('sale'));
    }
}
