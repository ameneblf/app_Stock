<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'product_id'       => 'required|exists:products,id',
            'quantity'         => 'required|integer|min:1',
            'bon_number'       => 'nullable|string|max:255',
            'image_bon_entree' => 'nullable|image|max:2048',
            'reason'           => 'nullable|string|max:255',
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
            'product_id'       => $product->id,
            'user_id'          => auth()->id(),
            'type'             => 'IN',
            'bon_number'       => $request->bon_number,
            'image_bon_entree' => $imagePath,
            'quantity'         => $request->quantity,
            'stock_before'     => $before,
            'stock_after'      => $product->quantity,
            'reason'           => $request->reason,
        ]);

        return redirect()->route('stock.in')
            ->with('success', __('app.stock_added'));
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantity'        => 'required|integer|min:1',
            'bon_number'      => 'nullable|string|max:255',
            'image_bon_sortie'=> 'nullable|image|max:2048',
            'reason'          => 'nullable|string|max:255',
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
            'product_id'      => $product->id,
            'user_id'         => auth()->id(),
            'type'            => 'OUT',
            'bon_number'      => $request->bon_number,
            'image_bon_sortie'=> $imagePath,
            'quantity'        => $request->quantity,
            'stock_before'    => $before,
            'stock_after'     => $product->quantity,
            'reason'          => $request->reason,
        ]);

        return redirect()->route('stock.out')
            ->with('success', __('app.stock_removed'));
    }

    // ─── ADMIN ONLY ───────────────────────────────────────────────────────────

    public function edit(StockMovement $stockMovement)
    {
        abort_unless(auth()->user() && auth()->user()->role === 'Admin', 403);
        return view('stock.edit', compact('stockMovement'));
    }

    public function update(Request $request, StockMovement $stockMovement)
    {
        abort_unless(auth()->user() && auth()->user()->role === 'Admin', 403);

        $request->validate([
            'bon_number' => 'nullable|string|max:255',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
            'image_bon'  => 'nullable|image|max:2048',
        ]);

        $product = $stockMovement->product;
        $diff    = $request->quantity - $stockMovement->quantity;

        // ─── 1. تحديث quantity المنتج ─────────────────────────────────────────
        if ($stockMovement->type === 'IN') {
            $product->quantity += $diff;
        } elseif ($stockMovement->type === 'OUT') {
            $product->quantity -= $diff;
        }
        $product->save();

        // ─── 2. تحديث الصورة ─────────────────────────────────────────────────
        $imageField  = $stockMovement->type === 'IN' ? 'image_bon_entree' : 'image_bon_sortie';
        $imageFolder = $stockMovement->type === 'IN' ? 'bons/entree'      : 'bons/sortie';
        $imagePath   = $stockMovement->$imageField;

        if ($request->hasFile('image_bon')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image_bon')->store($imageFolder, 'public');
        }

        // ─── 3. حفظ الحركة الحالية ───────────────────────────────────────────
        $newStockAfter = $stockMovement->stock_before + (
            $stockMovement->type === 'IN'  ?  $request->quantity :
           ($stockMovement->type === 'OUT' ? -$request->quantity : 0)
        );

        $stockMovement->update([
            'bon_number'  => $request->bon_number,
            'quantity'    => $request->quantity,
            'reason'      => $request->reason,
            'stock_after' => $newStockAfter,
            $imageField   => $imagePath,
        ]);

        // ─── 4. Recalculate الحركات اللي بعدها ───────────────────────────────
        $laterMovements = StockMovement::where('product_id', $product->id)
            ->where('id', '>', $stockMovement->id)
            ->orderBy('id', 'asc')
            ->get();

        $runningStock = $newStockAfter;

        foreach ($laterMovements as $movement) {
            $before = $runningStock;

            if ($movement->type === 'IN') {
                $runningStock += $movement->quantity;
            } elseif ($movement->type === 'OUT') {
                $runningStock -= $movement->quantity;
            }

            $movement->update([
                'stock_before' => $before,
                'stock_after'  => $runningStock,
            ]);
        }

        return redirect()->route('stock.history')
            ->with('success', __('app.movement_updated'));
    }

    public function destroy(StockMovement $stockMovement)
    {
        abort_unless(auth()->user() && auth()->user()->role === 'Admin', 403);

        $product = $stockMovement->product;

        // ─── 1. إرجاع stock المنتج ───────────────────────────────────────────
        if ($stockMovement->type === 'IN') {
            $product->quantity -= $stockMovement->quantity;
        } elseif ($stockMovement->type === 'OUT') {
            $product->quantity += $stockMovement->quantity;
        }
        $product->save();

        // ─── 2. جيب الحركات اللي بعدها قبل الحذف ────────────────────────────
        $laterMovements = StockMovement::where('product_id', $product->id)
            ->where('id', '>', $stockMovement->id)
            ->orderBy('id', 'asc')
            ->get();

        // ─── 3. حذف الصور ────────────────────────────────────────────────────
        if ($stockMovement->image_bon_entree) {
            Storage::disk('public')->delete($stockMovement->image_bon_entree);
        }
        if ($stockMovement->image_bon_sortie) {
            Storage::disk('public')->delete($stockMovement->image_bon_sortie);
        }

        // ─── 4. حذف الحركة ───────────────────────────────────────────────────
        $stockMovement->delete();

        // ─── 5. Recalculate الحركات اللي بعدها ───────────────────────────────
        $previousMovement = StockMovement::where('product_id', $product->id)
            ->where('id', '<', $stockMovement->id)
            ->orderBy('id', 'desc')
            ->first();

        $runningStock = $previousMovement ? $previousMovement->stock_after : 0;

        foreach ($laterMovements as $movement) {
            $before = $runningStock;

            if ($movement->type === 'IN') {
                $runningStock += $movement->quantity;
            } elseif ($movement->type === 'OUT') {
                $runningStock -= $movement->quantity;
            }

            $movement->update([
                'stock_before' => $before,
                'stock_after'  => $runningStock,
            ]);
        }

        return redirect()->route('stock.history')
            ->with('success', __('app.movement_deleted'));
    }
}