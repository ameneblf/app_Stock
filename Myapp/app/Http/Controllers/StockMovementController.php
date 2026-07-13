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
        $movementsIn = StockMovement::with(['product', 'user'])
            ->where('type', 'IN')
            ->latest()
            ->get();

        $movementsOut = StockMovement::with(['product', 'user'])
            ->where('type', 'OUT')
            ->latest()
            ->get();

        $products = Product::where('status', 1)->orderBy('name')->get();

        $users = \App\Models\User::orderBy('name')->get();

        return view('stock.history', compact('movementsIn', 'movementsOut', 'products', 'users'));
    }

    public function storeIn(Request $request)
    {
        $this->normalizeDecimalInputs($request, ['quantity']);

        $request->validate([
            'product_id'       => 'required|exists:products,id',
            'quantity'         => 'required|numeric|min:0',
            'bon_number'       => 'nullable|string|max:255',
            'date_entre_stock' => 'required|date',
            'image_bon_entree' => 'nullable|image|max:4048',
            'reason'           => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        $before  = $product->quantity;
        $quantity = (float) $request->quantity;

        $product->quantity += $quantity;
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
            'date_entre_stock' => $request->date_entre_stock,
            'quantity'         => $quantity,
            'stock_before'     => $before,
            'stock_after'      => $product->quantity,
            'reason'           => $request->reason,
        ]);

        return redirect()->route('stock.in')
            ->with('success', __('app.stock_added'));
    }

    public function storeOut(Request $request)
    {
        $this->normalizeDecimalInputs($request, [
            'quantity',
            'price_total',
            'price_paid',
        ]);

        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantity'        => 'required|numeric|min:0',
            'bon_number'      => 'nullable|string|max:255',
            'block_number'    => 'nullable|string|max:255',
            'customer_name'   => 'nullable|string|max:255',
            'date_sortee_stock' => 'required|date',
            'price_total'     => 'nullable|numeric|min:0',
            'price_paid'      => 'nullable|numeric|min:0',
            'image_bon_sortie' => 'nullable|image|max:4048',
            'reason'          => 'nullable|string|max:255',
        ]);

        $priceTotal = $request->filled('price_total') ? (float) $request->price_total : null;
        $pricePaid = $request->filled('price_paid') ? (float) $request->price_paid : null;

        if ($priceTotal !== null && $pricePaid !== null && $pricePaid > $priceTotal) {
            return back()
                ->withErrors(['price_paid' => __('app.price_paid_exceeds_total')])
                ->withInput();
        }

        $product = Product::findOrFail($request->product_id);
        $quantity = (float) $request->quantity;

        if ($quantity > $product->quantity) {
            return back()
                ->withErrors(['quantity' => __('app.quantity_exceeds', ['stock' => $product->quantity])])
                ->withInput();
        }

        $before = $product->quantity;

        $product->quantity -= $quantity;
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
            'block_number'    => $request->block_number,
            'customer_name'   => $request->customer_name,
            'image_bon_sortie' => $imagePath,
            'date_sortee_stock' => $request->date_sortee_stock,
            'price_total'     => $priceTotal,
            'price_paid'      => $pricePaid,
            'price_rest'      => $this->calculatePriceRest($priceTotal, $pricePaid),
            'quantity'        => $quantity,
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
        abort_unless(auth()->user() && auth()->user()->hasRole('Admin'), 403);
        return view('stock.edit', compact('stockMovement'));
    }

    public function update(Request $request, StockMovement $stockMovement)
    {
        abort_unless(auth()->user() && auth()->user()->hasRole('Admin'), 403);

        $this->normalizeDecimalInputs($request, [
            'quantity',
            'price_total',
            'price_paid',
        ]);

        $request->validate([
            'bon_number'        => 'nullable|string|max:255',
            'block_number'      => 'nullable|string|max:255',
            'customer_name'     => 'nullable|string|max:255',
            'date_entre_stock'  => 'nullable|date',
            'date_sortee_stock' => 'nullable|date',
            'price_total'       => 'nullable|numeric|min:0',
            'price_paid'        => 'nullable|numeric|min:0',
            'quantity'          => 'required|numeric|min:0',
            'reason'            => 'nullable|string|max:255',
            'image_bon'         => 'nullable|image|max:4048',
        ]);

        $product = $stockMovement->product;
        $quantity = (float) $request->quantity;
        $diff    = $quantity - $stockMovement->quantity;

        $priceTotal = $request->filled('price_total') ? (float) $request->price_total : null;
        $pricePaid = $request->filled('price_paid') ? (float) $request->price_paid : null;

        if ($stockMovement->type === 'OUT' && $priceTotal !== null && $pricePaid !== null && $pricePaid > $priceTotal) {
            return back()
                ->withErrors(['price_paid' => __('app.price_paid_exceeds_total')])
                ->withInput();
        }

        if ($stockMovement->type === 'OUT' && $diff > $product->quantity) {
            return back()
                ->withErrors(['quantity' => __('app.quantity_exceeds', ['stock' => $product->quantity])])
                ->withInput();
        }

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
            $stockMovement->type === 'IN'  ?  $quantity : ($stockMovement->type === 'OUT' ? -$quantity : 0)
        );

        $movementData = [
            'bon_number'  => $request->bon_number,
            'quantity'    => $quantity,
            'reason'      => $request->reason,
            'stock_after' => $newStockAfter,
            $imageField   => $imagePath,
        ];

        if ($stockMovement->type === 'IN') {
            $movementData['date_entre_stock'] = $request->date_entre_stock;
        }

        if ($stockMovement->type === 'OUT') {
            $movementData['block_number'] = $request->block_number;
            $movementData['customer_name'] = $request->customer_name;
            $movementData['date_sortee_stock'] = $request->date_sortee_stock;
            $movementData['price_total'] = $priceTotal;
            $movementData['price_paid'] = $pricePaid;
            $movementData['price_rest'] = $this->calculatePriceRest($priceTotal, $pricePaid);
        }

        $stockMovement->update($movementData);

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
        abort_unless(auth()->user() && auth()->user()->hasRole('Admin'), 403);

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

    private function normalizeDecimalInputs(Request $request, array $fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            if (!$request->has($field) || $request->input($field) === null || $request->input($field) === '') {
                continue;
            }

            $normalized[$field] = $this->normalizeDecimal($request->input($field));
        }

        if ($normalized) {
            $request->merge($normalized);
        }
    }

    private function normalizeDecimal(string|int|float $value): string
    {
        $value = str_replace(' ', '', trim((string) $value));

        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
        }

        return str_replace(',', '.', $value);
    }

    private function calculatePriceRest(?float $priceTotal, ?float $pricePaid): ?float
    {
        if ($priceTotal === null && $pricePaid === null) {
            return null;
        }

        return ($priceTotal ?? 0) - ($pricePaid ?? 0);
    }
}
