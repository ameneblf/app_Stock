<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function indexIn()
    {
        $products = Product::where('status', 1)->get();
        return view('stock.in', compact('products'));
    }

    public function indexOut()
    {
        $products = Product::where('status', 1)->get();
        return view('stock.out', compact('products'));
    }

    public function history()
    {
        $movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->paginate(15);

        return view('stock.history', compact('movements'));
    }

    public function storeIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        $before  = $product->quantity;

        $product->quantity += $request->quantity;
        $product->save();

        StockMovement::create([
            'product_id'   => $product->id,
            'user_id'      => auth()->id(),
            'type'         => 'IN',
            'quantity'     => $request->quantity,
            'stock_before' => $before,
            'stock_after'  => $product->quantity,
            'reason'       => $request->reason,
        ]);

        return redirect()->route('stock.in')
            ->with('success', 'Stock added successfully.');
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->quantity) {
            return back()
                ->withErrors(['quantity' => 'Quantity exceeds available stock (' . $product->quantity . ')'])
                ->withInput();
        }

        $before = $product->quantity;

        $product->quantity -= $request->quantity;
        $product->save();

        StockMovement::create([
            'product_id'   => $product->id,
            'user_id'      => auth()->id(),
            'type'         => 'OUT',
            'quantity'     => $request->quantity,
            'stock_before' => $before,
            'stock_after'  => $product->quantity,
            'reason'       => $request->reason,
        ]);

        return redirect()->route('stock.out')
            ->with('success', 'Stock removed successfully.');
    }
}