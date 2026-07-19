<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use App\Models\Texture;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::with(['category', 'texture'])
            ->where(function ($builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('reference', 'LIKE', "%{$query}%")
                    ->orWhere('location', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%")
                    ->orWhereHas('category', function ($category) use ($query) {
                        $category->where('name', 'LIKE', "%{$query}%");
                    })
                    ->orWhereHas('texture', function ($texture) use ($query) {
                        $texture->where('name', 'LIKE', "%{$query}%");
                    })
                    ->orWhereHas('movements', function ($movement) use ($query) {
                        $movement->where('block_number', 'LIKE', "%{$query}%")
                            ->orWhere('bon_number', 'LIKE', "%{$query}%")
                            ->orWhere('delivery_note_number', 'LIKE', "%{$query}%")
                            ->orWhere('order_note_number', 'LIKE', "%{$query}%")
                            ->orWhere('customer_name', 'LIKE', "%{$query}%")
                            ->orWhere('reason', 'LIKE', "%{$query}%");
                    });
            })
            ->limit(5)->get()
            ->map(fn($p) => [
                'type'  => 'product',
                'label' => $p->name,
                'sub'   => collect([$p->reference, optional($p->texture)->name, $p->location, optional($p->category)->name])->filter()->join(' · '),
                'url'   => route('products.edit', $p->id),
                'icon'  => 'box',
            ]);

        $stockMovements = StockMovement::with('product')
            ->where('type', 'OUT')
            ->where(function ($builder) use ($query) {
                $builder->where('block_number', 'LIKE', "%{$query}%")
                    ->orWhere('delivery_note_number', 'LIKE', "%{$query}%")
                    ->orWhere('order_note_number', 'LIKE', "%{$query}%")
                    ->orWhere('customer_name', 'LIKE', "%{$query}%")
                    ->orWhere('reason', 'LIKE', "%{$query}%")
                    ->orWhereHas('product', function ($product) use ($query) {
                        $product->where('name', 'LIKE', "%{$query}%")
                            ->orWhere('reference', 'LIKE', "%{$query}%")
                            ->orWhere('location', 'LIKE', "%{$query}%")
                            ->orWhereHas('texture', function ($texture) use ($query) {
                                $texture->where('name', 'LIKE', "%{$query}%");
                            });
                    });
            })
            ->limit(5)->get()
            ->map(fn($m) => [
                'type'  => $m->price_rest > 0 ? 'debt' : 'stock',
                'label' => ($m->product->name ?? __('app.product')) . ' · ' . ($m->delivery_note_number ?? $m->block_number ?? '#'.$m->id),
                'sub'   => collect([
                    $m->block_number ? __('app.block_number') . ': ' . $m->block_number : null,
                    $m->customer_name ? __('app.customer') . ': ' . $m->customer_name : null,
                    $m->price_rest > 0 ? __('app.price_rest') . ': ' . number_format($m->price_rest, 2, ',', ' ') : null,
                    $m->reason,
                ])->filter()->join(' · '),
                'url'   => $m->price_rest > 0 ? route('debts.index') : route('stock.history'),
                'icon'  => $m->price_rest > 0 ? 'credit-card' : 'archive',
            ]);

        $categories = Category::where('name', 'LIKE', "%{$query}%")
            ->limit(5)->get()
            ->map(fn($c) => [
                'type'  => 'category',
                'label' => $c->name,
                'sub'   => $c->description ?? '',
                'url'   => route('categories.edit', $c->id),
                'icon'  => 'tag',
            ]);

        $textures = Texture::where('name', 'LIKE', "%{$query}%")
            ->limit(5)->get()
            ->map(fn($texture) => [
                'type' => 'texture',
                'label' => $texture->name,
                'sub' => $texture->description ?? __('app.textures'),
                'url' => route('textures.edit', $texture->id),
                'icon' => 'grid',
            ]);

        $users = User::where('name', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->limit(5)->get()
            ->map(fn($u) => [
                'type'  => 'user',
                'label' => $u->name,
                'sub'   => $u->email,
                'url'   => route('users.edit', $u->id),
                'icon'  => 'user',
            ]);

        $results = collect()
            ->merge($products)
            ->merge($stockMovements)
            ->merge($categories)
            ->merge($textures)
            ->merge($users)
            ->values();

        return response()->json($results);
    }
}
