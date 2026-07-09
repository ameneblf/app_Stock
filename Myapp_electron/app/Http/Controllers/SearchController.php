<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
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

        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('reference', 'LIKE', "%{$query}%")
            ->limit(5)->get()
            ->map(fn($p) => [
                'type'  => 'product',
                'label' => $p->name,
                'sub'   => $p->reference,
                'url'   => route('products.edit', $p->id),
                'icon'  => 'box',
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
            ->merge($categories)
            ->merge($users)
            ->values();

        return response()->json($results);
    }
}