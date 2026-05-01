<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->orderBy('name')->get();
        $suppliers = Supplier::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
        $transactions = Transaction::query()
            ->with(['product', 'supplier'])
            ->latest('date')
            ->latest('id')
            ->paginate(12);

        return view('staff.inventory.index', compact('products', 'suppliers', 'transactions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:IN,OUT'],
            'quantity' => ['required', 'integer', 'min:1'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated): void {
            $product = Product::query()->lockForUpdate()->findOrFail($validated['product_id']);
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'OUT' && $product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock for stock-out transaction.',
                ]);
            }

            if ($validated['type'] === 'IN') {
                $product->stock += $quantity;
            } else {
                $product->stock -= $quantity;
            }

            $product->save();

            Transaction::create([
                'product_id' => $product->id,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'type' => $validated['type'],
                'quantity' => $quantity,
                'date' => $validated['date'],
            ]);
        });

        return redirect()->route('staff.inventory.index')->with('status', 'Inventory updated successfully.');
    }
}
