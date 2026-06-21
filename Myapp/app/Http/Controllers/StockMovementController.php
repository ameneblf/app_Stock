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
            'product_id'        => 'required|exists:products,id',
            'quantity'          => 'required|integer|min:1',
            'bon_number'        => 'nullable|string|max:255',
            'image_bon_entree'  => 'nullable|image|max:2048',
            'reason'            => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        $before  = $product->quantity;

        $product->quantity += $request->quantity;
        $product->save();

        $imagePath = null;
        if ($request->hasFile('image_bon_entree')) {
            $imagePath = $request->file('image_bon_entree')->store('bons/entree', 'public');
        }

        StockMovement::create([
            'product_id'        => $product->id,
            'user_id'           => auth()->id(),
            'type'              => 'IN',
            'bon_number'        => $request->bon_number,
            'image_bon_entree'  => $imagePath,
            'quantity'          => $request->quantity,
            'stock_before'      => $before,
            'stock_after'       => $product->quantity,
            'reason'            => $request->reason,
        ]);

        return redirect()->route('stock.in')
            ->with('success', __('app.stock_added'));
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'product_id'        => 'required|exists:products,id',
            'quantity'          => 'required|integer|min:1',
            'bon_number'        => 'nullable|string|max:255',
            'image_bon_sortie'  => 'nullable|image|max:2048',
            'reason'            => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->quantity) {
            return back()
                ->withErrors(['quantity' => __('app.quantity_exceeds', ['stock' => $product->quantity])])
                ->withInput();
        }

        $before = $product->quantity;

        $product->quantity -= $request->quantity;
        $product->save();

        $imagePath = null;
        if ($request->hasFile('image_bon_sortie')) {
            $imagePath = $request->file('image_bon_sortie')->store('bons/sortie', 'public');
        }

        StockMovement::create([
            'product_id'        => $product->id,
            'user_id'           => auth()->id(),
            'type'              => 'OUT',
            'bon_number'        => $request->bon_number,
            'image_bon_sortie'  => $imagePath,
            'quantity'          => $request->quantity,
            'stock_before'      => $before,
            'stock_after'       => $product->quantity,
            'reason'            => $request->reason,
        ]);

        return redirect()->route('stock.out')
            ->with('success', __('app.stock_removed'));
    }
}
